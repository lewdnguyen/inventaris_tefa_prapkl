@extends('layouts.app')

@section('title', 'Notifikasi Stok Menipis')
@section('breadcrumb', 'Notifikasi Stok Menipis')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Notifikasi Stok Menipis</h1>
        <p class="text-gray-600 mt-2">Barang dengan stok kurang dari atau sama dengan 5 unit</p>
    </div>

    <div class="bg-white rounded-lg shadow">
        @if($barangMenipis->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-red-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-red-700">Nama Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-red-700">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-red-700">Stok Saat Ini</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-red-700">Kondisi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-red-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($barangMenipis as $item)
                            <tr class="hover:bg-red-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $item->nama_barang }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <span class="px-3 py-1 bg-gray-100 rounded-full">{{ $item->kategori_barang }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-4 py-2 bg-red-100 text-red-800 rounded-full font-bold">{{ $item->stok }} unit</span>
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
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $barangMenipis->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
                <p class="text-gray-600 mb-4">Semua stok barang sudah mencukupi!</p>
                <a href="{{ route('barang.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">Lihat semua barang</a>
            </div>
        @endif
    </div>
@endsection
