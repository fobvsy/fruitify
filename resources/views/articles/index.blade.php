@extends('layouts.app')

@section('title', 'Artikel Edukasi Buah — Fruitify')

@section('content')
{{-- Page Header --}}
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-3">
            <span class="w-1.5 h-1.5 rounded-full bg-green-600" aria-hidden="true"></span>
            Edukasi &amp; Panduan Gizi
        </span>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">
            Artikel Edukasi Buah
        </h1>
        <p class="mt-2 text-base text-gray-600 max-w-2xl leading-relaxed">
            Panduan memilih jenis buah berkualitas, mengenal kandungan gizi, dan tips menjaga kesegaran buah untuk mahasiswa — langsung terhubung ke katalog produk Fruitify.
        </p>
    </div>

    @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.articles.index') }}"
           class="inline-flex self-start md:self-auto items-center gap-2 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-5 py-2.5 shadow-sm transition shrink-0">
            Kelola Artikel Admin
        </a>
    @endif
</div>

{{-- Editorial Banner + Floating White Card (DESIGN.md Section 4.6) --}}
@if($featuredArticle && ! $hasActiveFilter)
    <section class="relative rounded-3xl overflow-hidden min-h-[380px] sm:min-h-[440px] flex items-center justify-center p-5 sm:p-10 mb-10 border border-gray-200 shadow-sm">
        @if($featuredArticle->thumbnail)
            <img src="{{ asset('storage/' . $featuredArticle->thumbnail) }}"
                 alt="{{ $featuredArticle->title }}"
                 class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-green-950/55" aria-hidden="true"></div>
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-green-950 via-green-900 to-green-800" aria-hidden="true"></div>
            <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-green-500/20 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-orange-500/20 blur-3xl" aria-hidden="true"></div>
        @endif

        <div class="relative z-10 bg-white rounded-2xl p-6 sm:p-8 max-w-xl w-full shadow-xl">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                    Sorotan · {{ $featuredArticle->topic }}
                </span>
                <span class="text-xs text-gray-500">
                    {{ $featuredArticle->display_date }} · {{ $featuredArticle->read_time_minutes }} mnt baca
                </span>
            </div>

            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight leading-snug">
                {{ $featuredArticle->title }}
            </h2>

            <p class="mt-3 text-sm sm:text-base text-gray-600 leading-relaxed line-clamp-3">
                {{ $featuredArticle->summary_excerpt }}
            </p>

            <div class="mt-5 pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-xs text-gray-500">
                    <span class="font-semibold text-gray-800">{{ $featuredArticle->author?->name ?? 'Tim Edukasi Fruitify' }}</span>
                    @if($featuredArticle->products->isNotEmpty())
                        <span class="mx-1.5">&middot;</span>
                        <span class="text-orange-600 font-semibold">{{ $featuredArticle->products->count() }} rekomendasi buah</span>
                    @endif
                </div>
                <a href="{{ route('articles.show', $featuredArticle->slug) }}"
                   class="inline-flex items-center justify-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-6 py-2.5 shadow-sm transition shrink-0">
                    Baca Artikel
                </a>
            </div>
        </div>
    </section>
@endif

{{-- Search & Topic Filter Bar --}}
<div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm mb-8 space-y-4">
    <form action="{{ route('articles.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        @if($activeTopic && $activeTopic !== 'all')
            <input type="hidden" name="topic" value="{{ $activeTopic }}">
        @endif
        <div class="relative flex-1">
            <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.3-4.3"/>
            </svg>
            <input type="search" name="q" value="{{ request('q') }}"
                   placeholder="Cari panduan buah, vitamin, atau tips memilih buah..."
                   class="w-full bg-stone-50 border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500 transition">
        </div>
        <div class="flex items-center gap-2">
            <button type="submit"
                    class="flex-1 sm:flex-none bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-6 py-2.5 shadow-sm transition cursor-pointer">
                Cari
            </button>
            @if($hasActiveFilter)
                <a href="{{ route('articles.index') }}"
                   class="bg-white hover:bg-green-50 text-gray-700 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2.5 transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('articles.index', request()->filled('q') ? ['q' => request('q')] : []) }}"
           class="px-3.5 py-1.5 rounded-full text-xs transition {{ ($activeTopic === 'all' || ! $activeTopic) ? 'bg-green-600 text-white font-semibold' : 'bg-stone-50 text-gray-700 border border-gray-200 hover:bg-green-50 hover:text-green-700 font-medium' }}">
            Semua Topik
        </a>
        @foreach($topics as $topic)
            <a href="{{ route('articles.index', array_filter(['topic' => $topic, 'q' => request('q')])) }}"
               class="px-3.5 py-1.5 rounded-full text-xs transition {{ $activeTopic === $topic ? 'bg-green-600 text-white font-semibold' : 'bg-stone-50 text-gray-700 border border-gray-200 hover:bg-green-50 hover:text-green-700 font-medium' }}">
                {{ $topic }}
            </a>
        @endforeach
    </div>
</div>

{{-- 3-Column Article Cards --}}
@if($articles->isNotEmpty())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($articles as $article)
            <article class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <a href="{{ route('articles.show', $article->slug) }}" class="block relative aspect-[16/10] bg-gray-100 overflow-hidden">
                    @if($article->thumbnail)
                        <img src="{{ asset('storage/' . $article->thumbnail) }}"
                             alt="{{ $article->title }}"
                             class="w-full h-full object-cover hover:scale-[1.02] transition duration-300">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-green-50 via-stone-100 to-orange-50 flex flex-col items-center justify-center text-green-600/55 gap-2">
                            <svg class="w-11 h-11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                            </svg>
                            <span class="text-xs font-medium text-green-700/70">{{ $article->topic }}</span>
                        </div>
                    @endif
                </a>

                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
                            {{ $article->topic }}
                        </span>
                        <span class="text-xs text-gray-500">{{ $article->read_time_minutes }} mnt baca</span>
                    </div>

                    <h3 class="mt-3 text-lg font-semibold text-gray-900 leading-snug">
                        <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-green-600 transition">
                            {{ $article->title }}
                        </a>
                    </h3>

                    <p class="mt-2 text-sm text-gray-600 leading-relaxed line-clamp-3 flex-1">
                        {{ $article->summary_excerpt }}
                    </p>

                    @if($article->products->isNotEmpty())
                        <div class="mt-4 flex flex-wrap items-center gap-1.5">
                            <span class="text-[11px] font-medium text-gray-400">Buah terkait:</span>
                            @foreach($article->products->take(2) as $product)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-orange-50 text-orange-600">
                                    {{ \Illuminate\Support\Str::limit($product->name, 20) }}
                                </span>
                            @endforeach
                            @if($article->products->count() > 2)
                                <span class="text-[11px] font-medium text-gray-500">+{{ $article->products->count() - 2 }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="mt-4 pt-3.5 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                        <span>{{ $article->display_date }}</span>
                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="font-semibold text-green-600 hover:text-green-700 transition">
                            Baca Artikel &rarr;
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    @if($articles->hasPages())
        <div class="mt-10">
            {{ $articles->links() }}
        </div>
    @endif
@else
    <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
        <span class="mx-auto flex items-center justify-center w-14 h-14 rounded-2xl bg-green-50 text-green-600 mb-4">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
        </span>
        <h3 class="text-lg font-semibold text-gray-900">
            {{ $hasActiveFilter ? 'Artikel tidak ditemukan' : 'Belum ada artikel edukasi' }}
        </h3>
        <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
            {{ $hasActiveFilter ? 'Coba ubah kata kunci pencarian atau pilih topik edukasi lainnya.' : 'Panduan gizi dan tips memilih buah segar sedang disiapkan oleh tim Fruitify.' }}
        </p>
        @if($hasActiveFilter)
            <div class="mt-5">
                <a href="{{ route('articles.index') }}"
                   class="inline-flex bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-5 py-2.5 transition">
                    Reset Filter
                </a>
            </div>
        @endif
    </div>
@endif
@endsection
