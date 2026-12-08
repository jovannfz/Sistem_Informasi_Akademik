@extends('layouts.app')

@section('title', 'Buat Pengajuan')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Buat Pengajuan</h1>
            </div>
            <a href="{{ route('pengajuan.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali</span>
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
            <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data" novalidate class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="nama_mahasiswa" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Mahasiswa</label>
                        <input type="text"
                               id="nama_mahasiswa"
                               value="{{ $user->name }}"
                               readonly
                               disabled
                               class="w-full px-3.5 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-lg cursor-not-allowed">
                    </div>

                    <div>
                        <label for="nim" class="block text-sm font-medium text-slate-700 mb-1.5">NIM / NRP</label>
                        <input type="text"
                               id="nim"
                               value="{{ $user->nrp ?: '-' }}"
                               readonly
                               disabled
                               class="w-full px-3.5 py-2.5 text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-lg font-mono cursor-not-allowed">
                    </div>
                </div>

                <div>
                    <label for="jenis_pengajuan" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Jenis Pengajuan <span class="text-red-500">*</span>
                    </label>
                    <select id="jenis_pengajuan"
                            name="jenis_pengajuan"
                            required
                            class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('jenis_pengajuan') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">
                        <option value="">-- Pilih Jenis Pengajuan --</option>
                        @foreach($jenisOptions as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_pengajuan') === $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_pengajuan')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="alasan" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Alasan Pengajuan <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alasan"
                              name="alasan"
                              rows="4"
                              required
                              placeholder="Jelaskan keperluan atau alasan pengajuan Anda secara jelas (minimal 10 karakter)..."
                              class="w-full px-3.5 py-2.5 text-sm text-slate-900 bg-white border rounded-lg focus:outline-none focus:ring-2 @error('alasan') border-red-400 focus:ring-red-500/20 focus:border-red-500 @else border-slate-200 focus:ring-[#155EEF]/20 focus:border-[#155EEF] @enderror">{{ old('alasan') }}</textarea>
                    @error('alasan')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="lampiran" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Lampiran Dokumen <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <input type="file"
                           id="lampiran"
                           name="lampiran"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EFF4FF] file:text-[#155EEF] hover:file:bg-[#D1E0FF] border rounded-lg p-1.5 @error('lampiran') border-red-400 @else border-slate-200 @enderror">
                    @error('lampiran')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-xs text-slate-500">Format yang didukung: PDF, JPG, JPEG, atau PNG. Maksimal ukuran file 2 MB.</p>
                </div>

                <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                    <a href="{{ route('pengajuan.index') }}"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#155EEF] hover:bg-[#004EEB] text-white text-sm font-semibold rounded-lg shadow-sm transition">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Kirim Pengajuan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
