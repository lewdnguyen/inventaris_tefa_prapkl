@extends('layouts.app')

@section('title', $barang->nama_barang)
@section('breadcrumb', 'Detail Barang')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Image -->
            <div class="bg-white rounded-lg shadow p-6">
                @if($barang->foto_barang)
                    <img src="{{ Storage::url($barang->foto_barang) }}" alt="{{ $barang->nama_barang }}" class="w-full h-auto rounded-lg">
                @else
                    <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                        <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 7l4-2m0 0l4 2"></path>
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Details -->
            <div class="bg-white rounded-lg shadow p-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $barang->nama_barang }}</h1>

                <div class="space-y-4 mb-6">
                    <!-- Kategori -->
                    <div>
                        <label class="text-sm font-medium text-gray-600">Kategori</label>
                        <p class="text-lg text-gray-900 mt-1">
                            <span class="px-3 py-1 bg-gray-100 rounded-full">{{ $barang->kategori_barang }}</span>
                        </p>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="text-sm font-medium text-gray-600">Stok</label>
                        @php
                            $stokColor = $barang->stok <= 3 ? 'bg-red-100 text-red-800' : ($barang->stok <= 7 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800');
                        @endphp
                        <p class="text-lg mt-1">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $stokColor }}">{{ $barang->stok }} unit</span>
                        </p>
                    </div>

                    <!-- Kondisi -->
                    <div>
                        <label class="text-sm font-medium text-gray-600">Kondisi</label>
                        @php
                            $kondisiColor = [
                                'Baik' => 'bg-green-100 text-green-800',
                                'Rusak Ringan' => 'bg-yellow-100 text-yellow-800',
                                'Rusak Berat' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <p class="text-lg mt-1">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $kondisiColor[$barang->kondisi_barang] ?? 'bg-gray-100 text-gray-800' }}">{{ $barang->kondisi_barang }}</span>
                        </p>
                    </div>

                    <!-- Created At -->
                    <div>
                        <label class="text-sm font-medium text-gray-600">Ditambahkan</label>
                        <p class="text-gray-900 mt-1">{{ $barang->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <!-- Updated At -->
                    <div>
                        <label class="text-sm font-medium text-gray-600">Terakhir Diperbarui</label>
                        <p class="text-gray-900 mt-1">{{ $barang->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2 pt-6 border-t border-gray-200">
                    <a href="{{ route('barang.edit', $barang) }}" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </a>
                    <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Hapus
                        </button>
                    </form>
                    <a href="{{ route('barang.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-lg transition flex items-center justify-center">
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
