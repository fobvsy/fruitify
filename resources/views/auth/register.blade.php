@extends('layouts.app')

@section('title', 'Daftar Akun Mahasiswa — Fruitify')

@section('content')
<div class="max-w-5xl mx-auto my-4 lg:my-8 bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-2">

    {{-- Left Editorial Column --}}
    <div class="relative bg-green-950 text-white p-8 sm:p-12 flex flex-col justify-between overflow-hidden min-h-[260px] lg:min-h-[600px]">
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-green-600/25 blur-3xl" aria-hidden="true"></div>
        <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-orange-500/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur text-green-100 text-xs font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-orange-500" aria-hidden="true"></span>
                Hemat Mahasiswa
            </span>
            <h2 class="mt-6 text-3xl sm:text-4xl font-bold tracking-tight leading-tight text-white">
                Mulai hidup sehat dengan buah segar pilihan kampus.
            </h2>
            <p class="mt-4 text-sm sm:text-base text-green-100/80 leading-relaxed">
                Buat akun mahasiswa dalam hitungan detik untuk mulai menambahkan buah favorit ke keranjang dan memesan langsung ke kos atau area kampus.
            </p>
        </div>

        <ul class="relative z-10 mt-8 pt-6 border-t border-white/10 space-y-3 text-sm text-green-100/85">
            <li class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-lg bg-green-600/40 text-green-200 flex items-center justify-center shrink-0">✓</span>
                Quick-Add ke keranjang dari katalog buah
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-lg bg-green-600/40 text-green-200 flex items-center justify-center shrink-0">✓</span>
                Pembayaran fleksibel (Transfer Bank, QRIS, COD)
            </li>
            <li class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-lg bg-green-600/40 text-green-200 flex items-center justify-center shrink-0">✓</span>
                Pantau riwayat &amp; status pengiriman real-time
            </li>
        </ul>
    </div>

    {{-- Right Form Column --}}
    <div class="p-8 sm:p-12 flex flex-col justify-center">
        <div class="mb-7">
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Daftar Akun Mahasiswa</h1>
            <p class="mt-2 text-sm text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-green-600 hover:text-green-700 transition">Masuk di sini</a>
            </p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama Lengkap <span class="text-red-600">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       placeholder="Contoh: Budi Santoso"
                       class="w-full bg-white border {{ $errors->has('name') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                @error('name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Email <span class="text-red-600">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       placeholder="nama@kampus.ac.id"
                       class="w-full bg-white border {{ $errors->has('email') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                @error('email')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">Nomor HP / WhatsApp</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                       placeholder="081234567890"
                       class="w-full bg-white border {{ $errors->has('phone') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                @error('phone')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Kos / Kampus (Opsional)</label>
                <textarea id="address" name="address" rows="2"
                          placeholder="Contoh: Kos Melati No. 12, dekat Gedung Teknik"
                          class="w-full bg-white border {{ $errors->has('address') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">{{ old('address') }}</textarea>
                @error('address')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Kata Sandi <span class="text-red-600">*</span>
                    </label>
                    <input type="password" id="password" name="password" required autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="w-full bg-white border {{ $errors->has('password') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                    @error('password')
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Konfirmasi Kata Sandi <span class="text-red-600">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                           placeholder="Ulangi kata sandi"
                           class="w-full bg-white border border-gray-300 focus:ring-green-500 focus:border-green-500 rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                </div>
            </div>

            <button type="submit"
                    class="w-full mt-2 bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-3 shadow-sm transition cursor-pointer">
                Daftar Sekarang
            </button>
        </form>
    </div>
</div>
@endsection
