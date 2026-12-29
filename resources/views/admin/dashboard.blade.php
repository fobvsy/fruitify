@extends('layouts.admin')

@section('title', 'Dashboard Admin | Fruitify')

@section('content')
@php
    $totalProductsSafe = max(1, $stats['products']);
    $healthyPct = round(($stockHealth['healthy'] / $totalProductsSafe) * 100);
    $lowPct = round(($stockHealth['low'] / $totalProductsSafe) * 100);
    $emptyPct = max(0, 100 - $healthyPct - $lowPct);
@endphp

{{-- Clean Executive Header --}}
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-2">
            Ringkasan Operasional
        </span>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Dashboard Admin</h1>
        <p class="mt-1 text-sm text-gray-600">
            Pantau performa transaksi, kesehatan stok buah, dan aktivitas mahasiswa dari data terbaru.
        </p>
    </div>

    <div class="inline-flex self-start sm:self-auto items-center gap-2 bg-white border border-gray-200 rounded-xl px-4 py-2 text-xs font-medium text-gray-600 shadow-xs shrink-0">
        <span class="w-2 h-2 rounded-full bg-green-600" aria-hidden="true"></span>
        <span>Data Live &middot; {{ now()->translatedFormat('d M Y') }}</span>
    </div>
</div>

{{-- Row 1: 3 Executive KPI Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
    {{-- Pendapatan Selesai --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pendapatan Selesai</p>
                <p class="mt-2 font-heading text-2xl sm:text-3xl font-bold text-green-700">
                    Rp {{ number_format($stats['revenue'], 0, ',', '.') }}
                </p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
            </span>
        </div>
        <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-gray-500 flex items-center justify-between gap-2">
            @if($stats['pending_revenue'] > 0)
                <span>Dalam proses</span>
                <span class="font-semibold text-amber-700">Rp {{ number_format($stats['pending_revenue'], 0, ',', '.') }}</span>
            @elseif($stats['avg_order_value'] > 0)
                <span>Rata-rata transaksi</span>
                <span class="font-semibold text-gray-800">Rp {{ number_format($stats['avg_order_value'], 0, ',', '.') }}</span>
            @else
                <span>Pesanan selesai</span>
                <span class="font-semibold text-gray-700">{{ $stats['completed_orders'] }} order</span>
            @endif
        </div>
    </div>

    {{-- Total Pesanan --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Pesanan</p>
                <p class="mt-2 font-heading text-2xl sm:text-3xl font-bold text-gray-900">{{ $stats['orders'] }}</p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </span>
        </div>
        <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-gray-500 flex items-center justify-between gap-2">
            <span>{{ $stats['pending_orders'] }} menunggu bayar</span>
            <span class="font-semibold text-blue-700">{{ $stats['in_progress_orders'] }} aktif</span>
        </div>
    </div>

    {{-- Mahasiswa & Edukasi --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Mahasiswa &amp; Edukasi</p>
                <p class="mt-2 font-heading text-2xl sm:text-3xl font-bold text-gray-900">
                    {{ $stats['students'] }} <span class="text-sm font-medium text-gray-500">akun</span>
                </p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                </svg>
            </span>
        </div>
        <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-gray-500 flex items-center justify-between gap-2">
            <span>{{ $stats['published_articles'] }}/{{ $stats['articles'] }} artikel tayang</span>
            <span class="font-semibold text-green-700">{{ $stats['linked_articles'] }} tertaut buah</span>
        </div>
    </div>
</div>

{{-- Row 2: Kesehatan Stok & Ringkasan Status Pesanan --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Kesehatan Stok --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="font-heading text-lg font-bold text-gray-900">Kesehatan Stok Katalog</h2>
                <p class="text-xs text-gray-500 mt-0.5">Proporsi ketersediaan dari {{ $stats['products'] }} buah aktif.</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-green-600 hover:text-green-700 shrink-0">
                Lihat Produk &rarr;
            </a>
        </div>

        <div class="w-full h-3 rounded-full bg-gray-100 overflow-hidden flex mb-4">
            @if($stockHealth['healthy'] > 0)
                <div class="bg-green-600 h-full" style="width: {{ $healthyPct }}%" title="Stok Aman: {{ $stockHealth['healthy'] }}"></div>
            @endif
            @if($stockHealth['low'] > 0)
                <div class="bg-orange-500 h-full" style="width: {{ $lowPct }}%" title="Stok Menipis: {{ $stockHealth['low'] }}"></div>
            @endif
            @if($stockHealth['empty'] > 0)
                <div class="bg-red-600 h-full" style="width: {{ $emptyPct }}%" title="Stok Habis: {{ $stockHealth['empty'] }}"></div>
            @endif
        </div>

        <div class="grid grid-cols-3 gap-3 text-center">
            <a href="{{ route('admin.products.index', ['stock' => 'available']) }}"
               class="rounded-xl bg-green-50/80 hover:bg-green-50 p-3 transition">
                <p class="font-heading text-xl font-bold text-green-700">{{ $stockHealth['healthy'] }}</p>
                <p class="text-[11px] font-medium text-green-800 mt-0.5">Aman (&gt;10)</p>
            </a>
            <a href="{{ route('admin.products.index', ['stock' => 'low']) }}"
               class="rounded-xl bg-amber-50 hover:bg-amber-100/70 p-3 transition">
                <p class="font-heading text-xl font-bold text-amber-700">{{ $stockHealth['low'] }}</p>
                <p class="text-[11px] font-medium text-amber-800 mt-0.5">Menipis (1–10)</p>
            </a>
            <a href="{{ route('admin.products.index', ['stock' => 'empty']) }}"
               class="rounded-xl bg-red-50 hover:bg-red-100/70 p-3 transition">
                <p class="font-heading text-xl font-bold text-red-600">{{ $stockHealth['empty'] }}</p>
                <p class="text-[11px] font-medium text-red-700 mt-0.5">Habis (0)</p>
            </a>
        </div>
    </section>

    {{-- Status Pesanan --}}
    <section class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="font-heading text-lg font-bold text-gray-900">Ringkasan Status Pesanan</h2>
                <p class="text-xs text-gray-500 mt-0.5">Distribusi transaksi mahasiswa berdasarkan status.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-green-600 hover:text-green-700 shrink-0">
                Semua Pesanan &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('admin.orders.index', ['order_status' => 'pending']) }}"
               class="flex items-center justify-between rounded-xl border border-gray-200 hover:border-amber-300 px-3.5 py-3 transition">
                <span class="text-xs font-medium text-gray-600">Menunggu</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{ $orderBreakdown['pending'] }}</span>
            </a>
            <a href="{{ route('admin.orders.index', ['order_status' => 'diproses']) }}"
               class="flex items-center justify-between rounded-xl border border-gray-200 hover:border-blue-300 px-3.5 py-3 transition">
                <span class="text-xs font-medium text-gray-600">Diproses/Kirim</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">{{ $orderBreakdown['in_progress'] }}</span>
            </a>
            <a href="{{ route('admin.orders.index', ['order_status' => 'selesai']) }}"
               class="flex items-center justify-between rounded-xl border border-gray-200 hover:border-green-300 px-3.5 py-3 transition">
                <span class="text-xs font-medium text-gray-600">Selesai</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800">{{ $orderBreakdown['completed'] }}</span>
            </a>
            <a href="{{ route('admin.orders.index', ['order_status' => 'dibatalkan']) }}"
               class="flex items-center justify-between rounded-xl border border-gray-200 hover:border-red-300 px-3.5 py-3 transition">
                <span class="text-xs font-medium text-gray-600">Dibatalkan</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800">{{ $orderBreakdown['cancelled'] }}</span>
            </a>
        </div>
    </section>
</div>

{{-- Row 3: Pesanan Terbaru & Buah Terlaris --}}
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <section class="xl:col-span-8 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="font-heading text-lg font-bold text-gray-900">Pesanan Terbaru</h2>
                <p class="text-xs text-gray-500">5 transaksi terakhir yang masuk dari mahasiswa.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-green-600 hover:text-green-700">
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
                                    <p class="text-xs text-gray-500">{{ $order->items->sum('quantity') }} unit · {{ $order->payment_method_label }}</p>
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
                Belum ada pesanan masuk dari mahasiswa. Transaksi baru akan tampil otomatis di sini.
            </div>
        @endif
    </section>

    <section class="xl:col-span-4 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-heading text-lg font-bold text-gray-900">Buah Terlaris</h2>
            <p class="text-xs text-gray-500">Berdasarkan total unit terjual dari pesanan aktif &amp; selesai.</p>
        </div>

        @if($topSellingProducts->isNotEmpty())
            <ul class="divide-y divide-gray-100 px-6">
                @foreach($topSellingProducts as $item)
                    <li class="py-3.5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-7 h-7 rounded-lg bg-green-50 text-green-700 font-heading text-xs font-bold flex items-center justify-center shrink-0">
                                #{{ $loop->iteration }}
                            </span>
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $item->product_name }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm font-bold text-gray-900">{{ $item->total_sold }} unit</p>
                            <p class="text-xs text-gray-500">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="p-8 text-center text-sm text-gray-500">
                Belum ada data penjualan produk. Peringkat buah terlaris akan muncul setelah ada transaksi.
            </div>
        @endif
    </section>
</div>
@endsection
