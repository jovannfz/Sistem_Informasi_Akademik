@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="bg-white/95 backdrop-blur-sm border border-slate-100 rounded-2xl shadow-[0_14px_45px_-12px_rgba(15,23,42,0.12)] p-7 sm:p-9">
    <div class="mb-6 flex flex-col items-center text-center">
        <img src="{{ asset('images/logo-ubhinus.png') }}" alt="Logo UBHINUS" class="h-12 w-auto object-contain">
        <div class="mt-4 w-full flex items-center gap-3">
            <span class="h-px flex-1 bg-slate-200"></span>
            <p class="text-sm font-bold text-slate-800 whitespace-nowrap">Sistem Informasi Akademik</p>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>
    </div>

    <form method="POST" action="{{ route('login.post') }}" novalidate class="space-y-4">
        @csrf

        <div>
            <label for="email" class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-1.5">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-[#EBF2FF] text-[#155EEF]">
                    <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                </span>
                <span>Email</span>
            </label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   placeholder="Masukkan email"
                   class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg transition focus:outline-none focus:ring-2 @error('email') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
            @error('email')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                    <svg class="w-3.5 h-3.5 shrink-0 fill-red-600 text-white" viewBox="0 0 20 20" aria-hidden="true">
                        <circle cx="10" cy="10" r="9"/>
                        <path d="M10 6v5m0 3h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label for="password" class="flex items-center gap-2 text-sm font-semibold text-slate-700 mb-1.5">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-[#EBF2FF] text-[#155EEF]">
                    <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                </span>
                <span>Password</span>
            </label>
            <div class="relative">
                <input type="password"
                       id="password"
                       name="password"
                       required
                       placeholder="Masukkan password"
                       class="w-full pl-3.5 pr-10 py-2.5 text-sm text-slate-900 bg-white border rounded-lg transition focus:outline-none focus:ring-2 @error('password') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
                <button type="button"
                        id="togglePassword"
                        aria-label="Tampilkan atau sembunyikan password"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600 transition">
                    <span id="eyeIconOff" class="inline-flex items-center">
                        <i data-lucide="eye-off" class="w-4 h-4"></i>
                    </span>
                    <span id="eyeIconOn" class="hidden">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </span>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                    <svg class="w-3.5 h-3.5 shrink-0 fill-red-600 text-white" viewBox="0 0 20 20" aria-hidden="true">
                        <circle cx="10" cy="10" r="9"/>
                        <path d="M10 6v5m0 3h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-0.5">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer select-none">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-[#155EEF] focus:ring-[#155EEF]">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit"
                class="relative overflow-hidden w-full py-2.5 px-4 bg-gradient-to-r from-[#0B63F6] via-[#155EEF] to-[#0052D4] hover:from-[#0052D4] hover:to-[#003EB3] text-white text-sm font-semibold rounded-lg shadow-sm shadow-blue-600/25 transition flex items-center justify-center gap-2">
            <span class="pointer-events-none absolute right-0 top-0 bottom-0 w-28 opacity-25" aria-hidden="true">
                <svg viewBox="0 0 120 48" fill="none" class="w-full h-full" preserveAspectRatio="none">
                    <path d="M40 48C62 28 84 22 120 0V48H40Z" fill="#93C5FD"/>
                </svg>
            </span>
            <i data-lucide="log-in" class="relative z-10 w-4 h-4"></i>
            <span class="relative z-10">Masuk</span>
        </button>
    </form>

    <div class="mt-6 flex items-center gap-3 text-center">
        <span class="h-px flex-1 bg-slate-200"></span>
        <p class="text-xs sm:text-sm text-slate-500 whitespace-nowrap">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-[#155EEF] hover:underline">Daftar di sini</a>
        </p>
        <span class="h-px flex-1 bg-slate-200"></span>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeOff = document.getElementById('eyeIconOff');
        const eyeOn = document.getElementById('eyeIconOn');

        if (toggleBtn && passwordInput && eyeOff && eyeOn) {
            toggleBtn.addEventListener('click', function () {
                const showPassword = passwordInput.type === 'password';
                passwordInput.type = showPassword ? 'text' : 'password';

                eyeOff.classList.toggle('hidden', showPassword);
                eyeOff.classList.toggle('inline-flex', !showPassword);

                eyeOn.classList.toggle('hidden', !showPassword);
                eyeOn.classList.toggle('inline-flex', showPassword);
            });
        }
    });
</script>
@endsection
