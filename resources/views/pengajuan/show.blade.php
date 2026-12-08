@extends('layouts.app')

@section('title', 'Detail Pengajuan')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Detail Pengajuan</h1>
                    <x-status-badge :status="$pengajuan->status" />
                </div>
                <p class="text-sm text-slate-500 mt-1 font-mono">{{ $pengajuan->nomor_pengajuan }}</p>
            </div>
            <a href="{{ route('pengajuan.riwayat') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50 transition self-start">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Riwayat</span>
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pb-6 border-b border-slate-200">
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Nama Mahasiswa</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">{{ $pengajuan->nama_mahasiswa }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">NIM / NRP</p>
                    <p class="mt-1 text-sm font-bold text-slate-900 font-mono">{{ $pengajuan->nim }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Jenis Pengajuan</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $pengajuan->jenis_pengajuan }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggal Pengajuan</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $pengajuan->tanggal_pengajuan?->format('d M Y, H:i') }}</p>
                </div>
                @if($pengajuan->tanggal_keputusan)
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggal Keputusan</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $pengajuan->tanggal_keputusan->format('d M Y, H:i') }}</p>
                    </div>
                @endif
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Alasan Pengajuan</p>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-800 whitespace-pre-line leading-relaxed">{{ $pengajuan->alasan }}</div>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Lampiran Dokumen</p>
                @if($pengajuan->lampiran)
                    <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl border border-slate-200 bg-white">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-lg bg-[#EFF4FF] text-[#155EEF] flex items-center justify-center flex-shrink-0">
                                <i data-lucide="paperclip" class="w-5 h-5"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $pengajuan->lampiran_nama ?: 'Dokumen Lampiran' }}</p>
                                <p class="text-xs text-slate-500">Klik tombol di samping untuk melihat dokumen</p>
                            </div>
                        </div>
                        <a href="{{ route('pengajuan.lampiran', $pengajuan) }}"
                           target="_blank"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#EFF4FF] text-[#155EEF] hover:bg-[#D1E0FF] text-xs font-semibold transition">
                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            <span>Lihat Lampiran</span>
                        </a>
                    </div>
                @else
                    <p class="text-sm text-slate-500 italic">Tidak ada dokumen lampiran.</p>
                @endif
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Catatan / Tanggapan Staff</p>
                @if($pengajuan->catatan_admin)
                    <div class="p-4 rounded-xl border {{ $pengajuan->status === 'Ditolak' ? 'bg-red-50/70 border-red-200 text-red-900' : 'bg-[#EFF4FF]/70 border-[#D1E0FF] text-slate-900' }} text-sm whitespace-pre-line leading-relaxed">{{ $pengajuan->catatan_admin }}</div>
                @else
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-500 italic">
                        Belum ada catatan dari Staff.
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
            <h2 class="text-base font-bold text-slate-900 mb-5">Riwayat Perubahan Status</h2>

            <div class="space-y-5">
                @forelse($pengajuan->riwayat as $riwayat)
                    <div class="relative pl-6 border-l-2 border-slate-200 last:border-l-transparent">
                        <span class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-white border-2 border-[#155EEF]"></span>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <x-status-badge :status="$riwayat->status" />
                            <span class="text-xs text-slate-500">{{ $riwayat->created_at?->format('d M Y, H:i') }}</span>
                        </div>
                        @if($riwayat->catatan)
                            <p class="mt-2 text-sm text-slate-700">{{ $riwayat->catatan }}</p>
                        @endif
                        @if($riwayat->user)
                            <p class="mt-1 text-xs text-slate-400">Oleh: {{ $riwayat->user->name }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada riwayat perubahan status.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
