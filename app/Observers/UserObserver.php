<?php

namespace App\Observers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserObserver
{
    public function created(User $user): void
    {
        // hanya untuk role anggota
        if ($user->role !== 'anggota') {
            return;
        }

        // cegah dobel: kalau sudah ada anggota utk user ini, stop
        if (Anggota::where('user_id', $user->id)->exists()) {
            return;
        }

        // no anggota: AGT-001, AGT-002, ...
        $noAnggota = DB::transaction(function () {
            $last = Anggota::lockForUpdate()->orderBy('id', 'desc')->first();

            $lastNumber = 0;
            if ($last && preg_match('/AGT-(\d+)/', $last->no_anggota, $m)) {
                $lastNumber = (int) $m[1];
            }

            $nextNumber = $lastNumber + 1;

            return 'AGT-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        });

        Anggota::create([
            'user_id'        => $user->id,
            'no_anggota'     => $noAnggota,
            'nama'           => $user->name,
            'jenis_kelamin'  => 'L', // default, bisa diubah di modul anggota
            'alamat'         => '-',
            'no_telepon'     => null,
            'tanggal_daftar' => now(),
            'jumlah_pinjam'  => 0,
            'status'         => 'aktif',
        ]);
    }

    public function updated(User $user): void
    {
        // Sinkronkan nama user -> anggota (opsional, tapi enak)
        if ($user->wasChanged('name') && $user->anggota) {
            $user->anggota->update(['nama' => $user->name]);
        }

        // Kalau role berubah jadi anggota, buat anggota (kalau belum ada)
        if ($user->wasChanged('role') && $user->role === 'anggota') {
            if (!Anggota::where('user_id', $user->id)->exists()) {
                // panggil ulang logika pembuatan
                $this->created($user);
            }
        }

        // Kalau role berubah dari anggota ke admin, kamu bisa pilih:
        // - biarkan data anggota tetap ada, atau
        // - hapus data anggota:
        // if ($user->wasChanged('role') && $user->role !== 'anggota' && $user->anggota) {
        //     $user->anggota->delete();
        // }
    }
}
