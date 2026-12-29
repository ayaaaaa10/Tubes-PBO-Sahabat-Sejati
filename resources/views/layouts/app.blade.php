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

        $menus = match ($role) {
            'admin' => [
                ['label' => 'Kelola Admin', 'route' => 'admin.admins.index', 'pattern' => 'admin.admins.*'],
                ['label' => 'Kelola Dokter', 'route' => 'admin.dokters.index', 'pattern' => 'admin.dokters.*'],
                ['label' => 'Kelola Resepsionis', 'route' => 'admin.resepsionis.index', 'pattern' => 'admin.resepsionis.*'],
                ['label' => 'Kelola Kasir', 'route' => 'admin.kasirs.index', 'pattern' => 'admin.kasirs.*'],
                ['label' => 'Kelola Pemilik & Hewan', 'route' => 'admin.pemiliks.index', 'pattern' => 'admin.pemiliks.*'],
                ['label' => 'Kelola Antrean', 'route' => 'admin.antreans.index', 'pattern' => 'admin.antreans.*'],
                ['label' => 'Kelola Pemeriksaan', 'route' => 'admin.pemeriksaan.index', 'pattern' => 'admin.pemeriksaan.*'],
                ['label' => 'Kelola Pembayaran', 'route' => 'admin.pembayaran.index', 'pattern' => 'admin.pembayaran.*'],
                ['label' => 'Laporan', 'route' => 'admin.laporan.index', 'pattern' => 'admin.laporan.*'],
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

    <aside class="flex w-64 shrink-0 flex-col justify-between bg-teal-700 text-white">
        <div>
            <div class="border-b border-teal-600 p-5">
                <h1 class="font-display text-lg font-bold">Sahabat Sejati</h1>
                <p class="mt-1 text-xs text-teal-100">Klinik Hewan</p>
            </div>

            @if ($pegawai)
                <div class="border-b border-teal-600 px-5 py-4">
                    <p class="text-sm font-semibold">{{ $pegawai->getNama() }}</p>
                    <p class="mt-1 text-xs text-teal-100">{{ $pegawai->tampilInfo() }}</p>
                    <p class="mt-2 text-[11px] uppercase tracking-wide text-teal-200">{{ $role }}</p>
                </div>
            @endif

            <nav class="space-y-1 p-3" aria-label="Navigasi utama">
                @foreach ($menus as $menu)
                    @if (\Illuminate\Support\Facades\Route::has($menu['route']))
                        <a href="{{ route($menu['route']) }}"
                           class="block rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs($menu['pattern']) ? 'bg-white font-semibold text-teal-800' : 'text-teal-50 hover:bg-teal-600' }}">
                            {{ $menu['label'] }}
                        </a>
                    @else
                        <span aria-disabled="true" class="block cursor-not-allowed rounded-lg px-3 py-2 text-sm text-teal-200">
                            {{ $menu['label'] }}
                        </span>
                    @endif
                @endforeach
            </nav>
        </div>

        <div class="border-t border-teal-600 p-4">
            @if ($pegawai)
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg border border-teal-500 px-3 py-2 text-sm font-medium text-white transition hover:bg-teal-600">
                        Logout
                    </button>
                </form>
            @endif
            <p class="mt-3 text-center text-[11px] text-teal-200">Klinik Hewan Sahabat Sejati</p>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="border-b border-[#E2E8F0] bg-white px-6 py-4">
            <h2 class="font-display text-lg font-semibold text-[#0F172A]">@yield('heading', 'Klinik Hewan Sahabat Sejati')</h2>
        </header>

        <main class="flex-1 space-y-5 bg-[#F8FAFC] p-6">
            @if (session('success'))
                <div role="status" class="rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="rounded-lg bg-red-100 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
