@extends('layouts.app')

@section('title', 'Riwayat Pengajuan - Staff')

@section('content')
    <div class="flex items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Pengajuan</h1>
        <a href="{{ route('staff.pengajuan.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
            <i data-lucide="file-text" class="w-4 h-4 text-[#155EEF]"></i>
            <span>Pengajuan</span>
        </a>
    </div>

    <form method="GET" action="{{ route('staff.pengajuan.riwayat') }}" class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 mb-5 grid grid-cols-1 sm:grid-cols-12 gap-3">
        <div class="sm:col-span-5 relative">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari nama mahasiswa, NIM, atau nomor pengajuan..."
                   class="w-full pl-10 pr-3.5 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
        </div>

        <div class="sm:col-span-3">
            <select name="jenis_pengajuan"
                    class="w-full px-3.5 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
                <option value="">Semua Jenis</option>
                @foreach($jenisOptions as $jenisOption)
                    <option value="{{ $jenisOption }}" {{ $selectedJenis === $jenisOption ? 'selected' : '' }}>
                        {{ $jenisOption }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2">
            <select name="status"
                    class="w-full px-3.5 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
                <option value="">Semua Keputusan</option>
                @foreach($processedStatuses as $statusOption)
                    <option value="{{ $statusOption }}" {{ $selectedStatus === $statusOption ? 'selected' : '' }}>
                        {{ $statusOption }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2 flex gap-2">
            <button type="submit"
                    class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-[#155EEF] hover:bg-[#004EEB] text-white text-sm font-semibold rounded-lg transition">
                Filter
            </button>
            @if($search !== '' || $selectedStatus !== '' || $selectedJenis !== '')
                <a href="{{ route('staff.pengajuan.riwayat') }}"
                   class="inline-flex items-center justify-center px-3 py-2 border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50 rounded-lg transition"
                   title="Reset Filter">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            @endif
        </div>
    </form>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Mahasiswa</th>
                        <th class="px-5 py-3.5">Jenis Pengajuan</th>
                        <th class="px-5 py-3.5">Tgl Pengajuan</th>
                        <th class="px-5 py-3.5">Tgl Keputusan</th>
                        <th class="px-5 py-3.5">Status Akhir</th>
                        <th class="px-5 py-3.5">Diproses Oleh</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($pengajuans as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $item->nama_mahasiswa }}</p>
                                <p class="text-xs text-slate-500 font-mono">{{ $item->nim }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-900">{{ $item->jenis_pengajuan }}</p>
                                <p class="text-xs text-slate-400 font-mono">{{ $item->nomor_pengajuan }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                {{ $item->tanggal_pengajuan?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                {{ $item->tanggal_keputusan?->format('d M Y, H:i') ?? '-' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <x-status-badge :status="$item->status" />
                            </td>
                            <td class="px-5 py-4 text-slate-700 font-medium whitespace-nowrap">
                                {{ $item->decider?->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('staff.pengajuan.show', $item) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-[#EFF4FF] hover:text-[#155EEF] hover:border-[#D1E0FF] transition">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="text-sm font-semibold text-slate-900">Belum ada riwayat pengajuan</p>
                                <p class="text-xs text-slate-500 mt-1">Pengajuan yang telah disetujui atau ditolak akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengajuans->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
@endsection
