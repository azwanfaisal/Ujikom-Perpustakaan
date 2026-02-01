<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\Koleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Kebijakan;
use Carbon\Carbon;


class PengembalianController extends Controller
{
    public function index()
    {
        // Group per no_transaksi_kembali biar enak dilihat
        $rows = Pengembalian::with('pengguna')
            ->orderBy('id', 'desc')
            ->get();

        $pengembalians = $rows->groupBy('no_transaksi_kembali');

        return view('admin.pengembalian.index', compact('pengembalians'));
    }

    public function create(Request $request)
    {
        $k = Kebijakan::first();
        $maxBuku = $k?->max_jml_koleksi ?? 3;

        $peminjamans = Peminjaman::with('detail')
            ->where('status', 'dipinjam')
            ->orderBy('id', 'desc')
            ->get();

        $peminjaman = null;
        $detailDipinjam = collect();

        if ($request->filled('peminjaman_id')) {
            $peminjaman = Peminjaman::with('detail')
                ->where('id', $request->peminjaman_id)
                ->firstOrFail();

            $detailDipinjam = $peminjaman->detail->where('status_item', 'dipinjam');
        }

        return view('admin.pengembalian.create', compact(
            'peminjamans',
            'peminjaman',
            'detailDipinjam',
            'maxBuku'
        ));
    }


    public function store(Request $request)
    {
        $k = Kebijakan::first();
        $maxBuku = $k?->max_jml_koleksi ?? 3;
        $dendaPerHari = $k?->denda ?? 0;

        $request->validate([
            'peminjaman_id' => ['required', 'exists:peminjaman,id'],
            'detail_id'     => ['required', 'array', 'min:1', "max:$maxBuku"],
            'detail_id.*'   => ['distinct', 'exists:peminjaman_detail,id'],
            'ket'           => ['nullable', 'string', 'max:255'],
        ]);

        $peminjaman = Peminjaman::with('detail')->findOrFail($request->peminjaman_id);

        $details = PeminjamanDetail::whereIn('id', $request->detail_id)
            ->where('peminjaman_id', $peminjaman->id)
            ->where('status_item', 'dipinjam')
            ->get();

        if ($details->count() < 1) {
            return back()->withInput()->with('error', 'Tidak ada item yang valid untuk dikembalikan.');
        }

        try {
            DB::transaction(function () use ($peminjaman, $details, $request, $dendaPerHari) {

                $last = Pengembalian::lockForUpdate()->orderBy('id', 'desc')->first();
                $lastNumber = 0;

                if ($last && preg_match('/KBM-(\d+)/', $last->no_transaksi_kembali, $m)) {
                    $lastNumber = (int) $m[1];
                }

                $noKembali = 'KBM-' . str_pad((string)($lastNumber + 1), 3, '0', STR_PAD_LEFT);

                $today = Carbon::today(); // Carbon instance
                $ket = $request->ket;

                $batas = Carbon::parse($peminjaman->tg_bts_kembali);
                $lateDays = $today->greaterThan($batas) ? $today->diffInDays($batas) : 0;
                $denda = $lateDays * $dendaPerHari;

                foreach ($details as $d) {

                    $koleksi = Koleksi::where('id', $d->koleksi_id)->lockForUpdate()->first();

                    Pengembalian::create([
                        'no_transaksi_kembali' => $noKembali,

                        'kd_anggota' => $peminjaman->kd_anggota,
                        'nm_anggota' => $peminjaman->nm_anggota,

                        'tg_pinjam'  => $peminjaman->tg_pinjam,
                        'tg_kembali' => $today->toDateString(),

                        'kd_koleksi' => $d->kd_koleksi,
                        'judul' => $d->judul,
                        'jns_bhn_pustaka' => $d->jns_bhn_pustaka,
                        'jns_koleksi' => $d->jns_koleksi,
                        'jns_media' => $d->jns_media,

                        'denda' => $denda,   // ✅ pakai kebijakan
                        'ket' => $ket,

                        'id_pengguna' => Auth::id(),
                    ]);

                    $d->update(['status_item' => 'kembali']);

                    if ($koleksi) {
                        $koleksi->update(['status' => 'tersedia']);
                    }
                }

                $sisa = PeminjamanDetail::where('peminjaman_id', $peminjaman->id)
                    ->where('status_item', 'dipinjam')
                    ->count();

                if ($sisa === 0) {
                    $peminjaman->update(['status' => 'kembali']);
                }
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian berhasil disimpan.');
    }


    public function show(string $no_transaksi_kembali)
    {
        $items = Pengembalian::with('pengguna')
            ->where('no_transaksi_kembali', $no_transaksi_kembali)
            ->orderBy('id', 'asc')
            ->get();

        if ($items->isEmpty()) {
            abort(404);
        }

        return view('admin.pengembalian.show', compact('items', 'no_transaksi_kembali'));
    }
}
