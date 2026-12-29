{{-- Desktop Sticky Editorial Navbar (hidden on mobile) --}}
<header class="hidden md:block sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between h-[72px] gap-4">

            {{-- Left: Brand + Desktop Menu --}}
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

                @php
                    $isAdmin = auth()->check() && auth()->user()->isAdmin();
                    $berandaRoute = $isAdmin ? route('admin.dashboard') : route('products.index');
                    $berandaActive = $isAdmin
                        ? request()->routeIs('admin.dashboard')
                        : request()->routeIs('products.index');

                    $buahActive = request()->routeIs('fruits.*');

                    $riwayatRoute = auth()->check()
                        ? ($isAdmin ? route('admin.orders.index') : route('orders.index'))
                        : route('login');
                    $riwayatActive = $isAdmin
                        ? request()->routeIs('admin.orders.*')
                        : request()->routeIs('orders.*');
                @endphp

                <nav class="flex items-center gap-1" aria-label="Navigasi desktop">
                    <a href="{{ $berandaRoute }}"
                       class="px-3 py-2 rounded-xl text-sm whitespace-nowrap transition {{ $berandaActive ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:text-gray-900 hover:bg-gray-100' }}">
                        Beranda
                    </a>
                    <a href="{{ route('fruits.index') }}"
                       class="px-3 py-2 rounded-xl text-sm whitespace-nowrap transition {{ $buahActive ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:text-gray-900 hover:bg-gray-100' }}">
                        Buah
                    </a>
                    <a href="{{ $riwayatRoute }}"
                       class="px-3 py-2 rounded-xl text-sm whitespace-nowrap transition {{ $riwayatActive ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:text-gray-900 hover:bg-gray-100' }}">
                        Riwayat
                    </a>
                    <a href="{{ route('articles.index') }}"
                       class="px-3 py-2 rounded-xl text-sm whitespace-nowrap transition {{ request()->routeIs('articles.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:text-gray-900 hover:bg-gray-100' }}">
                        Artikel
                    </a>
                    <a href="{{ route('about') }}"
                       class="px-3 py-2 rounded-xl text-sm whitespace-nowrap transition {{ request()->routeIs('about') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:text-gray-900 hover:bg-gray-100' }}">
                        Tentang
                    </a>
                </nav>
            </div>

            {{-- Right: Search Bar + Cart Badge + Auth/Profile --}}
            <div class="flex items-center gap-3 shrink-0">
                <form action="{{ route('products.index') }}#katalog" method="GET" class="hidden lg:flex items-center relative">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="search" name="q" value="{{ request('q') }}"
                           placeholder="Cari Apel Malang, Pisang..."
                           aria-label="Cari produk buah"
                           class="w-52 xl:w-64 rounded-full bg-gray-50 border border-gray-200 pl-10 pr-4 py-2 text-sm text-gray-900 placeholder-gray-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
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
                       class="inline-flex items-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-5 py-2 shadow-sm transition">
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

                    <div class="flex items-center gap-2 pl-2 border-l border-gray-200">
                        <div class="flex items-center gap-2">
                            <span class="w-9 h-9 rounded-xl {{ $isAdmin ? 'bg-green-950 text-white' : 'bg-green-50 text-green-700' }} font-heading text-xs font-bold flex items-center justify-center uppercase shrink-0">
                                {{ \Illuminate\Support\Str::substr(auth()->user()->name, 0, 2) }}
                            </span>
                            <div class="leading-tight hidden xl:block">
                                <p class="text-sm font-semibold text-gray-900 max-w-[110px] truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] font-medium {{ $isAdmin ? 'text-orange-500' : 'text-green-600' }} capitalize">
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
            </div>
        </div>
    </div>
</header>
