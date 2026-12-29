@extends('layouts.app')

@section('title', 'Checkout Pesanan | Fruitify')

@section('content')
<div class="mb-8">
    <a href="{{ route('cart.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-green-600 transition mb-4">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6"/>
        </svg>
        Kembali ke Keranjang
    </a>
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">Checkout Pesanan</h1>
    <p class="mt-2 text-base text-gray-600">Lengkapi data penerima dan metode pembayaran untuk menyelesaikan pesanan buah segarmu.</p>
</div>

<form action="{{ route('orders.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    @csrf

    {{-- Recipient & Payment Form --}}
    <div class="lg:col-span-7 bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-5">
        <h2 class="font-heading text-xl font-bold text-gray-900 pb-3 border-b border-gray-100">Informasi Pengantaran</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="recipient_name" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama Penerima <span class="text-red-600">*</span>
                </label>
                <input type="text" id="recipient_name" name="recipient_name"
                       value="{{ old('recipient_name', $user->name) }}" required
                       class="w-full bg-white border {{ $errors->has('recipient_name') ? 'border-red-400 focus:ring-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">
                @error('recipient_name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="recipient_phone" class="block text-sm font-medium text-gray-700 mb-1.5">
                    No. HP / WhatsApp <span class="text-red-600">*</span>
                </label>
                <input type="text" id="recipient_phone" name="recipient_phone"
                       value="{{ old('recipient_phone', $user->phone) }}" required
                       placeholder="081234567890"
                       class="w-full bg-white border {{ $errors->has('recipient_phone') ? 'border-red-400 focus:ring-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">
                @error('recipient_phone')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1.5">
                Alamat Lengkap / Titik Temu Kampus <span class="text-red-600">*</span>
            </label>
            <textarea id="shipping_address" name="shipping_address" rows="3" required
                      placeholder="Contoh: Kos Melati Kamar 5, Jl. Kampus No. 12 / Lobi Gedung A"
                      class="w-full bg-white border {{ $errors->has('shipping_address') ? 'border-red-400 focus:ring-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">{{ old('shipping_address', $user->address) }}</textarea>
            @error('shipping_address')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <span class="block text-sm font-medium text-gray-700 mb-2">
                Metode Pembayaran <span class="text-red-600">*</span>
            </span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach($paymentMethods as $value => $label)
                    <label class="relative flex items-center gap-2.5 border border-gray-200 rounded-xl px-4 py-3 cursor-pointer hover:bg-green-50/50 transition has-[:checked]:border-green-600 has-[:checked]:bg-green-50 has-[:checked]:ring-1 has-[:checked]:ring-green-600">
                        <input type="radio" name="payment_method" value="{{ $value }}"
                               {{ old('payment_method', 'transfer_bank') === $value ? 'checked' : '' }}
                               class="text-green-600 focus:ring-green-500">
                        <span class="text-sm font-medium text-gray-900">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('payment_method')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1.5">
                Catatan Tambahan (Opsional)
            </label>
            <textarea id="notes" name="notes" rows="2"
                      placeholder="Contoh: Pilih yang agak matang, antar sore jam 4."
                      class="w-full bg-white border border-gray-300 focus:ring-green-500 focus:border-green-500 rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">{{ old('notes') }}</textarea>
            @error('notes')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Order Summary --}}
    <aside class="lg:col-span-5 lg:sticky lg:top-24 bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
        <h2 class="font-heading text-lg font-bold text-gray-900 pb-3 border-b border-gray-100">Ringkasan Pesanan</h2>

        <ul class="mt-4 divide-y divide-gray-100">
            @foreach($cartItems as $item)
                <li class="py-3 flex items-center gap-3">
                    <div class="w-14 h-12 rounded-xl bg-gray-100 overflow-hidden shrink-0">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                 alt="{{ $item->product->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-green-600/45 text-xs">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $item->product->name }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $item->quantity }} &times; Rp {{ number_format($item->product->price, 0, ',', '.') }}
                        </p>
                    </div>
                    <p class="text-sm font-bold text-gray-900 whitespace-nowrap">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </p>
                </li>
            @endforeach
        </ul>

        <dl class="mt-4 pt-4 border-t border-gray-100 space-y-2 text-sm">
            <div class="flex items-center justify-between text-gray-600">
                <dt>Pengantaran Area Kampus</dt>
                <dd class="font-semibold text-green-600">Gratis</dd>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                <dt class="font-heading text-base font-bold text-gray-900">Total Tagihan</dt>
                <dd class="font-heading text-xl font-bold text-gray-900">
                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                </dd>
            </div>
        </dl>

        <button type="submit"
                class="mt-6 w-full bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-3 shadow-sm transition cursor-pointer">
            Buat Pesanan Sekarang
        </button>

        <p class="mt-3 text-xs text-center text-gray-500">
            Stok buah akan langsung dicadangkan saat pesanan dibuat.
        </p>
    </aside>
</form>
@endsection
