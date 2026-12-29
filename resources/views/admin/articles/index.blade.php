@extends('layouts.admin')

@section('title', 'Artikel Edukasi | Admin Fruitify')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-2">
            Modul Edukasi Buah
        </span>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Artikel Edukasi</h1>
        <p class="mt-1 text-sm text-gray-600">
            Kelola panduan jenis buah berkualitas, kandungan gizi, tips pemilihan buah, dan rekomendasi produk terkait.
        </p>
    </div>
    <div class="flex items-center gap-2.5 shrink-0">
        <a href="{{ route('articles.index') }}" target="_blank"
           class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2.5 transition">
            Lihat Halaman Publik
        </a>
        <a href="{{ route('admin.articles.create') }}"
           class="inline-flex items-center gap-1.5 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-5 py-2.5 shadow-sm transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tulis Artikel
        </a>
    </div>
</div>

{{-- 4-Column Summary --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Artikel</p>
        <p class="mt-1.5 font-heading text-2xl font-bold text-gray-900">{{ $summary['all'] }}</p>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Dipublikasikan</p>
        <p class="mt-1.5 font-heading text-2xl font-bold text-green-700">{{ $summary['published'] }}</p>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Draft</p>
        <p class="mt-1.5 font-heading text-2xl font-bold text-amber-600">{{ $summary['draft'] }}</p>
    </div>
    <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Terhubung Produk</p>
        <p class="mt-1.5 font-heading text-2xl font-bold text-orange-500">{{ $summary['linked'] }}</p>
    </div>
</div>

{{-- Filter Bar --}}
<form action="{{ route('admin.articles.index') }}" method="GET"
      class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm mb-6 grid grid-cols-1 sm:grid-cols-12 gap-3">
    <div class="sm:col-span-5 relative">
        <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="11" cy="11" r="8"/>
            <path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="search" name="q" value="{{ request('q') }}"
               placeholder="Cari judul, topik, atau ringkasan..."
               class="w-full bg-stone-50 border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500 transition">
    </div>

    <select name="topic" aria-label="Filter topik"
            class="sm:col-span-3 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
        <option value="all">Semua Topik</option>
        @foreach($topics as $topic)
            <option value="{{ $topic }}" {{ request('topic') === $topic ? 'selected' : '' }}>{{ $topic }}</option>
        @endforeach
    </select>

    <select name="status" aria-label="Filter status"
            class="sm:col-span-2 bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
        <option value="">Semua Status</option>
        @foreach($statuses as $key => $label)
            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>

    <div class="sm:col-span-2 flex items-center gap-2">
        <button type="submit"
                class="flex-1 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold rounded-xl px-4 py-2.5 shadow-sm transition cursor-pointer">
            Filter
        </button>
        @if(request()->filled('q') || (request()->filled('topic') && request('topic') !== 'all') || request()->filled('status'))
            <a href="{{ route('admin.articles.index') }}"
               title="Reset Filter"
               class="inline-flex items-center justify-center px-3 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-100 transition">
                &times;
            </a>
        @endif
    </div>
</form>

@if($articles->isNotEmpty())
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
            <span class="font-heading text-base font-semibold text-gray-900">Daftar Artikel Edukasi</span>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                {{ $articles->total() }} artikel
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-green-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-green-800">
                        <th class="px-4 py-3.5 w-12">No</th>
                        <th class="px-4 py-3.5">Artikel</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Topik</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Buah Terkait</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3.5 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($articles as $article)
                        <tr class="hover:bg-green-50/40 transition">
                            <td class="px-4 py-3.5 text-sm text-gray-500">
                                {{ $articles->firstItem() + $loop->index }}
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3 min-w-[220px] max-w-md">
                                    <div class="w-14 h-11 rounded-xl overflow-hidden bg-gray-100 border border-gray-200/70 shrink-0">
                                        @if($article->thumbnail)
                                            <img src="{{ asset('storage/' . $article->thumbnail) }}"
                                                 alt="{{ $article->title }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-green-50 text-green-600/60">
                                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.articles.edit', $article) }}"
                                           class="block text-sm font-semibold text-gray-900 hover:text-green-600 line-clamp-1 transition"
                                           title="{{ $article->title }}">
                                            {{ $article->title }}
                                        </a>
                                        <p class="text-xs text-gray-500 mt-0.5 truncate">
                                            {{ $article->display_date }} &middot; {{ $article->read_time_minutes }} mnt baca
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
                                    {{ $article->topic }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($article->products->isNotEmpty())
                                    <span title="{{ $article->products->pluck('name')->join(', ') }}"
                                          class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-600 cursor-help">
                                        {{ $article->products->count() }} buah
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">Belum ada</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="{{ $article->status_badge_class }} px-2.5 py-1 rounded-full text-xs font-semibold">
                                    {{ $article->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('articles.show', $article->slug) }}" target="_blank"
                                       title="Pratinjau artikel"
                                       aria-label="Pratinjau {{ $article->title }}"
                                       class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white hover:bg-gray-100 text-gray-600 hover:text-gray-900 border border-gray-200 transition">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                       class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-xs font-medium rounded-xl px-3 py-1.5 transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus artikel {{ addslashes($article->title) }}?')"
                                                class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl px-3 py-1.5 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
@else
    <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
        <span class="mx-auto flex items-center justify-center w-14 h-14 rounded-2xl bg-green-50 text-green-600 mb-4">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
        </span>
        <h3 class="text-lg font-semibold text-gray-900">Belum ada artikel edukasi</h3>
        <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
            Mulai tulis panduan memilih buah segar, kandungan gizi, dan tautkan produk rekomendasi dari katalog.
        </p>
        <div class="mt-6">
            <a href="{{ route('admin.articles.create') }}"
               class="inline-flex items-center justify-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 text-sm shadow-sm transition">
                + Tulis Artikel Pertama
            </a>
        </div>
    </div>
@endif
@endsection
