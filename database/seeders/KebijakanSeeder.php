<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kebijakan;

class KebijakanSeeder extends Seeder
{
    public function run(): void
    {
        // 1 baris saja
        Kebijakan::updateOrCreate(
            ['id' => 1],
            [
                'max_wkt_pjm' => 7,
                'max_jml_koleksi' => 3,
                'denda' => 1000, // denda per hari (contoh)
            ]
        );
    }
}
