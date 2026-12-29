@extends('layouts.admin')

@section('title', 'Tambah Produk Buah — Admin Fruitify')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('admin.products.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 hover:text-green-600 transition mb-4">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m15 18-6-6 6-6"/>
        </svg>
        Kembali ke Daftar Produk
    </a>

    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">Tambah Produk Buah</h1>
        <p class="mt-2 text-base text-gray-600">Lengkapi informasi buah segar yang akan ditampilkan di katalog Fruitify.</p>
    </div>

    @if($categories->isEmpty())
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-4">
            <div class="text-sm">
                <p class="font-semibold">Belum ada kategori buah.</p>
                <p class="mt-0.5 text-amber-700">Buat minimal satu kategori terlebih dahulu sebelum menambahkan produk.</p>
            </div>
            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center justify-center bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold rounded-xl px-4 py-2 transition shrink-0">
                + Tambah Kategori
            </a>
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 shadow-sm">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Kategori Buah <span class="text-red-600">*</span>
                </label>
                <select id="category_id" name="category_id"
                        class="w-full bg-white border {{ $errors->has('category_id') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama Buah <span class="text-red-600">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="Contoh: Apel Malang Segar"
                       class="w-full bg-white border {{ $errors->has('name') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                @error('name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Harga (Rp) <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-medium text-gray-500 pointer-events-none">Rp</span>
                        <input type="number" id="price" name="price" value="{{ old('price') }}"
                               min="0" step="0.01" placeholder="15000"
                               class="w-full bg-white border {{ $errors->has('price') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl pl-11 pr-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                    </div>
                    @error('price')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Stok <span class="text-red-600">*</span>
                    </label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}"
                           min="0" placeholder="0"
                           class="w-full bg-white border {{ $errors->has('stock') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                    @error('stock')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Deskripsi
                </label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Tuliskan asal buah, rasa, dan ringkasan manfaat gizinya..."
                          class="w-full bg-white border {{ $errors->has('description') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition leading-relaxed">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Gambar Buah
                </label>
                <div class="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-100/70 p-5 transition hover:border-green-400 hover:bg-green-50/40">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <div id="image-preview-wrap" class="hidden w-32 aspect-[4/3] rounded-xl overflow-hidden border border-gray-200 bg-white shrink-0">
                            <img id="image-preview" src="" alt="Preview gambar" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 w-full">
                            <input type="file" id="image" name="image" accept="image/*"
                                   class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 file:cursor-pointer cursor-pointer">
                            <p class="mt-2 text-xs text-gray-500">Format JPG, PNG, atau WebP. Maksimal 2 MB. Rasio terbaik 4:3.</p>
                        </div>
                    </div>
                </div>
                @error('image')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                <a href="{{ route('admin.products.index') }}"
                   class="text-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 transition">
                    Batal
                </a>
                <button type="submit"
                        class="bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 shadow-sm transition cursor-pointer">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('image');
        const wrap = document.getElementById('image-preview-wrap');
        const img = document.getElementById('image-preview');
        if (!input || !wrap || !img) return;

        input.addEventListener('change', function () {
            const file = input.files && input.files[0];
            if (!file) {
                wrap.classList.add('hidden');
                img.src = '';
                return;
            }
            img.src = URL.createObjectURL(file);
            wrap.classList.remove('hidden');
        });
    })();
</script>
@endpush
