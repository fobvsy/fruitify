@extends('layouts.admin')

@section('title', 'Kategori Buah — Admin Fruitify')

@section('content')
{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold mb-3">
            Manajemen Katalog
        </span>
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">Daftar Kategori Buah</h1>
        <p class="mt-2 text-base text-gray-600">
            Kelompokkan produk buah agar mudah dicari dan difilter di katalog Fruitify.
        </p>
    </div>
    <a href="{{ route('categories.create') }}"
       class="inline-flex items-center justify-center gap-2 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 shadow-sm transition shrink-0">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
            <path d="M12 5v14M5 12h14"/>
        </svg>
        Tambah Kategori
    </a>
</div>

@if($categories->isNotEmpty())
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
            <span class="font-heading text-base font-semibold text-gray-900">Semua Kategori</span>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                {{ $categories->count() }} kategori
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-green-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-green-800">
                        <th class="px-5 py-3.5 w-14">No</th>
                        <th class="px-5 py-3.5">Nama Kategori</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Jumlah Produk</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($categories as $category)
                        <tr class="hover:bg-green-50/40 transition">
                            <td class="px-5 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-2.5 font-semibold text-gray-900">
                                    <span class="w-2 h-2 rounded-full bg-green-600 shrink-0" aria-hidden="true"></span>
                                    {{ $category->name }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-sm text-gray-600 max-w-md leading-relaxed">
                                {{ $category->description ?? '-' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($category->products_count > 0)
                                    <a href="{{ route('admin.products.index', ['category' => $category->id]) }}"
                                       class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-600 hover:bg-orange-100 transition">
                                        {{ $category->products_count }} produk
                                    </a>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                        0 produk
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                       class="bg-white hover:bg-green-50 text-gray-800 border border-gray-200 text-sm font-medium rounded-xl px-4 py-2 transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')"
                                                class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl px-4 py-2 transition cursor-pointer">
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
    </div>
@else
    <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
        <span class="mx-auto flex items-center justify-center w-14 h-14 rounded-2xl bg-green-50 text-green-600 mb-4">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/>
                <path d="M7 7h.01"/>
            </svg>
        </span>
        <h3 class="text-lg font-semibold text-gray-900">Belum ada kategori buah</h3>
        <p class="mt-1.5 text-sm text-gray-600 max-w-md mx-auto">
            Tambahkan kategori seperti Buah Tropis, Buah Beri, atau Jeruk agar produk buah lebih terorganisir.
        </p>
        <div class="mt-6">
            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center justify-center bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 text-sm shadow-sm transition">
                + Tambah Kategori Pertama
            </a>
        </div>
    </div>
@endif
@endsection
