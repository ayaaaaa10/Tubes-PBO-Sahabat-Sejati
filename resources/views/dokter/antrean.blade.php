<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Dashboard & Antrean Hari Ini', 'showRefresh' => true])

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full space-y-6">
            <section class="bg-blue-700 text-white rounded-2xl p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-100">{{ today()->translatedFormat('l, d F Y') }}</p>
                    <h1 class="font-display text-2xl font-bold mt-1">Selamat Bertugas, {{ $dokter->getNama() }}</h1>
                    <p class="text-sm text-blue-100 mt-1">Anda memiliki <strong class="text-white tabular-nums">{{ $summary['menunggu'] }}</strong> pasien menunggu dan <strong class="text-white tabular-nums">{{ $summary['sudah_dicek'] }}</strong> pasien selesai diperiksa hari ini.</p>
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('dokter.pasien.index') }}" class="px-4 py-2 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">
                        Cari Rekam Medis
                    </a>
                    <a href="{{ route('dokter.jadwal.index') }}" class="px-4 py-2 rounded-lg bg-white text-blue-700 hover:bg-blue-50 text-xs font-semibold transition">
                        Jadwal Praktik
                    </a>
                </div>
            </section>

            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0 text-green-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-medium text-slate-500">Menunggu Diperiksa</div>
                        <div id="stat-menunggu" class="font-display text-3xl font-bold text-amber-700 mt-1 tabular-nums">{{ $summary['menunggu'] }}</div>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-medium text-slate-500">Sedang Diperiksa</div>
                        <div id="stat-diperiksa" class="font-display text-3xl font-bold text-blue-700 mt-1 tabular-nums">{{ $summary['diperiksa'] }}</div>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-medium text-slate-500">Rekap Sudah Dicek Hari Ini</div>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span id="stat-selesai" class="font-display text-3xl font-bold text-emerald-700 tabular-nums">{{ $summary['sudah_dicek'] }}</span>
                            <span class="text-xs font-medium text-slate-500">pasien</span>
                        </div>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <section class="lg:col-span-8 space-y-6">
                    <div class="space-y-3">
                        <div class="bg-white border border-slate-200 rounded-xl p-4 flex flex-wrap gap-3 items-center justify-between">
                            <div class="flex flex-wrap gap-1.5" id="status-tabs">
                                <button type="button" data-status="" onclick="setStatusFilter('')"
                                    class="status-tab px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ !$statusFilter ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                    Semua Aktif
                                </button>
                                <button type="button" data-status="menunggu" onclick="setStatusFilter('menunggu')"
                                    class="status-tab px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $statusFilter === 'menunggu' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                                    Menunggu
                                </button>
                                <button type="button" data-status="diperiksa" onclick="setStatusFilter('diperiksa')"
                                    class="status-tab px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $statusFilter === 'diperiksa' ? 'bg-blue-700 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100' }}">
                                    Diperiksa
                                </button>
                            </div>

                            <div class="relative flex-1 sm:flex-initial min-w-[220px]">
                                <input id="search-antrean" type="text" value="{{ $search }}"
                                    placeholder="Cari hewan atau pemilik..."
                                    class="w-full rounded-lg border border-slate-300 pl-3 pr-8 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-700">
                                <svg class="w-4 h-4 text-slate-400 absolute right-2.5 top-2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                </svg>
                            </div>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                                <h3 class="font-display font-bold text-sm text-slate-900">Antrean Aktif (Menunggu & Diperiksa)</h3>
                                <span id="aktif-count-label" class="text-xs font-medium text-slate-500 tabular-nums">{{ $antreanAktif->count() }} pasien</span>
                            </div>
                            <table class="w-full text-sm text-left">
                                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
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
                    </div>

                    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between bg-emerald-50/50">
                            <h3 class="font-display font-bold text-sm text-slate-900">Pasien Selesai Diperiksa Hari Ini</h3>
                            <span id="selesai-count-label" class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 tabular-nums">
                                {{ $antreanSelesai->count() }} sudah dicek
                            </span>
                        </div>
                        <table class="w-full text-sm text-left">
                            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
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

                <aside class="lg:col-span-4 space-y-4">
                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-display font-bold text-base text-slate-900">Dokter Bertugas Hari Ini</h3>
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

        function setStatusFilter(status) {
            currentStatus = status;
            document.querySelectorAll('.status-tab').forEach(btn => {
                const active = btn.dataset.status === status;
                btn.className = 'status-tab px-3 py-1.5 rounded-lg text-xs font-semibold transition ' + (
                    active
                        ? (status === 'menunggu' ? 'bg-amber-600 text-white' : 'bg-blue-700 text-white')
                        : 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                );
            });
            fetchAntrean();
        }

        document.getElementById('search-antrean').addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(fetchAntrean, 250);
        });

        async function fetchAntrean() {
            const q = document.getElementById('search-antrean').value.trim();
            const params = new URLSearchParams();
            if (currentStatus) params.set('status', currentStatus);
            if (q) params.set('q', q);

            const res = await fetch(`{{ route('dokter.antrean.index') }}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            document.getElementById('stat-menunggu').textContent = data.summary.menunggu;
            document.getElementById('stat-diperiksa').textContent = data.summary.diperiksa;
            document.getElementById('stat-selesai').textContent = data.summary.sudah_dicek;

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

            const selesaiTbody = document.getElementById('antrean-selesai-tbody');
            if (!data.antrean_selesai.length) {
                selesaiTbody.innerHTML = '<tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada pasien yang selesai diperiksa hari ini.</td></tr>';
            } else {
                selesaiTbody.innerHTML = data.antrean_selesai.map(done => `
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3.5 font-display font-bold text-emerald-700 tabular-nums">#${done.nomor_antrean}</td>
                        <td class="px-4 py-3.5">
                            <div class="font-semibold text-slate-900">${esc(done.nama_hewan)} (${esc(done.jenis_hewan)})</div>
                            <div class="text-xs text-slate-500">Pemilik: ${esc(done.nama_pemilik)}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            <div class="font-medium text-slate-800">${esc(done.diagnosa || '-')}</div>
                            <div class="text-slate-500 mt-0.5">${esc(done.tindakan_medis || '-')}</div>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <a href="/dokter/hewan/${done.id_hewan}/riwayat" class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-100">Lihat Detail</a>
                        </td>
                    </tr>
                `).join('');
            }
        }

        function esc(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }

        setInterval(fetchAntrean, 15000);
    </script>
</body>
</html>
