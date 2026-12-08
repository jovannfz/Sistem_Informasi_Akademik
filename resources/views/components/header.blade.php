<header class="relative z-20 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">

    <div class="flex items-center">
        <button type="button"
                class="lg:hidden p-2 rounded-xl bg-white border border-slate-100 shadow-sm text-slate-600 hover:bg-slate-50"
                onclick="toggleSidebar(true)"
                aria-label="Buka menu">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
    </div>

    <div class="flex items-center ml-auto">
        @php
            $hasUnread = ($unreadNotificationCount ?? 0) > 0;
            $hasPendingAdmin = auth()->user()?->isStaff() && isset($headerPendingPengajuans) && $headerPendingPengajuans->isNotEmpty();
        @endphp

        <div class="relative" data-dropdown-wrapper>
            <button type="button"
                    onclick="toggleDropdown('notif-dropdown')"
                    class="relative w-10 h-10 rounded-full bg-white border border-slate-100 shadow-[0_4px_14px_-4px_rgba(15,23,42,0.12)] text-slate-600 hover:text-slate-900 hover:shadow-md transition flex items-center justify-center"
                    aria-label="Notifikasi">
                <i data-lucide="bell" class="w-4 h-4"></i>
                @if($hasUnread || $hasPendingAdmin)
                    <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#155EEF] text-white text-[10px] font-bold flex items-center justify-center">
                        {{ $hasUnread ? $unreadNotificationCount : $headerPendingPengajuans->count() }}
                    </span>
                @endif
            </button>

            <div id="notif-dropdown"
                 data-dropdown-menu
                 class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white border border-slate-200 rounded-xl shadow-lg py-2 z-30">
                <div class="px-4 py-2.5 border-b border-slate-100 flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-900 uppercase tracking-wider">Notifikasi</span>
                    @if($hasUnread)
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            <button type="submit" class="text-xs font-medium text-[#155EEF] hover:underline">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @elseif(auth()->user()?->isStaff())
                        <a href="{{ route('akademik.index') }}" class="text-xs font-medium text-[#155EEF] hover:underline">
                            Nilai Mahasiswa
                        </a>
                    @else
                        <a href="{{ route('mahasiswa.nilai.index') }}" class="text-xs font-medium text-[#155EEF] hover:underline">
                            Nilai Saya
                        </a>
                    @endif
                </div>

                <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                    @forelse($userNotifications ?? collect() as $notif)
                        <form method="POST" action="{{ route('notifications.read', $notif) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left block px-4 py-3 hover:bg-slate-50 transition {{ ! $notif->is_read ? 'bg-[#EFF4FF]/50' : '' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold {{ ! $notif->is_read ? 'text-[#155EEF]' : 'text-slate-700' }}">
                                        {{ $notif->judul }}
                                    </p>
                                    @if(! $notif->is_read)
                                        <span class="w-2 h-2 rounded-full bg-[#155EEF] flex-shrink-0"></span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $notif->pesan }}</p>
                                <p class="text-[11px] text-slate-400 mt-1">{{ $notif->created_at?->diffForHumans() }}</p>
                            </button>
                        </form>
                    @empty
                        @if(! (auth()->user()?->isStaff() && isset($headerPendingPengajuans) && $headerPendingPengajuans->isNotEmpty()))
                            <div class="px-4 py-6 text-center text-xs text-slate-500">
                                Belum ada notifikasi terbaru.
                            </div>
                        @endif
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</header>
