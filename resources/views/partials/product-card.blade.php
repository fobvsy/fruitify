@php
    $compact = $compact ?? false;
@endphp

<article class="bg-white border border-gray-200 rounded-xl sm:rounded-2xl {{ $compact ? 'p-2.5 sm:p-3' : 'p-2.5 sm:p-3.5' }} shadow-sm hover:shadow-md transition flex flex-col">

    {{-- Nested Image Frame --}}
    <div class="relative bg-gray-100 rounded-lg sm:rounded-xl overflow-hidden {{ $compact ? 'aspect-[4/3] mb-2.5' : 'aspect-[4/3] mb-2.5 sm:mb-4' }}">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-green-600/45 gap-1">
                <svg class="w-8 h-8 sm:w-10 sm:h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
                @if(! $compact)
                    <span class="hidden sm:inline text-xs font-medium text-gray-500">Belum ada foto</span>
                @endif
            </div>
        @endif

        {{-- Floating Pill Badge (Top-Left) --}}
        <span class="absolute top-2 left-2 {{ $compact ? 'px-2 py-0.5 text-[10px] sm:text-[11px]' : 'sm:top-3 sm:left-3 px-2 py-0.5 sm:px-3 sm:py-1 text-[10px] sm:text-xs' }} bg-white/95 backdrop-blur rounded-full font-semibold text-green-700 shadow-sm max-w-[75%] truncate">
            {{ $product->category->name }}
        </span>

        {{-- Alert Stock Badge (Top-Right when low or out) --}}
        @if($product->stock === 0)
            <span class="absolute top-2 right-2 {{ $compact ? 'px-2 py-0.5 text-[10px]' : 'sm:top-3 sm:right-3 px-1.5 py-0.5 sm:px-2.5 sm:py-1 text-[10px] sm:text-xs' }} bg-red-600 text-white rounded-full font-semibold shadow-sm">
                Habis
            </span>
        @elseif($product->stock <= 10)
            <span class="absolute top-2 right-2 {{ $compact ? 'px-2 py-0.5 text-[10px]' : 'sm:top-3 sm:right-3 px-1.5 py-0.5 sm:px-2.5 sm:py-1 text-[10px] sm:text-xs' }} bg-orange-500 text-white rounded-full font-semibold shadow-sm">
                Sisa {{ $product->stock }}
            </span>
        @endif
    </div>

    {{-- Info & Quick-Action Row --}}
    <div class="px-0.5 sm:px-1 flex items-end justify-between gap-2">
        <div class="min-w-0">
            <h3 class="{{ $compact ? 'text-sm sm:text-base' : 'text-sm sm:text-lg' }} font-semibold text-gray-900 leading-snug truncate">
                {{ $product->name }}
            </h3>
            <p class="mt-0.5 {{ $compact ? 'text-sm sm:text-base' : 'text-sm sm:text-lg' }} font-bold text-gray-900">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
            <p class="mt-0.5 text-[11px] sm:text-xs text-gray-500 truncate">
                @if($product->stock === 0)
                    Stok habis
                @elseif($product->stock <= 10)
                    Sisa {{ $product->stock }} unit
                @else
                    Stok {{ $product->stock }} unit
                @endif
            </p>
        </div>

        @if(auth()->check() && auth()->user()->isAdmin())
            <div class="flex items-center gap-1.5 shrink-0">
                <a href="{{ route('products.edit', $product->id) }}"
                   title="Edit {{ $product->name }}"
                   aria-label="Edit {{ $product->name }}"
                   class="{{ $compact ? 'w-8 h-8 sm:w-9 sm:h-9' : 'w-8 h-8 sm:w-10 sm:h-10' }} rounded-lg sm:rounded-xl bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white flex items-center justify-center shadow-sm transition shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                        <path d="m15 5 4 4"/>
                    </svg>
                </a>
                @if($compact)
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                title="Hapus {{ $product->name }}"
                                aria-label="Hapus {{ $product->name }}"
                                onclick="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')"
                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 hover:border-red-600 flex items-center justify-center transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18"/>
                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                            </svg>
                        </button>
                    </form>
                @endif
            </div>
        @elseif($product->stock === 0)
            <button type="button" disabled
                    title="Stok habis"
                    aria-label="Stok {{ $product->name }} habis"
                    class="{{ $compact ? 'w-8 h-8 sm:w-9 sm:h-9' : 'w-8 h-8 sm:w-10 sm:h-10' }} rounded-lg sm:rounded-xl bg-gray-200 text-gray-400 flex items-center justify-center shrink-0 cursor-not-allowed">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="8" cy="21" r="1"/>
                    <circle cx="19" cy="21" r="1"/>
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                </svg>
            </button>
        @else
            <form action="{{ route('cart.store') }}" method="POST" data-cart-add data-product-name="{{ $product->name }}" class="shrink-0">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit"
                        data-cart-btn="icon"
                        title="Tambah {{ $product->name }} ke keranjang"
                        aria-label="Tambah {{ $product->name }} ke keranjang"
                        class="{{ $compact ? 'w-8 h-8 sm:w-9 sm:h-9' : 'w-8 h-8 sm:w-10 sm:h-10' }} rounded-lg sm:rounded-xl bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white flex items-center justify-center shadow-sm transition cursor-pointer">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="8" cy="21" r="1"/>
                        <circle cx="19" cy="21" r="1"/>
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                    </svg>
                </button>
            </form>
        @endif
    </div>

    @if(! $compact)
        @if($product->description)
            <p class="hidden sm:block px-1 mt-2.5 text-sm text-gray-600 leading-relaxed line-clamp-2">
                {{ $product->description }}
            </p>
        @endif

        {{-- Role-aware Actions Footer --}}
        <div class="mt-auto pt-2.5 sm:pt-4">
            <div class="pt-2.5 sm:pt-3 border-t border-gray-100 px-0.5 sm:px-1 flex items-center gap-1.5 sm:gap-2">
                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('products.edit', $product->id) }}"
                       class="flex-1 text-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-xs sm:text-sm font-medium rounded-lg sm:rounded-xl px-2 sm:px-4 py-1.5 sm:py-2 transition">
                        Edit
                    </a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')"
                                class="bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-semibold rounded-lg sm:rounded-xl px-2.5 sm:px-4 py-1.5 sm:py-2 transition cursor-pointer">
                            Hapus
                        </button>
                    </form>
                @elseif($product->stock > 0)
                    <form action="{{ route('cart.store') }}" method="POST" data-cart-add data-product-name="{{ $product->name }}" class="w-full">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit"
                                data-cart-btn="full"
                                class="w-full inline-flex items-center justify-center gap-1 bg-green-50 hover:bg-green-600 text-green-700 hover:text-white border border-green-200 hover:border-green-600 text-xs sm:text-sm font-semibold rounded-lg sm:rounded-xl px-2 sm:px-4 py-1.5 sm:py-2 transition cursor-pointer">
                            <span class="sm:hidden">+ Keranjang</span>
                            <span class="hidden sm:inline">+ Tambah ke Keranjang</span>
                        </button>
                    </form>
                @else
                    <span class="w-full text-center bg-gray-100 text-gray-400 text-xs sm:text-sm font-medium rounded-lg sm:rounded-xl px-2 sm:px-4 py-1.5 sm:py-2">
                        Stok Habis
                    </span>
                @endif
            </div>
        </div>
    @endif
</article>
