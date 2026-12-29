<header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <h2 class="font-display text-lg font-bold text-slate-900 truncate">{{ $pageTitle ?? 'Portal Admin' }}</h2>
        <span class="hidden sm:inline-block text-xs text-slate-400">|</span>
        <span class="hidden sm:inline-block text-xs font-medium text-slate-500">{{ today()->translatedFormat('d F Y') }}</span>
    </div>

    <div class="flex items-center gap-2.5">
        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F4F7FB] border border-slate-200 text-xs font-medium text-slate-700">
            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
            Admin Klinik
        </span>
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
