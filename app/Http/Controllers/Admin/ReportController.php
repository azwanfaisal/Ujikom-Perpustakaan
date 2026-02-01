<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // tab aktif: peminjaman | pengembalian
        $tab = $request->get('tab', 'peminjaman');

        // filter tanggal (optional)
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');

        // ---------- PEMINJAMAN ----------
        $peminjamanQuery = Peminjaman::with('detail')
            ->orderBy('tg_pinjam', 'desc');

        if ($dari && $sampai) {
            $peminjamanQuery->whereBetween('tg_pinjam', [$dari, $sampai]);
        }

        $peminjamans = $peminjamanQuery->get();

        // ---------- PENGEMBALIAN ----------
        $pengembalianQuery = Pengembalian::orderBy('tg_kembali', 'desc');

        if ($dari && $sampai) {
            $pengembalianQuery->whereBetween('tg_kembali', [$dari, $sampai]);
        }

        $pengembalians = $pengembalianQuery->get();

        // ringkasan
        $totalPinjam = $peminjamans->count();
        $totalBukuDipinjam = $peminjamans->sum(fn($p) => $p->detail->count());

        $totalKembaliRow = $pengembalians->count(); // karena tabel pengembalian kamu per-buku
        $totalDenda = $pengembalians->sum('denda');

        return view('admin.laporan.index', compact(
            'tab', 'dari', 'sampai',
            'peminjamans', 'pengembalians',
            'totalPinjam', 'totalBukuDipinjam',
            'totalKembaliRow', 'totalDenda'
        ));
    }
}
