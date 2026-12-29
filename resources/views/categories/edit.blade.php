@extends('layouts.app')

@section('content')

<h2>Edit Kategori Buah</h2>

<form action="{{ route('categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Kategori</label>
    <input type="text" name="name"
           value="{{ old('name', $category->name) }}">

    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Deskripsi</label>
    <textarea name="description" rows="4">{{ old('description', $category->description) }}</textarea>

    @error('description')
        <div class="error">{{ $message }}</div>
    @enderror

    <button type="submit">Simpan Perubahan</button>
    <a href="{{ route('categories.index') }}" class="btn">Kembali</a>
</form>

@endsection
