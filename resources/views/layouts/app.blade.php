<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Fruitify — Platform Buah Segar & Edukasi')</title>

    {{-- Google Fonts: Plus Jakarta Sans (600, 700, 800) & Inter (400, 500, 600) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-gray-900 antialiased">

    {{-- Sticky Editorial Navbar --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-[72px] gap-4">

                {{-- Left: Brand + Nav --}}
                <div class="flex items-center gap-6 lg:gap-8 min-w-0">
                    <a href="{{ route('products.index') }}" class="flex items-center gap-2.5 group shrink-0">
                        <span class="flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-b from-green-600 to-green-700 text-white shadow-sm group-hover:from-green-700 group-hover:to-green-800 transition">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                            </svg>
                        </span>
                        <span class="font-heading text-xl font-extrabold text-gray-900 tracking-tight">Fruitify</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi utama">
                        <a href="{{ route('products.index') }}"
                           class="px-3.5 py-2 rounded-xl text-sm transition {{ request()->routeIs('products.index') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:text-gray-900 hover:bg-gray-100' }}">
                            Katalog Buah
                        </a>

                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="px-3.5 py-2 rounded-xl text-sm transition {{ request()->routeIs('admin.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:text-gray-900 hover:bg-gray-100' }}">
                                    Dashboard Admin
                                </a>
                                <a href="{{ route('categories.index') }}"
                                   class="px-3.5 py-2 rounded-xl text-sm transition {{ request()->routeIs('categories.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:text-gray-900 hover:bg-gray-100' }}">
                                    Kategori
                                </a>
                            @else
                                <a href="{{ route('orders.index') }}"
                                   class="px-3.5 py-2 rounded-xl text-sm transition {{ request()->routeIs('orders.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:text-gray-900 hover:bg-gray-100' }}">
                                    Pesanan Saya
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>

                {{-- Right: Rounded Search Bar + Cart Badge + Auth/Profile + Mobile Toggle --}}
                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <form action="{{ route('products.index') }}#katalog" method="GET" class="hidden lg:flex items-center relative">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="search" name="q" value="{{ request('q') }}"
                               placeholder="Cari Apel Malang, Pisang..."
                               aria-label="Cari produk buah"
                               class="w-60 xl:w-72 rounded-full bg-gray-50 border border-gray-200 pl-10 pr-4 py-2 text-sm text-gray-900 placeholder-gray-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                    </form>

                    @guest
                        <a href="{{ route('login') }}"
                           title="Keranjang Belanja"
                           aria-label="Masuk untuk membuka keranjang"
                           class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border border-gray-200 bg-white text-gray-700 hover:bg-green-50 hover:text-green-700 transition">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="8" cy="21" r="1"/>
                                <circle cx="19" cy="21" r="1"/>
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                            </svg>
                        </a>

                        <a href="{{ route('login') }}"
                           class="hidden sm:inline-flex items-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="hidden sm:inline-flex items-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-5 py-2 shadow-sm transition">
                            Daftar
                        </a>
                    @else
                        @if(auth()->user()->isMahasiswa())
                            <a href="{{ route('cart.index') }}"
                               title="Keranjang Belanja"
                               aria-label="Keranjang Belanja ({{ $cartCount ?? 0 }} item)"
                               class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border border-gray-200 bg-white text-gray-700 hover:bg-green-50 hover:text-green-700 transition">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="8" cy="21" r="1"/>
                                    <circle cx="19" cy="21" r="1"/>
                                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                                </svg>
                                @if(($cartCount ?? 0) > 0)
                                    <span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1.5 rounded-full bg-orange-500 text-white text-[11px] font-bold flex items-center justify-center shadow-sm">
                                        {{ $cartCount > 99 ? '99+' : $cartCount }}
                                    </span>
                                @endif
                            </a>
                        @endif

                        {{-- Desktop User Chip + Logout --}}
                        <div class="hidden md:flex items-center gap-2 pl-2 border-l border-gray-200">
                            <div class="flex items-center gap-2">
                                <span class="w-9 h-9 rounded-xl {{ auth()->user()->isAdmin() ? 'bg-green-950 text-white' : 'bg-green-50 text-green-700' }} font-heading text-xs font-bold flex items-center justify-center uppercase shrink-0">
                                    {{ \Illuminate\Support\Str::substr(auth()->user()->name, 0, 2) }}
                                </span>
                                <div class="leading-tight hidden xl:block">
                                    <p class="text-sm font-semibold text-gray-900 max-w-[120px] truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] font-medium {{ auth()->user()->isAdmin() ? 'text-orange-500' : 'text-green-600' }} capitalize">
                                        {{ auth()->user()->role }}
                                    </p>
                                </div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                        title="Keluar"
                                        aria-label="Keluar dari akun"
                                        class="inline-flex items-center justify-center h-9 px-3 rounded-xl border border-gray-200 bg-white text-xs font-medium text-gray-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition cursor-pointer">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @endguest

                    <button type="button" id="mobile-menu-btn"
                            class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-gray-200 bg-white text-gray-700 hover:bg-green-50 hover:text-green-700 transition"
                            aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu">
                        <svg id="mobile-menu-icon-open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg id="mobile-menu-icon-close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Dropdown Menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-4 space-y-3">
                <form action="{{ route('products.index') }}#katalog" method="GET" class="relative">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="search" name="q" value="{{ request('q') }}"
                           placeholder="Cari Apel Malang, Pisang..."
                           aria-label="Cari produk buah"
                           class="w-full rounded-full bg-gray-50 border border-gray-200 pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                </form>

                <div class="space-y-1">
                    <a href="{{ route('products.index') }}"
                       class="block px-4 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('products.index') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-700 font-medium hover:bg-gray-100' }}">
                        Katalog Buah
                    </a>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="block px-4 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-700 font-medium hover:bg-gray-100' }}">
                                Dashboard Admin
                            </a>
                            <a href="{{ route('admin.orders.index') }}"
                               class="block px-4 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.orders.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-700 font-medium hover:bg-gray-100' }}">
                                Manajemen Pesanan
                            </a>
                            <a href="{{ route('categories.index') }}"
                               class="block px-4 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('categories.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-700 font-medium hover:bg-gray-100' }}">
                                Kategori
                            </a>
                        @else
                            <a href="{{ route('cart.index') }}"
                               class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('cart.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-700 font-medium hover:bg-gray-100' }}">
                                <span>Keranjang</span>
                                @if(($cartCount ?? 0) > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-orange-500 text-white text-xs font-bold">{{ $cartCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('orders.index') }}"
                               class="block px-4 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('orders.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-700 font-medium hover:bg-gray-100' }}">
                                Pesanan Saya
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="pt-3 border-t border-gray-100">
                    @guest
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('login') }}"
                               class="text-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2.5 transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}"
                               class="text-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-4 py-2.5 shadow-sm transition">
                                Daftar
                            </a>
                        </div>
                    @else
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }} · <span class="capitalize font-medium text-green-700">{{ auth()->user()->role }}</span></p>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl px-3.5 py-2 transition cursor-pointer">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    {{-- Optional Full-Width Hero Slot --}}
    @hasSection('hero')
        @yield('hero')
    @endif

    {{-- Main Content --}}
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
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
    <footer class="bg-green-950 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                {{-- Brand & Info --}}
                <div class="md:col-span-5">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2.5">
                        <span class="flex items-center justify-center w-9 h-9 rounded-xl bg-green-600 text-white">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                            </svg>
                        </span>
                        <span class="font-heading text-xl font-extrabold tracking-tight text-white">Fruitify</span>
                    </a>
                    <p class="mt-4 text-sm text-green-100/75 leading-relaxed max-w-sm">
                        Platform penjualan buah segar berkualitas dengan harga ramah kantong dan panduan gizi praktis bagi mahasiswa.
                    </p>
                    <p class="mt-5 text-xs text-green-200/60">
                        Fresh Orchard — Editorial Edition
                    </p>
                </div>

                {{-- Links --}}
                <div class="md:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-8">
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-white tracking-wide uppercase mb-4">Katalog</h3>
                        <ul class="space-y-2.5 text-sm text-green-100/75">
                            <li><a href="{{ route('products.index') }}" class="hover:text-white transition">Semua Produk</a></li>
                            <li><a href="{{ route('products.index', ['stock' => 'available']) }}#katalog" class="hover:text-white transition">Stok Tersedia</a></li>
                            <li><a href="{{ route('products.index', ['sort' => 'price_asc']) }}#katalog" class="hover:text-white transition">Hemat Mahasiswa</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-white tracking-wide uppercase mb-4">Akun & Pesanan</h3>
                        <ul class="space-y-2.5 text-sm text-green-100/75">
                            @guest
                                <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Mahasiswa</a></li>
                            @else
                                @if(auth()->user()->isAdmin())
                                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-white transition">Dashboard Admin</a></li>
                                    <li><a href="{{ route('admin.orders.index') }}" class="hover:text-white transition">Manajemen Pesanan</a></li>
                                    <li><a href="{{ route('categories.index') }}" class="hover:text-white transition">Kategori</a></li>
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
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-green-200/60">
                <p>&copy; {{ date('Y') }} Fruitify. All rights reserved.</p>
                <p>Dibuat dengan standar Fresh Orchard Editorial Design System.</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const openIcon = document.getElementById('mobile-menu-icon-open');
            const closeIcon = document.getElementById('mobile-menu-icon-close');

            if (btn && menu) {
                btn.addEventListener('click', function () {
                    const isHidden = menu.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', String(!isHidden));
                    openIcon.classList.toggle('hidden', !isHidden);
                    closeIcon.classList.toggle('hidden', isHidden);
                });
            }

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
