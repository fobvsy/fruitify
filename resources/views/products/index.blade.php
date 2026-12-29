@extends('layouts.app')

@section('title', 'Fruitify — Buah Segar Berkualitas untuk Mahasiswa')

@section('hero')
{{-- Split-Screen 50/50 Editorial Hero --}}
<section class="bg-white border-b border-gray-200">
    <div class="max-w-[1600px] mx-auto grid grid-cols-1 lg:grid-cols-2 lg:min-h-[540px]">

        {{-- Left Column: Full-bleed Visual + Pill Badge + Floating Product Card --}}
        <div class="relative bg-gray-100 min-h-[340px] sm:min-h-[420px] lg:min-h-[540px] overflow-hidden flex items-end p-5 sm:p-8">
            @if($featuredProduct && $featuredProduct->image)
                <img src="{{ asset('storage/' . $featuredProduct->image) }}"
                     alt="{{ $featuredProduct->name }}"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-green-950/60 via-green-950/15 to-transparent" aria-hidden="true"></div>
            @else
                {{-- Editorial Orchard Fallback Canvas (active until a product photo is uploaded) --}}
                <div class="absolute inset-0 bg-gradient-to-br from-green-50 via-stone-100 to-orange-50" aria-hidden="true"></div>
                <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-green-200/40 blur-3xl" aria-hidden="true"></div>
                <div class="absolute bottom-10 -left-16 w-64 h-64 rounded-full bg-orange-200/40 blur-3xl" aria-hidden="true"></div>
                <div class="absolute inset-0 flex items-center justify-center pb-16 pointer-events-none" aria-hidden="true">
                    <div class="relative flex items-center justify-center">
                        <div class="w-48 h-48 sm:w-60 sm:h-60 rounded-full bg-white/75 border border-white shadow-sm flex items-center justify-center">
                            <svg class="w-24 h-24 sm:w-28 sm:h-28 text-green-600/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                            </svg>
                        </div>
                        <span class="absolute -top-2 -right-3 w-12 h-12 rounded-2xl bg-orange-500 text-white shadow-md flex items-center justify-center rotate-12">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2a4 4 0 0 0-4 4v1H6a2 2 0 0 0-2 2v3a8 8 0 0 0 16 0V9a2 2 0 0 0-2-2h-2V6a4 4 0 0 0-4-4Z"/>
                            </svg>
                        </span>
                    </div>
                </div>
            @endif

            {{-- Floating Top-Left Pill Badge --}}
            <span class="absolute top-5 left-5 sm:top-7 sm:left-7 inline-flex items-center gap-1.5 bg-white/95 backdrop-blur px-3.5 py-1.5 rounded-full text-xs font-semibold text-green-700 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-green-600" aria-hidden="true"></span>
                Buah Pilihan Hari Ini
            </span>

            {{-- Floating Product Card --}}
            @if($featuredProduct)
                <div class="relative z-10 w-full max-w-sm bg-white rounded-2xl p-3.5 shadow-xl border border-gray-100 flex items-center gap-3.5">
                    <div class="w-16 h-16 rounded-xl bg-gray-100 overflow-hidden shrink-0">
                        @if($featuredProduct->image)
                            <img src="{{ asset('storage/' . $featuredProduct->image) }}"
                                 alt="{{ $featuredProduct->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-green-600/60">
                                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-semibold text-orange-500 uppercase tracking-wide truncate">
                            {{ $featuredProduct->category->name }}
                        </p>
                        <p class="font-heading text-sm font-bold text-gray-900 truncate">
                            {{ $featuredProduct->name }}
                        </p>
                        <p class="text-sm font-bold text-gray-900 mt-0.5">
                            Rp {{ number_format($featuredProduct->price, 0, ',', '.') }}
                            <span class="text-xs font-normal text-gray-500">· Stok {{ $featuredProduct->stock }}</span>
                        </p>
                    </div>
                    @if(auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('products.edit', $featuredProduct->id) }}"
                           title="Edit {{ $featuredProduct->name }}"
                           aria-label="Edit {{ $featuredProduct->name }}"
                           class="w-10 h-10 rounded-xl bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white flex items-center justify-center shadow-sm transition shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                <path d="m15 5 4 4"/>
                            </svg>
                        </a>
                    @elseif($featuredProduct->stock > 0)
                        @auth
                            <form action="{{ route('cart.store') }}" method="POST" class="shrink-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $featuredProduct->id }}">
                                <button type="submit"
                                        title="Tambah {{ $featuredProduct->name }} ke keranjang"
                                        aria-label="Tambah {{ $featuredProduct->name }} ke keranjang"
                                        class="w-10 h-10 rounded-xl bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white flex items-center justify-center shadow-sm transition cursor-pointer">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="8" cy="21" r="1"/>
                                        <circle cx="19" cy="21" r="1"/>
                                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                                    </svg>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                               title="Masuk untuk membeli {{ $featuredProduct->name }}"
                               aria-label="Masuk untuk membeli {{ $featuredProduct->name }}"
                               class="w-10 h-10 rounded-xl bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white flex items-center justify-center shadow-sm transition shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="8" cy="21" r="1"/>
                                    <circle cx="19" cy="21" r="1"/>
                                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                                </svg>
                            </a>
                        @endauth
                    @endif
                </div>
            @else
                <div class="relative z-10 w-full max-w-sm bg-white rounded-2xl p-4 shadow-xl border border-gray-100 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-semibold text-orange-500 uppercase tracking-wide">Hemat Mahasiswa</p>
                        <p class="font-heading text-sm font-bold text-gray-900 mt-0.5">Katalog buah segar segera hadir</p>
                        <p class="text-xs text-gray-500 mt-0.5">Segar setiap hari untuk lingkungan kampus.</p>
                    </div>
                    @if(auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ $categories->isEmpty() ? route('categories.create') : route('products.create') }}"
                           aria-label="Tambah data pertama"
                           class="w-10 h-10 rounded-xl bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white flex items-center justify-center shadow-sm transition shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>
                        </a>
                    @endif
                </div>
            @endif
        </div>

        {{-- Right Column: Editorial Headline + Inline Filter Bar --}}
        <div class="flex items-center px-4 sm:px-8 lg:px-14 xl:px-20 py-10 lg:py-16">
            <div class="w-full max-w-xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 text-orange-600 text-xs font-semibold mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500" aria-hidden="true"></span>
                    Fresh Orchard · Ramah Mahasiswa
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 tracking-tight leading-[1.1]">
                    Buah segar berkualitas, ramah kantong mahasiswa.
                </h1>

                <p class="mt-5 text-base text-gray-600 leading-relaxed">
                    Kelola dan jelajahi koleksi buah segar pilihan harian lengkap dengan harga transparan, kategori rapi, dan informasi stok yang selalu diperbarui.
                </p>

                {{-- Inline Filter Bar --}}
                <form action="{{ route('products.index') }}#katalog" method="GET"
                      class="mt-8 bg-stone-50 border border-gray-200 rounded-2xl p-2 grid grid-cols-1 sm:grid-cols-12 gap-2">
                    @if(request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif

                    <select name="category" aria-label="Filter kategori"
                            class="sm:col-span-4 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="stock" aria-label="Filter status stok"
                            class="sm:col-span-3 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                        <option value="">Semua Stok</option>
                        <option value="available" {{ request('stock') === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Menipis</option>
                        <option value="empty" {{ request('stock') === 'empty' ? 'selected' : '' }}>Habis</option>
                    </select>

                    <select name="sort" aria-label="Urutkan produk"
                            class="sm:col-span-3 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Termurah</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Termahal</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama A–Z</option>
                    </select>

                    <button type="submit"
                            class="sm:col-span-2 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-4 py-2.5 shadow-sm transition cursor-pointer">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
{{-- 4-Column Feature Cards --}}
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-14">
    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <span class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-3.5">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
        </span>
        <h3 class="text-base font-semibold text-gray-900">Jaminan Segar Harian</h3>
        <p class="mt-1 text-sm text-gray-600 leading-relaxed">Buah dipilih langsung agar kualitas rasa dan tekstur tetap terjaga.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <span class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-3.5">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
        </span>
        <h3 class="text-base font-semibold text-gray-900">Harga Ramah Mahasiswa</h3>
        <p class="mt-1 text-sm text-gray-600 leading-relaxed">Daftar harga jelas dan bersahabat untuk kebutuhan harian di kampus.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <span class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-3.5">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
        </span>
        <h3 class="text-base font-semibold text-gray-900">Kategori Terorganisir</h3>
        <p class="mt-1 text-sm text-gray-600 leading-relaxed">Filter buah tropis, lokal, atau pilihan favorit hanya dalam satu klik.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <span class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-3.5">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 3v18h18"/>
                <path d="m19 9-5 5-4-4-3 3"/>
            </svg>
        </span>
        <h3 class="text-base font-semibold text-gray-900">Stok Selalu Terpantau</h3>
        <p class="mt-1 text-sm text-gray-600 leading-relaxed">Indikator otomatis untuk stok tersedia, menipis, maupun habis.</p>
    </div>
</section>

{{-- Catalog Section --}}
<section id="katalog" class="scroll-mt-24">
    <div class="text-center max-w-2xl mx-auto mb-8">
        <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">
            Eksplorasi buah sesuai kebutuhanmu.
        </h2>
        <p class="mt-3 text-base text-gray-600 leading-relaxed">
            Pantau stok, ubah harga, dan kelola foto buah segar dalam tampilan kartu editorial maupun tabel ringkas.
        </p>
    </div>

    {{-- Stats & Controls Row --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2 sm:gap-2.5 text-xs sm:text-sm">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-50 text-green-700 font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-green-600" aria-hidden="true"></span>
                {{ $stats['total'] }} Produk
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-100 text-gray-700 font-medium">
                {{ $stats['categories'] }} Kategori
            </span>
            @if($stats['low_stock'] > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-orange-50 text-orange-600 font-semibold">
                    {{ $stats['low_stock'] }} Menipis
                </span>
            @endif
            @if($stats['out_of_stock'] > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-50 text-red-600 font-semibold">
                    {{ $stats['out_of_stock'] }} Habis
                </span>
            @endif
            @if($hasActiveFilter)
                <a href="{{ route('products.index') }}#katalog"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full border border-gray-200 text-gray-600 hover:bg-green-50 hover:text-green-700 font-medium transition">
                    Reset Filter &times;
                </a>
            @endif
        </div>

        <div class="flex flex-wrap items-center justify-between lg:justify-end gap-3">
            <span class="text-xs sm:text-sm text-gray-500">
                Menampilkan <strong class="text-gray-900">{{ $products->count() }}</strong> produk
            </span>

            <div class="inline-flex items-center p-1 bg-gray-100 rounded-xl border border-gray-200" role="group" aria-label="Pilih tampilan katalog">
                <button type="button" data-view-toggle="grid"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition bg-white text-green-700 shadow-sm cursor-pointer">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect width="7" height="7" x="3" y="3" rx="1"/>
                        <rect width="7" height="7" x="14" y="3" rx="1"/>
                        <rect width="7" height="7" x="14" y="14" rx="1"/>
                        <rect width="7" height="7" x="3" y="14" rx="1"/>
                    </svg>
                    Kartu
                </button>
                <button type="button" data-view-toggle="table"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition text-gray-600 hover:text-gray-900 cursor-pointer">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                    Tabel
                </button>
            </div>

            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center gap-1.5 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-4 py-2 shadow-sm transition">
                    + Tambah
                </a>
            @endif
        </div>
    </div>

    @if($products->isNotEmpty())
        {{-- 3-Column Nested Product Card Grid (DESIGN.md Section 4.5 & 5.C) --}}
        <div id="products-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <article class="bg-white border border-gray-200 rounded-2xl p-3.5 shadow-sm hover:shadow-md transition flex flex-col">

                    {{-- Nested Image Frame --}}
                    <div class="relative bg-gray-100 rounded-xl overflow-hidden aspect-[4/3] mb-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-green-600/45 gap-1.5">
                                <svg class="w-11 h-11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                </svg>
                                <span class="text-xs font-medium text-gray-500">Belum ada foto</span>
                            </div>
                        @endif

                        {{-- Floating Pill Badge (Top-Left) --}}
                        <span class="absolute top-3 left-3 bg-white/95 backdrop-blur px-3 py-1 rounded-full text-xs font-semibold text-green-700 shadow-sm">
                            {{ $product->category->name }}
                        </span>

                        {{-- Alert Stock Badge (Top-Right when low or out) --}}
                        @if($product->stock === 0)
                            <span class="absolute top-3 right-3 bg-red-600 text-white px-2.5 py-1 rounded-full text-xs font-semibold shadow-sm">
                                Habis
                            </span>
                        @elseif($product->stock <= 10)
                            <span class="absolute top-3 right-3 bg-orange-500 text-white px-2.5 py-1 rounded-full text-xs font-semibold shadow-sm">
                                Sisa {{ $product->stock }}
                            </span>
                        @endif
                    </div>

                    {{-- Info & Quick-Action Row --}}
                    <div class="px-1 flex items-end justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="text-lg font-semibold text-gray-900 leading-snug truncate">
                                {{ $product->name }}
                            </h3>
                            <p class="mt-0.5 text-lg font-bold text-gray-900">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                            <p class="mt-0.5 text-xs text-gray-500">
                                @if($product->stock === 0)
                                    Stok habis
                                @elseif($product->stock <= 10)
                                    Stok menipis · {{ $product->stock }} tersisa
                                @else
                                    Stok tersedia · {{ $product->stock }} unit
                                @endif
                            </p>
                        </div>

                        @if(auth()->check() && auth()->user()->isAdmin())
                            <a href="{{ route('products.edit', $product->id) }}"
                               title="Edit {{ $product->name }}"
                               aria-label="Edit {{ $product->name }}"
                               class="w-10 h-10 rounded-xl bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white flex items-center justify-center shadow-sm transition shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                    <path d="m15 5 4 4"/>
                                </svg>
                            </a>
                        @elseif($product->stock === 0)
                            <button type="button" disabled
                                    title="Stok habis"
                                    aria-label="Stok {{ $product->name }} habis"
                                    class="w-10 h-10 rounded-xl bg-gray-200 text-gray-400 flex items-center justify-center shrink-0 cursor-not-allowed">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="8" cy="21" r="1"/>
                                    <circle cx="19" cy="21" r="1"/>
                                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                                </svg>
                            </button>
                        @else
                            <form action="{{ route('cart.store') }}" method="POST" class="shrink-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit"
                                        title="Quick-Add {{ $product->name }} ke keranjang"
                                        aria-label="Tambah {{ $product->name }} ke keranjang"
                                        class="w-10 h-10 rounded-xl bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white flex items-center justify-center shadow-sm transition cursor-pointer">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="8" cy="21" r="1"/>
                                        <circle cx="19" cy="21" r="1"/>
                                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                                    </svg>
                                </button>
                            </form>
                        @endif
                    </div>

                    @if($product->description)
                        <p class="px-1 mt-2.5 text-sm text-gray-600 leading-relaxed line-clamp-2">
                            {{ $product->description }}
                        </p>
                    @endif

                    {{-- Role-aware Actions Footer --}}
                    <div class="mt-auto pt-4">
                        <div class="pt-3 border-t border-gray-100 px-1 flex items-center gap-2">
                            @if(auth()->check() && auth()->user()->isAdmin())
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="flex-1 text-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2 transition">
                                    Edit
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')"
                                            class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl px-4 py-2 transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @elseif($product->stock > 0)
                                <form action="{{ route('cart.store') }}" method="POST" class="w-full">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center gap-2 bg-green-50 hover:bg-green-600 text-green-700 hover:text-white border border-green-200 hover:border-green-600 text-sm font-semibold rounded-xl px-4 py-2 transition cursor-pointer">
                                        + Tambah ke Keranjang
                                    </button>
                                </form>
                            @else
                                <span class="w-full text-center bg-gray-100 text-gray-400 text-sm font-medium rounded-xl px-4 py-2">
                                    Stok Habis
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Table View --}}
        <div id="products-table-wrap" class="hidden bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-green-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-green-800">
                            <th class="px-5 py-3.5 w-14">No</th>
                            <th class="px-5 py-3.5">Produk</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Harga</th>
                            <th class="px-5 py-3.5">Stok</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($products as $product)
                            <tr class="hover:bg-green-50/40 transition">
                                <td class="px-5 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-16 h-12 rounded-xl overflow-hidden bg-gray-100 shrink-0">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                     alt="{{ $product->name }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-green-600/50">
                                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-gray-900">{{ $product->name }}</p>
                                            @if($product->description)
                                                <p class="text-xs text-gray-500 truncate max-w-xs">{{ $product->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-sm font-bold text-gray-900 whitespace-nowrap">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if($product->stock === 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Habis
                                        </span>
                                    @elseif($product->stock <= 10)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            Sisa {{ $product->stock }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                            Stok {{ $product->stock }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if(auth()->check() && auth()->user()->isAdmin())
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('products.edit', $product->id) }}"
                                               class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2 transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')"
                                                        class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl px-4 py-2 transition cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @elseif($product->stock > 0)
                                        <form action="{{ route('cart.store') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <button type="submit"
                                                    class="bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-4 py-2 shadow-sm transition cursor-pointer">
                                                + Keranjang
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-medium text-gray-400">Habis</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Empty State --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
            <span class="mx-auto flex items-center justify-center w-14 h-14 rounded-2xl bg-green-50 text-green-600 mb-4">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
            </span>

            @if($hasActiveFilter)
                <h3 class="text-lg font-semibold text-gray-900">Tidak ada produk yang cocok</h3>
                <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
                    Coba ubah kata kunci pencarian, kategori, atau filter stok yang sedang aktif.
                </p>
                <div class="mt-6">
                    <a href="{{ route('products.index') }}#katalog"
                       class="inline-flex items-center justify-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 text-sm transition">
                        Reset Filter
                    </a>
                </div>
            @elseif(auth()->check() && auth()->user()->isAdmin() && $categories->isEmpty())
                <h3 class="text-lg font-semibold text-gray-900">Belum ada produk buah</h3>
                <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
                    Buat kategori buah terlebih dahulu, lalu tambahkan produk buah segar ke katalog Fruitify.
                </p>
                <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('categories.create') }}"
                       class="w-full sm:w-auto bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 text-sm shadow-sm transition">
                        + Tambah Kategori Dulu
                    </a>
                    <a href="{{ route('products.create') }}"
                       class="w-full sm:w-auto bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 text-sm transition">
                        Tambah Produk
                    </a>
                </div>
            @elseif(auth()->check() && auth()->user()->isAdmin())
                <h3 class="text-lg font-semibold text-gray-900">Belum ada produk buah</h3>
                <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
                    Tambahkan produk buah segar pertamamu lengkap dengan harga, stok, dan foto berkualitas.
                </p>
                <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('products.create') }}"
                       class="w-full sm:w-auto bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 text-sm shadow-sm transition">
                        + Tambah Produk Pertama
                    </a>
                    <a href="{{ route('categories.index') }}"
                       class="w-full sm:w-auto bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 text-sm transition">
                        Kelola Kategori
                    </a>
                </div>
            @else
                <h3 class="text-lg font-semibold text-gray-900">Belum ada produk buah</h3>
                <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
                    Katalog buah segar sedang disiapkan. Silakan kembali lagi sebentar lagi!
                </p>
            @endif
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const viewBtns = document.querySelectorAll('[data-view-toggle]');
        const gridEl = document.getElementById('products-grid');
        const tableWrapEl = document.getElementById('products-table-wrap');

        if (!gridEl || !tableWrapEl) return;

        viewBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const view = btn.dataset.viewToggle;
                viewBtns.forEach(function (b) {
                    const isActive = b === btn;
                    b.classList.toggle('bg-white', isActive);
                    b.classList.toggle('text-green-700', isActive);
                    b.classList.toggle('shadow-sm', isActive);
                    b.classList.toggle('text-gray-600', !isActive);
                    b.classList.toggle('hover:text-gray-900', !isActive);
                });
                gridEl.classList.toggle('hidden', view !== 'grid');
                tableWrapEl.classList.toggle('hidden', view !== 'table');
            });
        });
    })();
</script>
@endpush
