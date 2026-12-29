<header class="sticky top-0 z-20 bg-white border-b border-[#E2E8F0] px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
    <div class="flex items-center gap-2 text-sm min-w-0">
        <span class="text-[#64748B] hidden sm:inline">Portal Kasir</span>
        <span class="text-[#CBD5E1] hidden sm:inline">/</span>
        <h2 class="font-display text-sm font-semibold text-[#0F172A] truncate">{{ $pageTitle ?? 'Tagihan & Pembayaran' }}</h2>
    </div>

    <div class="flex items-center gap-3">
        <span class="hidden md:inline-block text-xs text-[#64748B]">{{ today()->translatedFormat('d M Y') }}</span>

        <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-medium text-[#0F172A]">
            {{ $kasir->getNama() }} ({{ $kasir->loket }})
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="inline-flex items-center px-3 py-1.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F1F5F9] text-xs font-medium text-[#0F172A] transition duration-150">
                Keluar
            </button>
        </form>
    </div>
</header>
