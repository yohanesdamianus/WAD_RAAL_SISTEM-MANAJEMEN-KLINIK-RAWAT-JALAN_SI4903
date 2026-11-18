<?php

namespace App\Http\Controllers;

use App\Models\RuangPoli;
use Illuminate\Http\Request;

class RuangPoliController extends Controller
{
    
    public function index()
    {
        $ruangPoli = RuangPoli::all();

        return view('ruang.index', compact('ruangPoli'));
    }

    
    public function create()
    {
        return view('ruang.form');
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_ruang' => 'required|string|max:100',
            'jenis_poli' => 'required|string|max:50',
            'lokasi_gedung' => 'required|string|max:100',
            'inventaris_alat' => 'nullable|string',
        ]);

        RuangPoli::create($data);

        return redirect()->route('ruang.index')
            ->with('success', 'Ruang berhasil ditambahkan.');
    }

    
    public function edit(string $id)
    {
        $ruang = RuangPoli::findOrFail($id);

        return view('ruang.form', compact('ruang'));
    }

    
    public function update(Request $request, string $id)
    {
        $ruang = RuangPoli::findOrFail($id);

        $data = $request->validate([
            'nama_ruang' => 'required|string|max:100',
            'jenis_poli' => 'required|string|max:50',
            'lokasi_gedung' => 'required|string|max:100',
            'inventaris_alat' => 'nullable|string',
        ]);

        $ruang->update($data);

        return redirect()->route('ruang.index')
            ->with('success', 'Data ruang berhasil diperbarui.');
    }

   
    public function destroy(string $id)
    {
        $ruang = RuangPoli::findOrFail($id);
        $ruang->delete();

        return redirect()->route('ruang.index')
            ->with('success', 'Data ruang berhasil dihapus.');
    }
}