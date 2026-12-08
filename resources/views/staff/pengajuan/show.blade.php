@extends('layouts.app')

@section('title', 'Periksa Pengajuan - Staff')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Periksa Pengajuan</h1>
                    <x-status-badge :status="$pengajuan->status" />
                </div>
                <p class="text-sm text-slate-500 mt-1 font-mono">{{ $pengajuan->nomor_pengajuan }}</p>
            </div>
            <a href="{{ route('staff.pengajuan.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50 transition self-start">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Daftar</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pb-5 border-b border-slate-200">
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Nama Mahasiswa</p>
                            <p class="mt-1 text-sm font-bold text-slate-900">{{ $pengajuan->nama_mahasiswa }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">NIM</p>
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
                        @if($pengajuan->decider)
                            <div>
                                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Diproses Oleh</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $pengajuan->decider->name }}</p>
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
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl border border-slate-200 bg-white">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-lg bg-[#EFF4FF] text-[#155EEF] flex items-center justify-center flex-shrink-0">
                                            <i data-lucide="paperclip" class="w-5 h-5"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $pengajuan->lampiran_nama ?: 'Dokumen Lampiran' }}</p>
                                            <p class="text-xs text-slate-500">Periksa lampiran sebelum memberikan keputusan</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('pengajuan.lampiran', $pengajuan) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#EFF4FF] text-[#155EEF] hover:bg-[#D1E0FF] text-xs font-semibold transition">
                                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                        <span>Buka Dokumen</span>
                                    </a>
                                </div>

                                @if($pengajuan->isLampiranImage())
                                    <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50 p-2">
                                        <img src="{{ route('pengajuan.lampiran', $pengajuan) }}"
                                             alt="Lampiran {{ $pengajuan->nomor_pengajuan }}"
                                             class="max-h-72 mx-auto rounded-lg object-contain">
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-sm text-slate-500 italic">Mahasiswa tidak melampirkan dokumen.</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                    <h2 class="text-base font-bold text-slate-900 mb-5">Riwayat Perubahan Status</h2>
                    <div class="space-y-5">
                        @foreach($pengajuan->riwayat as $riwayat)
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
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                    <h2 class="text-base font-bold text-slate-900">Keputusan Staff</h2>

                    <form id="staff-decision-form"
                          method="POST"
                          action="{{ route('staff.pengajuan.update-status', $pengajuan) }}"
                          class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" id="decision-status-input" value="">

                        <div>
                            <label for="catatan_admin" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Catatan / Keterangan Staff
                            </label>
                            <textarea id="catatan_admin"
                                      name="catatan_admin"
                                      rows="4"
                                      placeholder="Tulis catatan pemeriksaan, alasan persetujuan, atau alasan penolakan..."
                                      class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('catatan_admin') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>
                            @error('catatan_admin')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-[11px] text-slate-500">Wajib diisi jika pengajuan ditolak.</p>
                        </div>

                        <div class="space-y-2.5 pt-2">
                            @if($pengajuan->status === 'Menunggu')
                                <button type="button"
                                        onclick="submitDirectProcess()"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#EFF4FF] hover:bg-[#D1E0FF] text-[#155EEF] text-sm font-semibold rounded-lg transition">
                                    <i data-lucide="clock" class="w-4 h-4"></i>
                                    <span>Tandai Diproses</span>
                                </button>
                            @endif

                            <button type="button"
                                    onclick="openDecisionModal('Disetujui')"
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                <span>Setujui Pengajuan</span>
                            </button>

                            <button type="button"
                                    onclick="openDecisionModal('Ditolak')"
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                                <i data-lucide="x-circle" class="w-4 h-4"></i>
                                <span>Tolak Pengajuan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="staff-decision-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 px-4">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-xl max-w-md w-full p-6">
            <div class="flex items-start gap-3">
                <div id="decision-modal-icon-wrap" class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 id="decision-modal-title" class="text-base font-bold text-slate-900">Konfirmasi Keputusan</h3>
                    <p id="decision-modal-desc" class="text-sm text-slate-600 mt-1"></p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2.5">
                <button type="button"
                        onclick="closeDecisionModal()"
                        class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="button"
                        id="decision-modal-confirm-btn"
                        onclick="confirmDecisionSubmit()"
                        class="px-4 py-2 rounded-lg text-sm font-semibold text-white transition">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let pendingDecisionStatus = '';

    function submitDirectProcess() {
        document.getElementById('decision-status-input').value = 'Diproses';
        document.getElementById('staff-decision-form').submit();
    }

    function openDecisionModal(status) {
        const catatan = document.getElementById('catatan_admin').value.trim();
        if (status === 'Ditolak' && catatan === '') {
            alert('Mohon isi Catatan / Keterangan Staff terlebih dahulu sebelum menolak pengajuan.');
            document.getElementById('catatan_admin').focus();
            return;
        }

        pendingDecisionStatus = status;
        const modal = document.getElementById('staff-decision-modal');
        const title = document.getElementById('decision-modal-title');
        const desc = document.getElementById('decision-modal-desc');
        const confirmBtn = document.getElementById('decision-modal-confirm-btn');
        const iconWrap = document.getElementById('decision-modal-icon-wrap');

        if (status === 'Disetujui') {
            title.textContent = 'Setujui Pengajuan?';
            desc.textContent = 'Anda yakin ingin menyetujui pengajuan {{ $pengajuan->nomor_pengajuan }}? Mahasiswa akan menerima notifikasi persetujuan.';
            confirmBtn.className = 'px-4 py-2 rounded-lg text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition';
            confirmBtn.textContent = 'Ya, Setujui';
            iconWrap.className = 'w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0';
        } else {
            title.textContent = 'Tolak Pengajuan?';
            desc.textContent = 'Anda yakin ingin menolak pengajuan {{ $pengajuan->nomor_pengajuan }}? Catatan penolakan akan dikirimkan kepada mahasiswa.';
            confirmBtn.className = 'px-4 py-2 rounded-lg text-sm font-semibold text-white bg-red-600 hover:bg-red-700 transition';
            confirmBtn.textContent = 'Ya, Tolak';
            iconWrap.className = 'w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDecisionModal() {
        const modal = document.getElementById('staff-decision-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        pendingDecisionStatus = '';
    }

    function confirmDecisionSubmit() {
        if (!pendingDecisionStatus) return;
        document.getElementById('decision-status-input').value = pendingDecisionStatus;
        document.getElementById('staff-decision-form').submit();
    }
</script>
@endpush
