@extends('layouts.admin')

@section('title', 'Edit Artikel — ' . $article->title . ' | Admin Fruitify')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('admin.articles.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-green-600 transition mb-4">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6"/>
        </svg>
        Kembali ke Daftar Artikel
    </a>

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Edit Artikel Edukasi</h1>
            <p class="mt-1.5 text-sm text-gray-600">
                Perbarui isi panduan, informasi gizi, tips pemilihan buah, atau produk terkait untuk <span class="font-semibold text-gray-900">{{ $article->title }}</span>.
            </p>
        </div>
        <a href="{{ route('articles.show', $article->slug) }}" target="_blank"
           class="inline-flex self-start sm:self-auto items-center gap-1.5 bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-xs font-semibold rounded-xl px-4 py-2 transition shrink-0">
            Lihat Pratinjau &rarr;
        </a>
    </div>

    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.articles._form')
    </form>
</div>
@endsection
