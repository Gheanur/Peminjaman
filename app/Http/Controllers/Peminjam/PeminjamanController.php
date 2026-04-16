<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // tampil alat + cek yang sudah diajukan
    public function alat()
    {
        $alat = Alat::with('kategori')->get();

        $pinjam = Peminjaman::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->pluck('alat_id')
            ->toArray();

        return view('peminjam.alat', compact('alat', 'pinjam'));
    }

    // ajukan pinjam
public function store()
{
    $alat = Alat::findOrFail(request('alat_id'));

    // ❗ CEK STOK
    if ($alat->stok <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Stok habis!'
        ]);
    }

    Peminjaman::create([
        'user_id' => auth()->id(),
        'alat_id' => $alat->id,
        'tanggal_pinjam' => now(),
        'status' => 'pending'
    ]);

    return response()->json(['success' => true]);
}

    // batalin
    public function batalByAlat($alat_id)
    {
        $pinjam = Peminjaman::where('user_id', auth()->id())
            ->where('alat_id', $alat_id)
            ->where('status', 'pending')
            ->first();

        if ($pinjam) {
            $pinjam->update([
                'status' => 'dibatalkan'
            ]);
        }

        return response()->json(['success' => true]);
    }
    public function riwayat()
{
    $data = Peminjaman::with('alat')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('peminjam.riwayat', compact('data'));
}
}
