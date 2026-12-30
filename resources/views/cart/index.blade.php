@extends('layouts.app')

@section('title', 'Keranjang Belanja | Fruitify')

@section('content')
<div data-cart-page>
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-3">
                Belanja Mahasiswa
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">Keranjang Belanja</h1>
            <p class="mt-2 text-base text-gray-600">
                Atur jumlah buah segar pilihanmu sebelum melanjutkan ke tahap checkout.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('fruits.index') }}"
               class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-5 py-2.5 transition">
                + Tambah Buah Lain
            </a>
            <form action="{{ route('cart.clear') }}"
                  method="POST"
                  data-cart-clear-form
                  @if($cartItems->isEmpty()) hidden @endif
                  class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Kosongkan semua item di keranjang belanja?')"
                        class="bg-white hover:bg-red-50 text-red-600 border border-red-200 text-sm font-medium rounded-xl px-4 py-2.5 transition cursor-pointer disabled:opacity-50">
                    Kosongkan
                </button>
            </form>
        </div>
    </div>

    <div data-cart-layout
         @if($cartItems->isEmpty()) hidden @endif
         class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Cart Items List --}}
        <div data-cart-items-list class="lg:col-span-8 space-y-4">
            @foreach($cartItems as $item)
                @php
                    $product = $item->product;
                    $outOfStock = ! $product || $product->stock <= 0;
                    $insufficientStock = $product && $product->stock < $item->quantity;
                @endphp
                <article data-cart-item="{{ $item->id }}"
                         class="bg-white border {{ $insufficientStock || $outOfStock ? 'border-red-300' : 'border-gray-200' }} rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center gap-4 transition-all duration-200">

                    {{-- Nested Thumbnail Frame --}}
                    <div class="w-full sm:w-28 aspect-[4/3] bg-gray-100 rounded-xl overflow-hidden shrink-0">
                        @if($product && $product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-green-600/45">
                                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Item Details --}}
                    <div class="flex-1 min-w-0">
                        @if($product)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-50 text-green-700 text-[11px] font-semibold">
                                {{ $product->category->name }}
                            </span>
                            <h2 class="mt-1.5 font-heading text-lg font-semibold text-gray-900 truncate">
                                {{ $product->name }}
                            </h2>
                            <p class="text-sm font-medium text-gray-600 tabular-nums">
                                Rp {{ number_format($product->price, 0, ',', '.') }} / unit
                                <span class="text-xs text-gray-500">· Stok: {{ $product->stock }}</span>
                            </p>
                        @else
                            <p class="font-semibold text-red-600">Produk sudah tidak tersedia</p>
                        @endif

                        @if($outOfStock)
                            <p data-cart-item-warning class="mt-1.5 text-xs font-semibold text-red-600">Stok habis. Hapus item ini untuk melanjutkan checkout.</p>
                        @elseif($insufficientStock)
                            <p data-cart-item-warning class="mt-1.5 text-xs font-semibold text-red-600">Jumlah melebihi stok tersisa ({{ $product->stock }} unit).</p>
                        @endif
                    </div>

                    {{-- Quantity Controls & Subtotal --}}
                    <div class="flex flex-row sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-gray-100 shrink-0">
                        <p data-cart-item-subtotal class="font-heading text-lg font-bold text-gray-900 tabular-nums">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>

                        <div class="flex items-center gap-2">
                            @if($product && $product->stock > 0)
                                <form action="{{ route('cart.update', $item) }}"
                                      method="POST"
                                      data-cart-update-form
                                      data-max-stock="{{ $product->stock }}"
                                      class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            name="quantity"
                                            value="{{ max(1, $item->quantity - 1) }}"
                                            data-cart-qty-dec
                                            @disabled($item->quantity <= 1)
                                            aria-label="Kurangi jumlah"
                                            class="w-8 h-8 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 disabled:opacity-40 text-gray-700 font-bold flex items-center justify-center transition cursor-pointer disabled:cursor-not-allowed">
                                        &minus;
                                    </button>
                                    <input type="number"
                                           name="quantity_display"
                                           value="{{ $item->quantity }}"
                                           readonly
                                           data-cart-qty-display
                                           aria-label="Jumlah {{ $product->name }}"
                                           class="w-11 h-8 text-center text-sm font-semibold text-gray-900 tabular-nums border border-gray-200 rounded-lg bg-stone-50">
                                    <button type="submit"
                                            name="quantity"
                                            value="{{ $item->quantity + 1 }}"
                                            data-cart-qty-inc
                                            @disabled($item->quantity >= $product->stock)
                                            aria-label="Tambah jumlah"
                                            class="w-8 h-8 rounded-lg border border-gray-200 bg-white hover:bg-green-50 hover:text-green-700 disabled:opacity-40 text-gray-700 font-bold flex items-center justify-center transition cursor-pointer disabled:cursor-not-allowed">
                                        +
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('cart.destroy', $item) }}"
                                  method="POST"
                                  data-cart-delete-form
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        title="Hapus item"
                                        aria-label="Hapus item dari keranjang"
                                        class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white flex items-center justify-center transition cursor-pointer disabled:opacity-50">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Order Summary Sidebar --}}
        <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between gap-2 pb-4 border-b border-gray-100">
                <h2 class="font-heading text-lg font-bold text-gray-900">Ringkasan Belanja</h2>
                <span class="px-2.5 py-0.5 rounded-full bg-orange-50 text-orange-600 text-xs font-semibold">
                    Hemat Mahasiswa
                </span>
            </div>

            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between text-gray-600">
                    <dt>Total Jenis Produk</dt>
                    <dd data-cart-summary-types class="font-semibold text-gray-900 tabular-nums">{{ $cartItems->count() }} jenis</dd>
                </div>
                <div class="flex items-center justify-between text-gray-600">
                    <dt>Total Kuantitas</dt>
                    <dd data-cart-summary-qty class="font-semibold text-gray-900 tabular-nums">{{ $totalQuantity }} unit</dd>
                </div>
                <div class="flex items-center justify-between text-gray-600">
                    <dt>Biaya Pengantaran Kampus</dt>
                    <dd class="font-semibold text-green-600">Gratis</dd>
                </div>
                <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                    <dt class="font-heading text-base font-bold text-gray-900">Total Pembayaran</dt>
                    <dd data-cart-summary-total class="font-heading text-xl font-bold text-gray-900 tabular-nums">
                        Rp {{ number_format($totalAmount, 0, ',', '.') }}
                    </dd>
                </div>
            </dl>

            <div data-cart-stock-issue-block @if(! $hasStockIssue) hidden @endif>
                <p class="mt-4 text-xs font-medium text-red-600 bg-red-50 border border-red-200 rounded-xl p-3">
                    Perbaiki atau hapus item yang stoknya tidak mencukupi sebelum checkout.
                </p>
                <button type="button" disabled
                        class="mt-4 w-full bg-gray-200 text-gray-500 font-semibold rounded-xl px-6 py-3 cursor-not-allowed">
                    Lanjut ke Checkout
                </button>
            </div>

            <div data-cart-checkout-block @if($hasStockIssue) hidden @endif>
                <a href="{{ route('orders.create') }}"
                   class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-3 shadow-sm transition">
                    Lanjut ke Checkout
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </aside>
    </div>

    {{-- Empty Cart State (also revealed dynamically when last item is removed or cart is cleared) --}}
    <div data-cart-empty
         @if($cartItems->isNotEmpty()) hidden @endif
         class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
        <span class="mx-auto flex items-center justify-center w-14 h-14 rounded-2xl bg-green-50 text-green-600 mb-4">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="8" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>
                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
            </svg>
        </span>
        <h2 class="text-lg font-semibold text-gray-900">Keranjang belanja masih kosong</h2>
        <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
            Pilih buah segar dari katalog Fruitify untuk mulai mengisi keranjangmu.
        </p>
        <div class="mt-6">
            <a href="{{ route('fruits.index') }}"
               class="inline-flex items-center justify-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 text-sm shadow-sm transition">
                Lihat Daftar Buah
            </a>
        </div>
    </div>

    {{-- Anchored Live Status Toast for Cart Page Actions --}}
    <div class="fixed z-40 right-4 sm:right-6 bottom-[calc(4.75rem+env(safe-area-inset-bottom))] md:bottom-6 pointer-events-none">
        <div data-cart-page-toast
             role="status"
             aria-live="polite"
             aria-atomic="true"
             hidden
             class="pointer-events-auto w-[min(calc(100vw-2rem),320px)] bg-white border border-green-200 rounded-2xl p-3 shadow-[0_14px_34px_rgba(5,46,22,0.16)] flex items-start gap-2.5">
            <span data-cart-page-toast-icon
                  class="w-7 h-7 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
            </span>
            <p data-cart-page-toast-message class="min-w-0 flex-1 text-xs sm:text-[13px] font-medium text-gray-900 leading-snug pt-1"></p>
            <button type="button"
                    data-cart-page-toast-close
                    aria-label="Tutup notifikasi"
                    class="text-gray-400 hover:text-gray-700 p-1 -m-0.5 rounded-lg transition cursor-pointer shrink-0">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
</div>
@endsection
