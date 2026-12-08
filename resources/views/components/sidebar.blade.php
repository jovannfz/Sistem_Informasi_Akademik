@php
    $user = auth()->user();
    $initial = mb_strtoupper(mb_substr(trim($user->name ?? 'U'), 0, 1));
@endphp

<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-100 shadow-[4px_0_24px_-12px_rgba(15,23,42,0.06)] flex flex-col overflow-hidden transform -translate-x-full transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:flex-shrink-0">

    <!-- Bottom-Left Decorative Wave inside Sidebar -->
    <div class="pointer-events-none absolute bottom-0 left-0 z-0 w-44 select-none" aria-hidden="true">
        <svg viewBox="0 0 180 150" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
            <path d="M0 15C38 22 72 48 92 85C110 118 138 135 180 150H0V15Z" fill="#EFF6FF"/>
            <path d="M0 45C35 55 58 78 78 108C92 128 115 140 142 150H0V45Z" fill="#DBEAFE" opacity="0.85"/>
            <path d="M0 80C28 92 46 112 64 134C72 143 82 147 96 150H0V80Z" fill="#93C5FD" opacity="0.55"/>
        </svg>
    </div>

    <div class="relative z-10 h-20 px-5 flex items-center justify-between flex-shrink-0">
        <a href="{{ $user->isStaff() ? route('dashboard') : route('mahasiswa.nilai.index') }}" class="flex items-center min-w-0">
            <img src="{{ asset('images/logo-ubhinus.png') }}" alt="Logo UBHINUS" class="h-10 w-auto object-contain">
        </a>
        <button type="button"
                class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100"
                onclick="toggleSidebar(false)"
                aria-label="Tutup menu">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <nav class="relative z-10 flex-1 px-3.5 py-2 space-y-1.5 overflow-y-auto" aria-label="Navigasi Utama">
        @if($user->isStaff())
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#EFF4FF] text-[#155EEF] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4 flex-shrink-0"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('mahasiswa.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('mahasiswa.*') ? 'bg-[#EFF4FF] text-[#155EEF] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i data-lucide="users" class="w-4 h-4 flex-shrink-0"></i>
                <span>Data Mahasiswa</span>
            </a>

            <a href="{{ route('akademik.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('akademik.*') ? 'bg-[#EFF4FF] text-[#155EEF] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i data-lucide="award" class="w-4 h-4 flex-shrink-0"></i>
                <span>Nilai Mahasiswa</span>
            </a>
        @else
            <a href="{{ route('mahasiswa.nilai.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('mahasiswa.nilai.*') ? 'bg-[#EFF4FF] text-[#155EEF] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i data-lucide="award" class="w-4 h-4 flex-shrink-0"></i>
                <span>Nilai Saya</span>
            </a>
        @endif
    </nav>

    @php
        $profileRoute = $user->isStaff() ? 'staff.profile.show' : 'mahasiswa.profile.show';
    @endphp
    <div class="relative z-10 mt-auto p-3.5 flex-shrink-0">
        <a href="{{ route($profileRoute) }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-2xl bg-white border border-slate-100 shadow-[0_6px_20px_-6px_rgba(15,23,42,0.10)] cursor-pointer transition-all hover:shadow-[0_8px_24px_-6px_rgba(21,94,239,0.16)] {{ request()->routeIs($profileRoute) ? 'ring-1 ring-[#155EEF]/30 bg-[#EFF4FF]/40' : '' }}"
           title="Profil"
           aria-label="Profil">
            <div class="w-9 h-9 rounded-full bg-[#155EEF] text-white text-sm font-semibold flex items-center justify-center flex-shrink-0">
                {{ $initial }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-slate-900 truncate leading-tight">{{ $user->name }}</p>
                <p class="text-xs text-slate-500 truncate mt-0.5 leading-tight">{{ $user->isStaff() ? 'Staff' : 'Mahasiswa' }}</p>
            </div>
            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 flex-shrink-0"></i>
        </a>
    </div>
</aside>
