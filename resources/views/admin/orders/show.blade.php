@extends('layouts.admin')

@section('title', 'Kelola Pesanan ' . $order->order_number . ' | Admin Fruitify')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-green-600 transition mb-4">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6"/>
        </svg>
        Kembali ke Manajemen Pesanan
    </a>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ $order->order_number }}</h1>
            <p class="mt-1 text-sm text-gray-500">
                Akun: <strong class="text-gray-800">{{ $order->user->name }}</strong> ({{ $order->user->email }}) · {{ $order->created_at->format('d M Y, H:i') }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="{{ $order->order_status_badge_class }} px-3.5 py-1.5 rounded-full text-xs font-semibold">
                {{ $order->order_status_label }}
            </span>
            <span class="{{ $order->payment_status_badge_class }} px-3.5 py-1.5 rounded-full text-xs font-semibold">
                Bayar: {{ $order->payment_status_label }}
            </span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    {{-- Items & Shipping --}}
    <div class="xl:col-span-7 space-y-6">
        <section class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-heading text-lg font-bold text-gray-900">Item Pesanan</h2>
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
                <span class="font-heading text-base font-bold text-gray-900">Total Tagihan</span>
                <span class="font-heading text-xl font-bold text-gray-900">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </span>
            </div>
        </section>

        <section class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h2 class="font-heading text-lg font-bold text-gray-900 pb-3 border-b border-gray-100 mb-4">Detail Pengantaran</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs font-medium text-gray-500">Nama Penerima</dt>
                    <dd class="font-semibold text-gray-900 mt-0.5">{{ $order->recipient_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500">No. HP / WhatsApp</dt>
                    <dd class="font-medium text-gray-900 mt-0.5">{{ $order->recipient_phone }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500">Metode Pembayaran</dt>
                    <dd class="font-semibold text-gray-900 mt-0.5">{{ $order->payment_method_label }}</dd>
                </div>
                @if($order->notes)
                    <div>
                        <dt class="text-xs font-medium text-gray-500">Catatan Pembeli</dt>
                        <dd class="text-gray-700 mt-0.5">{{ $order->notes }}</dd>
                    </div>
                @endif
                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium text-gray-500">Alamat Pengantaran</dt>
                    <dd class="text-gray-700 mt-0.5 leading-relaxed">{{ $order->shipping_address }}</dd>
                </div>
            </dl>
        </section>
    </div>

    {{-- Admin Status Update Form --}}
    <aside class="xl:col-span-5 space-y-5">
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <h2 class="font-heading text-lg font-bold text-gray-900 pb-3 border-b border-gray-100 mb-4">
                Perbarui Status Transaksi
            </h2>

            @if($order->isCancelled())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-800 space-y-1">
                    <p class="font-semibold">Pesanan ini sudah dibatalkan.</p>
                    <p class="text-xs text-red-700">Alasan: {{ $order->cancel_reason ?: '-' }}</p>
                    @if($order->cancelled_at)
                        <p class="text-xs text-red-600">Waktu: {{ $order->cancelled_at->format('d M Y, H:i') }}</p>
                    @endif
                </div>

                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="mt-5">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Hapus permanen riwayat pesanan {{ $order->order_number }}?')"
                            class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl px-4 py-2.5 transition cursor-pointer">
                        Hapus Riwayat Pesanan Dibatalkan
                    </button>
                </form>
            @else
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="order_status" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Status Pesanan / Pengiriman
                        </label>
                        <select id="order_status" name="order_status"
                                class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                            @foreach($orderStatuses as $key => $label)
                                <option value="{{ $key }}" {{ old('order_status', $order->order_status) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('order_status')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Status Pembayaran
                        </label>
                        <select id="payment_status" name="payment_status"
                                class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                            @foreach($paymentStatuses as $key => $label)
                                <option value="{{ $key }}" {{ old('payment_status', $order->payment_status) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('payment_status')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cancel_reason" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Alasan Pembatalan <span class="text-gray-400 font-normal">(isi jika membatalkan)</span>
                        </label>
                        <input type="text" id="cancel_reason" name="cancel_reason" value="{{ old('cancel_reason') }}" maxlength="255"
                               placeholder="Contoh: Stok sedang rusak / tidak jadi dikirim"
                               class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                    </div>

                    <p class="text-xs text-gray-500 leading-relaxed">
                        Catatan: Jika status pesanan diubah menjadi <strong class="text-red-600">Dibatalkan</strong>, stok produk akan otomatis dikembalikan dan status pembayaran menjadi Dibatalkan.
                    </p>

                    <button type="submit"
                            class="w-full bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-5 py-2.5 shadow-sm transition cursor-pointer">
                        Simpan Perubahan Status
                    </button>
                </form>
            @endif
        </div>
    </aside>
</div>
@endsection
