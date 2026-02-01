<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            // nomor transaksi
            $table->string('no_transaksi_pinjam')->unique();

            // relasi anggota (biar aman tetap pakai FK)
            $table->foreignId('anggota_id')
                ->constrained('anggotas')
                ->onDelete('cascade');

            // snapshot data anggota (sesuai soal)
            $table->string('kd_anggota');
            $table->string('nm_anggota');

            $table->date('tg_pinjam');
            $table->date('tg_bts_kembali');

            // petugas/admin yang memproses
            $table->foreignId('id_pengguna')
                ->constrained('users')
                ->onDelete('cascade');

            $table->enum('status', ['dipinjam', 'kembali'])->default('dipinjam');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
