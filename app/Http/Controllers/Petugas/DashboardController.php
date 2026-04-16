<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        return view('petugas.dashboard', [
            'total' => Peminjaman::count(),
            'pending' => Peminjaman::where('status', 'pending')->count(),
            'dipinjam' => Peminjaman::where('status', 'dipinjam')->count(),
            'selesai' => Peminjaman::where('status', 'dikembalikan')->count(),

            // data terbaru
            'latest' => Peminjaman::with(['user','alat'])
                        ->latest()
                        ->take(5)
                        ->get()
        ]);
    }
}
