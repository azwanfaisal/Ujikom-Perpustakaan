<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();

            // no_transaksi_kembali*
            $table->string('no_transaksi_kembali'); // tidak unique, karena 1 transaksi bisa banyak buku
            $table->index('no_transaksi_kembali');

            // kd_anggota* / nm_anggota
            $table->string('kd_anggota');
            $table->string('nm_anggota');

            // tg_pinjam / tg_kembali
            $table->date('tg_pinjam');
            $table->date('tg_kembali');

            // kd_koleksi** + snapshot koleksi
            $table->string('kd_koleksi');
            $table->string('judul');
            $table->string('jns_bhn_pustaka');
            $table->string('jns_koleksi');
            $table->string('jns_media');

            // denda / ket
            $table->integer('denda')->default(0);
            $table->string('ket')->nullable();

            // id_pengguna**
            $table->foreignId('id_pengguna')
                ->constrained('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
