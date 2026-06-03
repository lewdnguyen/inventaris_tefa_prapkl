@extends('layouts.app')

@section('title', 'Data Barang')
@section('breadcrumb', 'Data Barang')

@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <h1 class="text-3xl font-bold text-gray-900">Data Barang</h1>
        <a href="{{ route('barang.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Barang
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('barang.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Barang</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau kategori..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select name="kategori" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Cari
                </button>
                @if(request('search') || request('kategori'))
                    <a href="{{ route('barang.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-lg text-center transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($barang->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Foto</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Nama Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Stok</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Kondisi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($barang as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    @if($item->foto_barang)
                                        <img src="{{ Storage::url($item->foto_barang) }}" alt="{{ $item->nama_barang }}" class="w-12 h-12 rounded object-cover">
                                    @else
                                        <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 7l4-2m0 0l4 2"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">{{ $item->nama_barang }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <span class="px-3 py-1 bg-gray-100 rounded-full">{{ $item->kategori_barang }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $stokColor = $item->stok <= 3 ? 'bg-red-100 text-red-800' : ($item->stok <= 7 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800');
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $stokColor }}">
                                        {{ $item->stok }} unit
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @php
                                        $kondisiColor = [
                                            'Baik' => 'bg-green-100 text-green-800',
                                            'Rusak Ringan' => 'bg-yellow-100 text-yellow-800',
                                            'Rusak Berat' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $kondisiColor[$item->kondisi_barang] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $item->kondisi_barang }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('barang.show', $item) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                    <a href="{{ route('barang.edit', $item) }}" class="text-green-600 hover:text-green-800 font-medium">Edit</a>
                                    <form action="{{ route('barang.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $barang->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 7l4-2m0 0l4 2"></path>
                </svg>
                <p class="text-gray-600 mb-4">Belum ada barang.</p>
                <a href="{{ route('barang.create') }}" class="text-blue-600 hover:text-blue-800 font-medium">Tambah barang sekarang</a>
            </div>
        @endif
    </div>
@endsection
