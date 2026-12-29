@extends('layouts.app')

@section('content')

<h2>Edit Produk Buah</h2>

<form action="{{ route('products.update', $product->id) }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Kategori Buah</label>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Nama Buah</label>
    <input type="text" name="name"
           value="{{ old('name', $product->name) }}">

    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Harga (Rp)</label>
    <input type="number" name="price"
           value="{{ old('price', $product->price) }}"
           min="0" step="0.01">

    @error('price')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Stok</label>
    <input type="number" name="stock"
           value="{{ old('stock', $product->stock) }}"
           min="0">

    @error('stock')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Deskripsi</label>
    <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>

    @error('description')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Gambar Buah Saat Ini</label>

    @if($product->image)
        <br>
        <img src="{{ asset('storage/' . $product->image) }}"
             width="120" alt="{{ $product->name }}">
    @else
        <p>Belum ada gambar.</p>
    @endif

    <label>Ganti Gambar (Opsional)</label>
    <input type="file" name="image" accept="image/*">

    @error('image')
        <div class="error">{{ $message }}</div>
    @enderror

    <button type="submit">Simpan Perubahan</button>
    <a href="{{ route('products.index') }}" class="btn">Kembali</a>
</form>

@endsection
