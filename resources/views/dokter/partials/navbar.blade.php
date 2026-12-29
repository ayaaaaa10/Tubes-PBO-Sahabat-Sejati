<header class="sticky top-0 z-20 bg-white border-b border-[#E5E7EB] px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
    <div class="flex items-center gap-2 text-sm min-w-0">
        <span class="text-[#6B7280] hidden sm:inline">Portal Dokter</span>
        <span class="text-[#D1D5DB] hidden sm:inline">/</span>
        <h2 class="font-display text-sm font-semibold text-[#111827] truncate">{{ $pageTitle ?? 'Dashboard' }}</h2>
    </div>

    <div class="flex items-center gap-3">
        <span class="hidden md:inline-block text-xs text-[#6B7280]">{{ today()->translatedFormat('d M Y') }}</span>

        <a href="{{ route('dokter.jadwal.index') }}"
           class="hidden sm:inline-flex items-center gap-2 px-2.5 py-1 rounded-md bg-[#F9FAFB] border border-[#E5E7EB] hover:bg-[#F3F4F6] text-xs font-medium text-[#111827] transition">
            <span class="max-w-[160px] truncate">{{ $dokter->getNama() }}</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#D1D5DB] bg-white hover:bg-[#F9FAFB] text-xs font-medium text-[#111827] transition duration-150">
                <span>Keluar</span>
            </button>
        </form>
    </div>
</header>
