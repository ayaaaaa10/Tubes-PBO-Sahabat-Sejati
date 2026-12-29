<aside class="w-64 shrink-0 bg-white border-r border-[#E5E7EB] flex flex-col justify-between min-h-screen">
    <div>
        <div class="p-5 border-b border-[#E5E7EB]">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#18181B] text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-display text-sm font-bold text-[#111827] leading-tight">Sahabat Sejati</h1>
                    <p class="text-[11px] text-[#6B7280]">Portal Admin Klinik</p>
                </div>
            </div>
        </div>

        <nav class="p-3 space-y-1 text-sm">
            <a href="{{ route('admin.laporan.index') }}"
               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#F3F4F6] text-[#111827] font-semibold' : 'text-[#6B7280] hover:bg-[#F9FAFB] hover:text-[#111827]' }}">
                Laporan Kunjungan & Pendapatan
            </a>
            <a href="{{ route('admin.permintaan-jadwal.index') }}"
               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.permintaan-jadwal.*') ? 'bg-[#F3F4F6] text-[#111827] font-semibold' : 'text-[#6B7280] hover:bg-[#F9FAFB] hover:text-[#111827]' }}">
                Permintaan Jadwal Dokter
            </a>
            <a href="{{ route('admin.pemeriksaan.index') }}"
               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.pemeriksaan.*') ? 'bg-[#F3F4F6] text-[#111827] font-semibold' : 'text-[#6B7280] hover:bg-[#F9FAFB] hover:text-[#111827]' }}">
                Kelola Pemeriksaan
            </a>
            <a href="{{ route('admin.pembayaran.index') }}"
               class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.pembayaran.*') ? 'bg-[#F3F4F6] text-[#111827] font-semibold' : 'text-[#6B7280] hover:bg-[#F9FAFB] hover:text-[#111827]' }}">
                Kelola Pembayaran
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-[#E5E7EB] text-xs text-[#9CA3AF]">
        Klinik Hewan Sahabat Sejati
    </div>
</aside>
