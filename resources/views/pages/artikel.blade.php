@extends('layouts.app')

@section('title', 'Artikel Edukasi Buah | Fruitify')

@section('content')
@php
    $articles = [
        [
            'topic' => 'Panduan Gizi',
            'title' => '5 Buah Terbaik untuk Menjaga Fokus Saat Mengerjakan Tugas',
            'excerpt' => 'Pisang, apel, dan jeruk mengandung gula alami serta vitamin yang membantu energi tetap stabil tanpa mudah mengantuk.',
            'author' => 'Tim Edukasi Fruitify',
            'date' => '29 Des 2026',
            'read_time' => '3 mnt baca',
        ],
        [
            'topic' => 'Tips Memilih Buah',
            'title' => 'Cara Memilih Apel Malang & Mangga yang Manis dan Segar',
            'excerpt' => 'Kenali ciri kulit buah, aroma di bagian pangkal, dan tingkat kepadatan daging buah sebelum membelinya.',
            'author' => 'Tim Edukasi Fruitify',
            'date' => '24 Des 2026',
            'read_time' => '4 mnt baca',
        ],
        [
            'topic' => 'Hemat Mahasiswa',
            'title' => 'Menyimpan Buah di Kos Tanpa Kulkas Agar Tahan Lebih Lama',
            'excerpt' => 'Tips praktis penyimpanan di suhu ruang memakai wadah berventilasi agar buah tidak cepat memar atau membusuk.',
            'author' => 'Tim Edukasi Fruitify',
            'date' => '18 Des 2026',
            'read_time' => '3 mnt baca',
        ],
    ];
@endphp

<div class="mb-8">
    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-3">
        Edukasi Buah (Preview)
    </span>
    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">Artikel &amp; Panduan Gizi</h1>
    <p class="mt-2 text-base text-gray-600 max-w-2xl">
        Kumpulan artikel edukasi buah segar untuk mahasiswa. Data saat ini masih berupa contoh (dummy).
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($articles as $article)
        <article class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
            <div class="h-40 bg-gradient-to-br from-green-50 via-stone-100 to-orange-50 flex items-center justify-center">
                <svg class="w-12 h-12 text-green-600/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                </svg>
            </div>
            <div class="p-5 flex-1 flex flex-col">
                <span class="inline-flex self-start items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
                    {{ $article['topic'] }}
                </span>
                <h2 class="mt-3 text-lg font-semibold text-gray-900 leading-snug">
                    {{ $article['title'] }}
                </h2>
                <p class="mt-2 text-sm text-gray-600 leading-relaxed flex-1">
                    {{ $article['excerpt'] }}
                </p>
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                    <span>{{ $article['date'] }} · {{ $article['read_time'] }}</span>
                    <a href="{{ route('products.index') }}#katalog" class="font-semibold text-green-600 hover:text-green-700">
                        Lihat Buah &rarr;
                    </a>
                </div>
            </div>
        </article>
    @endforeach
</div>
@endsection
