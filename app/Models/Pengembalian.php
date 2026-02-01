<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'no_transaksi_kembali',
        'kd_anggota',
        'nm_anggota',
        'tg_pinjam',
        'tg_kembali',
        'kd_koleksi',
        'judul',
        'jns_bhn_pustaka',
        'jns_koleksi',
        'jns_media',
        'denda',
        'ket',
        'id_pengguna',
    ];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }
}
