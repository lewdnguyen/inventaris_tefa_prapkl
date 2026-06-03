<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display dashboard with statistics.
     */
    public function index()
    {
        $totalBarang = Barang::count();
        $totalPeminjam = Peminjam::count();
        $peminjamanAktif = Peminjaman::where('status_peminjaman', 'Dipinjam')->count();
        $peminjamanMenunggu = Peminjaman::where('status_peminjaman', 'Menunggu')->count();
        $peminjamanTerlambat = Peminjaman::where('status_peminjaman', 'Terlambat')->count();
        $barangMenipis = Barang::where('stok', '<=', 5)->count();

        $peminjamanTerbaru = Peminjaman::with(['peminjam', 'barang'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalBarang',
            'totalPeminjam',
            'peminjamanAktif',
            'peminjamanMenunggu',
            'peminjamanTerlambat',
            'barangMenipis',
            'peminjamanTerbaru'
        ));
    }
}
