@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Detail Mahasiswa</h1>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('mahasiswa.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali</span>
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('mahasiswa.edit', $mahasiswa) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white bg-[#155EEF] hover:bg-[#004EEB] rounded-lg transition">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                    <span>Edit</span>
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 flex flex-col items-center text-center">
            @if($mahasiswa->foto)
                <img src="{{ asset('storage/' . $mahasiswa->foto) }}"
                     alt="{{ $mahasiswa->nama }}"
                     class="w-24 h-24 rounded-full object-cover border border-slate-200 mb-4">
            @else
                <div class="w-24 h-24 rounded-full bg-[#EFF4FF] text-[#155EEF] text-2xl font-bold flex items-center justify-center mb-4">
                    {{ mb_strtoupper(mb_substr($mahasiswa->nama, 0, 2)) }}
                </div>
            @endif

            <h2 class="text-lg font-bold text-slate-900">{{ $mahasiswa->nama }}</h2>
            <p class="text-sm font-mono text-slate-500 mt-0.5">{{ $mahasiswa->nim }}</p>
            <div class="mt-3">
                <x-status-badge :status="$mahasiswa->status" />
            </div>

            <div class="w-full mt-6 pt-5 border-t border-slate-200 text-left space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Program Studi</span>
                    <span class="font-medium text-slate-900">{{ $mahasiswa->nama_program_studi }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Angkatan</span>
                    <span class="font-medium text-slate-900">{{ $mahasiswa->angkatan }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Jenis Kelamin</span>
                    <span class="font-medium text-slate-900">{{ $mahasiswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
                <h3 class="text-base font-semibold text-slate-900 mb-4">Informasi Pribadi</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs font-medium text-slate-500 uppercase tracking-wider">Tempat, Tanggal Lahir</dt>
                        <dd class="mt-1 font-medium text-slate-900">
                            {{ $mahasiswa->tempat_lahir ?? '-' }}{{ $mahasiswa->tanggal_lahir ? ', ' . $mahasiswa->tanggal_lahir->translatedFormat('d F Y') : '' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-slate-500 uppercase tracking-wider">Email</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $mahasiswa->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-slate-500 uppercase tracking-wider">Nomor Telepon</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $mahasiswa->no_hp ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-slate-500 uppercase tracking-wider">Alamat</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $mahasiswa->alamat ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-slate-900">Riwayat Akademik</h3>
                    <a href="{{ route('akademik.index', ['search' => $mahasiswa->nim]) }}"
                       class="text-xs font-semibold text-[#155EEF] hover:underline">
                        Lihat di Akademik
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/50">
                                <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase">Semester</th>
                                <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase">SKS</th>
                                <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase">IP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm">
                            @forelse($mahasiswa->akademiks as $ak)
                                <tr>
                                    <td class="px-5 py-3 text-slate-700">Sem {{ $ak->semester }} ({{ $ak->tahun_akademik }})</td>
                                    <td class="px-5 py-3 text-slate-600">{{ $ak->sks }}</td>
                                    <td class="px-5 py-3 text-slate-700">{{ $ak->ip_semester ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-6 text-center text-slate-500">
                                        Belum ada riwayat akademik.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
