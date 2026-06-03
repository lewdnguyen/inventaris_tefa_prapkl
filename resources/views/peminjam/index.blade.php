@extends('layouts.app')

@section('title', 'Data Peminjam')
@section('breadcrumb', 'Data Peminjam')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Data Peminjam</h1>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('peminjam.index') }}" class="flex gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peminjam..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('peminjam.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-lg transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($peminjam->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Kelas</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Jurusan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">No. HP</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($peminjam as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $item->nama_peminjam }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->kelas }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->jurusan }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->no_hp }}</td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('peminjam.show', $item) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $peminjam->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-600">Belum ada peminjam.</p>
            </div>
        @endif
    </div>
@endsection
