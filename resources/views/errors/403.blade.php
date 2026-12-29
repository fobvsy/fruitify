@extends('layouts.app')

@section('title', 'Akses Ditolak — Fruitify')

@section('content')
<div class="max-w-lg mx-auto my-10 bg-white border border-gray-200 rounded-2xl p-10 text-center shadow-sm">
    <span class="mx-auto flex items-center justify-center w-14 h-14 rounded-2xl bg-red-50 text-red-600 mb-5">
        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
    </span>
    <p class="text-xs font-semibold uppercase tracking-wider text-orange-500 mb-2">Error 403</p>
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Akses Ditolak</h1>
    <p class="mt-3 text-sm sm:text-base text-gray-600 leading-relaxed">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
    </p>
    <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
        <a href="{{ route('products.index') }}"
           class="w-full sm:w-auto bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 text-sm shadow-sm transition">
            Kembali ke Katalog
        </a>
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="w-full sm:w-auto bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 text-sm transition">
                    Dashboard Admin
                </a>
            @else
                <a href="{{ route('orders.index') }}"
                   class="w-full sm:w-auto bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 text-sm transition">
                    Pesanan Saya
                </a>
            @endif
        @endauth
    </div>
</div>
@endsection
