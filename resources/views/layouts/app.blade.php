<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sahabat Sejati')</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen flex bg-[#F8FAFC] text-[#0F172A]">
    @php
        $role = null;
        $pegawai = null;
        foreach (['admin', 'resepsionis', 'dokter', 'kasir'] as $guard) {
            if (\Illuminate\Support\Facades\Auth::guard($guard)->check()) {
                $role = $guard;
                $pegawai = \Illuminate\Support\Facades\Auth::guard($guard)->user();
                break;
            }
        }

        $roleTitle = match ($role) {
            'admin' => 'Portal Admin Klinik',
            'resepsionis' => 'Portal Resepsionis',
            'dokter' => 'Portal Dokter Hewan',
            'kasir' => 'Portal Kasir Klinik',
            default => 'Klinik Hewan',
        };

        $menus = match ($role) {
            'admin' => [
                ['label' => 'Laporan Kunjungan & Pendapatan', 'route' => 'admin.laporan.index', 'pattern' => 'admin.laporan.*'],
                ['label' => 'Permintaan Jadwal Dokter', 'route' => 'admin.permintaan-jadwal.index', 'pattern' => 'admin.permintaan-jadwal.*'],
                ['label' => 'Kelola Pemeriksaan', 'route' => 'admin.pemeriksaan.index', 'pattern' => 'admin.pemeriksaan.*'],
                ['label' => 'Kelola Pembayaran', 'route' => 'admin.pembayaran.index', 'pattern' => 'admin.pembayaran.*'],
                ['label' => 'Kelola Admin', 'route' => 'admin.admins.index', 'pattern' => 'admin.admins.*'],
                ['label' => 'Kelola Dokter', 'route' => 'admin.dokters.index', 'pattern' => 'admin.dokters.*'],
                ['label' => 'Kelola Resepsionis', 'route' => 'admin.resepsionis.index', 'pattern' => 'admin.resepsionis.*'],
                ['label' => 'Kelola Kasir', 'route' => 'admin.kasirs.index', 'pattern' => 'admin.kasirs.*'],
                ['label' => 'Kelola Pemilik & Hewan', 'route' => 'admin.pemiliks.index', 'pattern' => 'admin.pemiliks.*'],
                ['label' => 'Kelola Antrean', 'route' => 'admin.antreans.index', 'pattern' => 'admin.antreans.*'],
            ],
            'resepsionis' => [
                ['label' => 'Data Pemilik', 'route' => 'resepsionis.pemiliks.index', 'pattern' => 'resepsionis.pemiliks.*'],
                ['label' => 'Data Hewan', 'route' => 'resepsionis.hewans.index', 'pattern' => 'resepsionis.hewans.*'],
                ['label' => 'Antrean Harian', 'route' => 'resepsionis.antreans.index', 'pattern' => 'resepsionis.antreans.*'],
            ],
            'dokter' => [
                ['label' => 'Antrean Saya', 'route' => 'dokter.antrean.index', 'pattern' => 'dokter.antrean.*'],
            ],
            'kasir' => [
                ['label' => 'Pembayaran & Nota', 'route' => 'kasir.pembayaran.index', 'pattern' => 'kasir.pembayaran.*'],
            ],
            default => [],
        };
    @endphp

    <aside class="w-64 shrink-0 bg-white border-r border-[#E2E8F0] flex flex-col justify-between min-h-screen">
        <div>
            <div class="p-5 border-b border-[#E2E8F0]">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-sahabat-sejati.jpg') }}" alt="Logo Klinik Hewan Sahabat Sejati" class="w-9 h-9 rounded-lg border border-[#E2E8F0] object-cover shrink-0 bg-white">
                    <div>
                        <h1 class="font-display text-sm font-bold text-[#0F172A] leading-tight">Sahabat Sejati</h1>
                        <p class="text-[11px] text-[#64748B]">{{ $roleTitle }}</p>
                    </div>
                </div>

                @if ($pegawai)
                    <div class="mt-4 p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-md bg-[#EFF6FF] text-[#1D4ED8] font-display font-bold text-xs flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($pegawai->getNama(), 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-semibold text-[#0F172A] truncate">{{ $pegawai->getNama() }}</div>
                                <div class="text-[11px] text-[#64748B] truncate">{{ $pegawai->tampilInfo() }}</div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <nav class="p-3 space-y-1 text-sm" aria-label="Navigasi utama">
                @foreach ($menus as $menu)
                    @if (\Illuminate\Support\Facades\Route::has($menu['route']))
                        <a href="{{ route($menu['route']) }}"
                           class="block px-3 py-2 rounded-lg transition {{ request()->routeIs($menu['pattern']) ? 'bg-[#EFF6FF] text-[#1D4ED8] font-semibold' : 'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
                            {{ $menu['label'] }}
                        </a>
                    @else
                        <span aria-disabled="true" class="block cursor-not-allowed rounded-lg px-3 py-2 text-sm text-[#94A3B8]">
                            {{ $menu['label'] }}
                        </span>
                    @endif
                @endforeach
            </nav>
        </div>

        <div class="p-4 border-t border-[#E2E8F0] text-xs text-[#94A3B8]">
            Klinik Hewan Sahabat Sejati
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 bg-white border-b border-[#E2E8F0] px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-sm min-w-0">
                <span class="text-[#64748B] hidden sm:inline">{{ $roleTitle }}</span>
                <span class="text-[#CBD5E1] hidden sm:inline">/</span>
                <h2 class="font-display text-sm font-semibold text-[#0F172A] truncate">@yield('heading', 'Dashboard')</h2>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden md:inline-block text-xs text-[#64748B]">{{ today()->translatedFormat('d M Y') }}</span>

                @if ($pegawai)
                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-medium text-[#0F172A] capitalize">
                        {{ $role }} Klinik
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F1F5F9] text-xs font-medium text-[#0F172A] transition duration-150">
                            Keluar
                        </button>
                    </form>
                @endif
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-5">
            @if (session('success'))
                <div role="status" class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
