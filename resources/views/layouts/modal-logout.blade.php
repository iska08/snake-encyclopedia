<div id="logout-modal" class="modal-overlay hidden">
    <div class="modal-card mx-4 shadow-2xl space-y-4">
        <div class="text-center">
            <span class="text-4xl block mb-2">⚠️</span>
            <h3 class="text-lg font-bold text-white">Konfirmasi Keluar</h3>
            <p class="text-xs text-slate-400 mt-1">Apakah Anda yakin ingin keluar dari sesi panel administrasi ini?</p>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="button" 
                    onclick="document.getElementById('logout-modal').classList.add('hidden')" 
                    class="flex-1 py-2.5 px-4 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                Batal
            </button>

            <form action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" 
                        class="w-full py-2.5 px-4 bg-red-600 hover:bg-red-500 text-white text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>