<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Koleksi;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
   public function index()
{
    $totalKoleksi = Koleksi::count();
    $koleksiTersedia = Koleksi::where('status','tersedia')->count();
    $koleksiDipinjam = Koleksi::where('status','dipinjam')->count();

    $pinjamAktif = Peminjaman::where('status','dipinjam')->count();

    $pinjamHariIni = Peminjaman::whereDate('tg_pinjam', now()->toDateString())->count();

    // pengembalian kamu per-buku, jadi count = jumlah row hari ini
    $kembaliHariIni = Pengembalian::whereDate('tg_kembali', now()->toDateString())->count();
    $totalDendaHariIni = Pengembalian::whereDate('tg_kembali', now()->toDateString())->sum('denda');

    $peminjamanTerbaru = Peminjaman::with('detail')
        ->orderBy('id','desc')->limit(5)->get();

    $pengembalianTerbaru = Pengembalian::orderBy('id','desc')->limit(5)->get();

    return view('admin.dashboard', compact(
        'totalKoleksi','koleksiTersedia','koleksiDipinjam',
        'pinjamAktif','pinjamHariIni',
        'kembaliHariIni','totalDendaHariIni',
        'peminjamanTerbaru','pengembalianTerbaru'
    ));
}
}