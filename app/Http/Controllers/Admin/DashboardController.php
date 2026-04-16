<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;

class DashboardController extends Controller
{
    public function index()
    {
        // ambil data kategori + jumlah alat
        $data = Kategori::withCount('alat')->get();

        // untuk chart
        $labels = $data->pluck('nama_kategori');
        $values = $data->pluck('alat_count');

        // ambil max & min
        $maxKategori = $data->sortByDesc('alat_count')->first();
        $minKategori = $data->sortBy('alat_count')->first();

        return view('admin.dashboard', [
            'totalUser' => User::count(),
            'totalKategori' => Kategori::count(),
            'totalAlat' => Alat::count(),

            'labels' => $labels,
            'values' => $values,

            'maxKategori' => $maxKategori,
            'minKategori' => $minKategori,
        ]);
    }
}
