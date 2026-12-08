@if(session('success'))
    <div class="mb-5 flex items-start gap-3 p-4 rounded-xl border border-emerald-200 bg-emerald-50/70 text-emerald-900" role="alert">
        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5"></i>
        <div class="flex-1 text-sm font-medium">{{ session('success') }}</div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800" aria-label="Tutup notifikasi">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="mb-5 flex items-start gap-3 p-4 rounded-xl border border-red-200 bg-red-50/70 text-red-900" role="alert">
        <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"></i>
        <div class="flex-1 text-sm font-medium">{{ session('error') }}</div>
        <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800" aria-label="Tutup notifikasi">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
@endif
