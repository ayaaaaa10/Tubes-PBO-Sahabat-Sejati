<aside class="w-64 shrink-0 bg-white border-r border-[#E2E8F0] flex flex-col justify-between min-h-screen">
    <div>
        <div class="p-5 border-b border-[#E2E8F0]">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#1D4ED8] text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-display text-sm font-bold text-[#0F172A] leading-tight">Sahabat Sejati</h1>
                    <p class="text-[11px] text-[#64748B]">Portal Admin Klinik</p>
                </div>
            </div>
        </div>

        <nav class="p-3 space-y-1 text-sm">
            <a href="{{ route('admin.laporan.index') }}"
               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Laporan Kunjungan & Pendapatan
            </a>
            <a href="{{ route('admin.permintaan-jadwal.index') }}"
               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.permintaan-jadwal.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Permintaan Jadwal Dokter
            </a>
            <a href="{{ route('admin.pemeriksaan.index') }}"
               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.pemeriksaan.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Kelola Pemeriksaan
            </a>
            <a href="{{ route('admin.pembayaran.index') }}"
               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.pembayaran.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                Kelola Pembayaran
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-[#E2E8F0] text-xs text-[#94A3B8]">
        Klinik Hewan Sahabat Sejati
    </div>
</aside>
