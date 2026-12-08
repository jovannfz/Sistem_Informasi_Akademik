@extends('layouts.app')

@section('title', 'Nilai Mahasiswa')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Nilai Mahasiswa</h1>
        </div>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('akademik.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#155EEF] hover:bg-[#004EEB] text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Nilai</span>
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Catatan Akademik</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalCatatan) }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#EFF4FF] text-[#155EEF] flex items-center justify-center">
                <i data-lucide="file-text" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Rata-rata IP Semester</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $rataRataIp }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="trending-up" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total SKS Tercatat</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalSks) }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                <i data-lucide="book-open" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('akademik.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-4 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama atau NIM..."
                       class="w-full pl-9 pr-3 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
            </div>

            <div class="md:col-span-2">
                <select name="semester"
                        class="w-full px-3 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
                    <option value="">Semua Semester</option>
                    @for($i = 1; $i <= 8; $i++)
                        <option value="{{ $i }}" {{ (string) $semester === (string) $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="tahun_akademik"
                        class="w-full px-3 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunAkademikOptions as $ta)
                        <option value="{{ $ta }}" {{ $tahunAkademik === $ta ? 'selected' : '' }}>{{ $ta }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status_perkuliahan"
                        class="w-full px-3 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
                    <option value="">Semua Status</option>
                    @foreach($statusOptions as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-[#155EEF] hover:bg-[#004EEB] text-white text-sm font-medium rounded-lg transition">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    <span>Filter</span>
                </button>
                @if($search !== '' || $semester !== '' || $tahunAkademik !== '' || $status !== '')
                    <a href="{{ route('akademik.index') }}"
                       class="px-3 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/50">
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Mahasiswa</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Semester / Tahun</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">SKS</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">IP Semester</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        @if(auth()->user()->isAdmin())
                            <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($akademiks as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-slate-900">{{ $item->mahasiswa->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500 font-mono">{{ $item->mahasiswa->nim ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-slate-900">Semester {{ $item->semester }}</p>
                                <p class="text-xs text-slate-500">{{ $item->tahun_akademik }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $item->sks }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $item->ip_semester ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <x-status-badge :status="$item->status_perkuliahan" />
                            </td>
                            @if(auth()->user()->isAdmin())
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('akademik.edit', $item) }}"
                                           class="p-2 text-slate-600 hover:text-[#155EEF] hover:bg-[#EFF4FF] rounded-lg transition"
                                           title="Edit Data Akademik">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                        <button type="button"
                                                onclick="openDeleteModal('{{ route('akademik.destroy', $item) }}', '{{ addslashes($item->nama_mk) }}', 'Catatan nilai {{ addslashes($item->nama_mk) }} untuk {{ addslashes($item->mahasiswa->nama ?? '') }} akan dihapus.')"
                                                class="p-2 text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                                title="Hapus Data Akademik">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada data akademik yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($akademiks->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-white">
                {{ $akademiks->links() }}
            </div>
        @endif
    </div>
@endsection
