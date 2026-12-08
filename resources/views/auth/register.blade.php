@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
<div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-8">
    <div class="mb-6 flex flex-col items-center text-center">
        <img src="{{ asset('images/logo-ubhinus.png') }}" alt="Logo UBHINUS" class="h-11 w-auto object-contain">
        <p class="mt-2 text-sm font-bold text-slate-800">Sistem Informasi Akademik</p>
    </div>

    <div class="mb-6">
        <h2 class="text-xl font-semibold text-slate-900">Daftar Akun</h2>
    </div>

    <form method="POST" action="{{ route('register.post') }}" novalidate class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   placeholder="Nama lengkap"
                   class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('name') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   placeholder="nama@ubhinus.ac.id"
                   class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('email') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       placeholder="Minimal 8 karakter"
                       class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('password') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi</label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       required
                       placeholder="Ulangi password"
                       class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('password_confirmation') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
                @error('password_confirmation')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 bg-[#155EEF] hover:bg-[#004EEB] text-white text-sm font-semibold rounded-lg transition">
            Daftar
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <p class="text-sm text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#155EEF] hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection
