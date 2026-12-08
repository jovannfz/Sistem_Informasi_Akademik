@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Dashboard</h1>
        <p class="text-sm text-slate-500 mt-1">Selamat datang di Sistem Informasi Akademik UBHINUS</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-7">

        <div class="relative overflow-hidden bg-white border border-slate-100 rounded-2xl p-5 shadow-[0_8px_30px_-10px_rgba(15,23,42,0.08)] flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-[#EFF4FF] text-[#155EEF] flex items-center justify-center flex-shrink-0">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
            <div class="relative z-10">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Mahasiswa</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ number_format($totalMahasiswa) }}</p>
            </div>
            <svg class="pointer-events-none absolute right-0 bottom-0 w-28 h-14 text-blue-100" viewBox="0 0 120 56" fill="none" aria-hidden="true">
                <path d="M18 56C42 36 68 38 92 22C105 14 114 6 120 0V56H18Z" fill="currentColor" opacity="0.65"/>
                <path d="M52 56C72 40 90 42 120 20V56H52Z" fill="#BFDBFE" opacity="0.55"/>
            </svg>
        </div>

        <div class="relative overflow-hidden bg-white border border-slate-100 rounded-2xl p-5 shadow-[0_8px_30px_-10px_rgba(15,23,42,0.08)] flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <i data-lucide="briefcase" class="w-5 h-5"></i>
            </div>
            <div class="relative z-10">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Aktif</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ number_format($mahasiswaAktif) }}</p>
            </div>
            <svg class="pointer-events-none absolute right-0 bottom-0 w-28 h-14 text-emerald-100" viewBox="0 0 120 56" fill="none" aria-hidden="true">
                <path d="M18 56C42 36 68 38 92 22C105 14 114 6 120 0V56H18Z" fill="currentColor" opacity="0.7"/>
                <path d="M52 56C72 40 90 42 120 20V56H52Z" fill="#A7F3D0" opacity="0.55"/>
            </svg>
        </div>

        <div class="relative overflow-hidden bg-white border border-slate-100 rounded-2xl p-5 shadow-[0_8px_30px_-10px_rgba(15,23,42,0.08)] flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center flex-shrink-0">
                <i data-lucide="ban" class="w-5 h-5"></i>
            </div>
            <div class="relative z-10">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Cuti</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ number_format($mahasiswaCuti) }}</p>
            </div>
            <svg class="pointer-events-none absolute right-0 bottom-0 w-28 h-14 text-orange-100" viewBox="0 0 120 56" fill="none" aria-hidden="true">
                <path d="M18 56C42 36 68 38 92 22C105 14 114 6 120 0V56H18Z" fill="currentColor" opacity="0.7"/>
                <path d="M52 56C72 40 90 42 120 20V56H52Z" fill="#FED7AA" opacity="0.55"/>
            </svg>
        </div>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl shadow-[0_8px_30px_-10px_rgba(15,23,42,0.08)] overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <i data-lucide="graduation-cap" class="w-5 h-5 text-[#155EEF]"></i>
                <h2 class="text-base font-bold text-slate-900">Mahasiswa Terbaru</h2>
            </div>
            <a href="{{ route('mahasiswa.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-semibold text-[#155EEF] bg-[#EFF4FF] hover:bg-[#D1E0FF]/70 rounded-full transition">
                <span>Lihat Semua</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/40">
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">NIM</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Program Studi</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($terbaru as $mhs)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-3.5 text-sm font-medium text-slate-800">
                                <a href="{{ route('mahasiswa.show', $mhs) }}" class="hover:text-[#155EEF] transition">
                                    {{ $mhs->nama }}
                                </a>
                            </td>
                            <td class="px-6 py-3.5 text-sm text-slate-600 font-mono">{{ $mhs->nim }}</td>
                            <td class="px-6 py-3.5 text-sm text-slate-600">{{ $mhs->nama_program_studi }}</td>
                            <td class="px-6 py-3.5 text-sm">
                                <x-status-badge :status="$mhs->status" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
