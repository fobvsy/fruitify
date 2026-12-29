@extends('layouts.app')

@section('title', 'Daftar Buah & Kategori — Fruitify')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-3">
            Belanja Buah Segar
        </span>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">Daftar Buah &amp; Kategori</h1>
        <p class="mt-2 text-sm sm:text-base text-gray-600">
            Pilih kategori buah favoritmu dan tambahkan langsung ke keranjang belanja.
        </p>
    </div>

    <div class="flex items-center gap-2.5 shrink-0">
        @if(auth()->check() && auth()->user()->isMahasiswa())
            <a href="{{ route('cart.index') }}"
               class="inline-flex items-center gap-2 bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-semibold rounded-xl px-4 py-2.5 transition">
                Lihat Keranjang
            </a>
        @endif
        @if(auth()->check() && auth()->user()->isAdmin())
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center gap-1.5 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-5 py-2.5 shadow-sm transition">
                + Tambah Produk
            </a>
        @endif
    </div>
</div>

{{-- Inline Filter Bar --}}
<form action="{{ route('fruits.index') }}" method="GET"
      class="bg-white border border-gray-200 rounded-2xl p-3 shadow-sm mb-6 grid grid-cols-1 sm:grid-cols-12 gap-2.5">
    <input type="search" name="q" value="{{ request('q') }}"
           placeholder="Cari nama atau deskripsi buah..."
           aria-label="Cari buah"
           class="sm:col-span-4 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-500 transition">

    <select name="category" aria-label="Filter kategori"
            class="sm:col-span-3 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
        <option value="all">Semua Kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <select name="stock" aria-label="Filter stok"
            class="sm:col-span-2 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
        <option value="">Semua Stok</option>
        <option value="available" {{ request('stock') === 'available' ? 'selected' : '' }}>Tersedia</option>
        <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Menipis</option>
        <option value="empty" {{ request('stock') === 'empty' ? 'selected' : '' }}>Habis</option>
    </select>

    <select name="sort" aria-label="Urutkan produk"
            class="sm:col-span-2 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Termurah</option>
        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Termahal</option>
        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama A–Z</option>
    </select>

    <button type="submit"
            class="sm:col-span-1 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-4 py-2.5 shadow-sm transition cursor-pointer">
        Cari
    </button>
</form>

{{-- Quick Category Chips --}}
@if($categories->isNotEmpty())
    <div class="flex flex-wrap items-center gap-2 mb-6">
        <a href="{{ route('fruits.index') }}"
           class="px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-medium transition {{ ! request()->filled('category') || request('category') === 'all' ? 'bg-green-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-700 hover:bg-green-50' }}">
            Semua ({{ $stats['total'] }})
        </a>
        @foreach($categories as $category)
            <a href="{{ route('fruits.index', ['category' => $category->id]) }}"
               class="px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-medium transition {{ (string) request('category') === (string) $category->id ? 'bg-green-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-700 hover:bg-green-50' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
@endif

@if($products->isNotEmpty())
    {{-- Product Card Grid (2-col on mobile, 3-col on desktop — same card partial as Beranda) --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6">
        @foreach($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
@else
    <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Tidak ada buah yang cocok</h2>
        <p class="mt-1.5 text-sm text-gray-600">
            Coba ubah filter kategori atau kata kunci pencarian.
        </p>
        @if($hasActiveFilter)
            <div class="mt-6">
                <a href="{{ route('fruits.index') }}"
                   class="inline-flex items-center justify-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 text-sm transition">
                    Reset Filter
                </a>
            </div>
        @endif
    </div>
@endif
@endsection
