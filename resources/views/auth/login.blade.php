@extends('layouts.app')

@section('title', 'Masuk | Fruitify')

@section('content')
<div class="max-w-5xl mx-auto my-4 lg:my-8 bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-2">

    {{-- Left Editorial Column --}}
    <div class="relative bg-green-950 text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between gap-10 overflow-hidden min-h-[280px] lg:min-h-[480px]">
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-green-600/25 blur-3xl" aria-hidden="true"></div>
        <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-orange-500/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative z-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/10 backdrop-blur text-green-100 text-xs font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-orange-500" aria-hidden="true"></span>
                Fruitify Kampus
            </span>
            <h2 class="mt-5 text-3xl sm:text-4xl font-bold tracking-tight leading-tight text-white">
                Segar setiap hari untuk mendukung aktivitas kampusmu.
            </h2>
            <p class="mt-4 text-sm sm:text-base text-green-100/80 leading-relaxed max-w-md">
                Masuk untuk mengatur keranjang belanja buah segar, menyelesaikan checkout, dan memantau status pesananmu.
            </p>
        </div>

        <div class="relative z-10 pt-6 border-t border-white/10 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                <div class="w-8 h-8 rounded-xl bg-green-600/30 text-green-200 flex items-center justify-center mb-3" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <p class="text-sm font-semibold text-white">Belanja Praktis</p>
                <p class="mt-1 text-xs text-green-100/75 leading-relaxed">Pilih buah segar favorit dan simpan langsung di keranjangmu.</p>
            </div>
            <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                <div class="w-8 h-8 rounded-xl bg-orange-500/20 text-orange-200 flex items-center justify-center mb-3" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <p class="text-sm font-semibold text-white">Lacak Pesanan</p>
                <p class="mt-1 text-xs text-green-100/75 leading-relaxed">Pantau proses pengemasan hingga pengantaran ke area kampus.</p>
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
    </div>
</div>
@endsection
