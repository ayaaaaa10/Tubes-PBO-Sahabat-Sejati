<aside class="w-64 shrink-0 bg-white border-r border-[#E2E8F0] flex flex-col justify-between min-h-screen">
    <div>
        <div class="p-5 border-b border-[#E2E8F0]">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#1D4ED8] text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-display text-sm font-bold text-[#0F172A] leading-tight">Sahabat Sejati</h1>
                    <p class="text-[11px] text-[#64748B]">Portal Kasir Klinik</p>
                </div>
            </div>

            <div class="mt-4 p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-md bg-[#EFF6FF] text-[#1D4ED8] font-display font-bold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($kasir->getNama(), 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-[#0F172A] truncate">{{ $kasir->getNama() }}</div>
                        <div class="text-[11px] text-[#64748B] truncate">{{ $kasir->loket }}</div>
                    </div>
                </div>
            </div>
        </div>

        <nav class="p-3 space-y-1 text-sm">
            <div class="px-3 pb-1 text-[11px] font-medium uppercase tracking-wider text-[#94A3B8]">
                Transaksi Kasir
            </div>

            <a href="{{ route('kasir.pembayaran.index') }}"
               class="flex items-center justify-between px-3 py-2 rounded-lg transition duration-150 {{ request()->routeIs('kasir.pembayaran.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                <span class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185Z"/>
                    </svg>
                    <span>Tagihan Menunggu</span>
                </span>
                @if (($unpaidCount ?? 0) > 0)
                    <span id="sidebar-unpaid-badge" class="px-2 py-0.5 text-[11px] font-semibold rounded-md tabular-nums bg-[#EFF6FF] text-[#1D4ED8]">
                        {{ $unpaidCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('kasir.riwayat.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition duration-150 {{ request()->routeIs('kasir.riwayat.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span>Riwayat Pembayaran</span>
            </a>

            <a href="{{ route('kasir.rekap.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition duration-150 {{ request()->routeIs('kasir.rekap.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
                </svg>
                <span>Rekap Shift Kasir</span>
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-[#E2E8F0] text-xs text-[#94A3B8]">
        Klinik Hewan Sahabat Sejati
    </div>
</aside>
