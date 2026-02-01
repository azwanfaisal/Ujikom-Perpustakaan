<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kebijakan;
use Illuminate\Http\Request;

class KebijakanController extends Controller
{
    public function edit()
    {
        $kebijakan = Kebijakan::first() ?? Kebijakan::create([
            'max_wkt_pjm' => 7,
            'max_jml_koleksi' => 3,
            'denda' => 0,
        ]);

        return view('admin.kebijakan.edit', compact('kebijakan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'max_wkt_pjm' => ['required', 'integer', 'min:1', 'max:365'],
            'max_jml_koleksi' => ['required', 'integer', 'min:1', 'max:20'],
            'denda' => ['required', 'integer', 'min:0'],
        ]);

        $kebijakan = Kebijakan::first() ?? new Kebijakan();
        $kebijakan->fill($request->only('max_wkt_pjm', 'max_jml_koleksi', 'denda'));
        $kebijakan->save();

        return redirect()->route('admin.kebijakan.edit')
            ->with('success', 'Kebijakan berhasil diperbarui.');
    }
}
