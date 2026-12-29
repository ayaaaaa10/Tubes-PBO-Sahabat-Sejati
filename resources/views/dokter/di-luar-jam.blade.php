<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Di Luar Jam Kerja — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => $pageTitle ?? 'Akses Dibatasi'])

        <main class="flex-1 p-6 lg:p-8 max-w-4xl w-full flex items-center justify-center">
            <div class="w-full max-w-xl bg-white border border-[#E2E8F0] rounded-2xl p-8 text-center space-y-5">
                <div class="w-12 h-12 rounded-xl bg-[#EFF6FF] border border-[#BFDBFE] text-[#1D4ED8] flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <div class="space-y-2">
                    <h2 class="font-display text-xl font-bold text-[#0F172A]">Di Luar Hari / Jam Kerja</h2>
                    <p class="text-sm text-[#64748B] leading-relaxed">
                        Maaf, halaman ini tidak bisa diakses di luar jadwal praktik Anda. Hanya halaman <strong>Riwayat Rekam Medis</strong> dan <strong>Pasien</strong> yang dapat dibuka kapan saja.
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-xs text-[#475569] space-y-1">
                    <div>Jadwal Praktik Aktif Anda: <strong class="text-[#0F172A]">{{ $dokter->jadwal_praktik }}</strong></div>
                    <div>Waktu Saat Ini: <strong class="text-[#0F172A]">{{ now()->translatedFormat('l, H:i') }} WIB</strong></div>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2.5 pt-1">
                    <a href="{{ route('dokter.riwayat.index') }}"
                       class="px-4 py-2.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold transition">
                        Buka Riwayat Pemeriksaan
                    </a>
                    <a href="{{ route('dokter.pasien.index') }}"
                       class="px-4 py-2.5 rounded-lg bg-white border border-[#CBD5E1] hover:bg-[#F1F5F9] text-[#0F172A] text-xs font-medium transition">
                        Pasien &amp; Rekam Medis
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
