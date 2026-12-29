@extends('layouts.app')

@section('content')

<h2>Tambah Kategori Buah</h2>

<form action="{{ route('categories.store') }}" method="POST">
    @csrf

    <label>Nama Kategori</label>
    <input type="text" name="name" value="{{ old('name') }}"
           placeholder="Contoh: Buah Tropis">

    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror

    <label>Deskripsi</label>
    <textarea name="description" rows="4"
              placeholder="Masukkan deskripsi kategori">{{ old('description') }}</textarea>

    @error('description')
        <div class="error">{{ $message }}</div>
    @enderror

    <button type="submit">Simpan Kategori</button>
    <a href="{{ route('categories.index') }}">Kembali</a>
</form>

@endsection
