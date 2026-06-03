<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    /**
     * Display a listing of peminjam.
     */
    public function index(Request $request)
    {
        $query = Peminjam::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_peminjam', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
        }

        $peminjam = $query->paginate(15);

        return view('peminjam.index', compact('peminjam'));
    }

    /**
     * Display peminjam details and their loan history.
     */
    public function show(Peminjam $peminjam)
    {
        $peminjam->load('peminjaman.barang');

        return view('peminjam.show', compact('peminjam'));
    }

    // Other methods are not accessible (read-only)
    public function create() { abort(403); }
    public function store(Request $request) { abort(403); }
    public function edit(string $id) { abort(403); }
    public function update(Request $request, string $id) { abort(403); }
    public function destroy(string $id) { abort(403); }
}
