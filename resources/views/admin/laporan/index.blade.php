<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Klinik — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Laporan Kunjungan & Pendapatan'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#0F172A]">Laporan Kunjungan & Pendapatan</h2>
                    <p class="text-sm text-[#64748B] mt-0.5">Filter berdasarkan rentang tanggal, dokter, status kunjungan, atau nama pasien.</p>
                </div>
                <a id="btn-laporan-pdf"
                   href="{{ route('admin.laporan.pdf', request()->only(['tanggal_awal', 'tanggal_akhir', 'id_dokter', 'status', 'q'])) }}"
                   class="px-4 py-2 rounded-lg bg-white border border-[#CBD5E1] text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-semibold whitespace-nowrap transition">
                    Unduh Laporan PDF
                </a>
            </div>

            <form id="form-laporan" method="GET" action="{{ route('admin.laporan.index') }}" class="bg-white border border-[#E2E8F0] rounded-xl p-4 space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    <div>
                        <label for="tanggal_awal" class="block text-xs font-medium text-[#475569] mb-1">Tanggal Awal</label>
                        <input id="tanggal_awal" type="date" name="tanggal_awal" value="{{ $tanggalAwal }}"
                               class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    </div>
                    <div>
                        <label for="tanggal_akhir" class="block text-xs font-medium text-[#475569] mb-1">Tanggal Akhir</label>
                        <input id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
                               class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    </div>
                    <div>
                        <label for="id_dokter" class="block text-xs font-medium text-[#475569] mb-1">Dokter</label>
                        <div class="relative">
                            <select id="id_dokter" name="id_dokter"
                                    class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                                <option value="">Semua Dokter</option>
                                @foreach ($dokters as $d)
                                    <option value="{{ $d->id_dokter }}" @selected((string) $dokterId === (string) $d->id_dokter)>{{ $d->nama_dokter }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-2.5 top-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <label for="status" class="block text-xs font-medium text-[#475569] mb-1">Status Kunjungan</label>
                        <div class="relative">
                            <select id="status" name="status"
                                    class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                                <option value="">Semua Status</option>
                                <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
                                <option value="diperiksa" @selected($status === 'diperiksa')>Diperiksa</option>
                                <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                            </select>
                            <svg class="pointer-events-none absolute right-2.5 top-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <label for="q" class="block text-xs font-medium text-[#475569] mb-1">Cari Hewan / Pemilik</label>
                        <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Ketik kata kunci..."
                               class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-[#F1F5F9]">
                    <div class="flex flex-wrap items-center gap-1.5 text-xs">
                        <span class="text-[#64748B] mr-1">Cepat:</span>
                        <button type="button" data-preset="today" class="px-2.5 py-1 rounded-md border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#EFF6FF] hover:text-[#1D4ED8] text-[#475569]">Hari Ini</button>
                        <button type="button" data-preset="week" class="px-2.5 py-1 rounded-md border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#EFF6FF] hover:text-[#1D4ED8] text-[#475569]">7 Hari Terakhir</button>
                        <button type="button" data-preset="month" class="px-2.5 py-1 rounded-md border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#EFF6FF] hover:text-[#1D4ED8] text-[#475569]">Bulan Ini</button>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.laporan.index') }}" class="px-3.5 py-1.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-xs font-medium text-[#0F172A]">Reset</a>
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold transition">
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Total Kunjungan</div>
                    <div id="lap-kunjungan" class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">{{ $totalKunjungan }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Total Pendapatan Lunas</div>
                    <div id="lap-pendapatan" class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="px-4 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h3 class="font-display font-semibold text-sm text-[#0F172A]">Rincian Kunjungan</h3>
                    <span id="lap-row-count" class="text-xs text-[#64748B] tabular-nums">{{ $kunjungan->count() }} data</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3 font-medium">Tanggal</th>
                                <th class="px-4 py-3 font-medium">Antrean</th>
                                <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                                <th class="px-4 py-3 font-medium">Dokter</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody id="lap-tbody" class="divide-y divide-[#E2E8F0]">
                            @forelse ($kunjungan as $k)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="px-4 py-3 tabular-nums text-[#64748B]">{{ $k->tanggal_kunjungan }}</td>
                                    <td class="px-4 py-3 tabular-nums font-medium text-[#0F172A]">#{{ $k->nomor_antrean }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-[#0F172A]">{{ $k->nama_hewan }}</div>
                                        <div class="text-xs text-[#64748B]">{{ $k->nama_pemilik }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-[#475569]">{{ $k->nama_dokter }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium {{ $k->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-[#EFF6FF] text-[#1D4ED8] border border-[#BFDBFE]' }}">
                                            {{ ucfirst($k->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-[#64748B]">Tidak ada data kunjungan pada filter ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const form = document.getElementById('form-laporan');
            if (!form) return;

            function fmtDate(d) {
                return d.toISOString().slice(0, 10);
            }

            form.querySelectorAll('[data-preset]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const today = new Date();
                    const start = new Date(today);
                    const p = btn.dataset.preset;
                    if (p === 'week') start.setDate(today.getDate() - 6);
                    if (p === 'month') start.setDate(1);
                    document.getElementById('tanggal_awal').value = fmtDate(start);
                    document.getElementById('tanggal_akhir').value = fmtDate(today);
                    form.dispatchEvent(new Event('submit', { cancelable: true }));
                });
            });

            function esc(s) {
                return String(s ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
            }

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const params = new URLSearchParams(new FormData(form));
                const res = await fetch(`{{ route('admin.laporan.index') }}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();

                document.getElementById('lap-kunjungan').textContent = data.totalKunjungan;
                document.getElementById('lap-pendapatan').textContent = 'Rp ' + Number(data.totalPendapatan).toLocaleString('id-ID');
                document.getElementById('lap-row-count').textContent = `${data.kunjungan.length} data`;
                document.getElementById('btn-laporan-pdf').href = `{{ route('admin.laporan.pdf') }}?${params.toString()}`;

                const tbody = document.getElementById('lap-tbody');
                if (!data.kunjungan.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-[#64748B]">Tidak ada data kunjungan pada filter ini.</td></tr>';
                    return;
                }

                tbody.innerHTML = data.kunjungan.map(k => `
                    <tr class="hover:bg-[#F8FAFC]">
                        <td class="px-4 py-3 tabular-nums text-[#64748B]">${esc(k.tanggal_kunjungan)}</td>
                        <td class="px-4 py-3 tabular-nums font-medium text-[#0F172A]">#${esc(k.nomor_antrean)}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-[#0F172A]">${esc(k.nama_hewan)}</div>
                            <div class="text-xs text-[#64748B]">${esc(k.nama_pemilik)}</div>
                        </td>
                        <td class="px-4 py-3 text-[#475569]">${esc(k.nama_dokter)}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium ${k.status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-[#EFF6FF] text-[#1D4ED8] border border-[#BFDBFE]'}">
                                ${esc(k.status.charAt(0).toUpperCase() + k.status.slice(1))}
                            </span>
                        </td>
                    </tr>
                `).join('');
            });
        })();
    </script>
</body>
</html>
