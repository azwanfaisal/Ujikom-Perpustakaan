<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Koleksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KoleksiController extends Controller
{
    public function index()
    {
        $koleksis = Koleksi::orderBy('kd_koleksi', 'asc')->get();
        return view('admin.koleksi.index', compact('koleksis'));
    }

    public function create()
    {
        return view('admin.koleksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required','string','max:255'],
            'jns_bhn_pustaka' => ['required','string','max:100'],
            'jns_koleksi' => ['required','string','max:100'],
            'jns_media' => ['required','string','max:100'],
            'pengarang' => ['nullable','string','max:255'],
            'penerbit' => ['nullable','string','max:255'],
            'tahun' => ['nullable','digits:4'],
            'cetakan' => ['nullable','string','max:50'],
            'edisi' => ['nullable','string','max:50'],
            'status' => ['required', Rule::in(['tersedia','dipinjam'])],
            'cover' => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
        ]);

        // Upload cover
        $coverName = null;
        if ($request->hasFile('cover')) {
            $coverName = time() . '_' . Str::random(6) . '.' . $request->cover->extension();
            $request->cover->storeAs('cover_koleksi', $coverName, 'public');
        }

        // Generate kd_koleksi: KL-001, KL-002, ...
        $kdKoleksi = DB::transaction(function () {
            $last = Koleksi::lockForUpdate()->orderBy('id', 'desc')->first();
            $lastNumber = 0;

            if ($last && preg_match('/KL-(\d+)/', $last->kd_koleksi, $m)) {
                $lastNumber = (int) $m[1];
            }

            $nextNumber = $lastNumber + 1;
            return 'KL-' . str_pad((string)$nextNumber, 3, '0', STR_PAD_LEFT);
        });

        Koleksi::create([
            'kd_koleksi' => $kdKoleksi,
            'judul' => $request->judul,
            'jns_bhn_pustaka' => $request->jns_bhn_pustaka,
            'jns_koleksi' => $request->jns_koleksi,
            'jns_media' => $request->jns_media,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun' => $request->tahun,
            'cetakan' => $request->cetakan,
            'edisi' => $request->edisi,
            'status' => $request->status, // tersedia/dipinjam
            'cover' => $coverName,
        ]);

        return redirect()
            ->route('admin.koleksi.index')
            ->with('success', 'Koleksi berhasil ditambahkan');
    }

    public function show(Koleksi $koleksi)
    {
        return view('admin.koleksi.show', compact('koleksi'));
    }

    public function edit(Koleksi $koleksi)
    {
        return view('admin.koleksi.edit', compact('koleksi'));
    }

    public function update(Request $request, Koleksi $koleksi)
    {
        $request->validate([
            'judul' => ['required','string','max:255'],
            'jns_bhn_pustaka' => ['required','string','max:100'],
            'jns_koleksi' => ['required','string','max:100'],
            'jns_media' => ['required','string','max:100'],
            'pengarang' => ['nullable','string','max:255'],
            'penerbit' => ['nullable','string','max:255'],
            'tahun' => ['nullable','digits:4'],
            'cetakan' => ['nullable','string','max:50'],
            'edisi' => ['nullable','string','max:50'],
            'status' => ['required', Rule::in(['tersedia','dipinjam'])],
            'cover' => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
        ]);

        $coverName = $koleksi->cover;

        if ($request->hasFile('cover')) {
            // hapus cover lama
            if ($koleksi->cover && Storage::disk('public')->exists('cover_koleksi/' . $koleksi->cover)) {
                Storage::disk('public')->delete('cover_koleksi/' . $koleksi->cover);
            }

            $coverName = time() . '_' . Str::random(6) . '.' . $request->cover->extension();
            $request->cover->storeAs('cover_koleksi', $coverName, 'public');
        }

        $koleksi->update([
            'judul' => $request->judul,
            'jns_bhn_pustaka' => $request->jns_bhn_pustaka,
            'jns_koleksi' => $request->jns_koleksi,
            'jns_media' => $request->jns_media,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun' => $request->tahun,
            'cetakan' => $request->cetakan,
            'edisi' => $request->edisi,
            'status' => $request->status,
            'cover' => $coverName,
        ]);

        return redirect()
            ->route('admin.koleksi.index')
            ->with('success', 'Koleksi berhasil diperbarui');
    }

    public function destroy(Koleksi $koleksi)
    {
        if ($koleksi->cover && Storage::disk('public')->exists('cover_koleksi/' . $koleksi->cover)) {
            Storage::disk('public')->delete('cover_koleksi/' . $koleksi->cover);
        }

        $koleksi->delete();

        return redirect()
            ->route('admin.koleksi.index')
            ->with('success', 'Koleksi berhasil dihapus');
    }
}
