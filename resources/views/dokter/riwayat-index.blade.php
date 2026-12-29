<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemeriksaan — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Riwayat Pemeriksaan'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="font-display text-2xl font-bold text-slate-900">Riwayat Pemeriksaan Saya</h2>
                <p class="text-sm text-slate-500 mt-0.5">Daftar pemeriksaan yang pernah dilakukan oleh {{ $dokter->getNama() }}</p>
            </div>

            <div class="relative min-w-[260px]">
                <input id="search-riwayat" type="text" value="{{ $search }}" placeholder="Cari hewan, diagnosa, pemilik..."
                       class="w-full rounded-lg border border-slate-300 bg-white pl-3.5 pr-9 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-700">
                <svg class="w-4 h-4 text-slate-400 absolute right-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pasien & Pemilik</th>
                        <th class="px-4 py-3">Diagnosa</th>
                        <th class="px-4 py-3">Tindakan Medis</th>
                        <th class="px-4 py-3 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody id="riwayat-tbody" class="divide-y divide-slate-200">
                    @forelse ($pemeriksaans as $p)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5 whitespace-nowrap tabular-nums text-slate-600">{{ $p->tanggal_periksa }}</td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $p->nama_hewan }} ({{ $p->jenis_hewan }})</div>
                                <div class="text-xs text-slate-500">Pemilik: {{ $p->nama_pemilik }}</div>
                            </td>
                            <td class="px-4 py-3.5">{{ $p->diagnosa }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $p->tindakan_medis }}</td>
                            <td class="px-4 py-3.5 text-right">
                                <a href="{{ route('dokter.riwayat.hewan', $p->id_hewan) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium hover:bg-slate-100">
                                    Rekam Medis
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat pemeriksaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
    </div>

    <script>
        let timer = null;
        document.getElementById('search-riwayat').addEventListener('input', function () {
            clearTimeout(timer);
            const q = this.value.trim();
            timer = setTimeout(async () => {
                const res = await fetch(`{{ route('dokter.riwayat.index') }}?q=${encodeURIComponent(q)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                const tbody = document.getElementById('riwayat-tbody');
                if (!data.pemeriksaans.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Data pemeriksaan tidak ditemukan.</td></tr>';
                    return;
                }
                tbody.innerHTML = data.pemeriksaans.map(p => `
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3.5 whitespace-nowrap tabular-nums text-slate-600">${p.tanggal_periksa}</td>
                        <td class="px-4 py-3.5">
                            <div class="font-semibold text-slate-900">${esc(p.nama_hewan)} (${esc(p.jenis_hewan)})</div>
                            <div class="text-xs text-slate-500">Pemilik: ${esc(p.nama_pemilik)}</div>
                        </td>
                        <td class="px-4 py-3.5">${esc(p.diagnosa)}</td>
                        <td class="px-4 py-3.5 text-slate-600">${esc(p.tindakan_medis)}</td>
                        <td class="px-4 py-3.5 text-right">
                            <a href="/dokter/hewan/${p.id_hewan}/riwayat" class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium hover:bg-slate-100">Rekam Medis</a>
                        </td>
                    </tr>
                `).join('');
            }, 250);
        });
        function esc(s) { return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
    </script>
</body>
</html>
