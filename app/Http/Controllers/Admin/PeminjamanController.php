<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Koleksi;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Kebijakan;


class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['anggota', 'pengguna', 'detail'])
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

   public function create()
{
    $anggotas = Anggota::orderBy('nama', 'asc')->get();

    $koleksis = Koleksi::where('status', 'tersedia')
        ->orderBy('judul', 'asc')
        ->get();

    $k = Kebijakan::first();
    $maxBuku = $k?->max_jml_koleksi ?? 3;

    return view('admin.peminjaman.create', compact('anggotas', 'koleksis', 'maxBuku'));
}


   public function store(Request $request)
{
    $k = Kebijakan::first();
    $maxBuku = $k?->max_jml_koleksi ?? 3;
    $hariPinjam = $k?->max_wkt_pjm ?? 7;

    $request->validate([
        'anggota_id' => ['required','exists:anggotas,id'],
        'koleksi_id' => ['required','array','min:1',"max:$maxBuku"],
        'koleksi_id.*' => ['distinct','exists:koleksis,id'],
    ]);

    $anggota = Anggota::findOrFail($request->anggota_id);
$dipinjamSekarang = PeminjamanDetail::whereHas('peminjaman', function ($q) use ($anggota) {
        $q->where('anggota_id', $anggota->id)
          ->where('status', 'dipinjam');
    })
    ->where('status_item', 'dipinjam')
    ->count();

$akanPinjam = count($request->koleksi_id);

if (($dipinjamSekarang + $akanPinjam) > $maxBuku) {
    $sisa = max(0, $maxBuku - $dipinjamSekarang);

    return back()->withInput()->with('error',
        "Anggota ini masih meminjam $dipinjamSekarang buku. Maksimal peminjaman aktif $maxBuku buku.
        Sisa kuota peminjaman: $sisa buku."
    );
}

    try {
        DB::transaction(function () use ($request, $anggota, $hariPinjam) {

            // Generate no transaksi: PJM-001, PJM-002, ...
            $last = Peminjaman::lockForUpdate()->orderBy('id', 'desc')->first();
            $lastNumber = 0;

            if ($last && preg_match('/PJM-(\d+)/', $last->no_transaksi_pinjam, $m)) {
                $lastNumber = (int) $m[1];
            }

            $noTransaksi = 'PJM-' . str_pad((string)($lastNumber + 1), 3, '0', STR_PAD_LEFT);

            // Buat header peminjaman
            $peminjaman = Peminjaman::create([
                'no_transaksi_pinjam' => $noTransaksi,

                'anggota_id' => $anggota->id,
                'kd_anggota' => $anggota->no_anggota,
                'nm_anggota' => $anggota->nama,

                'tg_pinjam' => now()->toDateString(),
                'tg_bts_kembali' => now()->addDays($hariPinjam)->toDateString(),

                'id_pengguna' => Auth::id(),
                'status' => 'dipinjam',
            ]);

            // Buat detail (maks sesuai kebijakan)
            foreach ($request->koleksi_id as $koleksiId) {

                // lock koleksi biar aman kalau ada yang pinjam bersamaan
                $koleksi = Koleksi::where('id', $koleksiId)->lockForUpdate()->firstOrFail();

                if ($koleksi->status !== 'tersedia') {
                    throw new \Exception("Buku {$koleksi->judul} sedang dipinjam / tidak tersedia.");
                }

                PeminjamanDetail::create([
                    'peminjaman_id' => $peminjaman->id,
                    'koleksi_id' => $koleksi->id,

                    'kd_koleksi' => $koleksi->kd_koleksi,
                    'judul' => $koleksi->judul,

                    'jns_bhn_pustaka' => $koleksi->jns_bhn_pustaka,
                    'jns_koleksi' => $koleksi->jns_koleksi,
                    'jns_media' => $koleksi->jns_media,

                    'status_item' => 'dipinjam',
                ]);

                // update status buku
                $koleksi->update(['status' => 'dipinjam']);
            }
        });
    } catch (\Throwable $e) {
        return back()->withInput()->with('error', $e->getMessage());
    }

    return redirect()
        ->route('admin.peminjaman.index')
        ->with('success', "Peminjaman berhasil (maks $maxBuku buku).");
}


    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['anggota', 'pengguna', 'detail']);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function destroy(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {

            // kembalikan status semua koleksi yang masih dipinjam di transaksi ini
            $peminjaman->load('detail.koleksi');

            foreach ($peminjaman->detail as $d) {
                if ($d->koleksi && $d->status_item === 'dipinjam') {
                    $d->koleksi->update(['status' => 'tersedia']);
                }
            }

            $peminjaman->delete(); // detail ikut terhapus karena cascade
        });

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }
}
