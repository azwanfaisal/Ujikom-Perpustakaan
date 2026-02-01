<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Anggota;
use App\Models\PeminjamanDetail;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'no_transaksi_pinjam',
        'anggota_id',
        'kd_anggota',
        'nm_anggota',
        'tg_pinjam',
        'tg_bts_kembali',
        'id_pengguna',
        'status',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function detail()
    {
        return $this->hasMany(PeminjamanDetail::class, 'peminjaman_id');
    }
}
