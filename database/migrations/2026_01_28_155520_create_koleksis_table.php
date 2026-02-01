<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('koleksis', function (Blueprint $table) {
    $table->id();

    $table->string('kd_koleksi')->unique(); // dari soal
    $table->string('judul');

    $table->string('jns_bhn_pustaka');
    $table->string('jns_koleksi');
    $table->string('jns_media');

    $table->string('pengarang')->nullable();
    $table->string('penerbit')->nullable();

    $table->year('tahun')->nullable();
    $table->string('cetakan')->nullable();
    $table->string('edisi')->nullable();

    $table->string('cover')->nullable(); // ✅ tambahan foto/cover

    $table->string('status')->default('tersedia');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('koleksis');
    }
};
