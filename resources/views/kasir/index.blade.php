<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan & Pembayaran — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('kasir.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('kasir.partials.navbar', ['pageTitle' => 'Tagihan & Pembayaran'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
            @if (session('success'))
                <div class="p-3.5 rounded-lg bg-emerald-50 text-emerald-800 text-sm border border-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Tagihan Menunggu</div>
                    <div id="stat-belum" class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">{{ $summary['belum_lunas'] }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Lunas Hari Ini</div>
                    <div id="stat-lunas" class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">{{ $summary['lunas_hari_ini'] }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Pemasukan Hari Ini</div>
                    <div id="stat-pemasukan" class="font-display text-2xl font-bold text-[#0F172A] mt-1.5 tabular-nums">Rp {{ number_format($summary['pemasukan_hari_ini'], 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="p-4 border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-display font-semibold text-sm text-[#0F172A]">Daftar Tagihan Belum Lunas</h3>
                        <p class="text-xs text-[#64748B]">Klik "Proses Bayar" untuk membuka halaman pembayaran kasir.</p>
                    </div>
                    <input id="search-kasir" type="text" value="{{ $search }}" placeholder="Cari hewan / pemilik..."
                           class="w-52 rounded-lg border border-[#CBD5E1] px-3 py-1.5 text-xs text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                </div>

                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                            <th class="px-4 py-3 font-medium">Dokter & Tindakan</th>
                            <th class="px-4 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="belum-lunas-tbody" class="divide-y divide-[#E2E8F0]">
                        @forelse ($tagihanBelumLunas as $t)
                            <tr class="hover:bg-[#F8FAFC] transition">
                                <td class="px-4 py-3.5 tabular-nums text-[#64748B] whitespace-nowrap">{{ $t->tanggal_periksa }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-[#0F172A]">{{ $t->nama_hewan }} ({{ $t->jenis_hewan }})</div>
                                    <div class="text-xs text-[#64748B]">{{ $t->nama_pemilik }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    <div class="font-medium text-[#0F172A]">{{ $t->nama_dokter }}</div>
                                    <div class="text-[#64748B] mt-0.5">{{ $t->tindakan_medis }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('kasir.pembayaran.create', $t->id_pemeriksaan) }}"
                                       class="inline-block px-3.5 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium whitespace-nowrap">
                                        Proses Bayar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-[#64748B]">Semua tagihan pemeriksaan sudah lunas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="px-4 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h3 class="font-display font-semibold text-sm text-[#0F172A]">Transaksi Lunas Hari Ini</h3>
                    <a href="{{ route('kasir.riwayat.index') }}" class="text-xs font-medium text-[#1D4ED8] hover:underline">Lihat Semua Riwayat</a>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                            <th class="px-4 py-3 font-medium">Metode</th>
                            <th class="px-4 py-3 font-medium">Total</th>
                            <th class="px-4 py-3 font-medium text-right">Nota</th>
                        </tr>
                    </thead>
                    <tbody id="lunas-tbody" class="divide-y divide-[#E2E8F0]">
                        @forelse ($lunasHariIni as $paid)
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-[#0F172A]">{{ $paid->nama_hewan }}</div>
                                    <div class="text-xs text-[#64748B]">{{ $paid->nama_pemilik }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-[#475569]">{{ $paid->metode_bayar }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#0F172A] tabular-nums">Rp {{ number_format((float) $paid->total_biaya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('kasir.pembayaran.nota', $paid->id_pembayaran) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-medium whitespace-nowrap">
                                        Lihat Struk Nota
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-[#64748B]">Belum ada transaksi lunas hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        let searchTimer = null;

        document.getElementById('search-kasir').addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(refreshKasirData, 250);
        });

        async function refreshKasirData() {
            const q = document.getElementById('search-kasir').value.trim();
            const res = await fetch(`{{ route('kasir.pembayaran.index') }}?q=${encodeURIComponent(q)}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            document.getElementById('stat-belum').textContent = data.summary.belum_lunas;
            document.getElementById('stat-lunas').textContent = data.summary.lunas_hari_ini;
            document.getElementById('stat-pemasukan').textContent = 'Rp ' + Number(data.summary.pemasukan_hari_ini).toLocaleString('id-ID');

            const badge = document.getElementById('sidebar-unpaid-badge');
            if (badge) badge.textContent = data.summary.belum_lunas;

            const belumTbody = document.getElementById('belum-lunas-tbody');
            if (!data.belum_lunas.length) {
                belumTbody.innerHTML = '<tr><td colspan="4" class="px-4 py-8 text-center text-[#64748B]">Semua tagihan pemeriksaan sudah lunas.</td></tr>';
            } else {
                belumTbody.innerHTML = data.belum_lunas.map(t => `
                    <tr class="hover:bg-[#F8FAFC] transition">
                        <td class="px-4 py-3.5 tabular-nums text-[#64748B] whitespace-nowrap">${t.tanggal_periksa}</td>
                        <td class="px-4 py-3.5">
                            <div class="font-medium text-[#0F172A]">${esc(t.nama_hewan)} (${esc(t.jenis_hewan)})</div>
                            <div class="text-xs text-[#64748B]">${esc(t.nama_pemilik)}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            <div class="font-medium text-[#0F172A]">${esc(t.nama_dokter)}</div>
                            <div class="text-[#64748B] mt-0.5">${esc(t.tindakan_medis)}</div>
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <a href="/kasir/pembayaran/${t.id_pemeriksaan}/proses" class="inline-block px-3.5 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium whitespace-nowrap">Proses Bayar</a>
                        </td>
                    </tr>
                `).join('');
            }
        }

        function esc(s) { return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
        setInterval(refreshKasirData, 10000);
    </script>
</body>
</html>
