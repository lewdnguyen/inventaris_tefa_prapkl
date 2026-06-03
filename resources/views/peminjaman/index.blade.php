@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('breadcrumb', 'Data Peminjaman')

@section('content')
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <h1 class="text-3xl font-bold text-gray-900">Data Peminjaman</h1>
        <a href="{{ route('peminjaman.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Buat Peminjaman
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('peminjaman.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama peminjam atau barang..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" {{ request('status') === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Dipinjam" {{ request('status') === 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ request('status') === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="Terlambat" {{ request('status') === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                    Filter
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('peminjaman.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-lg text-center transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($peminjaman->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Peminjam</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Tgl Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Tgl Kembali</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($peminjaman as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $item->peminjam->nama_peminjam ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->barang->nama_barang ?? '-' }}</td>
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
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('peminjaman.show', $item) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $peminjaman->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <p class="text-gray-600 mb-4">Belum ada peminjaman.</p>
                <a href="{{ route('peminjaman.create') }}" class="text-blue-600 hover:text-blue-800 font-medium">Buat peminjaman sekarang</a>
            </div>
        @endif
    </div>
@endsection
