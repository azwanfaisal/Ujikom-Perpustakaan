<?php

use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KebijakanController;
use App\Http\Controllers\Admin\KoleksiController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Anggota\ProfilController;
use App\Http\Controllers\Anggota\RiwayatController;
use App\Http\Controllers\Anggota\DashboardController as AnggotaDashboardController;
use App\Http\Controllers\Anggota\KoleksiController as AnggotaKoleksiController;


Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', UserController::class);

        Route::resource('anggota', AnggotaController::class)
            ->parameters([
                'anggota' => 'anggota'
            ]);
        Route::resource('koleksi', KoleksiController::class);
        Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::get('pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');
        Route::post('pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');

        // show berdasarkan no_transaksi_kembali
        Route::get('pengembalian/{no_transaksi_kembali}', [PengembalianController::class, 'show'])
            ->name('pengembalian.show');
        Route::get('kebijakan', [KebijakanController::class, 'edit'])->name('kebijakan.edit');
        Route::put('kebijakan', [KebijakanController::class, 'update'])->name('kebijakan.update');
        Route::get('laporan', [ReportController::class, 'index'])->name('laporan.index');
    });

Route::middleware(['auth', 'role:anggota'])
    ->prefix('anggota')
    ->name('anggota.')
    ->group(function () {

       Route::get('/dashboard', [AnggotaDashboardController::class, 'index'])
            ->name('dashboard');

        // Profil anggota
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

        // Riwayat peminjaman
        Route::get('/peminjaman', [RiwayatController::class, 'peminjaman'])->name('peminjaman.index');

        // Riwayat pengembalian
        Route::get('/pengembalian', [RiwayatController::class, 'pengembalian'])->name('pengembalian.index');

        // Katalog koleksi (anggota)
        Route::get('/koleksi', [AnggotaKoleksiController::class, 'index'])
        ->name('koleksi.index');

        Route::get('/koleksi/{koleksi}', [AnggotaKoleksiController::class, 'show'])
        ->name('koleksi.show');

    });


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
