@extends('layouts.admin')

@section('title', 'Tambah Kategori Buah — Admin Fruitify')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('categories.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-green-600 transition mb-4">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6"/>
        </svg>
        Kembali ke Daftar Kategori
    </a>

    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">Tambah Kategori Buah</h1>
        <p class="mt-2 text-base text-gray-600">Buat kategori baru untuk mengelompokkan produk buah di Fruitify.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 shadow-sm">
        <form action="{{ route('categories.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama Kategori <span class="text-red-600">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="Contoh: Buah Tropis"
                       class="w-full bg-white border {{ $errors->has('name') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                @error('name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Deskripsi
                </label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Masukkan deskripsi singkat kategori buah..."
                          class="w-full bg-white border {{ $errors->has('description') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition leading-relaxed">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                <a href="{{ route('categories.index') }}"
                   class="text-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 transition">
                    Batal
                </a>
                <button type="submit"
                        class="bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 shadow-sm transition cursor-pointer">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
