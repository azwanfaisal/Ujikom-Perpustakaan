<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::with('user')->oldest()->get();
        return view('admin.anggota.index', compact('anggotas'));
    }

    // public function create()
    // {
    //     return view('admin.anggota.create');
    // }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email|unique:users,email',
    //         'nama' => 'required|string|max:255',
    //         'jenis_kelamin' => 'required|in:L,P',
    //         'alamat' => 'required',
    //         'no_telepon' => 'nullable|string|max:20',
    //         'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    //     ]);

    //     $defaultPassword = 'password123';

    //     $user = User::create([
    //         'name' => $request->nama,
    //         'email' => $request->email,
    //         'password' => Hash::make($defaultPassword),
    //         'role' => 'anggota',
    //     ]);

    //     $namaFoto = null;
    //     if ($request->hasFile('foto')) {
    //         $namaFoto = time() . '_' . Str::random(8) . '.' . $request->foto->extension();
    //         $request->foto->storeAs('foto_anggota', $namaFoto, 'public');
    //     }

    //     do {
    //         $noAnggota = 'AGT-' . date('d') . '-' . rand(1000, 9999);
    //     } while (Anggota::where('no_anggota', $noAnggota)->exists());

    //     Anggota::create([
    //         'user_id' => $user->id,
    //         'no_anggota' => $noAnggota,
    //         'nama' => $request->nama,
    //         'jenis_kelamin' => $request->jenis_kelamin,
    //         'alamat' => $request->alamat,
    //         'no_telepon' => $request->no_telepon,
    //         'tanggal_daftar' => now(),
    //         'foto' => $namaFoto,
    //         'jumlah_pinjam' => 0,
    //         'status' => 'aktif',
    //     ]);

    //     return redirect()
    //         ->route('admin.anggota.index')
    //         ->with('success', "Anggota berhasil ditambahkan. Password login: {$defaultPassword}");
    // }


    public function show(Anggota $anggota)
    {
        $anggota->load('user');
        return view('admin.anggota.show', compact('anggota'));
    }

    public function edit(Anggota $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
            'no_telepon' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif,diblokir',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaFoto = $anggota->foto;

        if ($request->hasFile('foto')) {
            // hapus foto lama
            if ($anggota->foto && Storage::disk('public')->exists('foto_anggota/' . $anggota->foto)) {
                Storage::disk('public')->delete('foto_anggota/' . $anggota->foto);
            }

            $namaFoto = time() . '_' . Str::random(8) . '.' . $request->foto->extension();
            $request->foto->storeAs('foto_anggota', $namaFoto, 'public');
        }

        $anggota->update([
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'status' => $request->status,
            'foto' => $namaFoto,
        ]);

        if ($anggota->user) {
            $anggota->user->update([
                'name' => $request->nama,
            ]);
        }

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui');
    }


    public function destroy(Anggota $anggota)
    {
        if ($anggota->foto && Storage::disk('public')->exists('foto_anggota/' . $anggota->foto)) {
            Storage::disk('public')->delete('foto_anggota/' . $anggota->foto);
        }
        if ($anggota->user) {
            $anggota->user->delete();
        } else {
            $anggota->delete();
        }

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil dihapus');
    }
}
