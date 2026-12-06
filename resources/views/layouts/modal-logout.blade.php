<!-- Modal Konfirmasi Logout -->
<div id="logout-modal" class="modal-overlay hidden" onclick="closeLogoutModalOnOutside(event)">
    <div class="modal-card mx-4 shadow-2xl space-y-4" onclick="event.stopPropagation()">
        <div class="text-center">
            <span class="text-4xl block mb-2">⚠️</span>
            <h3 class="text-lg font-bold text-white">{{ __('ui.logout.confirm_title') }}</h3>
            <p class="text-xs text-slate-400 mt-1">{{ __('ui.logout.confirm_description') }}</p>
        </div>
        <div class="flex items-center gap-3 pt-2">
            <button type="button" onclick="closeLogoutModal()" class="flex-1 py-2.5 px-4 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                {{ __('ui.logout.cancel') }}
            </button>
            <form action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 bg-red-600 hover:bg-red-500 text-white text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                    {{ __('ui.logout.yes') }}
                </button>
            </form>
        </div>
    </div>
</div>
<script>
    // Fungsi untuk membuka modal logout
    function openLogoutModal() {
        const modal = document.getElementById('logout-modal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent scroll
        }
    }
    // Fungsi untuk menutup modal logout
    function closeLogoutModal() {
        const modal = document.getElementById('logout-modal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = ''; // Restore scroll
        }
    }
    // Fungsi untuk menutup modal saat klik di luar
    function closeLogoutModalOnOutside(event) {
        const modal = document.getElementById('logout-modal');
        if (event.target === modal) {
            closeLogoutModal();
        }
    }
    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const modal = document.getElementById('logout-modal');
            if (modal && !modal.classList.contains('hidden')) {
                closeLogoutModal();
            }
        }
    });
</script>