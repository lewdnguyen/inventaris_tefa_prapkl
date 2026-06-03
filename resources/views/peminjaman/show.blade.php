@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('breadcrumb', 'Detail Peminjaman')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-900">Detail Peminjaman #{{ $peminjaman->id }}</h1>
                    @php
                        $statusColor = [
                            'Menunggu' => 'bg-yellow-100 text-yellow-800',
                            'Dipinjam' => 'bg-blue-100 text-blue-800',
                            'Dikembalikan' => 'bg-green-100 text-green-800',
                            'Terlambat' => 'bg-red-100 text-red-800',
                        ];
                    @endphp
                    <span class="px-4 py-2 rounded-full text-sm font-bold {{ $statusColor[$peminjaman->status_peminjaman] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $peminjaman->status_peminjaman }}
                    </span>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <!-- Peminjam Info -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Peminjam</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Nama Peminjam</label>
                            <p class="text-lg text-gray-900 mt-1">{{ $peminjaman->peminjam->nama_peminjam ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Kelas</label>
                            <p class="text-lg text-gray-900 mt-1">{{ $peminjaman->peminjam->kelas ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Jurusan</label>
                            <p class="text-lg text-gray-900 mt-1">{{ $peminjaman->peminjam->jurusan ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Nomor HP</label>
                            <p class="text-lg text-gray-900 mt-1">{{ $peminjaman->peminjam->no_hp ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <hr class="my-6">

                <!-- Barang Info -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Barang</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Nama Barang</label>
                            <p class="text-lg text-gray-900 mt-1">{{ $peminjaman->barang->nama_barang ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Kategori</label>
                            <p class="text-lg text-gray-900 mt-1">{{ $peminjaman->barang->kategori_barang ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Jumlah Pinjam</label>
                            <p class="text-lg font-bold text-blue-600 mt-1">{{ $peminjaman->jumlah_pinjam }} unit</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Stok Saat Ini</label>
                            <p class="text-lg text-gray-900 mt-1">{{ $peminjaman->barang->stok ?? '-' }} unit</p>
                        </div>
                    </div>
                </div>

                <hr class="my-6">

                <!-- Tanggal Info -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Tanggal</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Tanggal Pinjam</label>
                            <p class="text-lg text-gray-900 mt-1">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Tanggal Kembali</label>
                            <p class="text-lg text-gray-900 mt-1">{{ $peminjaman->tanggal_kembali?->format('d/m/Y') ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <hr class="my-6">

                <!-- Status Actions -->
                @if(Auth::user()->role === 'admin')
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Ubah Status</h3>
                        <div class="space-y-3">
                            @if($peminjaman->status_peminjaman === 'Menunggu')
                                <form action="{{ route('peminjaman.updateStatus', $peminjaman) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Dipinjam">
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition mr-2">
                                        ✓ Setujui & Pinjamkan
                                    </button>
                                </form>
                                <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus peminjaman ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                                        ✗ Tolak & Hapus
                                    </button>
                                </form>
                            @elseif($peminjaman->status_peminjaman === 'Dipinjam')
                                <form action="{{ route('peminjaman.updateStatus', $peminjaman) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Dikembalikan">
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition mr-2">
                                        ✓ Tandai Dikembalikan
                                    </button>
                                </form>
                            @elseif($peminjaman->status_peminjaman === 'Terlambat')
                                <form action="{{ route('peminjaman.updateStatus', $peminjaman) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Dikembalikan">
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition mr-2">
                                        ✓ Tandai Dikembalikan
                                    </button>
                                </form>
                            @else
                                <p class="text-gray-600">Status ini tidak memiliki aksi yang dapat dilakukan.</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex gap-2 pt-6 border-t border-gray-200">
                    <a href="{{ route('peminjaman.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-lg transition flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
