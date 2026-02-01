<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $fillable = [
        'user_id',
        'no_anggota',
        'nama',
        'jenis_kelamin',
        'alamat',
        'no_telepon',
        'tanggal_daftar',
        'foto',
        'jumlah_pinjam',
        'status',
    ];

    protected $casts = [
        'tanggal_daftar' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // helper foto
    public function getFotoUrlAttribute()
    {
        return $this->foto
            ? asset('storage/foto_anggota/' . $this->foto)
            : asset('default-user.png');
    }
}

