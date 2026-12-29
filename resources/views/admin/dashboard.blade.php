<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Sahabat Sejati</title>
    @include('partials.head-assets')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Dashboard Operasional'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#0F172A]">Dashboard Klinik Sahabat Sejati</h2>
                    <p class="text-sm text-[#64748B] mt-0.5">Ringkasan operasional harian, tren kunjungan, pendapatan, dan beban dokter.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.laporan.pdf') }}"
                       class="px-3.5 py-2 rounded-lg bg-white border border-[#CBD5E1] text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-semibold transition">
                        Unduh Laporan PDF
                    </a>
                    <a href="{{ route('admin.permintaan-jadwal.index') }}"
                       class="px-3.5 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold transition">
                        Cek Permintaan Jadwal ({{ $permintaanPending }})
                    </a>
                </div>
            </div>

            {{-- 4 Kartu Statistik Utama --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Pasien Hewan Terdaftar</div>
                    <div class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">{{ $totalHewan }}</div>
                    <div class="text-xs text-[#64748B] mt-1">{{ $totalPemilik }} pemilik terdaftar</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Kunjungan Hari Ini</div>
                    <div class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">{{ $kunjunganHariIni }}</div>
                    <div class="text-xs text-[#1D4ED8] font-medium mt-1">{{ $antreanAktif }} antrean aktif berjalan</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Pendapatan Bulan Ini</div>
                    <div class="font-display text-2xl font-bold text-[#0F172A] mt-1.5 tabular-nums">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
                    <div class="text-xs text-[#64748B] mt-1">Transaksi berstatus lunas</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Usulan Jadwal Dokter</div>
                    <div class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">{{ $permintaanPending }}</div>
                    <div class="text-xs text-[#64748B] mt-1">Menunggu persetujuan Admin</div>
                </div>
            </div>

            {{-- 2 Grafik: Tren 7 Hari + Metode Pembayaran --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-8 bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="font-display text-sm font-bold text-[#0F172A]">Tren Kunjungan 7 Hari Terakhir</h3>
                            <p class="text-xs text-[#64748B]">Jumlah pasien masuk per hari</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md bg-[#EFF6FF] text-[#1D4ED8] text-[11px] font-semibold">7 Hari</span>
                    </div>
                    <div class="h-64">
                        <canvas id="chart-kunjungan"></canvas>
                    </div>
                </div>

                <div class="lg:col-span-4 bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="mb-4">
                        <h3 class="font-display text-sm font-bold text-[#0F172A]">Metode Pembayaran Lunas</h3>
                        <p class="text-xs text-[#64748B]">Distribusi transaksi kasir</p>
                    </div>
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="chart-metode"></canvas>
                    </div>
                </div>
            </div>

            {{-- 2 Panel Bawah: Kunjungan Terbaru + Beban Dokter --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-7 bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                        <h3 class="font-display text-sm font-bold text-[#0F172A]">Kunjungan Terbaru</h3>
                        <a href="{{ route('admin.laporan.index') }}" class="text-xs font-medium text-[#1D4ED8] hover:underline">Lihat Laporan</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-2.5 font-medium">Tanggal</th>
                                    <th class="px-4 py-2.5 font-medium">Pasien</th>
                                    <th class="px-4 py-2.5 font-medium">Dokter</th>
                                    <th class="px-4 py-2.5 font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8F0]">
                                @forelse ($kunjunganTerbaru as $k)
                                    <tr class="hover:bg-[#F8FAFC]">
                                        <td class="px-4 py-2.5 text-xs tabular-nums text-[#64748B]">{{ $k->tanggal_kunjungan }}</td>
                                        <td class="px-4 py-2.5">
                                            <div class="font-medium text-xs text-[#0F172A]">{{ $k->nama_hewan }}</div>
                                            <div class="text-[11px] text-[#64748B]">{{ $k->nama_pemilik }}</div>
                                        </td>
                                        <td class="px-4 py-2.5 text-xs text-[#475569]">{{ $k->nama_dokter }}</td>
                                        <td class="px-4 py-2.5">
                                            <span class="px-2 py-0.5 rounded text-[11px] font-medium {{ $k->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-[#EFF6FF] text-[#1D4ED8] border border-[#BFDBFE]' }}">
                                                {{ ucfirst($k->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-xs text-[#64748B]">Belum ada data kunjungan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                        <h3 class="font-display text-sm font-bold text-[#0F172A]">Dokter &amp; Antrean Aktif</h3>
                        <a href="{{ route('admin.dokters.index') }}" class="text-xs font-medium text-[#1D4ED8] hover:underline">Kelola</a>
                    </div>
                    <div class="p-4 space-y-2.5">
                        @foreach ($dokters as $d)
                            <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-xs font-semibold text-[#0F172A] truncate">{{ $d->nama_dokter }}</div>
                                    <div class="text-[11px] text-[#64748B] truncate">{{ $d->jadwal_praktik }}</div>
                                </div>
                                <span class="shrink-0 px-2.5 py-1 rounded-md bg-[#EFF6FF] text-[#1D4ED8] text-xs font-semibold tabular-nums">
                                    {{ $d->antrean_aktif }} aktif
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function initAdminCharts() {
            function render() {
                if (typeof Chart === 'undefined') return;

                const c1 = document.getElementById('chart-kunjungan');
                if (c1) {
                    new Chart(c1, {
                        type: 'bar',
                        data: {
                            labels: @json($labels7Hari),
                            datasets: [{
                                label: 'Kunjungan',
                                data: @json($kunjungan7Hari),
                                backgroundColor: '#1D4ED8',
                                borderRadius: 6,
                                maxBarThickness: 32,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true, ticks: { precision: 0, color: '#64748B' }, grid: { color: '#F1F5F9' } },
                                x: { ticks: { color: '#64748B' }, grid: { display: false } }
                            }
                        }
                    });
                }

                const c2 = document.getElementById('chart-metode');
                if (c2) {
                    new Chart(c2, {
                        type: 'doughnut',
                        data: {
                            labels: @json($metodeLabels),
                            datasets: [{
                                data: @json($metodeCounts),
                                backgroundColor: ['#1D4ED8', '#0EA5E9', '#10B981', '#64748B'],
                                borderWidth: 0,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '62%',
                            plugins: {
                                legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14, color: '#475569', font: { size: 11 } } }
                            }
                        }
                    });
                }
            }

            if (typeof Chart === 'undefined') {
                const s = document.createElement('script');
                s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
                s.onload = render;
                document.head.appendChild(s);
            } else {
                render();
            }
        })();
    </script>
</body>
</html>
