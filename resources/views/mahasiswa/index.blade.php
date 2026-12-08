@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Data Mahasiswa</h1>
        </div>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('mahasiswa.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#155EEF] hover:bg-[#004EEB] text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Mahasiswa</span>
            </a>
        @endif
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('mahasiswa.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama atau NIM mahasiswa..."
                       class="w-full pl-9 pr-3 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
            </div>

            <div class="md:col-span-3">
                <select name="program_studi"
                        class="w-full px-3 py-2 text-sm text-slate-900 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#155EEF]/20 focus:border-[#155EEF]">
                    <option value="">Semua Program Studi</option>
                    @foreach($programStudis as $item)
                        <option value="{{ $item->id }}" {{ (string) $prodi === (string) $item->id || $prodi === $item->nama_prodi ? 'selected' : '' }}>
                            {{ $item->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status"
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
                @if($search !== '' || $prodi !== '' || $status !== '')
                    <a href="{{ route('mahasiswa.index') }}"
                       class="px-3 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition"
                       title="Reset filter">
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
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">NIM</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Program Studi</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Angkatan</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($mahasiswas as $mhs)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($mhs->foto)
                                        <img src="{{ asset('storage/' . $mhs->foto) }}"
                                             alt="{{ $mhs->nama }}"
                                             class="w-9 h-9 rounded-full object-cover border border-slate-200 flex-shrink-0">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-[#EFF4FF] text-[#155EEF] text-xs font-semibold flex items-center justify-center flex-shrink-0">
                                            {{ mb_strtoupper(mb_substr($mhs->nama, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $mhs->nama }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $mhs->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700 font-mono">{{ $mhs->nim }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $mhs->nama_program_studi }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $mhs->angkatan }}</td>
                            <td class="px-6 py-4 text-sm">
                                <x-status-badge :status="$mhs->status" />
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('mahasiswa.show', $mhs) }}"
                                       class="p-2 text-slate-600 hover:text-[#155EEF] hover:bg-[#EFF4FF] rounded-lg transition"
                                       title="Detail Mahasiswa">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('mahasiswa.edit', $mhs) }}"
                                           class="p-2 text-slate-600 hover:text-[#155EEF] hover:bg-[#EFF4FF] rounded-lg transition"
                                           title="Edit Mahasiswa">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                        <button type="button"
                                                onclick="openDeleteModal('{{ route('mahasiswa.destroy', $mhs) }}', '{{ addslashes($mhs->nama) }}', 'Data mahasiswa {{ addslashes($mhs->nama) }} ({{ $mhs->nim }}) akan dihapus permanen.')"
                                                class="p-2 text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                                title="Hapus Mahasiswa">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                Tidak ada data mahasiswa yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($mahasiswas->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-white">
                {{ $mahasiswas->links() }}
            </div>
        @endif
    </div>
@endsection