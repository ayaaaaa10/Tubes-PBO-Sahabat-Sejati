@php
    $portalUrl = route('login');
    $portalLabel = 'Ke Halaman Masuk';
    $shortcuts = [
        ['label' => 'Halaman Masuk Staf', 'url' => route('login'), 'desc' => 'Login menggunakan akun Admin, Dokter, Kasir, atau Resepsionis'],
    ];

    try {
        if (auth('dokter')->check()) {
            $portalUrl = route('dokter.antrean.index');
            $portalLabel = 'Kembali ke Portal Dokter';
            $shortcuts = [
                ['label' => 'Antrean Hari Ini', 'url' => route('dokter.antrean.index'), 'desc' => 'Daftar pasien menunggu & selesai diperiksa'],
                ['label' => 'Pasien & Rekam Medis', 'url' => route('dokter.pasien.index'), 'desc' => 'Cari data hewan dan catatan medis'],
                ['label' => 'Riwayat Pemeriksaan', 'url' => route('dokter.riwayat.index'), 'desc' => 'Arsip pemeriksaan yang sudah selesai'],
                ['label' => 'Jadwal Praktik', 'url' => route('dokter.jadwal.index'), 'desc' => 'Lihat jadwal & ajukan perubahan ke Admin'],
            ];
        } elseif (auth('kasir')->check()) {
            $portalUrl = route('kasir.pembayaran.index');
            $portalLabel = 'Kembali ke Portal Kasir';
            $shortcuts = [
                ['label' => 'Tagihan Menunggu', 'url' => route('kasir.pembayaran.index'), 'desc' => 'Proses pembayaran pasien selesai periksa'],
                ['label' => 'Riwayat Pembayaran', 'url' => route('kasir.riwayat.index'), 'desc' => 'Transaksi lunas hari ini & riwayat lama'],
                ['label' => 'Rekap Shift Kasir', 'url' => route('kasir.rekap.index'), 'desc' => 'Ringkasan pemasukan per metode bayar'],
            ];
        } elseif (auth('admin')->check()) {
            $portalUrl = route('admin.laporan.index');
            $portalLabel = 'Kembali ke Portal Admin';
            $shortcuts = [
                ['label' => 'Laporan Klinik', 'url' => route('admin.laporan.index'), 'desc' => 'Rekap kunjungan, pendapatan & ekspor PDF'],
                ['label' => 'Permintaan Jadwal', 'url' => route('admin.permintaan-jadwal.index'), 'desc' => 'Setujui atau tolak usulan jadwal dokter'],
                ['label' => 'Data Pemeriksaan', 'url' => route('admin.pemeriksaan.index'), 'desc' => 'Pantau seluruh catatan pemeriksaan'],
                ['label' => 'Data Pembayaran', 'url' => route('admin.pembayaran.index'), 'desc' => 'Pantau seluruh transaksi kasir'],
            ];
        }
    } catch (\Throwable $e) {
        // Fallback aman ke halaman login bila koneksi/session bermasalah
    }

    $errorCode = trim($__env->yieldContent('code', '404'));
    $errorTitle = trim($__env->yieldContent('title', 'Terjadi Kesalahan'));
    $requestPath = request()->path() === '/' ? '/' : '/' . request()->path();
    $timestamp = now()->format('d M Y, H:i:s');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $errorCode }} — {{ $errorTitle }} | Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex flex-col justify-between p-4 sm:p-6">
    <header class="max-w-3xl w-full mx-auto flex items-center justify-between pt-2">
        <a href="{{ $portalUrl }}" class="inline-flex items-center gap-2.5 group">
            <img src="{{ asset('images/logo-sahabat-sejati.jpg') }}" alt="Logo Klinik Hewan Sahabat Sejati" class="w-9 h-9 rounded-lg border border-[#E2E8F0] object-cover bg-white">
            <div>
                <span class="font-display font-bold text-sm text-[#0F172A] block leading-tight group-hover:text-[#1D4ED8] transition-colors">Sahabat Sejati</span>
                <span class="text-[11px] text-[#64748B]">Klinik Hewan Operasional</span>
            </div>
        </a>
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#EFF6FF] border border-[#BFDBFE] text-[#1D4ED8] text-xs font-semibold tabular-nums">
            <span class="w-1.5 h-1.5 rounded-full bg-[#1D4ED8]"></span>
            HTTP {{ $errorCode }}
        </span>
    </header>

    <main class="max-w-3xl w-full mx-auto my-8">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6">
                <div class="space-y-2.5 max-w-xl">
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-medium text-[#64748B]">
                        @yield('badge', 'Status Sistem')
                    </div>
                    <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#0F172A] tracking-tight">
                        @yield('heading')
                    </h1>
                    <p class="text-sm text-[#64748B] leading-relaxed">
                        @yield('message')
                    </p>
                </div>

                {{-- Interaktif: Kartu status kode error yang bisa diklik untuk cek ulang --}}
                <button type="button" id="code-badge-btn" title="Klik untuk melihat animasi cek status"
                        class="shrink-0 w-24 h-24 rounded-xl bg-[#EFF6FF] border border-[#BFDBFE] flex flex-col items-center justify-center text-[#1D4ED8] hover:bg-[#DBEAFE] transition-colors cursor-pointer select-none">
                    <span class="font-display text-3xl font-bold tabular-nums leading-none">{{ $errorCode }}</span>
                    <span id="code-badge-sub" class="text-[10px] font-semibold uppercase tracking-wider mt-1.5 text-[#1E40AF]">Klik Cek</span>
                </button>
            </div>

            {{-- Slot konten interaktif khusus per halaman error (countdown, filter rute, dll) --}}
            @hasSection('interactive')
                @yield('interactive')
            @endif

            {{-- Tombol Aksi Utama --}}
            <div class="flex flex-wrap items-center gap-2.5 pt-1">
                <a href="{{ $portalUrl }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                    </svg>
                    {{ $portalLabel }}
                </a>

                <button type="button" onclick="if (history.length > 1) { history.back(); } else { window.location.href = '{{ $portalUrl }}'; }"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-white border border-[#CBD5E1] hover:bg-[#F8FAFC] text-[#0F172A] text-sm font-medium transition-colors cursor-pointer">
                    <svg class="w-4 h-4 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    Halaman Sebelumnya
                </button>

                <button type="button" id="refresh-page-btn" onclick="window.location.reload()"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-white border border-[#CBD5E1] hover:bg-[#F8FAFC] text-[#0F172A] text-sm font-medium transition-colors cursor-pointer">
                    <svg class="w-4 h-4 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
                    </svg>
                    Muat Ulang
                </button>
            </div>

            {{-- Navigasi Cepat Interaktif dengan Filter Pencarian --}}
            <div class="pt-5 border-t border-[#E2E8F0] space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Navigasi Cepat Portal</h2>
                    <div class="relative sm:w-64">
                        <input type="text" id="shortcut-filter" placeholder="Cari halaman tujuan..."
                               class="w-full rounded-lg border border-[#CBD5E1] bg-[#F8FAFC] pl-8 pr-3 py-1.5 text-xs text-[#0F172A] placeholder:text-[#94A3B8] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                        <svg class="w-3.5 h-3.5 text-[#94A3B8] absolute left-2.5 top-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </div>
                </div>

                <div id="shortcut-list" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach ($shortcuts as $item)
                        <a href="{{ $item['url'] }}" data-label="{{ strtolower($item['label'] . ' ' . $item['desc']) }}"
                           class="shortcut-item p-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#EFF6FF] hover:border-[#BFDBFE] transition-colors flex items-center justify-between gap-3 group">
                            <div class="min-w-0">
                                <div class="text-xs font-semibold text-[#0F172A] group-hover:text-[#1D4ED8] truncate">{{ $item['label'] }}</div>
                                <div class="text-[11px] text-[#64748B] truncate mt-0.5">{{ $item['desc'] }}</div>
                            </div>
                            <svg class="w-4 h-4 text-[#94A3B8] group-hover:text-[#1D4ED8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </a>
                    @endforeach
                </div>
                <p id="shortcut-empty" class="hidden text-xs text-[#64748B] py-2">Tidak ada halaman yang cocok dengan kata kunci tersebut.</p>
            </div>

            {{-- Panel Diagnostik Teknis Interaktif (Expand/Collapse + Salin) --}}
            <div class="pt-3 border-t border-[#E2E8F0]">
                <div class="flex items-center justify-between">
                    <button type="button" id="toggle-diag-btn" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#64748B] hover:text-[#0F172A] cursor-pointer">
                        <svg id="diag-chevron" class="w-3.5 h-3.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                        </svg>
                        Detail Teknis untuk Pelaporan
                    </button>
                    <button type="button" id="copy-diag-btn" class="text-xs font-medium text-[#1D4ED8] hover:text-[#1E40AF] cursor-pointer">
                        Salin Detail
                    </button>
                </div>

                <div id="diag-panel" class="hidden mt-3 p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-mono text-[#475569] space-y-1">
                    <div><span class="text-[#64748B]">Kode HTTP :</span> {{ $errorCode }} ({{ $errorTitle }})</div>
                    <div><span class="text-[#64748B]">Path URL  :</span> {{ $requestPath }}</div>
                    <div><span class="text-[#64748B]">Metode    :</span> {{ request()->method() }}</div>
                    <div><span class="text-[#64748B]">Waktu     :</span> {{ $timestamp }}</div>
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-3xl w-full mx-auto text-center text-xs text-[#94A3B8] pb-2">
        Klinik Hewan Sahabat Sejati • Sistem Informasi Operasional
    </footer>

    <script>
        (function () {
            const filterInput = document.getElementById('shortcut-filter');
            const items = document.querySelectorAll('.shortcut-item');
            const emptyMsg = document.getElementById('shortcut-empty');

            if (filterInput) {
                filterInput.addEventListener('input', function () {
                    const q = this.value.trim().toLowerCase();
                    let visible = 0;
                    items.forEach(function (el) {
                        const match = !q || el.dataset.label.includes(q);
                        el.classList.toggle('hidden', !match);
                        if (match) visible++;
                    });
                    if (emptyMsg) emptyMsg.classList.toggle('hidden', visible > 0);
                });
            }

            const toggleBtn = document.getElementById('toggle-diag-btn');
            const diagPanel = document.getElementById('diag-panel');
            const chevron = document.getElementById('diag-chevron');
            if (toggleBtn && diagPanel) {
                toggleBtn.addEventListener('click', function () {
                    const open = diagPanel.classList.toggle('hidden');
                    if (chevron) chevron.style.transform = open ? 'rotate(0deg)' : 'rotate(90deg)';
                });
            }

            const copyBtn = document.getElementById('copy-diag-btn');
            if (copyBtn) {
                copyBtn.addEventListener('click', function () {
                    const text = `HTTP {{ $errorCode }} ({{ $errorTitle }}) | {{ request()->method() }} {{ $requestPath }} | {{ $timestamp }}`;
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(text).then(function () {
                            copyBtn.textContent = 'Tersalin!';
                            setTimeout(function () { copyBtn.textContent = 'Salin Detail'; }, 2000);
                        });
                    }
                });
            }

            const badgeBtn = document.getElementById('code-badge-btn');
            const badgeSub = document.getElementById('code-badge-sub');
            if (badgeBtn && badgeSub) {
                const states = ['Klik Cek', 'Status: {{ $errorCode }}', 'Siap Navigasi'];
                let idx = 0;
                badgeBtn.addEventListener('click', function () {
                    idx = (idx + 1) % states.length;
                    badgeSub.textContent = states[idx];
                });
            }
        })();
    </script>
</body>
</html>
