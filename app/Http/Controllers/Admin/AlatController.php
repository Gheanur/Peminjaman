<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Kategori;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::with('kategori')->latest()->get();
        $kategoris = Kategori::all();

        return view('admin.alat.index', compact('alats', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|integer'
        ]);

        Alat::create($request->all());

        return back()->with('success', 'Alat berhasil ditambahkan');
    }

    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|integer'
        ]);

        $alat->update($request->all());

        return back()->with('success', 'Alat berhasil diupdate');
    }

    public function destroy(Alat $alat)
    {
        $alat->delete();

        return back()->with('success', 'Alat berhasil dihapus');
    }
}
