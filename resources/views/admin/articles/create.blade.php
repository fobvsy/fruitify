@extends('layouts.admin')

@section('title', 'Tulis Artikel Edukasi — Admin Fruitify')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('admin.articles.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-green-600 transition mb-4">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6"/>
        </svg>
        Kembali ke Daftar Artikel
    </a>

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Tulis Artikel Edukasi</h1>
        <p class="mt-1.5 text-sm text-gray-600">
            Susun panduan jenis buah berkualitas, kandungan gizi, tips pemilihan buah, dan pilih produk rekomendasi terkait.
        </p>
    </div>

    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.articles._form')
    </form>
</div>
@endsection
