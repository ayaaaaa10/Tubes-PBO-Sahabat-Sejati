<header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <h2 class="font-display text-lg font-bold text-slate-900 truncate">{{ $pageTitle ?? 'Portal Dokter' }}</h2>
        <span class="hidden sm:inline-block text-xs text-slate-400">|</span>
        <span class="hidden sm:inline-block text-xs font-medium text-slate-500">{{ today()->translatedFormat('d F Y') }}</span>
    </div>

    <div class="flex items-center gap-2.5">
        @if ($showRefresh ?? false)
            <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-xs font-medium text-slate-600">
                <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                Live AJAX
            </span>
            <button type="button" onclick="fetchAntrean()"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition duration-150">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                </svg>
                Segarkan
            </button>
        @endif

        <a href="{{ route('dokter.jadwal.index') }}"
           class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 hover:bg-slate-100 text-xs font-medium text-slate-700 transition duration-150">
            <span class="w-2 h-2 rounded-full bg-teal-600"></span>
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
