<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman_detail', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peminjaman_id')
                ->constrained('peminjaman')
                ->onDelete('cascade');

            // relasi ke koleksi (untuk update status koleksi)
            $table->foreignId('koleksi_id')
                ->constrained('koleksis')
                ->onDelete('cascade');

            // snapshot data koleksi (sesuai soal)
            $table->string('kd_koleksi');
            $table->string('judul');
            $table->string('jns_bhn_pustaka');
            $table->string('jns_koleksi');
            $table->string('jns_media');

            // status per item (berguna kalau pengembalian bisa sebagian)
            $table->enum('status_item', ['dipinjam', 'kembali'])->default('dipinjam');

            $table->timestamps();

            // cegah dobel buku dalam transaksi yang sama
            $table->unique(['peminjaman_id', 'koleksi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman_detail');
    }
};
