@extends('layouts.admin')

@section('title', 'Manajemen Pesanan — Fruitify Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-2">
            Modul Transaksi
        </span>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Manajemen Pesanan</h1>
        <p class="mt-1 text-sm text-gray-600">Periksa pesanan masuk, verifikasi pembayaran, dan perbarui status pengiriman.</p>
    </div>
</div>

{{-- Quick Summary Pills --}}
<div class="flex flex-wrap items-center gap-2 mb-6 text-xs sm:text-sm">
    <span class="px-3 py-1.5 rounded-full bg-white border border-gray-200 font-semibold text-gray-800">
        Total: {{ $summary['all'] }}
    </span>
    <span class="px-3 py-1.5 rounded-full bg-amber-100 text-amber-800 font-semibold">
        Pending: {{ $summary['pending'] }}
    </span>
    <span class="px-3 py-1.5 rounded-full bg-blue-100 text-blue-800 font-semibold">
        Diproses/Dikirim: {{ $summary['processing'] }}
    </span>
    <span class="px-3 py-1.5 rounded-full bg-green-100 text-green-800 font-semibold">
        Selesai: {{ $summary['completed'] }}
    </span>
    <span class="px-3 py-1.5 rounded-full bg-red-100 text-red-800 font-semibold">
        Dibatalkan: {{ $summary['cancelled'] }}
    </span>
</div>

{{-- Inline Filter Bar --}}
<form action="{{ route('admin.orders.index') }}" method="GET"
      class="bg-white border border-gray-200 rounded-2xl p-3 shadow-sm mb-6 grid grid-cols-1 md:grid-cols-12 gap-2.5">
    <input type="search" name="q" value="{{ request('q') }}"
           placeholder="Cari nomor pesanan, nama penerima, atau email..."
           class="md:col-span-5 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-500 transition">

    <select name="order_status" aria-label="Filter status pesanan"
            class="md:col-span-3 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
        <option value="">Semua Status Pesanan</option>
        @foreach($orderStatuses as $key => $label)
            <option value="{{ $key }}" {{ request('order_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>

    <select name="payment_status" aria-label="Filter status pembayaran"
            class="md:col-span-2 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
        <option value="">Pembayaran</option>
        @foreach($paymentStatuses as $key => $label)
            <option value="{{ $key }}" {{ request('payment_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>

    <button type="submit"
            class="md:col-span-2 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-4 py-2.5 shadow-sm transition cursor-pointer">
        Filter
    </button>
</form>

@if($orders->isNotEmpty())
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-green-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-green-800">
                        <th class="px-5 py-3.5">No. Pesanan</th>
                        <th class="px-5 py-3.5">Mahasiswa / Penerima</th>
                        <th class="px-5 py-3.5">Total</th>
                        <th class="px-5 py-3.5">Status Pesanan</th>
                        <th class="px-5 py-3.5">Status Bayar</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($orders as $order)
                        <tr class="hover:bg-green-50/40 transition">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <p class="text-sm font-bold text-gray-900">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-sm font-semibold text-gray-900">{{ $order->user->name }}</p>
                                <p class="text-xs text-gray-500">Penerima: {{ $order->recipient_name }} · {{ $order->items->sum('quantity') }} unit</p>
                            </td>
                            <td class="px-5 py-4 text-sm font-bold text-gray-900 whitespace-nowrap">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="{{ $order->order_status_badge_class }} px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $order->order_status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="{{ $order->payment_status_badge_class }} px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $order->payment_status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="inline-flex bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2 transition">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@else
    <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">Tidak ada pesanan ditemukan</h2>
        <p class="mt-1.5 text-sm text-gray-600">
            Coba ubah filter pencarian atau tunggu transaksi baru dari mahasiswa.
        </p>
    </div>
@endif
@endsection
