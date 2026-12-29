@php
    $portalUrl = route('login');
    $portalLabel = 'Ke Halaman Masuk';

    try {
        if (auth('dokter')->check()) {
            $portalUrl = route('dokter.antrean.index');
            $portalLabel = 'Kembali ke Portal Dokter';
        } elseif (auth('kasir')->check()) {
            $portalUrl = route('kasir.pembayaran.index');
            $portalLabel = 'Kembali ke Portal Kasir';
        } elseif (auth('admin')->check()) {
            $portalUrl = route('admin.laporan.index');
            $portalLabel = 'Kembali ke Portal Admin';
        }
    } catch (\Throwable $e) {
        // Fallback aman ke halaman login bila koneksi/session bermasalah
    }

    $errorCode = trim($__env->yieldContent('code', '404'));
    $errorTitle = trim($__env->yieldContent('title', 'Terjadi Kesalahan'));
    $requestPath = request()->path() === '/' ? '/' : '/' . request()->path();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $errorCode }} — {{ $errorTitle }} | Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex flex-col justify-center items-center p-4 sm:p-8 relative overflow-x-hidden">
    <div class="pointer-events-none fixed inset-0 opacity-40" style="background-image: radial-gradient(#CBD5E1 1px, transparent 1px); background-size: 20px 20px;"></div>

    <div class="relative w-full max-w-2xl my-4">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl shadow-sm overflow-hidden">
            {{-- Top Window Bar --}}
            <div class="px-5 py-3.5 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-center justify-between gap-4">
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-3 h-3 rounded-full bg-[#EF4444]"></span>
                    <span class="w-3 h-3 rounded-full bg-[#F59E0B]"></span>
                    <span class="w-3 h-3 rounded-full bg-[#22C55E]"></span>
                </div>

                <div class="flex-1 max-w-sm mx-auto">
                    <div class="px-3 py-1 rounded-full bg-white border border-[#E2E8F0] text-[11px] text-[#64748B] truncate text-center font-mono">
                        sahabat-sejati.local{{ $requestPath }}
                    </div>
                </div>

                <a href="{{ $portalUrl }}" class="inline-flex items-center gap-2 shrink-0">
                    <img src="{{ asset('images/logo-sahabat-sejati.jpg') }}" alt="Logo Klinik" class="w-6 h-6 rounded-md border border-[#E2E8F0] object-cover bg-white">
                    <span class="hidden sm:inline font-display font-bold text-xs text-[#0F172A]">Sahabat Sejati</span>
                </a>
            </div>

            {{-- Judul & Isi Ringkas --}}
            <div class="px-6 py-12 sm:px-10 sm:py-14 text-center">
                <div class="font-display text-6xl sm:text-7xl font-bold tracking-tight text-[#0F172A] leading-none tabular-nums">
                    {{ $errorCode }}
                </div>
                <h1 class="font-display text-xl sm:text-2xl font-bold text-[#1D4ED8] mt-3">
                    @yield('subtitle', $errorTitle)
                </h1>
                <p class="text-sm text-[#64748B] mt-3 max-w-md mx-auto leading-relaxed">
                    @yield('message')
                </p>

                @hasSection('interactive')
                    <div class="mt-5 max-w-sm mx-auto">
                        @yield('interactive')
                    </div>
                @endif

                <div class="mt-7 flex flex-wrap items-center justify-center gap-2.5">
                    <a href="{{ $portalUrl }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold transition-colors">
                        {{ $portalLabel }}
                    </a>
                    <button type="button" onclick="if (history.length > 1) { history.back(); } else { window.location.href = '{{ $portalUrl }}'; }"
                            class="px-3.5 py-2 rounded-lg bg-white border border-[#CBD5E1] hover:bg-[#F1F5F9] text-[#0F172A] text-xs font-medium transition-colors cursor-pointer">
                        Kembali
                    </button>
                    <button type="button" onclick="window.location.reload()"
                            class="px-3.5 py-2 rounded-lg bg-white border border-[#CBD5E1] hover:bg-[#F1F5F9] text-[#0F172A] text-xs font-medium transition-colors cursor-pointer">
                        Muat Ulang
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
