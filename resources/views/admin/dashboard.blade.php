@extends('layouts.admin')

@section('title', 'Dashboard Admin — Fruitify')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-2">
            Ringkasan Sistem
        </span>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Dashboard Admin</h1>
        <p class="mt-1 text-sm text-gray-600">Pantau performa katalog buah, transaksi mahasiswa, dan pesanan masuk.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        <a href="{{ route('products.create') }}"
           class="bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-5 py-2.5 shadow-sm transition">
            + Tambah Produk
        </a>
        <a href="{{ route('admin.articles.create') }}"
           class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2.5 transition">
            + Tulis Artikel
        </a>
        <a href="{{ route('admin.orders.index') }}"
           class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2.5 transition">
            Kelola Pesanan
        </a>
    </div>
</div>

{{-- 4-Column Metric Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Pesanan</p>
        <p class="mt-2 font-heading text-3xl font-bold text-gray-900">{{ $stats['orders'] }}</p>
        <p class="mt-1 text-xs font-medium text-amber-700">{{ $stats['pending_orders'] }} menunggu pembayaran</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pendapatan Selesai</p>
        <p class="mt-2 font-heading text-2xl sm:text-3xl font-bold text-green-700">
            Rp {{ number_format($stats['revenue'], 0, ',', '.') }}
        </p>
        <p class="mt-1 text-xs text-gray-500">Dari pesanan berstatus selesai</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Produk Buah</p>
        <p class="mt-2 font-heading text-3xl font-bold text-gray-900">{{ $stats['products'] }}</p>
        <p class="mt-1 text-xs text-gray-500">Dalam {{ $stats['categories'] }} kategori aktif</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Artikel Edukasi</p>
            <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-green-600 hover:text-green-700">Kelola &rarr;</a>
        </div>
        <p class="mt-2 font-heading text-3xl font-bold text-gray-900">{{ $stats['articles'] }}</p>
        <p class="mt-1 text-xs text-gray-500">{{ $stats['published_articles'] }} tayang · {{ $stats['students'] }} mahasiswa</p>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    {{-- Recent Orders --}}
    <section class="xl:col-span-8 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-heading text-lg font-bold text-gray-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-green-600 hover:text-green-700">
                Lihat Semua &rarr;
            </a>
        </div>

        @if($recentOrders->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-green-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-green-800">
                            <th class="px-5 py-3">Pesanan</th>
                            <th class="px-5 py-3">Pembeli</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentOrders as $order)
                            <tr class="hover:bg-green-50/40 transition">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <p class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="text-sm font-medium text-gray-900">{{ $order->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->items->sum('quantity') }} unit</p>
                                </td>
                                <td class="px-5 py-3.5 text-sm font-bold text-gray-900 whitespace-nowrap">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="{{ $order->order_status_badge_class }} px-2.5 py-1 rounded-full text-xs font-semibold">
                                        {{ $order->order_status_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="inline-flex bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-xs font-medium rounded-xl px-3 py-1.5 transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-10 text-center text-sm text-gray-500">
                Belum ada pesanan masuk dari mahasiswa.
            </div>
        @endif
    </section>

    {{-- Low Stock Watchlist --}}
    <section class="xl:col-span-4 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-heading text-lg font-bold text-gray-900">Stok Menipis</h2>
            <a href="{{ route('products.index', ['stock' => 'low']) }}#katalog" class="text-xs font-semibold text-orange-500 hover:text-orange-600">
                Cek Katalog
            </a>
        </div>

        @if($lowStockProducts->isNotEmpty())
            <ul class="divide-y divide-gray-100 px-6">
                @foreach($lowStockProducts as $product)
                    <li class="py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->stock === 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ $product->stock === 0 ? 'Habis' : 'Sisa ' . $product->stock }}
                            </span>
                            <a href="{{ route('products.edit', $product) }}" class="text-xs font-semibold text-green-600 hover:text-green-700">
                                Restock
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="p-8 text-center text-sm text-gray-500">
                Semua stok produk masih aman.
            </div>
        @endif
    </section>
</div>
@endsection
