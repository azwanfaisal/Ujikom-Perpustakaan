<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\User;


class ProfilController extends Controller
{
  public function edit()
{
    $anggota = Anggota::where('user_id', Auth::id())->firstOrFail();
    return view('anggota.profil.edit', compact('anggota'));
}


   public function update(Request $request)
{
    $anggota = Anggota::where('user_id', Auth::id())->firstOrFail();

    $validated = $request->validate([
        'nama' => ['required', 'string', 'max:150'],
        'jenis_kelamin' => ['required', 'in:L,P'],
        'alamat' => ['required', 'string', 'max:500'],
        'no_telepon' => ['nullable', 'string', 'max:30'],
        'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    try {
        DB::transaction(function () use ($anggota, $validated, $request) {

            $data = [
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'] ?? null,
            ];

            // Upload foto baru (jika ada)
            if ($request->hasFile('foto')) {

                // hapus foto lama kalau ada
                if ($anggota->foto) {
                    Storage::disk('public')->delete($anggota->foto);
                }

                // simpan foto baru
                $data['foto'] = $request->file('foto')->store('anggota', 'public');
            }

            // update anggota
            $anggota->update($data);

            // sinkron nama ke users
         $user = User::findOrFail(Auth::id());

if ($user->name !== $anggota->nama) {
    $user->update(['name' => $anggota->nama]);
}

        });

    } catch (\Throwable $e) {
        return back()->withInput()->with('error', $e->getMessage());
    }

    return redirect()
        ->route('anggota.profil.edit')
        ->with('success', 'Profil berhasil diperbarui.');
}

}
