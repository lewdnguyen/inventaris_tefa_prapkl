<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Barang::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kategori_barang', 'like', "%{$search}%");
        }

        // Filter by category
        if ($request->filled('kategori')) {
            $query->where('kategori_barang', $request->kategori);
        }

        $barang = $query->paginate(10);
        $kategoris = Barang::select('kategori_barang')->distinct()->pluck('kategori_barang');

        return view('barang.index', compact('barang', 'kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     * Jalankan: php artisan storage:link jika belum ada symlink
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'foto_barang' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Handle file upload
        if ($request->hasFile('foto_barang')) {
            $path = $request->file('foto_barang')->store('barang', 'public');
            $validated['foto_barang'] = $path;
        }

        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     * Jalankan: php artisan storage:link jika belum ada symlink
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'foto_barang' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Handle file upload
        if ($request->hasFile('foto_barang')) {
            // Delete old file first
            if ($barang->foto_barang) {
                Storage::disk('public')->delete($barang->foto_barang);
            }

            $path = $request->file('foto_barang')->store('barang', 'public');
            $validated['foto_barang'] = $path;
        }

        $barang->update($validated);

        return redirect()->route('barang.show', $barang)->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        // Delete file if exists
        if ($barang->foto_barang) {
            Storage::disk('public')->delete($barang->foto_barang);
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    /**
     * Show notification for low stock items.
     */
    public function notifikasiStok()
    {
        $barangMenipis = Barang::where('stok', '<=', 5)->paginate(15);

        return view('barang.notifikasi-stok', compact('barangMenipis'));
    }
}
