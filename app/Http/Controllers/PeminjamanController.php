<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Peminjam;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of peminjaman.
     */
    public function index(Request $request)
    {
        // Auto-update terlambat status
        Peminjaman::where('status_peminjaman', 'Dipinjam')
            ->whereDate('tanggal_kembali', '<', now()->toDateString())
            ->update(['status_peminjaman' => 'Terlambat']);

        $query = Peminjaman::with(['peminjam', 'barang']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status_peminjaman', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('peminjam', function ($q) use ($search) {
                $q->where('nama_peminjam', 'like', "%{$search}%");
            })->orWhereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%");
            });
        }

        $peminjaman = $query->latest()->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Show form for creating new peminjaman.
     */
    public function create()
    {
        $peminjams = Peminjam::all();
        $barangs = Barang::all();

        return view('peminjaman.create', compact('peminjams', 'barangs'));
    }

    /**
     * Store peminjaman with status 'Menunggu'.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam_id' => 'required|exists:peminjam,id',
            'barang_id' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        // Validate stock
        $barang = Barang::findOrFail($validated['barang_id']);
        if ($validated['jumlah_pinjam'] > $barang->stok) {
            return back()->with('error', 'Stok barang tidak mencukupi. Sisa stok: ' . $barang->stok . ' unit.');
        }

        // Create peminjaman with status Menunggu
        $validated['status_peminjaman'] = 'Menunggu';
        Peminjaman::create($validated);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dibuat dengan status Menunggu.');
    }

    /**
     * Display peminjaman details.
     */
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['peminjam', 'barang']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Show form for editing peminjaman.
     */
    public function edit(Peminjaman $peminjaman)
    {
        // Can only edit if status is Menunggu
        if ($peminjaman->status_peminjaman !== 'Menunggu') {
            return back()->with('error', 'Hanya peminjaman dengan status Menunggu yang bisa diedit.');
        }

        $peminjams = Peminjam::all();
        $barangs = Barang::all();

        return view('peminjaman.edit', compact('peminjaman', 'peminjams', 'barangs'));
    }

    /**
     * Update peminjaman.
     */
    public function update(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status_peminjaman !== 'Menunggu') {
            return back()->with('error', 'Hanya peminjaman dengan status Menunggu yang bisa diedit.');
        }

        $validated = $request->validate([
            'peminjam_id' => 'required|exists:peminjam,id',
            'barang_id' => 'required|exists:barang,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        // Validate stock
        $barang = Barang::findOrFail($validated['barang_id']);
        if ($validated['jumlah_pinjam'] > $barang->stok) {
            return back()->with('error', 'Stok barang tidak mencukupi. Sisa stok: ' . $barang->stok . ' unit.');
        }

        $peminjaman->update($validated);

        return redirect()->route('peminjaman.show', $peminjaman)->with('success', 'Peminjaman berhasil diperbarui.');
    }

    /**
     * Delete peminjaman (only if status is Menunggu).
     */
    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status_peminjaman !== 'Menunggu') {
            return back()->with('error', 'Hanya peminjaman dengan status Menunggu yang bisa dihapus.');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

    /**
     * Update status peminjaman (admin only) with stock logic.
     */
    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Dipinjam,Dikembalikan,Terlambat',
        ]);

        $newStatus = $validated['status'];
        $currentStatus = $peminjaman->status_peminjaman;

        try {
            DB::transaction(function () use ($peminjaman, $newStatus, $currentStatus) {
                // Stock logic
                if ($currentStatus === 'Menunggu' && $newStatus === 'Dipinjam') {
                    // Approve: reduce stock
                    $barang = Barang::findOrFail($peminjaman->barang_id);
                    if ($peminjaman->jumlah_pinjam > $barang->stok) {
                        throw new \Exception('Stok barang tidak mencukupi.');
                    }
                    $barang->decrement('stok', $peminjaman->jumlah_pinjam);
                    $peminjaman->update(['status_peminjaman' => $newStatus]);

                } elseif (($currentStatus === 'Dipinjam' || $currentStatus === 'Terlambat') && $newStatus === 'Dikembalikan') {
                    // Return: increase stock
                    $barang = Barang::findOrFail($peminjaman->barang_id);
                    $barang->increment('stok', $peminjaman->jumlah_pinjam);
                    $peminjaman->update(['status_peminjaman' => $newStatus]);

                } elseif ($currentStatus === 'Dipinjam' && $newStatus === 'Terlambat') {
                    // Mark as late: stock unchanged
                    $peminjaman->update(['status_peminjaman' => $newStatus]);

                } elseif ($currentStatus === 'Menunggu' && $newStatus === 'Menunggu') {
                    // Reject/Cancel: no action needed
                    $peminjaman->update(['status_peminjaman' => $newStatus]);

                } else {
                    throw new \Exception('Transisi status tidak valid.');
                }
            });

            return redirect()->route('peminjaman.show', $peminjaman)->with('success', 'Status peminjaman berhasil diperbarui.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }
}
