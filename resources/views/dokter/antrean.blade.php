<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrean Hari Ini — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F9FAFB] text-[#111827] flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Antrean Hari Ini'])

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full space-y-6">
            @if (session('success'))
                <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#6B7280]">Menunggu Diperiksa</div>
                    <div id="stat-menunggu" class="font-display text-3xl font-bold text-[#111827] mt-1.5 tabular-nums">{{ $summary['menunggu'] }}</div>
                </div>

                <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#6B7280]">Sedang Diperiksa</div>
                    <div id="stat-diperiksa" class="font-display text-3xl font-bold text-[#111827] mt-1.5 tabular-nums">{{ $summary['diperiksa'] }}</div>
                </div>

                <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#6B7280]">Sudah Dicek Hari Ini</div>
                    <div class="flex items-baseline gap-2 mt-1.5">
                        <span id="stat-selesai" class="font-display text-3xl font-bold text-[#111827] tabular-nums">{{ $summary['sudah_dicek'] }}</span>
                        <span class="text-xs font-medium text-[#6B7280]">pasien</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <section class="lg:col-span-8 space-y-6">
                    <div class="bg-white border border-[#E5E7EB] rounded-xl overflow-hidden">
                        <div class="p-4 border-b border-[#E5E7EB] flex flex-wrap gap-3 items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <h3 class="font-display font-semibold text-sm text-[#111827]">Antrean Aktif</h3>
                                <span id="aktif-count-label" class="text-xs text-[#6B7280] tabular-nums">{{ $antreanAktif->count() }} pasien</span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <div class="flex gap-1" id="status-tabs">
                                    <button type="button" data-status="" onclick="setStatusFilter('')"
                                        class="status-tab px-2.5 py-1 rounded-md text-xs font-medium transition {{ !$statusFilter ? 'bg-[#18181B] text-white' : 'bg-[#F3F4F6] text-[#4B5563] hover:text-[#111827]' }}">
                                        Semua
                                    </button>
                                    <button type="button" data-status="menunggu" onclick="setStatusFilter('menunggu')"
                                        class="status-tab px-2.5 py-1 rounded-md text-xs font-medium transition {{ $statusFilter === 'menunggu' ? 'bg-[#18181B] text-white' : 'bg-[#F3F4F6] text-[#4B5563] hover:text-[#111827]' }}">
                                        Menunggu
                                    </button>
                                    <button type="button" data-status="diperiksa" onclick="setStatusFilter('diperiksa')"
                                        class="status-tab px-2.5 py-1 rounded-md text-xs font-medium transition {{ $statusFilter === 'diperiksa' ? 'bg-[#18181B] text-white' : 'bg-[#F3F4F6] text-[#4B5563] hover:text-[#111827]' }}">
                                        Diperiksa
                                    </button>
                                </div>

                                <input id="search-antrean" type="text" value="{{ $search }}"
                                    placeholder="Cari hewan / pemilik..."
                                    class="w-44 rounded-lg border border-[#D1D5DB] px-3 py-1 text-xs text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#18181B]">
                            </div>
                        </div>

                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#F9FAFB] text-[#6B7280] border-b border-[#E5E7EB] text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3 font-medium">No.</th>
                                    <th class="px-4 py-3 font-medium">Pasien Hewan</th>
                                    <th class="px-4 py-3 font-medium">Pemilik</th>
                                    <th class="px-4 py-3 font-medium">Status</th>
                                    <th class="px-4 py-3 font-medium text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="antrean-aktif-tbody" class="divide-y divide-[#E5E7EB]">
                                @forelse ($antreanAktif as $item)
                                    <tr class="hover:bg-[#F9FAFB] transition duration-100">
                                        <td class="px-4 py-3.5 font-semibold text-[#111827] tabular-nums">#{{ $item->nomor_antrean }}</td>
                                        <td class="px-4 py-3.5">
                                            <div class="font-medium text-[#111827]">{{ $item->nama_hewan }}</div>
                                            <div class="text-xs text-[#6B7280]">{{ $item->jenis_hewan }} · {{ $item->ras }} · {{ $item->umur }} thn ({{ $item->berat_badan }} kg)</div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <div class="text-[#111827]">{{ $item->nama_pemilik }}</div>
                                            <div class="text-xs text-[#6B7280] tabular-nums">{{ $item->no_hp_pemilik }}</div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            @if ($item->status === 'menunggu')
                                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F3F4F6] text-[#111827] border border-[#E5E7EB]">Diperiksa</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                            <a href="{{ route('dokter.riwayat.hewan', $item->id_hewan) }}"
                                               class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#D1D5DB] text-xs font-medium text-[#111827] hover:bg-[#F9FAFB] whitespace-nowrap">
                                                Riwayat
                                            </a>
                                            <a href="{{ route('dokter.pemeriksaan.create', $item->id_antrean) }}"
                                               class="inline-block px-3 py-1.5 rounded-lg bg-[#18181B] hover:bg-[#27272A] text-white text-xs font-medium whitespace-nowrap">
                                                {{ $item->status === 'diperiksa' ? 'Lanjutkan' : 'Periksa' }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-[#6B7280]">Tidak ada antrean aktif saat ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-white border border-[#E5E7EB] rounded-xl overflow-hidden">
                        <div class="px-4 py-3.5 border-b border-[#E5E7EB] flex items-center justify-between">
                            <h3 class="font-display font-semibold text-sm text-[#111827]">Pasien Selesai Diperiksa Hari Ini</h3>
                            <span id="selesai-count-label" class="text-xs font-medium text-[#6B7280] tabular-nums">
                                {{ $antreanSelesai->count() }} sudah dicek
                            </span>
                        </div>
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#F9FAFB] text-[#6B7280] border-b border-[#E5E7EB] text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3 font-medium">No.</th>
                                    <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                                    <th class="px-4 py-3 font-medium">Diagnosa & Tindakan</th>
                                    <th class="px-4 py-3 font-medium text-right">Rekam Medis</th>
                                </tr>
                            </thead>
                            <tbody id="antrean-selesai-tbody" class="divide-y divide-[#E5E7EB]">
                                @forelse ($antreanSelesai as $done)
                                    <tr class="hover:bg-[#F9FAFB]">
                                        <td class="px-4 py-3.5 font-semibold text-[#111827] tabular-nums">#{{ $done->nomor_antrean }}</td>
                                        <td class="px-4 py-3.5">
                                            <div class="font-medium text-[#111827]">{{ $done->nama_hewan }} ({{ $done->jenis_hewan }})</div>
                                            <div class="text-xs text-[#6B7280]">Pemilik: {{ $done->nama_pemilik }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs">
                                            <div class="font-medium text-[#111827]">{{ $done->diagnosa ?? '-' }}</div>
                                            <div class="text-[#6B7280] mt-0.5">{{ $done->tindakan_medis ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                            <a href="{{ route('dokter.riwayat.hewan', $done->id_hewan) }}"
                                               class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#D1D5DB] text-xs font-medium text-[#111827] hover:bg-[#F9FAFB] whitespace-nowrap">
                                                Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-[#6B7280]">Belum ada pasien yang selesai diperiksa hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <aside class="lg:col-span-4">
                    <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-display font-semibold text-sm text-[#111827]">Dokter Bertugas Hari Ini</h3>
                            <a href="{{ route('dokter.jadwal.index') }}" class="text-xs font-medium text-[#6B7280] hover:text-[#111827]">Lihat Jadwal</a>
                        </div>
                        <div class="space-y-3">
                            @foreach ($rekanDokter as $rekan)
                                <div class="p-3 rounded-lg border border-[#E5E7EB] bg-[#F9FAFB]">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="font-medium text-sm text-[#111827] truncate">
                                            {{ $rekan->nama_dokter }}
                                            @if ($rekan->id_dokter === $dokter->getId())
                                                <span class="ml-1 text-[11px] px-1.5 py-0.5 rounded bg-[#E5E7EB] text-[#4B5563]">Anda</span>
                                            @endif
                                        </div>
                                        <span class="text-xs font-medium text-[#4B5563] tabular-nums shrink-0">
                                            {{ $rekan->antrean_aktif }} aktif
                                        </span>
                                    </div>
                                    <div class="text-xs text-[#6B7280] mt-0.5">{{ $rekan->spesialisasi }}</div>
                                    <div class="text-[11px] text-[#6B7280] mt-1">{{ $rekan->jadwal_praktik }}</div>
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

        function setStatusFilter(status) {
            currentStatus = status;
            document.querySelectorAll('.status-tab').forEach(btn => {
                const active = btn.dataset.status === status;
                btn.className = 'status-tab px-2.5 py-1 rounded-md text-xs font-medium transition ' + (
                    active ? 'bg-[#18181B] text-white' : 'bg-[#F3F4F6] text-[#4B5563] hover:text-[#111827]'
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

            const badge = document.getElementById('sidebar-waiting-badge');
            if (badge) badge.textContent = data.summary.menunggu;

            document.getElementById('aktif-count-label').textContent = `${data.antrean_aktif.length} pasien`;
            document.getElementById('selesai-count-label').textContent = `${data.antrean_selesai.length} sudah dicek`;

            const aktifTbody = document.getElementById('antrean-aktif-tbody');
            if (!data.antrean_aktif.length) {
                aktifTbody.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-[#6B7280]">Tidak ada antrean aktif saat ini.</td></tr>';
            } else {
                aktifTbody.innerHTML = data.antrean_aktif.map(item => {
                    const badgeHtml = item.status === 'menunggu'
                        ? '<span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>'
                        : '<span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F3F4F6] text-[#111827] border border-[#E5E7EB]">Diperiksa</span>';
                    const btnLabel = item.status === 'diperiksa' ? 'Lanjutkan' : 'Periksa';
                    return `
                        <tr class="hover:bg-[#F9FAFB] transition duration-100">
                            <td class="px-4 py-3.5 font-semibold text-[#111827] tabular-nums">#${item.nomor_antrean}</td>
                            <td class="px-4 py-3.5">
                                <div class="font-medium text-[#111827]">${esc(item.nama_hewan)}</div>
                                <div class="text-xs text-[#6B7280]">${esc(item.jenis_hewan)} · ${esc(item.ras)} · ${item.umur} thn (${item.berat_badan} kg)</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="text-[#111827]">${esc(item.nama_pemilik)}</div>
                                <div class="text-xs text-[#6B7280] tabular-nums">${esc(item.no_hp_pemilik)}</div>
                            </td>
                            <td class="px-4 py-3.5">${badgeHtml}</td>
                            <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <a href="/dokter/hewan/${item.id_hewan}/riwayat" class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#D1D5DB] text-xs font-medium text-[#111827] hover:bg-[#F9FAFB] whitespace-nowrap">Riwayat</a>
                                <a href="/dokter/pemeriksaan/${item.id_antrean}/create" class="inline-block px-3 py-1.5 rounded-lg bg-[#18181B] hover:bg-[#27272A] text-white text-xs font-medium whitespace-nowrap">${btnLabel}</a>
                            </td>
                        </tr>
                    `;
                }).join('');
            }
        }

        function esc(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }

        setInterval(() => fetchAntrean(false), 10000);
    </script>
</body>
</html>
