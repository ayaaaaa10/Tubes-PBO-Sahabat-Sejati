<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter — Sahabat Sejati</title>
    @include('partials.head-assets')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Dashboard & Antrean Hari Ini'])

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full space-y-6">
            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2.5 shadow-sm">
                    <svg class="w-4 h-4 shrink-0 text-emerald-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @php
                $totalHariIni = max(1, $summary['menunggu'] + $summary['diperiksa'] + $summary['sudah_dicek']);
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-white rounded-xl p-5 shadow-[0_1px_3px_rgba(15,23,42,0.06)] border border-slate-200/80">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Menunggu Diperiksa</span>
                        <span class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                        </span>
                    </div>
                    <div id="stat-menunggu" class="font-display text-3xl font-bold text-slate-900 mt-2 tabular-nums">{{ $summary['menunggu'] }}</div>
                    <div class="mt-3 h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-full" style="width: {{ round(($summary['menunggu'] / $totalHariIni) * 100) }}%"></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-[0_1px_3px_rgba(15,23,42,0.06)] border border-slate-200/80">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Sedang Diperiksa</span>
                        <span class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3"/>
                            </svg>
                        </span>
                    </div>
                    <div id="stat-diperiksa" class="font-display text-3xl font-bold text-slate-900 mt-2 tabular-nums">{{ $summary['diperiksa'] }}</div>
                    <div class="mt-3 h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-600 rounded-full" style="width: {{ round(($summary['diperiksa'] / $totalHariIni) * 100) }}%"></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-[0_1px_3px_rgba(15,23,42,0.06)] border border-slate-200/80">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Sudah Dicek Hari Ini</span>
                        <span class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="flex items-baseline gap-2 mt-2">
                        <span id="stat-selesai" class="font-display text-3xl font-bold text-emerald-700 tabular-nums">{{ $summary['sudah_dicek'] }}</span>
                        <span class="text-xs font-medium text-slate-500">pasien</span>
                    </div>
                    <div class="mt-3 h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ round(($summary['sudah_dicek'] / $totalHariIni) * 100) }}%"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <section class="lg:col-span-8 space-y-6">
                    <div class="bg-white rounded-xl shadow-[0_1px_3px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
                        <div class="p-4 border-b border-slate-200 flex flex-wrap gap-3 items-center justify-between">
                            <div class="flex items-center gap-3">
                                <h3 class="font-display font-bold text-sm text-slate-900">Antrean Aktif</h3>
                                <span id="aktif-count-label" class="px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 tabular-nums">{{ $antreanAktif->count() }} pasien</span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <div class="flex gap-1" id="status-tabs">
                                    <button type="button" data-status="" onclick="setStatusFilter('')"
                                        class="status-tab px-2.5 py-1 rounded-lg text-xs font-semibold transition {{ !$statusFilter ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                        Semua
                                    </button>
                                    <button type="button" data-status="menunggu" onclick="setStatusFilter('menunggu')"
                                        class="status-tab px-2.5 py-1 rounded-lg text-xs font-semibold transition {{ $statusFilter === 'menunggu' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                                        Menunggu
                                    </button>
                                    <button type="button" data-status="diperiksa" onclick="setStatusFilter('diperiksa')"
                                        class="status-tab px-2.5 py-1 rounded-lg text-xs font-semibold transition {{ $statusFilter === 'diperiksa' ? 'bg-blue-700 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100' }}">
                                        Diperiksa
                                    </button>
                                </div>

                                <input id="search-antrean" type="text" value="{{ $search }}"
                                    placeholder="Cari hewan / pemilik..."
                                    class="w-44 rounded-lg border border-slate-300 px-3 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-blue-700">
                            </div>
                        </div>

                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3">No.</th>
                                    <th class="px-4 py-3">Pasien Hewan</th>
                                    <th class="px-4 py-3">Pemilik</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="antrean-aktif-tbody" class="divide-y divide-slate-200">
                                @forelse ($antreanAktif as $item)
                                    <tr class="hover:bg-blue-50/40 transition duration-100">
                                        <td class="px-4 py-3.5 font-display font-bold text-blue-700 tabular-nums">#{{ $item->nomor_antrean }}</td>
                                        <td class="px-4 py-3.5">
                                            <div class="font-semibold text-slate-900">{{ $item->nama_hewan }}</div>
                                            <div class="text-xs text-slate-500">{{ $item->jenis_hewan }} · {{ $item->ras }} · {{ $item->umur }} thn ({{ $item->berat_badan }} kg)</div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <div class="text-slate-800">{{ $item->nama_pemilik }}</div>
                                            <div class="text-xs text-slate-500 tabular-nums">{{ $item->no_hp_pemilik }}</div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            @if ($item->status === 'menunggu')
                                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu</span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Diperiksa</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                            <a href="{{ route('dokter.riwayat.hewan', $item->id_hewan) }}"
                                               class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                                Riwayat
                                            </a>
                                            <a href="{{ route('dokter.pemeriksaan.create', $item->id_antrean) }}"
                                               class="inline-block px-3 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold">
                                                {{ $item->status === 'diperiksa' ? 'Lanjutkan' : 'Periksa' }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada antrean aktif saat ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-white rounded-xl shadow-[0_1px_3px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
                        <div class="px-4 py-3.5 border-b border-slate-200 flex items-center justify-between">
                            <h3 class="font-display font-bold text-sm text-slate-900">Pasien Selesai Diperiksa Hari Ini</h3>
                            <span id="selesai-count-label" class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 tabular-nums">
                                {{ $antreanSelesai->count() }} sudah dicek
                            </span>
                        </div>
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3">No.</th>
                                    <th class="px-4 py-3">Pasien & Pemilik</th>
                                    <th class="px-4 py-3">Diagnosa & Tindakan</th>
                                    <th class="px-4 py-3 text-right">Rekam Medis</th>
                                </tr>
                            </thead>
                            <tbody id="antrean-selesai-tbody" class="divide-y divide-slate-200">
                                @forelse ($antreanSelesai as $done)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-4 py-3.5 font-display font-bold text-emerald-700 tabular-nums">#{{ $done->nomor_antrean }}</td>
                                        <td class="px-4 py-3.5">
                                            <div class="font-semibold text-slate-900">{{ $done->nama_hewan }} ({{ $done->jenis_hewan }})</div>
                                            <div class="text-xs text-slate-500">Pemilik: {{ $done->nama_pemilik }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs">
                                            <div class="font-medium text-slate-800">{{ $done->diagnosa ?? '-' }}</div>
                                            <div class="text-slate-500 mt-0.5">{{ $done->tindakan_medis ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-right">
                                            <a href="{{ route('dokter.riwayat.hewan', $done->id_hewan) }}"
                                               class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                                Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada pasien yang selesai diperiksa hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <aside class="lg:col-span-4 space-y-5">
                    <div class="bg-white rounded-xl p-5 shadow-[0_1px_3px_rgba(15,23,42,0.06)] border border-slate-200/80">
                        <h3 class="font-display font-bold text-sm text-slate-900 mb-3">Proporsi Antrean Hari Ini</h3>
                        <div class="h-48 flex items-center justify-center">
                            <canvas id="queueChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-5 shadow-[0_1px_3px_rgba(15,23,42,0.06)] border border-slate-200/80">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-display font-bold text-sm text-slate-900">Dokter Bertugas Hari Ini</h3>
                            <a href="{{ route('dokter.jadwal.index') }}" class="text-xs font-semibold text-blue-700 hover:underline">Lihat Jadwal</a>
                        </div>
                        <div class="space-y-3">
                            @foreach ($rekanDokter as $rekan)
                                <div class="p-3 rounded-xl border {{ $rekan->id_dokter === $dokter->getId() ? 'border-blue-200 bg-blue-50/50' : 'border-slate-200 bg-slate-50' }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $rekan->nama_dokter }}</div>
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-white border border-slate-200 text-slate-700 tabular-nums shrink-0">
                                            {{ $rekan->antrean_aktif }} aktif
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $rekan->spesialisasi }}</div>
                                    <div class="text-[11px] text-slate-600 mt-1.5">{{ $rekan->jadwal_praktik }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </main>
    </div>

    <script>
        let currentStatus = @json($statusFilter ?? '');
        let searchTimer = null;
        let lastSnapshot = @json(json_encode(['a' => $antreanAktif->pluck('status', 'id_antrean'), 's' => $antreanSelesai->count()]));

        const queueChart = new Chart(document.getElementById('queueChart'), {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Diperiksa', 'Selesai'],
                datasets: [{
                    data: [{{ $summary['menunggu'] }}, {{ $summary['diperiksa'] }}, {{ $summary['sudah_dicek'] }}],
                    backgroundColor: ['#F59E0B', '#2563EB', '#10B981'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } }
                }
            }
        });

        function setStatusFilter(status) {
            currentStatus = status;
            document.querySelectorAll('.status-tab').forEach(btn => {
                const active = btn.dataset.status === status;
                btn.className = 'status-tab px-2.5 py-1 rounded-lg text-xs font-semibold transition ' + (
                    active
                        ? (status === 'menunggu' ? 'bg-amber-600 text-white' : 'bg-blue-700 text-white')
                        : 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                );
            });
            fetchAntrean(true);
        }

        document.getElementById('search-antrean').addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => fetchAntrean(true), 250);
        });

        async function fetchAntrean(forceRender = false) {
            const q = document.getElementById('search-antrean').value.trim();
            const params = new URLSearchParams();
            if (currentStatus) params.set('status', currentStatus);
            if (q) params.set('q', q);

            const res = await fetch(`{{ route('dokter.antrean.index') }}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            const snapshotMap = {};
            data.antrean_aktif.forEach(i => snapshotMap[i.id_antrean] = i.status);
            const nextSnapshot = JSON.stringify({ a: snapshotMap, s: data.antrean_selesai.length });

            if (!forceRender && nextSnapshot !== lastSnapshot && !q && !currentStatus) {
                window.location.reload();
                return;
            }
            lastSnapshot = nextSnapshot;

            document.getElementById('stat-menunggu').textContent = data.summary.menunggu;
            document.getElementById('stat-diperiksa').textContent = data.summary.diperiksa;
            document.getElementById('stat-selesai').textContent = data.summary.sudah_dicek;

            queueChart.data.datasets[0].data = [data.summary.menunggu, data.summary.diperiksa, data.summary.sudah_dicek];
            queueChart.update();

            const badge = document.getElementById('sidebar-waiting-badge');
            if (badge) badge.textContent = data.summary.menunggu;

            document.getElementById('aktif-count-label').textContent = `${data.antrean_aktif.length} pasien`;
            document.getElementById('selesai-count-label').textContent = `${data.antrean_selesai.length} sudah dicek`;

            const aktifTbody = document.getElementById('antrean-aktif-tbody');
            if (!data.antrean_aktif.length) {
                aktifTbody.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada antrean aktif saat ini.</td></tr>';
            } else {
                aktifTbody.innerHTML = data.antrean_aktif.map(item => {
                    const badgeClass = item.status === 'menunggu' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-700';
                    const label = item.status === 'menunggu' ? 'Menunggu' : 'Diperiksa';
                    const btnLabel = item.status === 'diperiksa' ? 'Lanjutkan' : 'Periksa';
                    return `
                        <tr class="hover:bg-blue-50/40 transition duration-100">
                            <td class="px-4 py-3.5 font-display font-bold text-blue-700 tabular-nums">#${item.nomor_antrean}</td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-900">${esc(item.nama_hewan)}</div>
                                <div class="text-xs text-slate-500">${esc(item.jenis_hewan)} · ${esc(item.ras)} · ${item.umur} thn (${item.berat_badan} kg)</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="text-slate-800">${esc(item.nama_pemilik)}</div>
                                <div class="text-xs text-slate-500 tabular-nums">${esc(item.no_hp_pemilik)}</div>
                            </td>
                            <td class="px-4 py-3.5"><span class="px-2.5 py-1 rounded-full text-xs font-semibold ${badgeClass}">${label}</span></td>
                            <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <a href="/dokter/hewan/${item.id_hewan}/riwayat" class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-100">Riwayat</a>
                                <a href="/dokter/pemeriksaan/${item.id_antrean}/create" class="inline-block px-3 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold">${btnLabel}</a>
                            </td>
                        </tr>
                    `;
                }).join('');
            }
        }

        function esc(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }

        // Diam-diam cek antrean baru setiap 10 detik dan refresh otomatis jika ada perubahan
        setInterval(() => fetchAntrean(false), 10000);
    </script>
</body>
</html>
