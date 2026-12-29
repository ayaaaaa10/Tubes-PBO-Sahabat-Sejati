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
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex flex-col justify-center items-center p-4 sm:p-8 relative overflow-x-hidden">
    {{-- Latar titik halus seperti gaya referensi --}}
    <div class="pointer-events-none fixed inset-0 opacity-40" style="background-image: radial-gradient(#CBD5E1 1px, transparent 1px); background-size: 20px 20px;"></div>

    <div class="relative w-full max-w-4xl my-4">
        {{-- Kartu Window Utama bergaya Browser Mockup --}}
        <div class="bg-white border border-[#E2E8F0] rounded-2xl overflow-visible shadow-sm">
            {{-- Top Window Bar --}}
            <div class="px-5 py-3.5 bg-[#F8FAFC] border-b border-[#E2E8F0] rounded-t-2xl flex items-center justify-between gap-4">
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-3 h-3 rounded-full bg-[#EF4444]"></span>
                    <span class="w-3 h-3 rounded-full bg-[#F59E0B]"></span>
                    <span class="w-3 h-3 rounded-full bg-[#22C55E]"></span>
                </div>

                <div class="flex-1 max-w-md mx-auto">
                    <div class="px-3 py-1 rounded-full bg-white border border-[#E2E8F0] text-[11px] text-[#64748B] truncate text-center font-mono">
                        sahabat-sejati.local{{ $requestPath }}
                    </div>
                </div>

                <a href="{{ $portalUrl }}" class="inline-flex items-center gap-2 shrink-0">
                    <img src="{{ asset('images/logo-sahabat-sejati.jpg') }}" alt="Logo Klinik" class="w-6 h-6 rounded-md border border-[#E2E8F0] object-cover bg-white">
                    <span class="hidden sm:inline font-display font-bold text-xs text-[#0F172A]">Sahabat Sejati</span>
                </a>
            </div>

            {{-- Konten Tengah + Floating Status Card --}}
            <div class="p-6 sm:p-10 relative">
                {{-- Hero Angka Besar Terpusat --}}
                <div class="text-center max-w-xl mx-auto">
                    <div class="font-display text-6xl sm:text-7xl font-bold tracking-tight text-[#0F172A] leading-none tabular-nums">
                        {{ $errorCode }}
                    </div>
                    <h1 class="font-display text-xl sm:text-2xl font-bold text-[#1D4ED8] mt-2">
                        @yield('subtitle', $errorTitle)
                    </h1>
                    <p class="text-sm text-[#64748B] mt-2.5 leading-relaxed">
                        @yield('message')
                    </p>
                </div>

                {{-- Area 2 Kolom: Kartu Info Kiri + Floating Status Card Kanan --}}
                <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                    {{-- Kartu Kiri: Ilustrasi Status + Pesan Singkat + Aksi --}}
                    <div class="lg:col-span-7 bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-5 flex flex-col justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#EFF6FF] border border-[#BFDBFE] text-[#1D4ED8] flex items-center justify-center shrink-0">
                                @yield('icon')
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-[#0F172A]">@yield('heading')</div>
                                <div class="text-xs text-[#64748B] mt-1 leading-relaxed">@yield('hint', 'Gunakan tombol aksi di bawah untuk melanjutkan pekerjaan Anda di portal.')</div>
                                <div class="mt-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#FEF3C7] border border-[#FDE68A] text-[#92400E] text-[11px] font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span id="status-pill-text">@yield('pill', 'Silakan coba beberapa saat lagi atau kembali ke portal')</span>
                                </div>
                            </div>
                        </div>

                        @hasSection('interactive')
                            @yield('interactive')
                        @endif

                        <div class="flex flex-wrap items-center gap-2 pt-1">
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

                    {{-- Kartu Kanan: Status Checklist Interaktif (mirip Server Status di referensi) --}}
                    <div class="lg:col-span-5 bg-white border border-[#E2E8F0] rounded-xl p-5 flex flex-col justify-between relative">
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-display text-sm font-bold text-[#0F172A]">Status Sistem</span>
                            <span class="w-7 h-7 rounded-lg bg-[#1D4ED8] text-white flex items-center justify-center text-xs font-bold">!</span>
                        </div>

                        <div class="space-y-2.5">
                            @yield('status_list')
                        </div>

                        <p id="status-tip" class="mt-3 text-[11px] text-[#64748B] bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg px-3 py-2">
                            Klik salah satu indikator di atas untuk melihat penjelasan singkat.
                        </p>
                    </div>
                </div>

                {{-- Navigasi Cepat + Filter Interaktif --}}
                <div class="mt-6 pt-5 border-t border-[#E2E8F0] space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Navigasi Cepat Portal</span>
                        <input type="text" id="shortcut-filter" placeholder="Cari halaman tujuan..."
                               class="sm:w-60 rounded-lg border border-[#CBD5E1] bg-[#F8FAFC] px-3 py-1.5 text-xs text-[#0F172A] placeholder:text-[#94A3B8] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    </div>

                    <div id="shortcut-list" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach ($shortcuts as $item)
                            <a href="{{ $item['url'] }}" data-label="{{ strtolower($item['label'] . ' ' . $item['desc']) }}"
                               class="shortcut-item px-3.5 py-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#EFF6FF] hover:border-[#BFDBFE] transition-colors flex items-center justify-between gap-3 group">
                                <div class="min-w-0">
                                    <div class="text-xs font-semibold text-[#0F172A] group-hover:text-[#1D4ED8] truncate">{{ $item['label'] }}</div>
                                    <div class="text-[11px] text-[#64748B] truncate">{{ $item['desc'] }}</div>
                                </div>
                                <svg class="w-4 h-4 text-[#94A3B8] group-hover:text-[#1D4ED8] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                    <p id="shortcut-empty" class="hidden text-xs text-[#64748B]">Tidak ada halaman yang cocok.</p>
                </div>

                {{-- Footer Detail Teknis --}}
                <div class="mt-4 pt-3 border-t border-[#E2E8F0] flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#64748B]">
                    <span class="font-mono">HTTP {{ $errorCode }} • {{ request()->method() }} {{ $requestPath }} • {{ $timestamp }}</span>
                    <button type="button" id="copy-diag-btn" class="font-semibold text-[#1D4ED8] hover:text-[#1E40AF] cursor-pointer">
                        Salin Detail Error
                    </button>
                </div>
            </div>
        </div>
    </div>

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

            const statusTip = document.getElementById('status-tip');
            document.querySelectorAll('[data-tip]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (statusTip) statusTip.textContent = btn.getAttribute('data-tip');
                });
            });

            const copyBtn = document.getElementById('copy-diag-btn');
            if (copyBtn) {
                copyBtn.addEventListener('click', function () {
                    const text = `HTTP {{ $errorCode }} ({{ $errorTitle }}) | {{ request()->method() }} {{ $requestPath }} | {{ $timestamp }}`;
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(text).then(function () {
                            copyBtn.textContent = 'Tersalin!';
                            setTimeout(function () { copyBtn.textContent = 'Salin Detail Error'; }, 2000);
                        });
                    }
                });
            }
        })();
    </script>
</body>
</html>
