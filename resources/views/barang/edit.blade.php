@extends('layouts.app')

@section('title', 'Edit Barang')
@section('breadcrumb', 'Edit Barang')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">Edit Barang</h1>
            </div>

            <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <!-- Nama Barang -->
                <div class="mb-6">
                    <label for="nama_barang" class="block text-sm font-medium text-gray-700 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                    <input
                        type="text"
                        id="nama_barang"
                        name="nama_barang"
                        value="{{ old('nama_barang', $barang->nama_barang) }}"
                        class="w-full px-4 py-2 border @error('nama_barang') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('nama_barang')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori Barang -->
                <div class="mb-6">
                    <label for="kategori_barang" class="block text-sm font-medium text-gray-700 mb-2">Kategori Barang <span class="text-red-500">*</span></label>
                    <input
                        type="text"
                        id="kategori_barang"
                        name="kategori_barang"
                        value="{{ old('kategori_barang', $barang->kategori_barang) }}"
                        class="w-full px-4 py-2 border @error('kategori_barang') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('kategori_barang')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stok -->
                <div class="mb-6">
                    <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">Stok <span class="text-red-500">*</span></label>
                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="{{ old('stok', $barang->stok) }}"
                        min="0"
                        class="w-full px-4 py-2 border @error('stok') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    @error('stok')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kondisi Barang -->
                <div class="mb-6">
                    <label for="kondisi_barang" class="block text-sm font-medium text-gray-700 mb-2">Kondisi Barang <span class="text-red-500">*</span></label>
                    <select
                        id="kondisi_barang"
                        name="kondisi_barang"
                        class="w-full px-4 py-2 border @error('kondisi_barang') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="Baik" {{ old('kondisi_barang', $barang->kondisi_barang) === 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak Ringan" {{ old('kondisi_barang', $barang->kondisi_barang) === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat" {{ old('kondisi_barang', $barang->kondisi_barang) === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                    @error('kondisi_barang')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Foto Barang -->
                <div class="mb-6">
                    <label for="foto_barang" class="block text-sm font-medium text-gray-700 mb-2">Foto Barang</label>

                    @if($barang->foto_barang)
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Foto Saat Ini:</p>
                            <img src="{{ Storage::url($barang->foto_barang) }}" alt="{{ $barang->nama_barang }}" class="max-w-xs h-auto rounded-lg">
                        </div>
                    @endif

                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 transition" id="dropZone">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-600 mb-1">Drag & drop foto baru di sini atau klik untuk memilih</p>
                        <p class="text-xs text-gray-500">JPG, PNG, WebP - Max 2MB</p>
                        <input
                            type="file"
                            id="foto_barang"
                            name="foto_barang"
                            accept="image/jpeg,image/png,image/webp"
                            class="hidden"
                        >
                    </div>
                    <div id="previewContainer" class="mt-4 hidden">
                        <img id="preview" src="" alt="Preview" class="max-w-xs h-auto rounded-lg">
                    </div>
                    @error('foto_barang')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('barang.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg text-center transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('foto_barang');
        const preview = document.getElementById('preview');
        const previewContainer = document.getElementById('previewContainer');

        dropZone.addEventListener('click', () => fileInput.click());

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-blue-500');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('border-blue-500');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-blue-500');
            fileInput.files = e.dataTransfer.files;
            handleFileSelect();
        });

        fileInput.addEventListener('change', handleFileSelect);

        function handleFileSelect() {
            if (fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(fileInput.files[0]);
            }
        }
    </script>
@endsection
