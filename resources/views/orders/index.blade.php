@extends('layouts.app')

@section('title', 'Riwayat Pesanan — Fruitify')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-3">
            Transaksi Saya
        </span>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">Riwayat Pesanan</h1>
        <p class="mt-2 text-base text-gray-600">
            Pantau status pembayaran dan pengiriman seluruh pesanan buah segarmu.
        </p>
    </div>
    <a href="{{ route('products.index') }}#katalog"
       class="inline-flex items-center justify-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-5 py-2.5 shadow-sm transition shrink-0">
        Belanja Buah Lagi
    </a>
</div>

{{-- Status Filter Dropdown --}}
<form action="{{ route('orders.index') }}" method="GET"
      class="bg-white border border-gray-200 rounded-2xl p-3 shadow-sm mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <label for="status" class="text-sm font-medium text-gray-700 shrink-0">
        Filter Status Riwayat
    </label>
    <div class="flex items-center gap-2 w-full sm:w-auto">
        <select id="status" name="status" onchange="this.form.submit()"
                class="flex-1 sm:w-64 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
            <option value="" {{ ! $status ? 'selected' : '' }}>Semua Status Pesanan</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @if($status)
            <a href="{{ route('orders.index') }}"
               class="bg-white hover:bg-green-50 text-gray-600 border border-gray-200 text-sm font-medium rounded-xl px-3.5 py-2.5 transition shrink-0">
                Reset
            </a>
        @endif
    </div>
</form>

@if($orders->isNotEmpty())
    <div class="space-y-4">
        @foreach($orders as $order)
            <article class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-gray-100">
                    <div>
                        <p class="font-heading text-base font-bold text-gray-900">{{ $order->order_number }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $order->created_at->format('d M Y, H:i') }} · {{ $order->payment_method_label }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="{{ $order->order_status_badge_class }} px-3 py-1 rounded-full text-xs font-semibold">
                            {{ $order->order_status_label }}
                        </span>
                        <span class="{{ $order->payment_status_badge_class }} px-3 py-1 rounded-full text-xs font-semibold">
                            Bayar: {{ $order->payment_status_label }}
                        </span>
                    </div>
                </div>

                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="text-sm text-gray-600 space-y-1">
                        <p class="font-medium text-gray-900">
                            {{ $order->items->pluck('product_name')->take(3)->join(', ') }}
                            @if($order->items->count() > 3)
                                <span class="text-gray-500 font-normal">dan {{ $order->items->count() - 3 }} lainnya</span>
                            @endif
                        </p>
                        <p class="text-xs text-gray-500">
                            Total {{ $order->items->sum('quantity') }} unit · Penerima: {{ $order->recipient_name }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0">
                        <div class="sm:text-right">
                            <p class="text-xs text-gray-500">Total Belanja</p>
                            <p class="font-heading text-lg font-bold text-gray-900">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('orders.show', $order) }}"
                           class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2 transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@else
    <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
        <span class="mx-auto flex items-center justify-center w-14 h-14 rounded-2xl bg-green-50 text-green-600 mb-4">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                <path d="M3 6h18"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
        </span>
        <h2 class="text-lg font-semibold text-gray-900">Belum ada pesanan</h2>
        <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
            @if($status)
                Tidak ada pesanan dengan status tersebut saat ini.
            @else
                Kamu belum memiliki riwayat transaksi di Fruitify. Mulai pesan buah segar pertamamu sekarang!
            @endif
        </p>
        <div class="mt-6">
            <a href="{{ route('products.index') }}#katalog"
               class="inline-flex items-center justify-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 text-sm shadow-sm transition">
                Mulai Belanja
            </a>
        </div>
    </div>
@endif
@endsection
