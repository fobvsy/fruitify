@php
    $isEdit = isset($article);
    $currentProductIds = collect(old('product_ids', $selectedProductIds ?? []))->map(fn ($id) => (int) $id)->all();
@endphp

<div class="space-y-6">
    {{-- Informasi Utama --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-5">
        <div>
            <h2 class="font-heading text-lg font-bold text-gray-900">Informasi Utama Artikel</h2>
            <p class="text-xs text-gray-500 mt-0.5">Judul, topik edukasi, status publikasi, dan ringkasan untuk halaman daftar artikel.</p>
        </div>

        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">
                Judul Artikel <span class="text-red-600">*</span>
            </label>
            <input type="text" id="title" name="title"
                   value="{{ old('title', $isEdit ? $article->title : '') }}"
                   placeholder="Contoh: Panduan Memilih Apel Malang Segar & Kandungan Gizinya"
                   class="w-full bg-white border {{ $errors->has('title') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
            @error('title')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="topic" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Topik Edukasi <span class="text-red-600">*</span>
                </label>
                <select id="topic" name="topic"
                        class="w-full bg-white border {{ $errors->has('topic') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">
                    <option value="">-- Pilih Topik --</option>
                    @foreach($topics as $topic)
                        <option value="{{ $topic }}" {{ old('topic', $isEdit ? $article->topic : '') === $topic ? 'selected' : '' }}>
                            {{ $topic }}
                        </option>
                    @endforeach
                </select>
                @error('topic')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Status Publikasi <span class="text-red-600">*</span>
                </label>
                <select id="status" name="status"
                        class="w-full bg-white border {{ $errors->has('status') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 transition">
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $isEdit ? $article->status : 'published') === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1.5">
                Ringkasan Singkat
            </label>
            <textarea id="excerpt" name="excerpt" rows="2"
                      placeholder="Ringkasan 1-2 kalimat yang tampil di kartu artikel dan sorotan edukasi..."
                      class="w-full bg-white border {{ $errors->has('excerpt') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition leading-relaxed">{{ old('excerpt', $isEdit ? $article->excerpt : '') }}</textarea>
            @error('excerpt')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1.5">
                Gambar Sampul Artikel
            </label>
            <div class="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-100/70 p-5 transition hover:border-green-400 hover:bg-green-50/40">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <div id="thumbnail-preview-wrap" class="{{ ($isEdit && $article->thumbnail) ? '' : 'hidden' }} w-32 aspect-[4/3] rounded-xl overflow-hidden border border-gray-200 bg-white shrink-0">
                        <img id="thumbnail-preview"
                             src="{{ ($isEdit && $article->thumbnail) ? asset('storage/' . $article->thumbnail) : '' }}"
                             alt="Preview sampul artikel"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 w-full space-y-2">
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                               class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 file:cursor-pointer cursor-pointer">
                        <p class="text-xs text-gray-500">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                        @if($isEdit && $article->thumbnail)
                            <label class="inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer pt-1">
                                <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                <span>Hapus gambar sampul saat ini</span>
                            </label>
                        @endif
                    </div>
                </div>
            </div>
            @error('thumbnail')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Konten Edukasi Terstruktur --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-5">
        <div>
            <h2 class="font-heading text-lg font-bold text-gray-900">Konten Panduan, Gizi &amp; Tips Pemilihan</h2>
            <p class="text-xs text-gray-500 mt-0.5">Bagian terstruktur ini akan ditampilkan dalam kartu edukasi yang mudah dipindai oleh mahasiswa.</p>
        </div>

        <div>
            <label for="fruit_guide" class="block text-sm font-medium text-gray-700 mb-1.5">
                Panduan Jenis Buah Berkualitas
            </label>
            <textarea id="fruit_guide" name="fruit_guide" rows="3"
                      placeholder="Jelaskan karakteristik jenis/varietas buah berkualitas tinggi, rasa khas, serta waktu konsumsi terbaik..."
                      class="w-full bg-white border {{ $errors->has('fruit_guide') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition leading-relaxed">{{ old('fruit_guide', $isEdit ? $article->fruit_guide : '') }}</textarea>
            @error('fruit_guide')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div>
                <label for="nutrition_info" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Kandungan Gizi Utama
                </label>
                <textarea id="nutrition_info" name="nutrition_info" rows="5"
                          placeholder="Tulis 1 poin per baris, contoh:&#10;Vitamin C (53 mg): Menjaga daya tahan tubuh&#10;Serat Pangan (2,4 g): Melancarkan pencernaan&#10;Kalium (358 mg): Membantu fokus & energi harian"
                          class="w-full bg-white border {{ $errors->has('nutrition_info') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition leading-relaxed">{{ old('nutrition_info', $isEdit ? $article->nutrition_info : '') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Pisahkan tiap poin gizi dengan baris baru (Enter).</p>
                @error('nutrition_info')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="selection_tips" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Tips Pemilihan Buah Segar
                </label>
                <textarea id="selection_tips" name="selection_tips" rows="5"
                          placeholder="Tulis 1 tips per baris, contoh:&#10;Pilih kulit buah yang cerah, kencang, dan tanpa memar&#10;Cium aroma manis alami di bagian pangkal buah&#10;Pastikan bobot buah terasa padat saat dipegang"
                          class="w-full bg-white border {{ $errors->has('selection_tips') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition leading-relaxed">{{ old('selection_tips', $isEdit ? $article->selection_tips : '') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Setiap baris akan ditampilkan sebagai checklist praktis.</p>
                @error('selection_tips')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 mb-1.5">
                Isi Artikel Lengkap <span class="text-red-600">*</span>
            </label>
            <textarea id="content" name="content" rows="8"
                      placeholder="Tuliskan pembahasan lengkap panduan buah, manfaat bagi mahasiswa, dan cara penyajian/penyimpanan..."
                      class="w-full bg-white border {{ $errors->has('content') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition leading-relaxed">{{ old('content', $isEdit ? $article->content : '') }}</textarea>
            @error('content')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Rekomendasi Produk Buah Terkait --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-heading text-lg font-bold text-gray-900">Rekomendasi Produk Buah Terkait</h2>
                <p class="text-xs text-gray-500 mt-0.5">Pilih buah dari katalog yang akan ditampilkan di bagian bawah halaman detail artikel.</p>
            </div>
            <span class="inline-flex self-start sm:self-auto items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-600">
                Terhubung Katalog
            </span>
        </div>

        @if($products->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-80 overflow-y-auto pr-1">
                @foreach($products as $product)
                    @php
                        $checked = in_array($product->id, $currentProductIds, true);
                    @endphp
                    <label class="flex items-center gap-3 p-3 rounded-xl border {{ $checked ? 'border-green-500 bg-green-50/50' : 'border-gray-200 bg-white hover:bg-stone-50' }} cursor-pointer transition">
                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                               {{ $checked ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500 shrink-0">
                        <div class="w-11 h-11 rounded-lg bg-gray-100 overflow-hidden shrink-0">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-green-600/50">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500 truncate">
                                {{ $product->category->name }} · Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </label>
                @endforeach
            </div>
        @else
            <div class="rounded-xl bg-stone-50 border border-gray-200 p-4 text-sm text-gray-600">
                Belum ada produk di katalog. <a href="{{ route('products.create') }}" class="font-semibold text-green-600 hover:underline">Tambah produk buah</a> terlebih dahulu untuk menautkan rekomendasi.
            </div>
        @endif

        @error('product_ids')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
        @error('product_ids.*')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Action Bar --}}
    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
        <a href="{{ route('admin.articles.index') }}"
           class="text-center bg-white hover:bg-green-50 text-gray-800 border border-gray-200 font-medium rounded-xl px-5 py-2.5 transition">
            Batal
        </a>
        <button type="submit"
                class="bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-2.5 shadow-sm transition cursor-pointer">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Artikel' }}
        </button>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('thumbnail');
        const wrap = document.getElementById('thumbnail-preview-wrap');
        const img = document.getElementById('thumbnail-preview');
        if (!input || !wrap || !img) return;

        input.addEventListener('change', function () {
            const file = input.files && input.files[0];
            if (!file) return;
            img.src = URL.createObjectURL(file);
            wrap.classList.remove('hidden');
        });
    })();
</script>
@endpush
