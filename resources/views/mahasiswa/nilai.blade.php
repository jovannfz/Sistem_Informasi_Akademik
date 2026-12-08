@extends('layouts.app')

@section('title', 'Nilai Saya')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Nilai Saya</h1>
        </div>
        @if($mahasiswa)
            <div class="text-sm text-slate-600 bg-slate-50 border border-slate-200 rounded-lg px-4 py-2">
                <span class="font-semibold text-slate-900">{{ $mahasiswa->nama }}</span>
                <span class="mx-1.5 text-slate-300">|</span>
                <span class="font-mono">{{ $mahasiswa->nim }}</span>
                <span class="mx-1.5 text-slate-300">|</span>
                <span>{{ $mahasiswa->programStudi->nama_prodi ?? $mahasiswa->program_studi }}</span>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Semester Ditempuh</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalCatatan) }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#EFF4FF] text-[#155EEF] flex items-center justify-center">
                <i data-lucide="file-text" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Rata-rata IP</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $rataRataIp }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="trending-up" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total SKS</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalSks) }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                <i data-lucide="book-open" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('mahasiswa.nilai.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="w-full sm:w-64">
                <select name="semester"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
                    <option value="">Semua</option>
                    @for($i = 1; $i <= $maxSemester; $i++)
                        <option value="{{ $i }}" {{ (string) $selectedSemester === (string) $i ? 'selected' : '' }}>
                            Semester {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>
            @if($selectedSemester !== '')
                <a href="{{ route('mahasiswa.nilai.index') }}"
                   class="px-3.5 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/50">
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Semester / Tahun</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">SKS</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">IP Semester</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($akademiks as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-slate-900">Semester {{ $item->semester }}</p>
                                <p class="text-xs text-slate-500">{{ $item->tahun_akademik }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $item->sks }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $item->ip_semester ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <x-status-badge :status="$item->status_perkuliahan" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada data nilai yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
