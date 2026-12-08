@extends('layouts.app')

@section('title', 'Riwayat Pengajuan')

@section('content')
    <div class="flex items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Pengajuan</h1>
        <a href="{{ route('pengajuan.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#155EEF] hover:bg-[#004EEB] text-white text-sm font-semibold rounded-lg shadow-sm transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Buat Pengajuan</span>
        </a>
    </div>

    <div class="flex flex-wrap items-center gap-2 mb-5">
        <a href="{{ route('pengajuan.riwayat') }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $selectedStatus === '' ? 'bg-[#155EEF] text-white border-[#155EEF]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Semua
        </a>
        @foreach($statusOptions as $statusOption)
            <a href="{{ route('pengajuan.riwayat', ['status' => $statusOption]) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $selectedStatus === $statusOption ? 'bg-[#155EEF] text-white border-[#155EEF]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                {{ $statusOption }}
            </a>
        @endforeach
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Nomor Pengajuan</th>
                        <th class="px-5 py-3.5">Jenis Pengajuan</th>
                        <th class="px-5 py-3.5">Tanggal Pengajuan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($pengajuans as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-900 whitespace-nowrap">
                                {{ $item->nomor_pengajuan }}
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-900">
                                {{ $item->jenis_pengajuan }}
                            </td>
                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                {{ $item->tanggal_pengajuan?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <x-status-badge :status="$item->status" />
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('pengajuan.show', $item) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-[#EFF4FF] hover:text-[#155EEF] hover:border-[#D1E0FF] transition">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <div class="w-12 h-12 rounded-full bg-[#EFF4FF] text-[#155EEF] flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="history" class="w-5 h-5"></i>
                                </div>
                                <p class="text-sm font-semibold text-slate-900">Belum ada riwayat pengajuan</p>
                                <p class="text-xs text-slate-500 mt-1">Pengajuan yang Anda kirim akan muncul di halaman ini.</p>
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
