<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Alat; // 🔥 WAJIB ADA

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with(['user','alat'])
            ->whereIn('status', ['pending', 'dipinjam'])
            ->latest()
            ->get();

        return view('petugas.peminjaman', compact('data'));
    }

    public function riwayat()
    {
        $data = Peminjaman::with(['user','alat'])
            ->whereIn('status', ['dikembalikan', 'dibatalkan'])
            ->latest()
            ->get();

        return view('petugas.riwayat', compact('data'));
    }


    public function tolak($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        $pinjam->update([
            'status' => 'dibatalkan'
        ]);

        return back()->with('success', 'Peminjaman ditolak');
    }


    public function approve(Request $request, $id)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date'
        ]);

        $pinjam = Peminjaman::findOrFail($id);
        $alat = Alat::find($pinjam->alat_id);


        if ($alat->stok <= 0) {
            return back()->with('error', 'Stok alat habis!');
        }


        $alat->decrement('stok');

        $pinjam->update([
            'status' => 'dipinjam',
            'tanggal_kembali' => $request->tanggal_kembali
        ]);

        return back()->with('success', 'Peminjaman disetujui');
    }


    public function kembalikan($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $alat = Alat::find($pinjam->alat_id);

        $alat->increment('stok');

        $pinjam->update([
            'status' => 'dikembalikan'
        ]);

        return back()->with('success', 'Barang sudah dikembalikan');
    }
}
