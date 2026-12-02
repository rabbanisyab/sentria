<nav>
    {{-- DESKTOP FLOATING SIDEBAR --}}
    <aside class="hidden lg:flex fixed top-5 bottom-5 left-5 z-40 w-64 flex-col rounded-[28px] bg-white/90 border border-white shadow-[8px_8px_24px_rgba(79,95,160,0.10),-5px_-5px_16px_rgba(255,255,255,0.9)]">
        <div class="h-20 flex items-center px-7 border-b border-[#EEF0FA]">
            <a href="{{ route('dashboard') }}" class="flex items-center">
                <img src="{{ asset('img/logo_sentria_light.png') }}" alt="Sentria" class="h-10 w-auto">
            </a>
        </div>

        <div class="flex-1 px-4 py-6">
            <p class="px-3 mb-4 text-[11px] font-bold text-[#9AA3C1] uppercase tracking-[0.16em]">Menu</p>
            <div class="space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#EEF0FF] text-[#526FE5] font-semibold shadow-[inset_3px_3px_7px_rgba(82,111,229,0.08),inset_-3px_-3px_7px_rgba(255,255,255,0.9)]' : 'text-[#7D87A8] hover:bg-[#F6F7FF] hover:text-[#526FE5]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6"/></svg>
                    <span class="text-sm">Dashboard</span>
                </a>

                <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('transactions.*') ? 'bg-[#EEF0FF] text-[#526FE5] font-semibold shadow-[inset_3px_3px_7px_rgba(82,111,229,0.08),inset_-3px_-3px_7px_rgba(255,255,255,0.9)]' : 'text-[#7D87A8] hover:bg-[#F6F7FF] hover:text-[#526FE5]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10M7 12h10M7 17h6"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16v16H4z"/></svg>
                    <span class="text-sm">Transactions</span>
                </a>

                <a href="{{ route('history.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('history.*') ? 'bg-[#EEF0FF] text-[#526FE5] font-semibold shadow-[inset_3px_3px_7px_rgba(82,111,229,0.08),inset_-3px_-3px_7px_rgba(255,255,255,0.9)]' : 'text-[#7D87A8] hover:bg-[#F6F7FF] hover:text-[#526FE5]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2"/><path stroke-linecap="round" stroke-linejoin="round" d="M20 12a8 8 0 11-16 0 8 8 0 0116 0z"/></svg>
                    <span class="text-sm">History</span>
                </a>

                <a href="{{ route('accounts.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('accounts.*') ? 'bg-[#EEF0FF] text-[#526FE5] font-semibold shadow-[inset_3px_3px_7px_rgba(82,111,229,0.08),inset_-3px_-3px_7px_rgba(255,255,255,0.9)]' : 'text-[#7D87A8] hover:bg-[#F6F7FF] hover:text-[#526FE5]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 10v9M9 10v9M15 10v9M19 10v9M3 19h18M4 7l8-4 8 4"/></svg>
                    <span class="text-sm">Accounts</span>
                </a>

                {{-- Reports --}}
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('reports.*') ? 'bg-[#EEF0FF] text-[#526FE5] font-semibold shadow-[inset_3px_3px_7px_rgba(82,111,229,0.08),inset_-3px_-3px_7px_rgba(255,255,255,0.9)]' : 'text-[#7D87A8] hover:bg-[#F6F7FF] hover:text-[#526FE5]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h17"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 15l3-4 3 2 5-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 6h2v2"/></svg>
                    <span class="text-sm">Reports</span>
                </a>
            </div>
        </div>

        <div class="p-4 border-t border-[#EEF0FA]">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-3 rounded-2xl transition {{ request()->routeIs('profile.*') ? 'bg-[#F1F0FF]' : 'hover:bg-[#F6F7FF]' }}">
                <div class="w-10 h-10 shrink-0 rounded-2xl bg-gradient-to-br from-[#526FE5] to-[#8565DB] text-white flex items-center justify-center font-bold shadow-md shadow-[#526FE5]/20">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-[#35416B] truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-[#929BB7] truncate">{{ auth()->user()->email }}</p>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium text-[#929BB7] hover:bg-[#FFF0F2] hover:text-[#D65B7A] transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m0 0l4-4m-4 4l4 4"/><path stroke-linecap="round" stroke-linejoin="round" d="M10 5V4a1 1 0 011-1h7a1 1 0 011 1v16a1 1 0 01-1-1v-1"/></svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- MOBILE & TABLET HEADER --}}
    <header class="lg:hidden fixed top-0 inset-x-0 z-40 px-4 pt-3">
        <div class="h-16 px-4 flex items-center justify-between rounded-[22px] bg-[#F8F9FF]/95 backdrop-blur-xl border border-white/90 shadow-[6px_6px_16px_rgba(82,111,229,0.09),-4px_-4px_12px_rgba(255,255,255,0.95)]">
            <a href="{{ route('dashboard') }}" class="flex items-center">
                <img src="{{ asset('img/logo_sentria_light.png') }}" alt="Sentria" class="h-8 w-auto">
            </a>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('profile.edit') }}" aria-label="Profile" class="w-10 h-10 rounded-2xl bg-[#EEF0FF] text-[#526FE5] flex items-center justify-center font-bold text-sm shadow-[3px_3px_7px_rgba(82,111,229,0.12),-3px_-3px_7px_rgba(255,255,255,0.95)] active:scale-95 transition">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="Logout" class="w-10 h-10 rounded-2xl bg-[#FCEBF0] text-[#D65B7A] flex items-center justify-center shadow-[3px_3px_7px_rgba(214,91,122,0.10),-3px_-3px_7px_rgba(255,255,255,0.95)] active:scale-95 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m0 0l4-4m-4 4l4 4"/><path stroke-linecap="round" stroke-linejoin="round" d="M10 5V4a1 1 0 011-1h7a1 1 0 011 1v16a1 1 0 01-1-1v-1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- MOBILE & TABLET BOTTOM NAVIGATION --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-50 px-2 pb-3" style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom));">
        <div class="grid grid-cols-6 h-[72px] rounded-[24px] bg-[#F8F9FF]/95 backdrop-blur-xl border border-white/90 shadow-[7px_7px_20px_rgba(82,111,229,0.12),-5px_-5px_14px_rgba(255,255,255,0.95)]">
            <a href="{{ route('dashboard') }}" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}" class="flex min-w-0 flex-col items-center justify-center gap-1">
                <div class="w-9 h-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('dashboard') ? 'bg-[#526FE5] text-white shadow-[3px_4px_9px_rgba(82,111,229,0.28)]' : 'text-[#929BB7]' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6"/></svg>
                </div>
                <span class="text-[9px] font-semibold {{ request()->routeIs('dashboard') ? 'text-[#526FE5]' : 'text-[#929BB7]' }}">Home</span>
            </a>

            <a href="{{ route('transactions.index') }}" aria-current="{{ request()->routeIs('transactions.*') ? 'page' : 'false' }}" class="flex min-w-0 flex-col items-center justify-center gap-1">
                <div class="w-9 h-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('transactions.*') ? 'bg-[#526FE5] text-white shadow-[3px_4px_9px_rgba(82,111,229,0.28)]' : 'text-[#929BB7]' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10M7 12h10M7 17h6"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16v16H4z"/></svg>
                </div>
                <span class="text-[9px] font-semibold {{ request()->routeIs('transactions.*') ? 'text-[#526FE5]' : 'text-[#929BB7]' }}">Trans.</span>
            </a>

            <a href="{{ route('history.index') }}" aria-current="{{ request()->routeIs('history.*') ? 'page' : 'false' }}" class="flex min-w-0 flex-col items-center justify-center gap-1">
                <div class="w-9 h-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('history.*') ? 'bg-[#526FE5] text-white shadow-[3px_4px_9px_rgba(82,111,229,0.28)]' : 'text-[#929BB7]' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2"/><path stroke-linecap="round" stroke-linejoin="round" d="M20 12a8 8 0 11-16 0 8 8 0 0116 0z"/></svg>
                </div>
                <span class="text-[9px] font-semibold {{ request()->routeIs('history.*') ? 'text-[#526FE5]' : 'text-[#929BB7]' }}">History</span>
            </a>

            <a href="{{ route('accounts.index') }}" aria-current="{{ request()->routeIs('accounts.*') ? 'page' : 'false' }}" class="flex min-w-0 flex-col items-center justify-center gap-1">
                <div class="w-9 h-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('accounts.*') ? 'bg-[#526FE5] text-white shadow-[3px_4px_9px_rgba(82,111,229,0.28)]' : 'text-[#929BB7]' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 10v9M9 10v9M15 10v9M19 10v9M3 19h18M4 7l8-4 8 4"/></svg>
                </div>
                <span class="text-[9px] font-semibold {{ request()->routeIs('accounts.*') ? 'text-[#526FE5]' : 'text-[#929BB7]' }}">Accounts</span>
            </a>

            <a href="{{ route('reports.expenses') }}" aria-current="{{ request()->routeIs('reports.*') ? 'page' : 'false' }}" class="flex min-w-0 flex-col items-center justify-center gap-1">
                <div class="w-9 h-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('reports.*') ? 'bg-[#8565DB] text-white shadow-[3px_4px_9px_rgba(133,101,219,0.28)]' : 'text-[#929BB7]' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h17"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 15l3-4 3 2 5-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M17 6h2v2"/></svg>
                </div>
                <span class="text-[9px] font-semibold {{ request()->routeIs('reports.*') ? 'text-[#8565DB]' : 'text-[#929BB7]' }}">Reports</span>
            </a>

            <a href="{{ route('profile.edit') }}" aria-current="{{ request()->routeIs('profile.*') ? 'page' : 'false' }}" class="flex min-w-0 flex-col items-center justify-center gap-1">
                <div class="w-9 h-9 rounded-2xl flex items-center justify-center {{ request()->routeIs('profile.*') ? 'bg-[#8565DB] text-white shadow-[3px_4px_9px_rgba(133,101,219,0.28)]' : 'text-[#929BB7]' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19a6 6 0 00-6 0"/><circle cx="12" cy="8" r="4"/></svg>
                </div>
                <span class="text-[9px] font-semibold {{ request()->routeIs('profile.*') ? 'text-[#8565DB]' : 'text-[#929BB7]' }}">Profile</span>
            </a>
        </div>
    </div>
</nav>