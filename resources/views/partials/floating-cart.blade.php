{{-- Floating Bottom-Right Cart Dock (Fresh Orchard Editorial) --}}
@php
    $showFloatingCart = ! (auth()->check() && auth()->user()->isAdmin())
        && ! request()->routeIs('cart.*', 'orders.create', 'login', 'register');
    $isMahasiswa = auth()->check() && auth()->user()->isMahasiswa();
    $initialCount = $isMahasiswa ? (int) ($cartCount ?? 0) : 0;
    $initialTotal = $isMahasiswa ? (int) ($cartTotal ?? 0) : 0;
    $formattedTotal = 'Rp ' . number_format($initialTotal, 0, ',', '.');
    $cartHref = $isMahasiswa ? route('cart.index') : route('login');
    $cartAriaLabel = $isMahasiswa
        ? 'Keranjang Belanja (' . $initialCount . ' item)'
        : 'Masuk untuk membuka keranjang';
@endphp

@if($showFloatingCart)
    <div data-floating-cart-root
         data-login-url="{{ route('login') }}"
         data-cart-url="{{ route('cart.index') }}"
         class="fixed z-40 right-4 sm:right-6 bottom-[calc(4.75rem+env(safe-area-inset-bottom))] md:bottom-6 flex flex-col items-end gap-2.5 pointer-events-none">

        {{-- Anchored Live Feedback Toast (appears right above the dock) --}}
        <div data-cart-toast
             role="status"
             aria-live="polite"
             aria-atomic="true"
             hidden
             class="pointer-events-auto w-[min(calc(100vw-2rem),310px)] bg-white border border-green-200 rounded-2xl p-3 shadow-[0_14px_34px_rgba(5,46,22,0.16)] flex items-start gap-2.5">
            <span data-cart-toast-icon
                  class="w-7 h-7 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
            </span>

            <div class="min-w-0 flex-1">
                <p data-cart-toast-message class="text-xs sm:text-[13px] font-medium text-gray-900 leading-snug"></p>
                <a data-cart-toast-link
                   href="{{ route('cart.index') }}"
                   class="inline-flex items-center mt-1 text-xs font-semibold text-green-700 hover:text-green-800 underline underline-offset-2 transition">
                    Buka keranjang
                </a>
            </div>

            <button type="button"
                    data-cart-toast-close
                    aria-label="Tutup notifikasi keranjang"
                    class="text-gray-400 hover:text-gray-700 p-1 -m-0.5 rounded-lg transition cursor-pointer shrink-0">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Floating Deep Pine Cart Capsule --}}
        <a href="{{ $cartHref }}"
           data-floating-cart-dock
           title="{{ $isMahasiswa ? 'Buka Keranjang Belanja' : 'Masuk untuk membuka keranjang' }}"
           aria-label="{{ $cartAriaLabel }}"
           class="pointer-events-auto group relative inline-flex items-center {{ $initialCount > 0 ? 'sm:pr-4 sm:gap-3' : '' }} p-1.5 rounded-2xl bg-green-950 hover:bg-green-900 text-white ring-1 ring-white/12 shadow-[0_14px_34px_rgba(5,46,22,0.28)] hover:shadow-[0_18px_40px_rgba(5,46,22,0.36)] active:scale-[0.97] transition-[background-color,box-shadow,transform] duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-600 focus-visible:ring-offset-2 focus-visible:ring-offset-stone-50">

            <span class="relative flex items-center justify-center w-11 h-11 rounded-xl bg-white/10 group-hover:bg-white/15 transition-colors shrink-0">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="8" cy="21" r="1"/>
                    <circle cx="19" cy="21" r="1"/>
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                </svg>
            </span>

            {{-- Live Desktop Subtotal (visible when cart has items) --}}
            <span data-floating-cart-summary
                  class="{{ $initialCount > 0 ? 'hidden sm:flex' : 'hidden' }} flex-col text-left leading-tight pr-0.5">
                <span class="text-[11px] font-medium text-green-200/80">Keranjang</span>
                <span data-floating-cart-total class="font-heading text-sm font-bold text-white tabular-nums mt-0.5">
                    {{ $formattedTotal }}
                </span>
            </span>

            {{-- Tangy Citrus Count Badge --}}
            <span data-floating-cart-badge
                  class="{{ $initialCount > 0 ? 'flex' : 'hidden' }} absolute -top-2 -right-2 min-w-[23px] h-[23px] px-1.5 rounded-full bg-orange-500 text-white font-heading text-[11px] font-bold tabular-nums items-center justify-center ring-2 ring-stone-50 shadow-sm">
                {{ $initialCount > 99 ? '99+' : $initialCount }}
            </span>
        </a>
    </div>
@endif
