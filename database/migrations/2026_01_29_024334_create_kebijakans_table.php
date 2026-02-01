<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kebijakan', function (Blueprint $table) {
            $table->id();

            $table->integer('max_wkt_pjm')->default(7);      // hari pinjam
            $table->integer('max_jml_koleksi')->default(3);  // max buku
            $table->integer('denda')->default(0);            // denda per hari

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kebijakan');
    }
};
