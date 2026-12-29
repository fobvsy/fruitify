<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin — Fruitify')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/fruitify-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-gray-900 antialiased">
    <div class="min-h-screen flex">

        {{-- Mobile Backdrop --}}
        <div id="sidebar-backdrop" class="hidden fixed inset-0 z-40 bg-gray-900/40 backdrop-blur-xs lg:hidden"></div>

        {{-- Fixed Sidebar (DESIGN.md Section 5.F) --}}
        <aside id="admin-sidebar"
               class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 bg-white border-r border-gray-200 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out shrink-0">
            <div class="h-16 px-5 border-b border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/fruitify-icon.png') }}"
                         alt="Logo Fruitify"
                         class="w-10 h-10 object-contain shrink-0">
                    <div>
                        <span class="font-heading text-lg font-extrabold text-gray-900 tracking-tight block leading-none">Fruitify</span>
                        <span class="text-[11px] font-medium text-orange-500">Admin Panel</span>
                    </div>
                </a>

                <button type="button" id="sidebar-close-btn"
                        class="lg:hidden p-1.5 rounded-lg text-gray-500 hover:bg-gray-100" aria-label="Tutup sidebar">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto" aria-label="Menu Admin">
                <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Ringkasan</p>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="7" height="9" x="3" y="3" rx="1"/>
                        <rect width="7" height="5" x="14" y="3" rx="1"/>
                        <rect width="7" height="9" x="14" y="12" rx="1"/>
                        <rect width="7" height="5" x="3" y="16" rx="1"/>
                    </svg>
                    Dashboard
                </a>

                <p class="px-3 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Manajemen</p>
                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('admin.orders.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                        <path d="M3 6h18"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    Manajemen Pesanan
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('admin.products.*', 'products.create', 'products.edit') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m7.5 4.27 9 5.15"/>
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                        <path d="m3.3 7 8.7 5 8.7-5"/>
                        <path d="M12 22V12"/>
                    </svg>
                    Produk Buah
                </a>

                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('categories.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/>
                        <path d="M7 7h.01"/>
                    </svg>
                    Kategori
                </a>

                <a href="{{ route('admin.articles.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 text-sm rounded-xl transition {{ request()->routeIs('admin.articles.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 font-medium hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                    </svg>
                    Artikel Edukasi
                </a>

                <div class="pt-4 mt-4 border-t border-gray-100">
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-xl transition">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                            <polyline points="15 3 21 3 21 9"/>
                            <line x1="10" x2="21" y1="14" y2="3"/>
                        </svg>
                        Lihat Katalog Publik
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-gray-100">
                <div class="flex items-center gap-3 mb-3 px-1">
                    <span class="w-9 h-9 rounded-xl bg-green-950 text-white font-heading text-xs font-bold flex items-center justify-center uppercase shrink-0">
                        {{ \Illuminate\Support\Str::substr(auth()->user()->name, 0, 2) }}
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-red-50 text-gray-700 hover:text-red-600 border border-gray-200 hover:border-red-200 text-sm font-medium rounded-xl px-4 py-2 transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area (DESIGN.md Section 5.F) --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Mobile Topbar --}}
            <header class="lg:hidden sticky top-0 z-30 h-16 bg-white/75 supports-[backdrop-filter]:bg-white/70 backdrop-blur-md backdrop-saturate-150 border-b border-gray-200/70 shadow-[0_4px_20px_rgba(17,24,39,0.04)] px-4 flex items-center justify-between">
                <button type="button" id="sidebar-open-btn"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-gray-200 text-gray-700"
                        aria-label="Buka menu sidebar">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2">
                    <img src="{{ asset('images/fruitify-icon.png') }}" alt="Logo Fruitify" class="w-8 h-8 object-contain">
                    <span class="font-heading font-bold text-gray-900">Fruitify Admin</span>
                </a>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-green-700">Katalog</a>
            </header>

            <main class="flex-1 bg-stone-50 p-5 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div data-alert class="mb-6 flex items-start justify-between gap-3 bg-green-50 border border-green-200 text-green-800 rounded-2xl px-4 py-3.5 shadow-sm">
                        <div class="flex items-center gap-2.5 text-sm font-medium">
                            <svg class="w-5 h-5 text-green-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <path d="m9 11 3 3L22 4"/>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" data-dismiss-alert class="text-green-700 hover:text-green-900 p-0.5 cursor-pointer" aria-label="Tutup">&times;</button>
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
                        <button type="button" data-dismiss-alert class="text-red-700 hover:text-red-900 p-0.5 cursor-pointer" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('sidebar-open-btn');
            const closeBtn = document.getElementById('sidebar-close-btn');

            function toggleSidebar(show) {
                sidebar.classList.toggle('-translate-x-full', !show);
                backdrop.classList.toggle('hidden', !show);
            }

            if (openBtn) openBtn.addEventListener('click', () => toggleSidebar(true));
            if (closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
            if (backdrop) backdrop.addEventListener('click', () => toggleSidebar(false));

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
