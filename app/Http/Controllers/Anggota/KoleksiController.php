<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Koleksi;
use Illuminate\Http\Request;

class KoleksiController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;
        $status = $request->status;

        $koleksis = Koleksi::query()
            ->when($q, function ($qr) use ($q) {
                $qr->where('judul', 'like', "%$q%")
                   ->orWhere('kd_koleksi', 'like', "%$q%")
                   ->orWhere('pengarang', 'like', "%$q%");
            })
            ->when($status, fn($qr) => $qr->where('status', $status))
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('anggota.koleksi.index', compact('koleksis', 'q', 'status'));
    }

    public function show(Koleksi $koleksi)
    {
        return view('anggota.koleksi.show', compact('koleksi'));
    }
}
