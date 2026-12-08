<div id="delete-confirm-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="delete-modal-title">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-xl max-w-md w-full p-6">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0">
                <i data-lucide="trash-2" class="w-5 h-5"></i>
            </div>
            <div class="flex-1">
                <h3 id="delete-modal-title" class="text-base font-semibold text-slate-900">
                    Konfirmasi Hapus Data
                </h3>
                <p id="delete-confirm-desc" class="mt-1.5 text-sm text-slate-600">
                    Apakah Anda yakin ingin menghapus <span id="delete-confirm-name" class="font-semibold text-slate-900">data ini</span>? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <button type="button"
                    onclick="closeDeleteModal()"
                    class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                Batal
            </button>
            <form id="delete-confirm-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>
