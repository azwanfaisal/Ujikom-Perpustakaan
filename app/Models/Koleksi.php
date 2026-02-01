<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Koleksi extends Model
{
    protected $fillable = [
        'kd_koleksi',
        'judul',
        'jns_bhn_pustaka',
        'jns_koleksi',
        'jns_media',
        'pengarang',
        'penerbit',
        'tahun',
        'cetakan',
        'edisi',
        'status',
        'cover',
    ];

    protected $casts = [
        'tahun' => 'integer',
    ];

    // (opsional) helper url cover
    public function getCoverUrlAttribute(): string
    {
        return $this->cover
            ? asset('storage/cover_koleksi/' . $this->cover)
            : asset('images/default-book.png'); // kalau tidak punya, hapus baris ini
    }
}
