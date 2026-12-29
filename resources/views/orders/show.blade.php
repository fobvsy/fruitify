@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number . ' — Fruitify')

@section('content')
<div class="mb-6">
    <a href="{{ auth()->user()->isAdmin() ? route('admin.orders.index') : route('orders.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-green-600 transition mb-4">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6"/>
        </svg>
        {{ auth()->user()->isAdmin() ? 'Kembali ke Manajemen Pesanan' : 'Kembali ke Riwayat Pesanan' }}
    </a>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $order->order_number }}</h1>
            <p class="mt-1 text-sm text-gray-500">
                Dipesan pada {{ $order->created_at->format('d M Y, H:i') }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="{{ $order->order_status_badge_class }} px-3.5 py-1.5 rounded-full text-xs font-semibold">
                Pesanan: {{ $order->order_status_label }}
            </span>
            <span class="{{ $order->payment_status_badge_class }} px-3.5 py-1.5 rounded-full text-xs font-semibold">
                Pembayaran: {{ $order->payment_status_label }}
            </span>
        </div>
    </div>
</div>

{{-- Order Progress Bar (for non-cancelled orders) --}}
@if(! $order->isCancelled())
    @php
        $steps = [
            ['key' => 'pending', 'label' => 'Menunggu Pembayaran'],
            ['key' => 'diproses', 'label' => 'Diproses'],
            ['key' => 'dikirim', 'label' => 'Dikirim'],
            ['key' => 'selesai', 'label' => 'Selesai'],
        ];
        $currentIndex = array_search($order->order_status, array_column($steps, 'key'), true);
        if ($currentIndex === false) $currentIndex = 0;
    @endphp
    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm mb-6">
        <ol class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($steps as $idx => $step)
                <li class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $idx <= $currentIndex ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-500' }}">
                        {{ $idx < $currentIndex ? '✓' : $idx + 1 }}
                    </span>
                    <span class="text-xs sm:text-sm font-medium {{ $idx <= $currentIndex ? 'text-gray-900 font-semibold' : 'text-gray-500' }}">
                        {{ $step['label'] }}
                    </span>
                </li>
            @endforeach
        </ol>
    </div>
@else
    <div class="bg-red-50 border border-red-200 rounded-2xl p-5 mb-6">
        <p class="text-sm font-semibold text-red-800">Pesanan Dibatalkan</p>
        <p class="mt-1 text-sm text-red-700">
            Alasan: {{ $order->cancel_reason ?: 'Tidak ada catatan alasan.' }}
            @if($order->cancelled_at)
                <span class="text-xs text-red-600">({{ $order->cancelled_at->format('d M Y, H:i') }})</span>
            @endif
        </p>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    {{-- Ordered Items --}}
    <div class="lg:col-span-8 bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-heading text-lg font-bold text-gray-900">Daftar Buah Pesanan</h2>
        </div>

        <ul class="divide-y divide-gray-100 px-6">
            @foreach($order->items as $item)
                <li class="py-4 flex items-center gap-4">
                    <div class="w-16 h-14 rounded-xl bg-gray-100 overflow-hidden shrink-0">
                        @if($item->product && $item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                 alt="{{ $item->product_name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-green-600/45">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 truncate">{{ $item->product_name }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $item->quantity }} unit &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                        </p>
                    </div>
                    <p class="font-heading font-bold text-gray-900 whitespace-nowrap">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </p>
                </li>
            @endforeach
        </ul>

        <div class="px-6 py-4 bg-stone-50 border-t border-gray-100 flex items-center justify-between">
            <span class="font-heading text-base font-bold text-gray-900">Total Pembayaran</span>
            <span class="font-heading text-xl font-bold text-gray-900">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- Shipping & Cancel Panel --}}
    <aside class="lg:col-span-4 space-y-5">
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="font-heading text-lg font-bold text-gray-900 pb-3 border-b border-gray-100">Info Pengantaran</h2>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-xs font-medium text-gray-500">Penerima</dt>
                    <dd class="font-semibold text-gray-900 mt-0.5">{{ $order->recipient_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500">No. HP / WhatsApp</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ $order->recipient_phone }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500">Alamat Pengantaran</dt>
                    <dd class="text-gray-700 mt-0.5 leading-relaxed">{{ $order->shipping_address }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500">Metode Pembayaran</dt>
                    <dd class="font-semibold text-gray-900 mt-0.5">{{ $order->payment_method_label }}</dd>
                </div>
                @if($order->notes)
                    <div>
                        <dt class="text-xs font-medium text-gray-500">Catatan</dt>
                        <dd class="text-gray-700 mt-0.5">{{ $order->notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        @if(auth()->id() === $order->user_id && $order->canBeCancelledByUser())
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h3 class="font-heading text-base font-bold text-gray-900">Batalkan Pesanan?</h3>
                <p class="mt-1 text-xs text-gray-500 leading-relaxed">
                    Pesanan hanya dapat dibatalkan selama berstatus Menunggu Pembayaran. Stok buah akan dikembalikan otomatis.
                </p>
                <form action="{{ route('orders.cancel', $order) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="cancel_reason" maxlength="255"
                           placeholder="Alasan pembatalan (opsional)"
                           class="w-full bg-white border border-gray-300 rounded-xl px-3.5 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500 transition">
                    <button type="submit"
                            onclick="return confirm('Yakin ingin membatalkan pesanan {{ $order->order_number }}?')"
                            class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl px-4 py-2.5 transition cursor-pointer">
                        Batalkan Pesanan
                    </button>
                </form>
            </div>
        @endif
    </aside>
</div>
@endsection
