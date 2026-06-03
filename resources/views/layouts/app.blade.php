<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Inventaris TeFa</title>
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <div id="sidebar" class="fixed left-0 top-0 h-screen w-64 bg-white border-r border-gray-200 text-slate-700 shadow-sm transition-transform duration-300 z-40 md:translate-x-0 -translate-x-full flex flex-col">
        <!-- Sidebar Header -->
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center">
                <svg class="w-8 h-8 text-slate-700 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 7l4-2m0 0l4 2"></path>
                </svg>
                <div>
                    <h1 class="font-bold text-lg text-slate-900">Inventaris</h1>
                    <p class="text-xs text-slate-500">TeFa</p>
                </div>
            </div>
            <button id="closeSidebar" class="md:hidden text-slate-500 hover:text-slate-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-6 flex-1 overflow-y-auto">
            <div class="px-4 space-y-1">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-700 {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-slate-900 font-medium' : 'hover:bg-gray-50 transition' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 4l4 2m-5-6l4-2"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <!-- Data Barang -->
                <a href="{{ route('barang.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-700 {{ request()->routeIs('barang.*') ? 'bg-gray-100 text-slate-900 font-medium' : 'hover:bg-gray-50 transition' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10M8 7l4-2m0 0l4 2"></path>
                    </svg>
                    <span>Data Barang</span>
                </a>

                <!-- Peminjaman -->
                <a href="{{ route('peminjaman.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-700 {{ request()->routeIs('peminjaman.*') ? 'bg-gray-100 text-slate-900 font-medium' : 'hover:bg-gray-50 transition' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <span>Peminjaman</span>
                </a>

                <!-- Data Peminjam (Admin Only) -->
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('peminjam.index') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-700 {{ request()->routeIs('peminjam.*') ? 'bg-gray-100 text-slate-900 font-medium' : 'hover:bg-gray-50 transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Data Peminjam</span>
                    </a>
                @endif

                <!-- Notifikasi Stok -->
                <a href="{{ route('notifikasi.stok') }}" class="flex items-center px-4 py-3 rounded-lg text-slate-700 {{ request()->routeIs('notifikasi.*') ? 'bg-gray-100 text-slate-900 font-medium' : 'hover:bg-gray-50 transition' }} relative">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span>Notifikasi Stok</span>
                    @php
                        $stokMenipis = \App\Models\Barang::where('stok', '<=', 5)->count();
                    @endphp
                    @if($stokMenipis > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center">{{ $stokMenipis }}</span>
                    @endif
                </a>
            </div>
        </nav>

        <!-- Sidebar Footer - Positioned at bottom -->
        <div class="p-4 border-t border-gray-200 mt-auto">
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg transition text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Mobile Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden hidden"></div>

    <!-- Main Content -->
    <div class="md:ml-64 transition-margin duration-300">
        <!-- Top Bar -->
        <div class="bg-white shadow-md p-4 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center">
                <button id="openSidebar" class="md:hidden text-gray-600 mr-4 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- Breadcrumb -->
                <nav class="text-sm text-gray-600">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-slate-900">Dashboard</a>
                        </li>
                        @if(trim($__env->yieldContent('breadcrumb')))
                            <li class="text-gray-400">/</li>
                            <li>@yield('breadcrumb')</li>
                        @endif
                    </ol>
                </nav>
            </div>

            <!-- User Info -->
            <div class="flex items-center space-x-4">
                <!-- Role Badge -->
                <div class="flex items-center px-3 py-1 bg-gray-100 rounded-full">
                    <span class="text-xs font-medium text-slate-700 capitalize">{{ Auth::user()->role }}</span>
                </div>

                <!-- User Name & Avatar -->
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-slate-600 to-slate-800 rounded-full flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="p-6">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg flex items-start">
                    <svg class="w-5 h-5 text-green-600 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-semibold text-green-800">Sukses</p>
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg flex items-start">
                    <svg class="w-5 h-5 text-red-600 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-semibold text-red-800">Error</p>
                        <p class="text-sm text-red-700">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg flex items-start">
                    <svg class="w-5 h-5 text-yellow-600 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-semibold text-yellow-800">Perhatian</p>
                        <p class="text-sm text-yellow-700">{{ session('warning') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 p-6 mt-8">
            <div class="max-w-full mx-auto text-center text-sm text-gray-500">
                <p>&copy; 2026 Inventaris TeFa. Semua hak dilindungi.</p>
            </div>
        </footer>
    </div>

    <script>
        // Sidebar toggle
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        openBtn?.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });

        closeBtn?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    </script>
</body>
</html>
