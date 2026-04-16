<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        return view('peminjam.dashboard', [
            'totalPinjam' => Peminjaman::where('user_id', $userId)->count(),
            'dipinjam' => Peminjaman::where('user_id', $userId)
                            ->where('status', 'dipinjam')->count(),
            'pending' => Peminjaman::where('user_id', $userId)
                            ->where('status', 'pending')->count(),
        ]);
    }
}
