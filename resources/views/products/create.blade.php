@extends('layouts.app')

@section('content')

<h2>Tambah Produk Buah</h2>

<form action="{{ route('products.store') }}" method="POST"
      enctype="multipart/form-data">
    @csrf

    <label>Kategori Buah</label>
    <select name="category_id">
        <option value="">-- Pilih Kategori --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Nama Buah</label>
    <input type="text" name="name" value="{{ old('name') }}"
           placeholder="Contoh: Apel">

    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Harga (Rp)</label>
    <input type="number" name="price" value="{{ old('price') }}"
           min="0" step="0.01">

    @error('price')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Stok</label>
    <input type="number" name="stock" value="{{ old('stock', 0) }}"
           min="0">

    @error('stock')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Deskripsi</label>
    <textarea name="description" rows="4">{{ old('description') }}</textarea>

    @error('description')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Gambar Buah</label>
    <input type="file" name="image" accept="image/*">

    @error('image')
        <div class="error">{{ $message }}</div>
    @enderror

    <button type="submit">Simpan Produk</button>
    <a href="{{ route('products.index') }}">Kembali</a>
</form>

@endsection
