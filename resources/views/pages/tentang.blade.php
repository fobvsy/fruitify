@extends('layouts.app')

@section('title', 'Tentang Kami — Fruitify')

@section('content')
@php
    $developers = [
        [
            'name' => 'Farrel Fernanda Raditya',
            'role' => 'Autentikasi, Keranjang & Manajemen Pesanan',
            'initials' => 'FF',
        ],
        [
            'name' => 'Syahru Romadhon',
            'role' => 'Katalog Produk, Kategori & UI/UX',
            'initials' => 'SR',
        ],
        [
            'name' => 'Indratama Faturohim',
            'role' => 'Modul Artikel Edukasi Buah',
            'initials' => 'IF',
        ],
    ];
@endphp

<div class="max-w-4xl mx-auto space-y-10">
    <section class="bg-white border border-gray-200 rounded-3xl p-8 sm:p-10 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center gap-6">
            <img src="{{ asset('images/fruitify-logo.png') }}"
                 alt="Logo Fruitify"
                 class="h-24 sm:h-28 w-auto object-contain shrink-0 self-start">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-3">
                    Tentang Fruitify
                </span>
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">
                    Buah segar berkualitas dengan harga ramah kantong mahasiswa.
                </h1>
            </div>
        </div>
        <p class="mt-4 text-base text-gray-600 leading-relaxed">
            <strong>Fruitify</strong> adalah aplikasi web penjualan buah berkualitas sekaligus media edukasi gizi praktis yang dirancang khusus untuk kebutuhan harian mahasiswa. Dibangun menggunakan Laravel, Tailwind CSS, dan standar desain <em>Fresh Orchard — Editorial Edition</em>.
        </p>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 border-t border-gray-100 text-sm">
            <div>
                <p class="font-semibold text-gray-900">Katalog Praktis</p>
                <p class="text-gray-600 mt-0.5">Filter buah, cek stok, dan tambah ke keranjang dalam satu klik.</p>
            </div>
            <div>
                <p class="font-semibold text-gray-900">Transaksi Transparan</p>
                <p class="text-gray-600 mt-0.5">Checkout mudah dengan pantauan status pembayaran dan pengiriman.</p>
            </div>
            <div>
                <p class="font-semibold text-gray-900">Edukasi Gizi</p>
                <p class="text-gray-600 mt-0.5">Tips memilih, menyimpan, dan manfaat buah untuk aktivitas kampus.</p>
            </div>
        </div>
    </section>

    <section>
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight mb-5">Tim Developer</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            @foreach($developers as $dev)
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm flex flex-col items-start">
                    <span class="w-12 h-12 rounded-2xl bg-green-950 text-white font-heading font-bold text-sm flex items-center justify-center mb-4">
                        {{ $dev['initials'] }}
                    </span>
                    <h3 class="text-base font-semibold text-gray-900">{{ $dev['name'] }}</h3>
                    <p class="mt-1 text-sm text-gray-600 leading-relaxed">{{ $dev['role'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('products.index') }}#katalog"
           class="bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-6 py-2.5 shadow-sm transition">
            Jelajahi Katalog Buah
        </a>
        <a href="{{ route('articles.index') }}"
           class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-5 py-2.5 transition">
            Baca Artikel
        </a>
    </div>
</div>
@endsection
