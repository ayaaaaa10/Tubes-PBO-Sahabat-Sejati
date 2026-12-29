<header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-6 lg:px-8 h-16 flex items-center justify-between gap-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="flex items-center gap-2 text-sm min-w-0">
        <span class="text-slate-400 font-medium hidden sm:inline">Portal Dokter</span>
        <span class="text-slate-300 hidden sm:inline">/</span>
        <h2 class="font-display text-base font-bold text-slate-900 truncate">{{ $pageTitle ?? 'Dashboard' }}</h2>
    </div>

    <div class="flex items-center gap-3">
        <span class="hidden md:inline-block text-xs text-slate-500">{{ today()->translatedFormat('d M Y') }}</span>

        <a href="{{ route('dokter.jadwal.index') }}"
           class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 hover:bg-blue-50 text-xs font-medium text-slate-700 transition">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            <span class="max-w-[160px] truncate">{{ $dokter->getNama() }}</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-xs font-semibold text-red-700 transition duration-150">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</header>
