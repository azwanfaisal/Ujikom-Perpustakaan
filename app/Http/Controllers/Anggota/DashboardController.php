<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $anggota = Anggota::where('user_id', Auth::id())->firstOrFail();

        // jumlah buku yang masih dipinjam (per item detail)
        $dipinjamAktif = PeminjamanDetail::whereHas('peminjaman', function ($q) use ($anggota) {
                $q->where('anggota_id', $anggota->id);
            })
            ->where('status_item', 'dipinjam')
            ->count();

        // total transaksi pinjam (header)
        $totalTransaksiPinjam = Peminjaman::where('anggota_id', $anggota->id)->count();

        // total pengembalian (1 buku = 1 baris)
        $totalPengembalian = Pengembalian::where('kd_anggota', $anggota->no_anggota)->count();

        // total denda
        $totalDenda = Pengembalian::where('kd_anggota', $anggota->no_anggota)->sum('denda');

        // peminjaman aktif terbaru (hanya status dipinjam)
        $peminjamanAktifTerbaru = Peminjaman::with('detail')
            ->where('anggota_id', $anggota->id)
            ->where('status', 'dipinjam')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('anggota.dashboard', compact(
            'anggota',
            'dipinjamAktif',
            'totalTransaksiPinjam',
            'totalPengembalian',
            'totalDenda',
            'peminjamanAktifTerbaru'
        ));
    }
}
