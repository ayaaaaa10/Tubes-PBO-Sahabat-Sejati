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
                    <p class="text-[11px] text-[#6B7280]">Portal Dokter Hewan</p>
                </div>
            </div>

            <div class="mt-4 p-3 rounded-lg bg-[#F9FAFB] border border-[#E5E7EB]">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-md bg-[#E5E7EB] text-[#111827] font-display font-bold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($dokter->getNama(), 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-[#111827] truncate">{{ $dokter->getNama() }}</div>
                        <div class="text-[11px] text-[#6B7280] truncate">{{ $dokter->spesialisasi }}</div>
                    </div>
                </div>
            </div>
        </div>

        <nav class="p-3 space-y-1 text-sm">
            <div class="px-3 pb-1 text-[11px] font-medium uppercase tracking-wider text-[#9CA3AF]">
                Menu Utama
            </div>

            <a href="{{ route('dokter.antrean.index') }}"
               class="flex items-center justify-between px-3 py-2 rounded-lg transition duration-150 {{ request()->routeIs('dokter.antrean.*', 'dokter.pemeriksaan.*') ? 'bg-[#F3F4F6] text-[#111827] font-semibold' : 'text-[#6B7280] hover:bg-[#F9FAFB] hover:text-[#111827]' }}">
                <span class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z"/>
                    </svg>
                    <span>Antrean Hari Ini</span>
                </span>
                @if (($waitingCount ?? 0) > 0)
                    <span id="sidebar-waiting-badge" class="px-2 py-0.5 text-[11px] font-semibold rounded-md tabular-nums bg-[#E5E7EB] text-[#111827]">
                        {{ $waitingCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('dokter.riwayat.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition duration-150 {{ request()->routeIs('dokter.riwayat.index') ? 'bg-[#F3F4F6] text-[#111827] font-semibold' : 'text-[#6B7280] hover:bg-[#F9FAFB] hover:text-[#111827]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z"/>
                </svg>
                <span>Riwayat Pemeriksaan</span>
            </a>

            <a href="{{ route('dokter.pasien.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition duration-150 {{ request()->routeIs('dokter.pasien.*', 'dokter.riwayat.hewan') ? 'bg-[#F3F4F6] text-[#111827] font-semibold' : 'text-[#6B7280] hover:bg-[#F9FAFB] hover:text-[#111827]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
                </svg>
                <span>Pasien & Rekam Medis</span>
            </a>

            <div class="px-3 pt-4 pb-1 text-[11px] font-medium uppercase tracking-wider text-[#9CA3AF]">
                Praktik
            </div>

            <a href="{{ route('dokter.jadwal.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition duration-150 {{ request()->routeIs('dokter.jadwal.*') ? 'bg-[#F3F4F6] text-[#111827] font-semibold' : 'text-[#6B7280] hover:bg-[#F9FAFB] hover:text-[#111827]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                </svg>
                <span>Jadwal Praktik</span>
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-[#E5E7EB] text-xs text-[#9CA3AF]">
        Klinik Hewan Sahabat Sejati
    </div>
</aside>
