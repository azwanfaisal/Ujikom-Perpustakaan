<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kebijakan extends Model
{
    protected $table = 'kebijakan';

    protected $fillable = [
        'max_wkt_pjm',
        'max_jml_koleksi',
        'denda',
    ];
}
