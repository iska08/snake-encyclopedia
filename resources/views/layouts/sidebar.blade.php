<aside class="w-64 sidebar-container flex flex-col justify-between hidden md:flex shrink-0">
    <div>
        <!-- Logo -->
        <div class="p-6 border-b border-slate-800 flex items-center gap-3">
            <span class="text-3xl">🐍</span>
            <div>
                <h2 class="font-bold text-base text-white leading-tight">Snake Pedia</h2>
                <span class="text-xs text-slate-400">{{ __('ui.dashboard.panel') }}</span>
            </div>
        </div>
        <!-- Profile Ringkas -->
        <div class="p-4 bg-slate-950/50 m-4 rounded-xl border border-slate-800/60 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 font-bold flex items-center justify-center uppercase shrink-0">
                {{ substr(auth()->user()->username ?? 'U', 0, 1) }}
            </div>
            <div class="overflow-hidden">
                <p class="font-semibold text-sm text-white truncate">{{ auth()->user()->username ?? 'Admin' }}</p>
                <span class="inline-block px-2 py-0.5 text-[10px] font-semibold rounded bg-emerald-500/10 text-emerald-400 uppercase tracking-wider border border-emerald-500/20">
                    {{ __('ui.users.'.(auth()->user()->role ?? 'admin')) }}
                </span>
            </div>
        </div>
        <!-- Navigasi -->
        <nav class="px-4 space-y-1 mt-2">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : 'hover:text-slate-100 hover:bg-slate-800/60' }}">
                <span>📊</span>
                <span>{{ __('ui.navigation.dashboard') }}</span>
            </a>
            <a href="{{ route('management.ular.index') }}" class="sidebar-link {{ request()->routeIs('management.ular.*') ? 'sidebar-link-active' : 'hover:text-slate-100 hover:bg-slate-800/60' }}">
                <span>🐍</span>
                <span>{{ __('ui.navigation.manage_snakes') }}</span>
            </a>
            <!-- Link Manajemen Taksonomi -->
            <a href="{{ route('taxonomy.taksonomi.index') }}" class="sidebar-link {{ request()->routeIs('taxonomy.taksonomi.*') ? 'sidebar-link-active' : 'hover:text-slate-100 hover:bg-slate-800/60' }}">
                <span>🔬</span>
                <span>{{ __('ui.navigation.taxonomy') }}</span>
            </a>
            <a href="{{ route('taxonomy.categories-families.index') }}" class="sidebar-link {{ request()->routeIs('taxonomy.categories-families.*') ? 'sidebar-link-active' : 'hover:text-slate-100 hover:bg-slate-800/60' }}">
                <span>🏷️</span>
                <span>{{ __('ui.navigation.categories') }}</span>
            </a>
            <a href="{{ route('education.penanganan-gigitan.index') }}" class="sidebar-link {{ request()->routeIs('education.penanganan-gigitan.*') ? 'sidebar-link-active' : 'hover:text-slate-100 hover:bg-slate-800/60' }}">
                <span>🏥</span>
                <span>{{ __('ui.navigation.first_aid') }}</span>
            </a>
            <!-- Section Pengaturan Sistem -->
            <div class="sidebar-section-title">{{ __('ui.navigation.settings') }}</div>
            <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'sidebar-link-active' : 'hover:text-slate-100 hover:bg-slate-800/60' }}">
                <span>👥</span>
                <span>{{ __('ui.navigation.users') }}</span>
            </a>
        </nav>
    </div>
    <!-- Modal Trigger Logout -->
    <div class="p-4 border-t border-slate-800">
        <button type="button" onclick="openLogoutModal()" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-red-400 hover:bg-red-500/10 rounded-xl transition-colors cursor-pointer">
            <span>🚪</span>
            <span>{{ __('ui.navigation.logout') }}</span>
        </button>
    </div>
</aside>