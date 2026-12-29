<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrean Hari Ini — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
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
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Menunggu Diperiksa</div>
                    <div id="stat-menunggu" class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">{{ $summary['menunggu'] }}</div>
                </div>

                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Sedang Diperiksa</div>
                    <div id="stat-diperiksa" class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">{{ $summary['diperiksa'] }}</div>
                </div>

                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Sudah Dicek Hari Ini</div>
                    <div class="flex items-baseline gap-2 mt-1.5">
                        <span id="stat-selesai" class="font-display text-3xl font-bold text-[#0F172A] tabular-nums">{{ $summary['sudah_dicek'] }}</span>
                        <span class="text-xs font-medium text-[#64748B]">pasien</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <section class="lg:col-span-8 space-y-6">
                    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                        <div class="p-4 border-b border-[#E2E8F0] flex flex-wrap gap-3 items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <h3 class="font-display font-semibold text-sm text-[#0F172A]">Antrean Aktif</h3>
                                <span id="aktif-count-label" class="text-xs text-[#64748B] tabular-nums">{{ $antreanAktif->count() }} pasien</span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <div class="flex gap-1" id="status-tabs">
                                    <button type="button" data-status="" onclick="setStatusFilter('')"
                                        class="status-tab px-2.5 py-1 rounded-md text-xs font-medium transition {{ !$statusFilter ? 'bg-[#1D4ED8] text-white' : 'bg-[#F1F5F9] text-[#475569] hover:text-[#0F172A]' }}">
                                        Semua
                                    </button>
                                    <button type="button" data-status="menunggu" onclick="setStatusFilter('menunggu')"
                                        class="status-tab px-2.5 py-1 rounded-md text-xs font-medium transition {{ $statusFilter === 'menunggu' ? 'bg-[#1D4ED8] text-white' : 'bg-[#F1F5F9] text-[#475569] hover:text-[#0F172A]' }}">
                                        Menunggu
                                    </button>
                                    <button type="button" data-status="diperiksa" onclick="setStatusFilter('diperiksa')"
                                        class="status-tab px-2.5 py-1 rounded-md text-xs font-medium transition {{ $statusFilter === 'diperiksa' ? 'bg-[#1D4ED8] text-white' : 'bg-[#F1F5F9] text-[#475569] hover:text-[#0F172A]' }}">
                                        Diperiksa
                                    </button>
                                </div>

                                <input id="search-antrean" type="text" value="{{ $search }}"
                                    placeholder="Cari hewan / pemilik..."
                                    class="w-44 rounded-lg border border-[#CBD5E1] px-3 py-1 text-xs text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            </div>
                        </div>

                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3 font-medium">No.</th>
                                    <th class="px-4 py-3 font-medium">Pasien Hewan</th>
                                    <th class="px-4 py-3 font-medium">Pemilik</th>
                                    <th class="px-4 py-3 font-medium">Status</th>
                                    <th class="px-4 py-3 font-medium text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="antrean-aktif-tbody" class="divide-y divide-[#E2E8F0]">
                                @forelse ($antreanAktif as $item)
                                    <tr class="hover:bg-[#F8FAFC] transition duration-100">
                                        <td class="px-4 py-3.5 font-semibold text-[#0F172A] tabular-nums">#{{ $item->nomor_antrean }}</td>
                                        <td class="px-4 py-3.5">
                                            <div class="font-medium text-[#0F172A]">{{ $item->nama_hewan }}</div>
                                            <div class="text-xs text-[#64748B]">{{ $item->jenis_hewan }} · {{ $item->ras }} · {{ $item->umur }} thn ({{ $item->berat_badan }} kg)</div>
                                            @if (! empty($item->keluhan_awal))
                                                <div class="mt-1 inline-block px-2 py-0.5 rounded bg-[#EFF6FF] border border-[#BFDBFE] text-[11px] text-[#1E40AF]">
                                                    Keluhan: {{ $item->keluhan_awal }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <div class="text-[#0F172A]">{{ $item->nama_pemilik }}</div>
                                            <div class="text-xs text-[#64748B] tabular-nums">{{ $item->no_hp_pemilik }}</div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            @if ($item->status === 'menunggu')
                                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFF6FF] text-[#1D4ED8] border border-blue-200">Diperiksa</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                            <button type="button"
                                                    onclick='bukaModalKeluhan(@json($item->nomor_antrean), @json($item->nama_hewan), @json($item->nama_pemilik), @json($item->keluhan_awal ?? ""), @json(route("dokter.pemeriksaan.create", $item->id_antrean)))'
                                                    class="inline-block px-3 py-1.5 rounded-lg bg-[#EFF6FF] border border-[#BFDBFE] text-xs font-medium text-[#1D4ED8] hover:bg-[#DBEAFE] whitespace-nowrap cursor-pointer">
                                                Lihat Keluhan
                                            </button>
                                            <a href="{{ route('dokter.riwayat.hewan', $item->id_hewan) }}"
                                               class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-xs font-medium text-[#1D4ED8] hover:bg-[#EFF6FF] whitespace-nowrap">
                                                Riwayat
                                            </a>
                                            <a href="{{ route('dokter.pemeriksaan.create', $item->id_antrean) }}"
                                               class="inline-block px-3 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium whitespace-nowrap">
                                                {{ $item->status === 'diperiksa' ? 'Lanjutkan' : 'Periksa' }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-[#64748B]">Tidak ada antrean aktif saat ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                        <div class="px-4 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                            <h3 class="font-display font-semibold text-sm text-[#0F172A]">Pasien Selesai Diperiksa Hari Ini</h3>
                            <span id="selesai-count-label" class="text-xs font-medium text-[#64748B] tabular-nums">
                                {{ $antreanSelesai->count() }} sudah dicek
                            </span>
                        </div>
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3 font-medium">No.</th>
                                    <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                                    <th class="px-4 py-3 font-medium">Diagnosa & Tindakan</th>
                                    <th class="px-4 py-3 font-medium text-right">Rekam Medis</th>
                                </tr>
                            </thead>
                            <tbody id="antrean-selesai-tbody" class="divide-y divide-[#E2E8F0]">
                                @forelse ($antreanSelesai as $done)
                                    <tr class="hover:bg-[#F8FAFC]">
                                        <td class="px-4 py-3.5 font-semibold text-[#0F172A] tabular-nums">#{{ $done->nomor_antrean }}</td>
                                        <td class="px-4 py-3.5">
                                            <div class="font-medium text-[#0F172A]">{{ $done->nama_hewan }} ({{ $done->jenis_hewan }})</div>
                                            <div class="text-xs text-[#64748B]">Pemilik: {{ $done->nama_pemilik }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs">
                                            <div class="font-medium text-[#0F172A]">{{ $done->diagnosa ?? '-' }}</div>
                                            <div class="text-[#64748B] mt-0.5">{{ $done->tindakan_medis ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                            <a href="{{ route('dokter.riwayat.hewan', $done->id_hewan) }}"
                                               class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-xs font-medium text-[#1D4ED8] hover:bg-[#EFF6FF] whitespace-nowrap">
                                                Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-[#64748B]">Belum ada pasien yang selesai diperiksa hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <aside class="lg:col-span-4">
                    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div>
                                <h3 class="font-display font-semibold text-sm text-[#0F172A]">Dokter Aktif Bidang Ini</h3>
                                <p class="text-[11px] text-[#64748B]">{{ $dokter->spesialisasi }}</p>
                            </div>
                            <a href="{{ route('dokter.jadwal.index') }}" class="text-xs font-medium text-[#1D4ED8] hover:underline shrink-0">Lihat Jadwal</a>
                        </div>
                        <div class="space-y-3">
                            @forelse ($rekanDokter as $rekan)
                                <div class="p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC]">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="font-medium text-sm text-[#0F172A] truncate">
                                            {{ $rekan->nama_dokter }}
                                            @if ($rekan->id_dokter === $dokter->getId())
                                                <span class="ml-1 text-[11px] px-1.5 py-0.5 rounded bg-[#EFF6FF] text-[#1D4ED8] font-medium">Anda</span>
                                            @endif
                                        </div>
                                        <span class="text-xs font-medium text-[#475569] tabular-nums shrink-0">
                                            {{ $rekan->antrean_aktif }} aktif
                                        </span>
                                    </div>
                                    <div class="text-xs text-[#64748B] mt-0.5">{{ $rekan->spesialisasi }}</div>
                                    <div class="text-[11px] text-[#1D4ED8] font-medium mt-1">{{ $rekan->jadwal_praktik }}</div>
                                </div>
                            @empty
                                <p class="text-xs text-[#64748B] py-2">Tidak ada dokter lain yang sedang praktik di bidang ini.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>
        </main>
    </div>

    {{-- Modal Lihat Keluhan Pasien --}}
    <div id="modal-keluhan" class="hidden fixed inset-0 z-50 bg-slate-900/40 flex items-center justify-center p-4">
        <div class="bg-white border border-[#E2E8F0] rounded-2xl max-w-md w-full p-6 space-y-4 shadow-lg">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span id="mk-nomor" class="inline-block px-2 py-0.5 rounded bg-[#EFF6FF] text-[#1D4ED8] text-xs font-semibold tabular-nums"></span>
                    <h4 id="mk-hewan" class="font-display text-base font-bold text-[#0F172A] mt-1"></h4>
                    <p id="mk-pemilik" class="text-xs text-[#64748B]"></p>
                </div>
                <button type="button" onclick="tutupModalKeluhan()" class="text-[#64748B] hover:text-[#0F172A] text-sm font-semibold px-2 py-1 cursor-pointer">✕</button>
            </div>
            <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                <div class="text-[11px] font-semibold uppercase tracking-wide text-[#64748B] mb-1">Keluhan Awal dari Resepsionis</div>
                <p id="mk-isi" class="text-sm text-[#0F172A] leading-relaxed"></p>
            </div>
            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="tutupModalKeluhan()" class="px-3.5 py-2 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-xs font-medium text-[#0F172A] cursor-pointer">Tutup</button>
                <a id="mk-periksa-link" href="#" class="px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold">Periksa Pasien</a>
            </div>
        </div>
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
                    active ? 'bg-[#1D4ED8] text-white' : 'bg-[#F1F5F9] text-[#475569] hover:text-[#0F172A]'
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
                aktifTbody.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-[#64748B]">Tidak ada antrean aktif saat ini.</td></tr>';
            } else {
                aktifTbody.innerHTML = data.antrean_aktif.map(item => {
                    const badgeHtml = item.status === 'menunggu'
                        ? '<span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>'
                        : '<span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFF6FF] text-[#1D4ED8] border border-blue-200">Diperiksa</span>';
                    const btnLabel = item.status === 'diperiksa' ? 'Lanjutkan' : 'Periksa';
                    return `
                        <tr class="hover:bg-[#F8FAFC] transition duration-100">
                            <td class="px-4 py-3.5 font-semibold text-[#0F172A] tabular-nums">#${item.nomor_antrean}</td>
                            <td class="px-4 py-3.5">
                                <div class="font-medium text-[#0F172A]">${esc(item.nama_hewan)}</div>
                                <div class="text-xs text-[#64748B]">${esc(item.jenis_hewan)} · ${esc(item.ras)} · ${item.umur} thn (${item.berat_badan} kg)</div>
                                ${item.keluhan_awal ? `<div class="mt-1 inline-block px-2 py-0.5 rounded bg-[#EFF6FF] border border-[#BFDBFE] text-[11px] text-[#1E40AF]">Keluhan: ${esc(item.keluhan_awal)}</div>` : ''}
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="text-[#0F172A]">${esc(item.nama_pemilik)}</div>
                                <div class="text-xs text-[#64748B] tabular-nums">${esc(item.no_hp_pemilik)}</div>
                            </td>
                            <td class="px-4 py-3.5">${badgeHtml}</td>
                            <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <button type="button"
                                        onclick='bukaModalKeluhan(${JSON.stringify(item.nomor_antrean)}, ${JSON.stringify(item.nama_hewan)}, ${JSON.stringify(item.nama_pemilik)}, ${JSON.stringify(item.keluhan_awal || "")}, ${JSON.stringify("/dokter/pemeriksaan/" + item.id_antrean + "/create")})'
                                        class="inline-block px-3 py-1.5 rounded-lg bg-[#EFF6FF] border border-[#BFDBFE] text-xs font-medium text-[#1D4ED8] hover:bg-[#DBEAFE] whitespace-nowrap cursor-pointer">
                                    Lihat Keluhan
                                </button>
                                <a href="/dokter/hewan/${item.id_hewan}/riwayat" class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-xs font-medium text-[#1D4ED8] hover:bg-[#EFF6FF] whitespace-nowrap">Riwayat</a>
                                <a href="/dokter/pemeriksaan/${item.id_antrean}/create" class="inline-block px-3 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium whitespace-nowrap">${btnLabel}</a>
                            </td>
                        </tr>
                    `;
                }).join('');
            }
        }

        function bukaModalKeluhan(nomor, hewan, pemilik, keluhan, periksaUrl) {
            document.getElementById('mk-nomor').textContent = `Antrean #${nomor}`;
            document.getElementById('mk-hewan').textContent = hewan;
            document.getElementById('mk-pemilik').textContent = `Pemilik: ${pemilik}`;
            document.getElementById('mk-isi').textContent = keluhan && keluhan.trim() ? keluhan : 'Belum ada catatan keluhan awal dari resepsionis.';
            document.getElementById('mk-periksa-link').href = periksaUrl;
            document.getElementById('modal-keluhan').classList.remove('hidden');
        }

        function tutupModalKeluhan() {
            document.getElementById('modal-keluhan').classList.add('hidden');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') tutupModalKeluhan();
        });

        function esc(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }

        setInterval(() => fetchAntrean(false), 10000);
    </script>
</body>
</html>
