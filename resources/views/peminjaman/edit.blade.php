@extends('layouts.app')

@section('title', 'Edit Peminjaman')
@section('breadcrumb', 'Edit Peminjaman')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">Edit Peminjaman</h1>
            </div>

            <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <!-- Peminjam -->
                <div class="mb-6">
                    <label for="peminjam_id" class="block text-sm font-medium text-gray-700 mb-2">Peminjam <span class="text-red-500">*</span></label>
                    <select
                        id="peminjam_id"
                        name="peminjam_id"
                        class="w-full px-4 py-2 border @error('peminjam_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="">-- Pilih Peminjam --</option>
                        @foreach($peminjams as $p)
                            <option value="{{ $p->id }}" {{ old('peminjam_id', $peminjaman->peminjam_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_peminjam }} ({{ $p->kelas }})
                            </option>
                        @endforeach
                    </select>
                    @error('peminjam_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Barang -->
                <div class="mb-6">
                    <label for="barang_id" class="block text-sm font-medium text-gray-700 mb-2">Barang <span class="text-red-500">*</span></label>
                    <select
                        id="barang_id"
                        name="barang_id"
                        class="w-full px-4 py-2 border @error('barang_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onchange="updateStok()"
                    >
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" data-stok="{{ $barang->stok }}" {{ old('barang_id', $peminjaman->barang_id) == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('barang_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-gray-600 mt-2">Stok Tersedia: <span id="stokTersedia" class="font-bold">{{ $peminjaman->barang->stok }}</span> unit</p>
                </div>

                <!-- Jumlah Pinjam -->
                <div class="mb-6">
                    <label for="jumlah_pinjam" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pinjam <span class="text-red-500">*</span></label>
                    <input
                        type="number"
                        id="jumlah_pinjam"
                        name="jumlah_pinjam"
                        value="{{ old('jumlah_pinjam', $peminjaman->jumlah_pinjam) }}"
                        min="1"
                        class="w-full px-4 py-2 border @error('jumlah_pinjam') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('jumlah_pinjam')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Pinjam -->
                <div class="mb-6">
                    <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pinjam <span class="text-red-500">*</span></label>
                    <input
                        type="date"
                        id="tanggal_pinjam"
                        name="tanggal_pinjam"
                        value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam->toDateString()) }}"
                        class="w-full px-4 py-2 border @error('tanggal_pinjam') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('tanggal_pinjam')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Kembali -->
                <div class="mb-6">
                    <label for="tanggal_kembali" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kembali <span class="text-red-500">*</span></label>
                    <input
                        type="date"
                        id="tanggal_kembali"
                        name="tanggal_kembali"
                        value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali->toDateString()) }}"
                        class="w-full px-4 py-2 border @error('tanggal_kembali') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('tanggal_kembali')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg text-center transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateStok() {
            const select = document.getElementById('barang_id');
            const option = select.options[select.selectedIndex];
            const stok = option.dataset.stok || 0;
            document.getElementById('stokTersedia').textContent = stok;
        }

        updateStok();
    </script>
@endsection
