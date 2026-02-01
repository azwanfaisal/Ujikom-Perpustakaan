<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
   public function peminjaman()
{
    $anggota = Anggota::where('user_id', Auth::id())->firstOrFail();

    $peminjamans = Peminjaman::with('detail')
        ->where('anggota_id', $anggota->id)
        ->orderBy('id','desc')
        ->paginate(10);

    return view('anggota.peminjaman.index', compact('anggota', 'peminjamans'));
}



  public function pengembalian()
{
    $anggota = Anggota::where('user_id', Auth::id())->firstOrFail();

    $pengembalians = Pengembalian::where('kd_anggota', $anggota->no_anggota)
        ->orderBy('id','desc')
        ->paginate(10);

    return view('anggota.pengembalian.index', compact('anggota','pengembalians'));
}


}
