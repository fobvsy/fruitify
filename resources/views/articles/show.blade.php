@extends('layouts.app')

@section('title', $article->title . ' — Edukasi Fruitify')

@section('content')
{{-- Comfortable Reading Container (DESIGN.md Section 5.D: max-w-3xl mx-auto) --}}
<article class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between gap-3 mb-6">
        <a href="{{ route('articles.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-green-600 transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            Kembali ke Artikel Edukasi
        </a>

        @if(auth()->check() && auth()->user()->isAdmin())
            <a href="{{ route('admin.articles.edit', $article) }}"
               class="inline-flex items-center gap-1.5 bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-xs font-semibold rounded-xl px-3.5 py-2 transition">
                Edit Artikel
            </a>
        @endif
    </div>

    @if(! $article->isPublished())
        <div class="mb-6 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl px-4 py-3 text-sm font-medium">
            Mode Pratinjau Admin — Artikel ini masih berstatus <strong>Draft</strong> dan belum tampil untuk publik.
        </div>
    @endif

    {{-- Header --}}
    <header class="mb-8">
        <div class="flex flex-wrap items-center gap-2.5 mb-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                {{ $article->topic }}
            </span>
            <span class="text-xs sm:text-sm text-gray-500">{{ $article->display_date }}</span>
            <span class="text-gray-300">&middot;</span>
            <span class="text-xs sm:text-sm text-gray-500">{{ $article->read_time_minutes }} menit baca</span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">
            {{ $article->title }}
        </h1>

        @if($article->excerpt)
            <p class="mt-4 text-base sm:text-lg text-gray-600 leading-relaxed">
                {{ $article->excerpt }}
            </p>
        @endif

        <div class="mt-6 pt-5 border-t border-gray-200 flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-green-950 text-white font-heading text-xs font-bold flex items-center justify-center uppercase shrink-0">
                {{ \Illuminate\Support\Str::substr($article->author?->name ?? 'FR', 0, 2) }}
            </span>
            <div>
                <p class="text-sm font-semibold text-gray-900">{{ $article->author?->name ?? 'Tim Edukasi Fruitify' }}</p>
                <p class="text-xs text-gray-500">Panduan Buah Segar &amp; Gizi Mahasiswa</p>
            </div>
        </div>
    </header>

    {{-- Cover Image --}}
    @if($article->thumbnail)
        <div class="mb-8 rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 aspect-[16/9]">
            <img src="{{ asset('storage/' . $article->thumbnail) }}"
                 alt="{{ $article->title }}"
                 class="w-full h-full object-cover">
        </div>
    @endif

    {{-- Structured Guides: Jenis Buah, Kandungan Gizi, Tips Pemilihan --}}
    @if($article->fruit_guide || !empty($article->nutrition_items) || !empty($article->selection_tip_items))
        <div class="space-y-5 mb-8">
            @if($article->fruit_guide)
                <section class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-9 h-9 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                            </svg>
                        </span>
                        <h2 class="font-heading text-lg font-bold text-gray-900">Panduan Jenis Buah Berkualitas</h2>
                    </div>
                    <p class="text-base text-gray-600 leading-relaxed whitespace-pre-line">{{ $article->fruit_guide }}</p>
                </section>
            @endif

            @if(!empty($article->nutrition_items))
                <section class="bg-green-50 border border-green-100 rounded-2xl p-6">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <span class="w-9 h-9 rounded-xl bg-white text-green-600 flex items-center justify-center shadow-xs shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                            </svg>
                        </span>
                        <h2 class="font-heading text-lg font-bold text-gray-900">Kandungan Gizi Utama</h2>
                    </div>
                    <ul class="space-y-2.5">
                        @foreach($article->nutrition_items as $item)
                            @php
                                $parts = explode(':', $item, 2);
                            @endphp
                            <li class="flex items-start gap-2.5 text-sm sm:text-base text-gray-700 leading-relaxed">
                                <span class="w-2 h-2 rounded-full bg-green-600 mt-2 shrink-0" aria-hidden="true"></span>
                                <span>
                                    @if(count($parts) === 2)
                                        <strong class="font-semibold text-gray-900">{{ trim($parts[0]) }}:</strong> {{ trim($parts[1]) }}
                                    @else
                                        {{ $item }}
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if(!empty($article->selection_tip_items))
                <section class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <span class="w-9 h-9 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <path d="m9 11 3 3L22 4"/>
                            </svg>
                        </span>
                        <h2 class="font-heading text-lg font-bold text-gray-900">Tips Pemilihan Buah Segar</h2>
                    </div>
                    <ul class="space-y-2.5">
                        @foreach($article->selection_tip_items as $tip)
                            <li class="flex items-start gap-2.5 text-sm sm:text-base text-gray-700 leading-relaxed">
                                <svg class="w-5 h-5 text-green-600 mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12 5 5L20 7"/>
                                </svg>
                                <span>{{ $tip }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    @endif

    {{-- Full Article Body --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 shadow-sm">
        <div class="space-y-4 text-base text-gray-700 leading-relaxed">
            @foreach(preg_split('/\R{2,}/', trim($article->content)) ?: [$article->content] as $paragraph)
                @if(trim($paragraph) !== '')
                    <p class="whitespace-pre-line">{{ trim($paragraph) }}</p>
                @endif
            @endforeach
        </div>
    </div>
</article>

{{-- Rekomendasi Buah Terkait (DESIGN.md Section 5.D: Nested Product Card terhubung ke katalog) --}}
@if($recommendedProducts->isNotEmpty())
    <section class="max-w-5xl mx-auto mt-14 pt-10 border-t border-gray-200">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 text-orange-600 text-xs font-semibold mb-2">
                    Langsung dari Katalog
                </span>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">
                    Rekomendasi Buah Terkait
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    {{ $usingFallbackProducts ? 'Pilihan buah segar tersedia di katalog Fruitify yang bisa langsung kamu pesan.' : 'Buah segar pilihan yang dibahas pada panduan ini — bisa langsung masuk ke keranjang belanjamu.' }}
                </p>
            </div>
            <a href="{{ route('fruits.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-green-600 hover:text-green-700 transition shrink-0">
                Lihat Semua Buah &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6">
            @foreach($recommendedProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
@endif

{{-- Related Articles --}}
@if($relatedArticles->isNotEmpty())
    <section class="max-w-5xl mx-auto mt-14 pt-10 border-t border-gray-200">
        <div class="flex items-center justify-between gap-3 mb-6">
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Artikel Edukasi Lainnya</h2>
            <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-green-600 hover:text-green-700 transition">
                Semua Artikel &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedArticles as $item)
                <article class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col">
                    <span class="inline-flex self-start items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
                        {{ $item->topic }}
                    </span>
                    <h3 class="mt-3 text-base font-semibold text-gray-900 leading-snug">
                        <a href="{{ route('articles.show', $item->slug) }}" class="hover:text-green-600 transition">
                            {{ $item->title }}
                        </a>
                    </h3>
                    <p class="mt-2 text-sm text-gray-600 line-clamp-2 flex-1">{{ $item->summary_excerpt }}</p>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>{{ $item->display_date }}</span>
                        <a href="{{ route('articles.show', $item->slug) }}" class="font-semibold text-green-600 hover:text-green-700">
                            Baca &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
@endsection
