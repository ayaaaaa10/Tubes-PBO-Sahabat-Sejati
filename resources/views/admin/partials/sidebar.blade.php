<aside class="w-68 shrink-0 bg-white border-r border-slate-200 flex flex-col justify-between min-h-screen">
    <div>
        <div class="p-5 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-teal-700 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </div>
                <div>
                    <h1 class="font-display text-base font-bold text-slate-900 leading-tight">Sahabat Sejati</h1>
                    <p class="text-xs text-slate-500">Portal Admin Klinik</p>
                </div>
            </div>
        </div>

        <nav class="p-4 space-y-1 text-sm">
            <a href="{{ route('admin.laporan.index') }}"
               class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.laporan.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                Laporan Kunjungan & Pendapatan
            </a>
            <a href="{{ route('admin.permintaan-jadwal.index') }}"
               class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.permintaan-jadwal.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                Permintaan Jadwal Dokter
            </a>
            <a href="{{ route('admin.pemeriksaan.index') }}"
               class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.pemeriksaan.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                Kelola Pemeriksaan
            </a>
            <a href="{{ route('admin.pembayaran.index') }}"
               class="block px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.pembayaran.*') ? 'bg-teal-700 text-white font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                Kelola Pembayaran
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-slate-200">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-red-50 hover:text-red-700 text-sm font-medium text-slate-700 transition">
                Keluar
            </button>
        </form>
    </div>
</aside>
