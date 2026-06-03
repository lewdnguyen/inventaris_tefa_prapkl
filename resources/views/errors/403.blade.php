<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak - Inventaris TeFa</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gradient-to-br from-red-50 to-orange-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md text-center">
        <!-- Icon -->
        <div class="bg-red-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </div>

        <!-- Content -->
        <h1 class="text-5xl font-bold text-red-600 mb-2">403</h1>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Akses Ditolak</h2>
        <p class="text-gray-600 mb-6">Anda tidak memiliki akses ke halaman ini. Silakan hubungi administrator jika Anda merasa ini adalah kesalahan.</p>

        <!-- Action Buttons -->
        <div class="space-y-3">
            <a href="{{ url('/') }}" class="block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                ← Kembali ke Dashboard
            </a>
            <a href="{{ url('/login') }}" class="block bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-3 px-6 rounded-lg transition">
                ← Kembali ke Login
            </a>
        </div>
    </div>
</body>
</html>
