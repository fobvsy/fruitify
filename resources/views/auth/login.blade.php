@extends('layouts.app')

@section('title', 'Masuk — Fruitify')

@section('content')
<div class="max-w-5xl mx-auto my-4 lg:my-8 bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-2">

    {{-- Left Editorial Column --}}
    <div class="relative bg-green-950 text-white p-8 sm:p-12 flex flex-col justify-between overflow-hidden min-h-[260px] lg:min-h-[540px]">
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-green-600/25 blur-3xl" aria-hidden="true"></div>
        <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-orange-500/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur text-green-100 text-xs font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-orange-500" aria-hidden="true"></span>
                Fresh Orchard · Editorial Edition
            </span>
            <h2 class="mt-6 text-3xl sm:text-4xl font-bold tracking-tight leading-tight text-white">
                Segar setiap hari untuk mendukung aktivitas kampusmu.
            </h2>
            <p class="mt-4 text-sm sm:text-base text-green-100/80 leading-relaxed">
                Masuk untuk mengelola keranjang belanja buah segar, melakukan checkout cepat, dan memantau status pesananmu secara langsung.
            </p>
        </div>

        <div class="relative z-10 mt-8 pt-6 border-t border-white/10 grid grid-cols-2 gap-4 text-xs text-green-100/75">
            <div>
                <p class="font-semibold text-white">Akun Mahasiswa</p>
                <p class="mt-0.5">Belanja &amp; lacak pesanan harian.</p>
            </div>
            <div>
                <p class="font-semibold text-white">Akun Admin</p>
                <p class="mt-0.5">Kelola katalog &amp; transaksi masuk.</p>
            </div>
        </div>
    </div>

    {{-- Right Form Column --}}
    <div class="p-8 sm:p-12 flex flex-col justify-center">
        <div class="mb-7">
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Masuk ke Fruitify</h1>
            <p class="mt-2 text-sm text-gray-600">
                Belum punya akun mahasiswa?
                <a href="{{ route('register') }}" class="font-semibold text-green-600 hover:text-green-700 transition">Daftar sekarang</a>
            </p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       placeholder="nama@kampus.ac.id"
                       class="w-full bg-white border {{ $errors->has('email') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                @error('email')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Kata Sandi</label>
                <input type="password" id="password" name="password" required autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
                       class="w-full bg-white border {{ $errors->has('password') ? 'border-red-400 focus:ring-red-500 focus:border-red-500' : 'border-gray-300 focus:ring-green-500 focus:border-green-500' }} rounded-xl px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 transition">
                @error('password')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full bg-gradient-to-b from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl px-6 py-3 shadow-sm transition cursor-pointer">
                Masuk
            </button>
        </form>

        <div class="mt-7 pt-5 border-t border-gray-100 text-xs text-gray-500 bg-green-50/70 rounded-2xl p-4 space-y-1">
            <p class="font-semibold text-green-800">Akun Demo (setelah seeding):</p>
            <p>Admin: <code class="font-mono text-gray-700">admin@fruitify.test</code> / <code class="font-mono text-gray-700">password</code></p>
            <p>Mahasiswa: <code class="font-mono text-gray-700">mahasiswa@fruitify.test</code> / <code class="font-mono text-gray-700">password</code></p>
        </div>
    </div>
</div>
@endsection
