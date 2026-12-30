@extends('layouts.app')

@section('title', 'Fruitify | Buah Segar Berkualitas untuk Mahasiswa')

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
                            <form action="{{ route('cart.store') }}" method="POST" data-cart-add data-product-name="{{ $featuredProduct->name }}" class="shrink-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $featuredProduct->id }}">
                                <button type="submit"
                                        data-cart-btn="icon"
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

        {{-- Right Column: Editorial Headline + Primary Actions --}}
        <div class="flex items-center px-4 sm:px-8 lg:px-14 xl:px-20 py-10 lg:py-16">
            <div class="w-full max-w-xl">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 tracking-tight leading-[1.1]">
                    Buah segar berkualitas, ramah kantong mahasiswa.
                </h1>

                <p class="mt-5 text-base text-gray-600 leading-relaxed">
                    Pilih buah segar harian dengan harga jelas, lengkap dengan panduan gizi dan cara memilih buah yang matang langsung di katalog Fruitify.
                </p>

                {{-- Primary & Secondary Actions --}}
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('fruits.index') }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-6 py-3 shadow-sm transition">
                        Belanja Buah Segar
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route('articles.index') }}"
                       class="inline-flex items-center gap-2 bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-5 py-3 transition">
                        Baca Panduan Gizi
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
{{-- 4-Column Feature Cards (Compact 2x2 on mobile) --}}
<section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 mb-10 sm:mb-14">
    <div class="bg-white border border-gray-200 rounded-2xl p-3.5 sm:p-5 shadow-sm">
        <span class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-2.5 sm:mb-3.5">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
        </span>
        <h3 class="text-sm sm:text-base font-semibold text-gray-900 leading-snug">Jaminan Segar Harian</h3>
        <p class="mt-1 text-xs sm:text-sm text-gray-600 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none">Buah dipilih langsung agar kualitas rasa dan tekstur tetap terjaga.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-3.5 sm:p-5 shadow-sm">
        <span class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-2.5 sm:mb-3.5">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
        </span>
        <h3 class="text-sm sm:text-base font-semibold text-gray-900 leading-snug">Harga Ramah Mahasiswa</h3>
        <p class="mt-1 text-xs sm:text-sm text-gray-600 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none">Daftar harga jelas dan bersahabat untuk kebutuhan harian di kampus.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-3.5 sm:p-5 shadow-sm">
        <span class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-2.5 sm:mb-3.5">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
        </span>
        <h3 class="text-sm sm:text-base font-semibold text-gray-900 leading-snug">Filter Cepat per Kategori</h3>
        <p class="mt-1 text-xs sm:text-sm text-gray-600 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none">Saring buah lokal, tropis, atau kaya vitamin C langsung di halaman Buah.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-3.5 sm:p-5 shadow-sm">
        <span class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-2.5 sm:mb-3.5">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 3v18h18"/>
                <path d="m19 9-5 5-4-4-3 3"/>
            </svg>
        </span>
        <h3 class="text-sm sm:text-base font-semibold text-gray-900 leading-snug">Info Stok Jelas</h3>
        <p class="mt-1 text-xs sm:text-sm text-gray-600 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none">Jumlah stok tersisa dan penanda stok menipis tampil di tiap produk.</p>
    </div>
</section>

{{-- Compact Catalog Preview Section --}}
<section id="katalog" class="scroll-mt-24">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight leading-tight">
                Pilihan buah segar hari ini.
            </h2>
            <p class="mt-1.5 text-sm sm:text-base text-gray-600">
                Pilih buah yang kamu butuhkan dan masukkan langsung ke keranjang.
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            @if($hasActiveFilter)
                <a href="{{ route('home') }}#katalog"
                   class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl border border-gray-200 bg-white text-xs sm:text-sm text-gray-600 hover:bg-green-50 hover:text-green-700 font-medium transition">
                    Reset Filter &times;
                </a>
            @endif
            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center gap-1.5 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-xs sm:text-sm font-semibold rounded-xl px-4 py-2 shadow-sm transition">
                    + Tambah Produk
                </a>
            @endif
            <a href="{{ route('fruits.index') }}"
               class="inline-flex items-center gap-1 text-sm font-semibold text-green-600 hover:text-green-700 transition">
                Lihat Semua &rarr;
            </a>
        </div>
    </div>

    @if($products->isNotEmpty())
        {{-- Compact Product Card Grid (2-col on mobile, 3-col on desktop) --}}
        <div id="products-grid" class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product, 'compact' => true])
            @endforeach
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
                    <a href="{{ route('home') }}#katalog"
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

{{-- Editorial Banner + Floating Card: Sorotan Modul Edukasi (DESIGN.md Section 4.6) --}}
@if(isset($featuredArticle) && $featuredArticle)
    <section class="mt-16">
        <div class="relative rounded-3xl overflow-hidden min-h-[380px] sm:min-h-[440px] flex items-center justify-center p-5 sm:p-10 border border-gray-200 shadow-sm">
            @if($featuredArticle->thumbnail)
                <img src="{{ asset('storage/' . $featuredArticle->thumbnail) }}"
                     alt="{{ $featuredArticle->title }}"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-green-950/55" aria-hidden="true"></div>
            @else
                <div class="absolute inset-0 bg-gradient-to-br from-green-950 via-green-900 to-green-800" aria-hidden="true"></div>
                <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-green-500/20 blur-3xl" aria-hidden="true"></div>
                <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-orange-500/20 blur-3xl" aria-hidden="true"></div>
            @endif

            <div class="relative z-10 bg-white rounded-2xl p-6 sm:p-8 max-w-xl w-full shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                        Edukasi · {{ $featuredArticle->topic }}
                    </span>
                    <span class="text-xs text-gray-500">{{ $featuredArticle->display_date }}</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight leading-snug">
                    {{ $featuredArticle->title }}
                </h2>

                <p class="mt-3 text-sm sm:text-base text-gray-600 leading-relaxed line-clamp-3">
                    {{ $featuredArticle->summary_excerpt }}
                </p>

                <div class="mt-5 pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="text-xs text-gray-500">
                        <span class="font-semibold text-gray-800">{{ $featuredArticle->author?->name ?? 'Tim Edukasi Fruitify' }}</span>
                        @if($featuredArticle->products->isNotEmpty())
                            <span class="mx-1.5">&middot;</span>
                            <span class="text-orange-600 font-semibold">{{ $featuredArticle->products->count() }} buah terkait</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('articles.index') }}"
                           class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2.5 transition">
                            Semua Artikel
                        </a>
                        <a href="{{ route('articles.show', $featuredArticle->slug) }}"
                           class="bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-6 py-2.5 shadow-sm transition">
                            Baca Artikel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
@endsection
