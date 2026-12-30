<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fruitify | Buah Segar & Edukasi Mahasiswa')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/fruitify-icon.png') }}">

    {{-- Google Fonts: Plus Jakarta Sans (600, 700, 800) & Inter (400, 500, 600) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-gray-900 antialiased pb-16 md:pb-0">

    {{-- Desktop Sticky Top Navbar --}}
    @include('partials.navbar-desktop')

    {{-- Mobile Compact Top Bar + Fixed Bottom Navbar --}}
    @include('partials.navbar-mobile')

    {{-- Optional Full-Width Hero Slot --}}
    @hasSection('hero')
        @yield('hero')
    @endif

    {{-- Main Content --}}
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-10">
        @if(session('success'))
            <div data-alert class="mb-6 flex items-start justify-between gap-3 bg-green-50 border border-green-200 text-green-800 rounded-2xl px-4 py-3.5 shadow-sm">
                <div class="flex items-center gap-2.5 text-sm font-medium">
                    <svg class="w-5 h-5 text-green-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <path d="m9 11 3 3L22 4"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" data-dismiss-alert class="text-green-700 hover:text-green-900 p-0.5 rounded-lg transition cursor-pointer" aria-label="Tutup notifikasi">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div data-alert class="mb-6 flex items-start justify-between gap-3 bg-red-50 border border-red-200 text-red-800 rounded-2xl px-4 py-3.5 shadow-sm">
                <div class="flex items-center gap-2.5 text-sm font-medium">
                    <svg class="w-5 h-5 text-red-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4M12 16h.01"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" data-dismiss-alert class="text-red-700 hover:text-red-900 p-0.5 rounded-lg transition cursor-pointer" aria-label="Tutup notifikasi">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Dark Green Editorial Footer (DESIGN.md: bg-green-950) --}}
    <footer class="bg-green-950 text-white mt-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                {{-- Brand & Info --}}
                <div class="md:col-span-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/95 p-1 shadow-sm shrink-0">
                            <img src="{{ asset('images/fruitify-icon.png') }}"
                                 alt="Logo Fruitify"
                                 class="w-full h-full object-contain">
                        </span>
                        <span class="font-heading text-xl font-extrabold tracking-tight text-white">Fruitify</span>
                    </a>
                    <p class="mt-4 text-sm text-green-100/75 leading-relaxed max-w-sm">
                        Platform penjualan buah segar berkualitas dengan harga ramah kantong dan panduan gizi praktis bagi mahasiswa.
                    </p>
                </div>

                {{-- Links --}}
                <div class="md:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-8">
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-white tracking-wide uppercase mb-4">Navigasi</h3>
                        <ul class="space-y-2.5 text-sm text-green-100/75">
                            <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                            <li><a href="{{ route('fruits.index') }}" class="hover:text-white transition">Katalog Buah</a></li>
                            <li><a href="{{ route('fruits.index', ['sort' => 'price_asc']) }}" class="hover:text-white transition">Hemat Mahasiswa</a></li>
                            <li><a href="{{ route('articles.index') }}" class="hover:text-white transition">Artikel Edukasi</a></li>
                            <li><a href="{{ route('about') }}" class="hover:text-white transition">Tentang Kami</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-white tracking-wide uppercase mb-4">
                            {{ auth()->check() && auth()->user()->isAdmin() ? 'Panel Admin' : 'Akun & Pesanan' }}
                        </h3>
                        <ul class="space-y-2.5 text-sm text-green-100/75">
                            @guest
                                <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Mahasiswa</a></li>
                            @else
                                @if(auth()->user()->isAdmin())
                                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-white transition">Dashboard Admin</a></li>
                                    <li><a href="{{ route('admin.products.index') }}" class="hover:text-white transition">Produk Buah</a></li>
                                    <li><a href="{{ route('categories.index') }}" class="hover:text-white transition">Kategori</a></li>
                                    <li><a href="{{ route('admin.articles.index') }}" class="hover:text-white transition">Artikel Edukasi</a></li>
                                    <li><a href="{{ route('admin.orders.index') }}" class="hover:text-white transition">Manajemen Pesanan</a></li>
                                @else
                                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Keranjang Belanja</a></li>
                                    <li><a href="{{ route('orders.index') }}" class="hover:text-white transition">Riwayat Pesanan</a></li>
                                @endif
                            @endguest
                        </ul>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <h3 class="font-heading text-sm font-semibold text-white tracking-wide uppercase mb-4">Fruitify</h3>
                        <p class="text-sm text-green-100/75 leading-relaxed">
                            Buah pilihan segar setiap hari untuk mendukung gaya hidup sehat di lingkungan kampus.
                        </p>
                        <a href="{{ route('about') }}" class="inline-flex items-center gap-1 mt-4 text-sm font-semibold text-green-300 hover:text-white transition">
                            Tentang Fruitify
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-green-200/60">
                <p>&copy; {{ date('Y') }} Fruitify. All rights reserved.</p>
                <p>Platform Buah Segar &amp; Edukasi Gizi Mahasiswa.</p>
            </div>
        </div>
    </footer>

    {{-- Floating Bottom-Right Cart Dock --}}
    @include('partials.floating-cart')

    <script>
        (function () {
            document.querySelectorAll('[data-dismiss-alert]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const alert = button.closest('[data-alert]');
                    if (alert) alert.remove();
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
