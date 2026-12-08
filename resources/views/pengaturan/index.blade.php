@extends('layouts.app')

@section('title', 'Profil Mahasiswa')

@section('content')
    <div class="w-full min-h-[calc(100vh-8rem)] flex items-center justify-center py-6 sm:py-10">
        <div class="w-full max-w-[780px] bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="px-6 py-6 sm:px-8 sm:py-7 border-b border-slate-200 flex items-center gap-4 sm:gap-5">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#EFF4FF] border border-[#D1E0FF] text-[#155EEF] flex items-center justify-center flex-shrink-0">
                    <i data-lucide="user" class="w-8 h-8 sm:w-9 sm:h-9"></i>
                </div>
                <div class="min-w-0">
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight break-words">
                        {{ $user->name }}
                    </h1>
                    <span class="inline-flex items-center mt-2 px-3 py-0.5 rounded-full text-xs font-semibold bg-[#EFF4FF] text-[#155EEF]">
                        {{ $user->isAdmin() ? 'Admin Akademik' : 'Mahasiswa' }}
                    </span>
                </div>
            </div>

            <div class="px-6 py-6 sm:px-8 sm:py-7 space-y-6">
                <div>
                    <p class="text-sm font-medium text-slate-500">Nama Lengkap</p>
                    <p class="mt-1 text-base font-bold text-slate-900">{{ $user->name }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-slate-500">NRP</p>
                    <p class="mt-1 text-base font-bold text-slate-900">{{ $user->nrp ?: '-' }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-slate-500">Email Kampus</p>
                    <p class="mt-1 text-base font-bold text-slate-900 break-all">{{ $user->email }}</p>
                </div>
            </div>

            <div class="px-6 py-5 sm:px-8 border-t border-slate-100 flex justify-end">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg shadow-sm transition focus:outline-none focus:ring-2 focus:ring-red-500/30">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
