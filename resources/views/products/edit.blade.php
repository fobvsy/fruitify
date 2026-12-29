@extends('layouts.admin')

@section('title', 'Edit Produk — ' . $product->name . ' | Admin Fruitify')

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
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight leading-tight">Edit Produk Buah</h1>
        <p class="mt-2 text-base text-gray-600">Perbarui detail informasi, harga, stok, atau foto untuk <span class="font-semibold text-gray-900">{{ $product->name }}</span>.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 shadow-sm">
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Kategori Buah <span class="text-red-600">*</span>
                </label>
                <select id="category_id" name="category_id"
                        class="w-full bg-white border {{ $errors->has('category_id') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                       class="w-full bg-white border {{ $errors->has('name') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">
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
                        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}"
                               min="0" step="0.01"
                               class="w-full bg-white border {{ $errors->has('price') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl pl-11 pr-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">
                    </div>
                    @error('price')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Stok <span class="text-red-600">*</span>
                    </label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}"
                           min="0"
                           class="w-full bg-white border {{ $errors->has('stock') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">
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
                          class="w-full bg-white border {{ $errors->has('description') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition leading-relaxed">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Gambar Buah
                </label>
                <div class="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-100/70 p-5 transition hover:border-green-400 hover:bg-green-50/40">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <div class="w-32 aspect-[4/3] rounded-xl overflow-hidden border border-gray-200 bg-white shrink-0">
                            @if($product->image)
                                <img id="image-preview" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <img id="image-preview" src="" alt="Preview gambar" class="hidden w-full h-full object-cover">
                                <div id="image-placeholder" class="w-full h-full flex flex-col items-center justify-center text-green-600/45 gap-1">
                                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                    </svg>
                                    <span class="text-[11px] font-medium text-gray-500">Belum ada foto</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 w-full">
                            <label for="image" class="block text-xs font-medium text-gray-600 mb-2">Ganti gambar (opsional)</label>
                            <input type="file" id="image" name="image" accept="image/*"
                                   class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 file:cursor-pointer cursor-pointer">
                            <p class="mt-2 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengganti foto. Format JPG, PNG, atau WebP (maks. 2 MB).</p>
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
                    Kembali
                </a>
                <button type="submit"
                        class="bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 shadow-sm transition cursor-pointer">
                    Simpan Perubahan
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
        const img = document.getElementById('image-preview');
        const placeholder = document.getElementById('image-placeholder');
        if (!input || !img) return;

        input.addEventListener('change', function () {
            const file = input.files && input.files[0];
            if (!file) return;
            img.src = URL.createObjectURL(file);
            img.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        });
    })();
</script>
@endpush
