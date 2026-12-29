<aside class="w-64 shrink-0 bg-white border-r border-[#E2E8F0] flex flex-col justify-between min-h-screen">
    <div>
        <div class="p-5 border-b border-[#E2E8F0]">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-sahabat-sejati.jpg') }}" alt="Logo Klinik Hewan Sahabat Sejati" class="w-9 h-9 rounded-lg border border-[#E2E8F0] object-cover shrink-0 bg-white">
                <div>
                    <h1 class="font-display text-sm font-bold text-[#0F172A] leading-tight">Sahabat Sejati</h1>
                    <p class="text-[11px] text-[#64748B]">Portal Admin Klinik</p>
                </div>
            </div>

            @if (auth('admin')->check())
                @php($adminUser = auth('admin')->user())
                <div class="mt-4 p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-md bg-[#EFF6FF] text-[#1D4ED8] font-display font-bold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($adminUser->getNama(), 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-[#0F172A] truncate">{{ $adminUser->getNama() }}</div>
                            <div class="text-[11px] text-[#64748B] truncate">{{ $adminUser->jabatan }}</div>
                        </div>
                    </div>
                </div>
            @endif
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

            @if (\Illuminate\Support\Facades\Route::has('admin.admins.index'))
                <div class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-[#94A3B8]">
                    Master Data Staf
                </div>
                <a href="{{ route('admin.admins.index') }}"
                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.admins.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Admin
                </a>
                <a href="{{ route('admin.dokters.index') }}"
                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.dokters.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Dokter
                </a>
                <a href="{{ route('admin.resepsionis.index') }}"
                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.resepsionis.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Resepsionis
                </a>
                <a href="{{ route('admin.kasirs.index') }}"
                   class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.kasirs.*') ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                    Kelola Kasir
                </a>
            @endif
        </nav>
    </div>

    <div class="p-4 border-t border-[#E2E8F0] text-xs text-[#94A3B8]">
        Klinik Hewan Sahabat Sejati
    </div>
</aside>
