@extends('layouts.admin')

@section('title', 'Produk Buah — Admin Fruitify')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-2">
            Manajemen Katalog
        </span>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Produk Buah</h1>
        <p class="mt-1 text-sm text-gray-600">
            Kelola seluruh daftar buah yang dijual, atur harga, pantau stok, dan perbarui foto produk.
        </p>
    </div>
    <div class="flex items-center gap-2.5 shrink-0">
        <a href="{{ route('fruits.index') }}" target="_blank"
           class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2.5 transition">
            Lihat Katalog Publik
        </a>
        <a href="{{ route('products.create') }}"
           class="inline-flex items-center gap-1.5 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-5 py-2.5 shadow-sm transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Produk
        </a>
    </div>
</div>

{{-- 4-Column Summary --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Produk</p>
        <p class="mt-1.5 font-heading text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Kategori</p>
        <p class="mt-1.5 font-heading text-2xl font-bold text-green-700">{{ $stats['categories'] }}</p>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Stok Menipis</p>
        <p class="mt-1.5 font-heading text-2xl font-bold text-amber-600">{{ $stats['low_stock'] }}</p>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Stok Habis</p>
        <p class="mt-1.5 font-heading text-2xl font-bold text-red-600">{{ $stats['out_of_stock'] }}</p>
    </div>
</div>

{{-- Filter Bar --}}
<form action="{{ route('admin.products.index') }}" method="GET"
      class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm mb-6 grid grid-cols-1 sm:grid-cols-12 gap-3">
    <div class="sm:col-span-4 relative">
        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="8"/>
            <path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="search" name="q" value="{{ request('q') }}"
               placeholder="Cari nama atau deskripsi buah..."
               class="w-full bg-stone-50 border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500 transition">
    </div>

    <select name="category" aria-label="Filter kategori"
            class="sm:col-span-3 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
        <option value="all">Semua Kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <select name="stock" aria-label="Filter status stok"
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

    <div class="sm:col-span-1 flex items-center gap-1.5">
        <button type="submit"
                class="w-full bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-3 py-2.5 shadow-sm transition cursor-pointer">
            Filter
        </button>
    </div>

    @if($hasActiveFilter)
        <div class="sm:col-span-12 flex items-center justify-between pt-1 text-xs text-gray-500">
            <span>Menampilkan <strong class="text-gray-900">{{ $products->count() }}</strong> dari {{ $stats['total'] }} produk buah</span>
            <a href="{{ route('admin.products.index') }}" class="font-semibold text-green-600 hover:text-green-700">
                Reset Filter &times;
            </a>
        </div>
    @endif
</form>

@if($products->isNotEmpty())
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
            <span class="font-heading text-base font-semibold text-gray-900">Daftar Buah Dijual</span>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                {{ $products->count() }} produk
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-green-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-green-800">
                        <th class="px-5 py-3.5 w-14">No</th>
                        <th class="px-5 py-3.5">Produk Buah</th>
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
                                <div class="flex items-center gap-3.5 min-w-[220px]">
                                    <div class="w-16 h-12 rounded-xl overflow-hidden bg-gray-100 border border-gray-200/70 shrink-0">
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
                                            <p class="text-xs text-gray-500 line-clamp-1 max-w-xs mt-0.5">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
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
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                        {{ $product->stock }} unit
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-xs font-medium rounded-xl px-3.5 py-2 transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus produk {{ addslashes($product->name) }}?')"
                                                class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl px-3.5 py-2 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
        <span class="mx-auto flex items-center justify-center w-14 h-14 rounded-2xl bg-green-50 text-green-600 mb-4">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
            </svg>
        </span>
        <h3 class="text-lg font-semibold text-gray-900">
            {{ $hasActiveFilter ? 'Produk tidak ditemukan' : 'Belum ada produk buah' }}
        </h3>
        <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
            {{ $hasActiveFilter ? 'Coba ubah kata kunci pencarian, kategori, atau filter stok yang aktif.' : 'Tambahkan produk buah segar pertamamu lengkap dengan harga, stok, dan foto.' }}
        </p>
        <div class="mt-6">
            @if($hasActiveFilter)
                <a href="{{ route('admin.products.index') }}"
                   class="inline-flex items-center justify-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 text-sm transition">
                    Reset Filter
                </a>
            @else
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center justify-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 text-sm shadow-sm transition">
                    + Tambah Produk Pertama
                </a>
            @endif
        </div>
    </div>
@endif
@endsection
