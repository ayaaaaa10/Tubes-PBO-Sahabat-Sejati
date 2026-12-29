<aside class="w-72 shrink-0 bg-teal-700 text-white flex flex-col justify-between min-h-screen">
    <div>
        <div class="p-5 border-b border-teal-600/70">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-bold text-lg">
                    +
                </div>
                <div>
                    <h1 class="text-base font-bold leading-tight">Sahabat Sejati</h1>
                    <p class="text-xs text-teal-100">Portal Dokter Hewan</p>
                </div>
            </div>

            <div class="mt-4 p-3 rounded-xl bg-teal-800/70 border border-teal-600/50">
                <div class="text-sm font-semibold truncate">{{ $dokter->getNama() }}</div>
                <div class="text-xs text-teal-100 mt-0.5 truncate">{{ $dokter->spesialisasi }}</div>
                <div class="text-[11px] text-teal-200 mt-1.5 pt-1.5 border-t border-teal-600/40">
                    Jadwal: {{ $dokter->jadwal_praktik }}
                </div>
            </div>
        </div>

        <nav class="p-4 space-y-1.5 text-sm">
            <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-teal-200">
                Operasional Medis
            </div>

            <a href="{{ route('dokter.antrean.index') }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dokter.antrean.*', 'dokter.pemeriksaan.*') ? 'bg-teal-900/80 font-semibold text-white' : 'text-teal-50 hover:bg-teal-800/60' }}">
                <span>Antrean Hari Ini</span>
                @if (($waitingCount ?? 0) > 0)
                    <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-amber-500 text-white">
                        {{ $waitingCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('dokter.riwayat.index') }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dokter.riwayat.index') ? 'bg-teal-900/80 font-semibold text-white' : 'text-teal-50 hover:bg-teal-800/60' }}">
                <span>Riwayat Pemeriksaan</span>
            </a>

            <a href="{{ route('dokter.pasien.index') }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dokter.pasien.*', 'dokter.riwayat.hewan') ? 'bg-teal-900/80 font-semibold text-white' : 'text-teal-50 hover:bg-teal-800/60' }}">
                <span>Pasien & Rekam Medis</span>
            </a>

            <div class="px-3 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-teal-200">
                Pengaturan Praktik
            </div>

            <a href="{{ route('dokter.jadwal.index') }}"
               class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dokter.jadwal.*') ? 'bg-teal-900/80 font-semibold text-white' : 'text-teal-50 hover:bg-teal-800/60' }}">
                <span>Jadwal Praktik Saya</span>
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-teal-600/70">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full px-3 py-2.5 rounded-lg bg-teal-900/60 hover:bg-teal-900 text-sm font-medium text-teal-50 text-center transition">
                Keluar (Logout)
            </button>
        </form>
    </div>
</aside>
