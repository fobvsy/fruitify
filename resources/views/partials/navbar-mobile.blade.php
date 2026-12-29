{{-- Mobile Navigation: Compact Top Utility Bar + Fixed Bottom Navbar --}}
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

{{-- Compact Mobile Top Header (Brand + Cart + Account) --}}
<header class="md:hidden sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-gray-100">
    <div class="px-4 h-14 flex items-center justify-between gap-3">
        <a href="{{ route('products.index') }}" class="flex items-center gap-2 shrink-0">
            <span class="flex items-center justify-center w-8 h-8 rounded-xl bg-gradient-to-b from-green-600 to-green-700 text-white shadow-sm">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
            </span>
            <span class="font-heading text-lg font-extrabold text-gray-900 tracking-tight">Fruitify</span>
        </a>

        <div class="flex items-center gap-2 shrink-0">
            @guest
                <a href="{{ route('login') }}"
                   aria-label="Masuk untuk membuka keranjang"
                   class="relative inline-flex items-center justify-center w-9 h-9 rounded-xl border border-gray-200 bg-white text-gray-700">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="8" cy="21" r="1"/>
                        <circle cx="19" cy="21" r="1"/>
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                    </svg>
                </a>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center bg-gradient-to-b from-green-600 to-green-700 text-white text-xs font-semibold rounded-xl px-3.5 py-2 shadow-sm">
                    Masuk
                </a>
            @else
                @if(auth()->user()->isMahasiswa())
                    <a href="{{ route('cart.index') }}"
                       aria-label="Keranjang Belanja ({{ $cartCount ?? 0 }} item)"
                       class="relative inline-flex items-center justify-center w-9 h-9 rounded-xl border border-gray-200 bg-white text-gray-700">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="8" cy="21" r="1"/>
                            <circle cx="19" cy="21" r="1"/>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                        </svg>
                        @if(($cartCount ?? 0) > 0)
                            <span class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-orange-500 text-white text-[10px] font-bold flex items-center justify-center shadow-sm">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                            </span>
                        @endif
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center h-9 px-3 rounded-xl border border-gray-200 bg-white text-xs font-medium text-gray-700 hover:text-red-600 transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            @endguest
        </div>
    </div>
</header>

{{-- Fixed Bottom Mobile Navbar (5 Items: Beranda, Buah, Riwayat, Artikel, Tentang) --}}
<nav aria-label="Navigasi mobile"
     class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur border-t border-gray-200 shadow-[0_-4px_20px_rgba(0,0,0,0.06)] pb-[env(safe-area-inset-bottom)]">
    <div class="grid grid-cols-5 h-16 px-0.5">

        {{-- 1. Beranda --}}
        <a href="{{ $berandaRoute }}"
           class="flex flex-col items-center justify-center gap-0.5 transition {{ $berandaActive ? 'text-green-600' : 'text-gray-500 hover:text-gray-900' }}">
            <span class="flex items-center justify-center w-9 h-7 rounded-full transition {{ $berandaActive ? 'bg-green-50' : '' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                    <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                </svg>
            </span>
            <span class="text-[10px] leading-tight {{ $berandaActive ? 'font-semibold' : 'font-medium' }}">Beranda</span>
        </a>

        {{-- 2. Buah --}}
        <a href="{{ route('fruits.index') }}"
           class="flex flex-col items-center justify-center gap-0.5 transition {{ $buahActive ? 'text-green-600' : 'text-gray-500 hover:text-gray-900' }}">
            <span class="flex items-center justify-center w-9 h-7 rounded-full transition {{ $buahActive ? 'bg-green-50' : '' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
            </span>
            <span class="text-[10px] leading-tight {{ $buahActive ? 'font-semibold' : 'font-medium' }}">Buah</span>
        </a>

        {{-- 3. Riwayat --}}
        <a href="{{ $riwayatRoute }}"
           class="flex flex-col items-center justify-center gap-0.5 transition {{ $riwayatActive ? 'text-green-600' : 'text-gray-500 hover:text-gray-900' }}">
            <span class="flex items-center justify-center w-9 h-7 rounded-full transition {{ $riwayatActive ? 'bg-green-50' : '' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </span>
            <span class="text-[10px] leading-tight {{ $riwayatActive ? 'font-semibold' : 'font-medium' }}">Riwayat</span>
        </a>

        {{-- 4. Artikel --}}
        <a href="{{ route('articles.index') }}"
           class="flex flex-col items-center justify-center gap-0.5 transition {{ request()->routeIs('articles.*') ? 'text-green-600' : 'text-gray-500 hover:text-gray-900' }}">
            <span class="flex items-center justify-center w-9 h-7 rounded-full transition {{ request()->routeIs('articles.*') ? 'bg-green-50' : '' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                </svg>
            </span>
            <span class="text-[10px] leading-tight {{ request()->routeIs('articles.*') ? 'font-semibold' : 'font-medium' }}">Artikel</span>
        </a>

        {{-- 5. Tentang --}}
        <a href="{{ route('about') }}"
           class="flex flex-col items-center justify-center gap-0.5 transition {{ request()->routeIs('about') ? 'text-green-600' : 'text-gray-500 hover:text-gray-900' }}">
            <span class="flex items-center justify-center w-9 h-7 rounded-full transition {{ request()->routeIs('about') ? 'bg-green-50' : '' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 16v-4"/>
                    <path d="M12 8h.01"/>
                </svg>
            </span>
            <span class="text-[10px] leading-tight {{ request()->routeIs('about') ? 'font-semibold' : 'font-medium' }}">Tentang</span>
        </a>
    </div>
</nav>
