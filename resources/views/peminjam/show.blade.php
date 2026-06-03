@extends('layouts.app')

@section('title', 'Detail Peminjam')
@section('breadcrumb', 'Detail Peminjam')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Peminjam Info -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Card Peminjam -->
            <div class="md:col-span-2 bg-white rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ $peminjam->nama_peminjam }}</h2>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Kelas</label>
                            <p class="text-lg text-gray-900">{{ $peminjam->kelas }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Jurusan</label>
                            <p class="text-lg text-gray-900">{{ $peminjam->jurusan }}</p>
                        </div>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600">Nomor HP</label>
                        <p class="text-lg text-gray-900">{{ $peminjam->no_hp }}</p>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="space-y-4">
                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-blue-600">
                    <p class="text-sm text-gray-600">Total Peminjaman</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $peminjam->peminjaman->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-600">
                    <p class="text-sm text-gray-600">Dikembalikan</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $peminjam->peminjaman->where('status_peminjaman', 'Dikembalikan')->count() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-red-600">
                    <p class="text-sm text-gray-600">Terlambat</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $peminjam->peminjaman->where('status_peminjaman', 'Terlambat')->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Riwayat Peminjaman -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">Riwayat Peminjaman</h2>
            </div>

            @if($peminjam->peminjaman->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Tgl Pinjam</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Tgl Kembali</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($peminjam->peminjaman as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $item->barang->nama_barang }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->jumlah_pinjam }} unit</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tanggal_pinjam->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusColor = [
                                                'Menunggu' => 'bg-yellow-100 text-yellow-800',
                                                'Dipinjam' => 'bg-blue-100 text-blue-800',
                                                'Dikembalikan' => 'bg-green-100 text-green-800',
                                                'Terlambat' => 'bg-red-100 text-red-800',
                                            ];
                                        @endphp
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColor[$item->status_peminjaman] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $item->status_peminjaman }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="{{ route('peminjaman.show', $item) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-gray-600">Belum ada riwayat peminjaman.</p>
                </div>
            @endif
        </div>

        <!-- Back Button -->
        <div class="mt-6">
            <a href="{{ route('peminjam.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-lg transition">
                ← Kembali ke Daftar Peminjam
            </a>
        </div>
    </div>
@endsection
