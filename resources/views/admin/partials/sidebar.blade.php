<aside class="w-68 shrink-0 bg-[#0F172A] text-slate-200 flex flex-col justify-between min-h-screen">
    <div>
        <div class="p-5 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-display text-base font-bold text-white leading-tight">Sahabat Sejati</h1>
                    <p class="text-xs text-slate-400">Portal Admin Klinik</p>
                </div>
            </div>
        </div>

        <nav class="p-4 space-y-1 text-sm">
            <a href="{{ route('admin.laporan.index') }}"
               class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.laporan.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Laporan Kunjungan & Pendapatan
            </a>
            <a href="{{ route('admin.permintaan-jadwal.index') }}"
               class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.permintaan-jadwal.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Permintaan Jadwal Dokter
            </a>
            <a href="{{ route('admin.pemeriksaan.index') }}"
               class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.pemeriksaan.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Kelola Pemeriksaan
            </a>
            <a href="{{ route('admin.pembayaran.index') }}"
               class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.pembayaran.*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Kelola Pembayaran
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
        <div class="font-medium text-slate-200">Klinik Hewan Sahabat Sejati</div>
        <div class="mt-0.5">Portal Internal Admin</div>
    </div>
</aside>
