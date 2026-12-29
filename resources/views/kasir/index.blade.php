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

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full space-y-6">
            <div id="kasir-alert" class="{{ session('success') ? '' : 'hidden' }} p-3.5 rounded-lg bg-emerald-50 text-emerald-800 text-sm border border-emerald-200">
                {{ session('success') }}
            </div>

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

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <section class="lg:col-span-7 space-y-6">
                    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                        <div class="p-4 border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="font-display font-semibold text-sm text-[#0F172A]">Daftar Tagihan Belum Lunas</h3>
                                <p class="text-xs text-[#64748B]">Klik "Proses Bayar" untuk mengisi rincian di panel kasir.</p>
                            </div>
                            <input id="search-kasir" type="text" value="{{ $search }}" placeholder="Cari hewan / pemilik..."
                                   class="w-48 rounded-lg border border-[#CBD5E1] px-3 py-1.5 text-xs text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                        </div>

                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                                    <th class="px-4 py-3 font-medium">Dokter & Tindakan</th>
                                    <th class="px-4 py-3 font-medium text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="belum-lunas-tbody" class="divide-y divide-[#E2E8F0]">
                                @forelse ($tagihanBelumLunas as $t)
                                    <tr id="unpaid-row-{{ $t->id_pemeriksaan }}" class="hover:bg-[#F8FAFC] transition">
                                        <td class="px-4 py-3.5">
                                            <div class="font-medium text-[#0F172A]">{{ $t->nama_hewan }} ({{ $t->jenis_hewan }})</div>
                                            <div class="text-xs text-[#64748B]">{{ $t->nama_pemilik }} · {{ $t->tanggal_periksa }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs">
                                            <div class="font-medium text-[#0F172A]">{{ $t->nama_dokter }}</div>
                                            <div class="text-[#64748B] mt-0.5">{{ $t->tindakan_medis }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                            <button type="button"
                                                onclick='selectTagihan(@json($t))'
                                                class="px-3 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium whitespace-nowrap">
                                                Proses Bayar
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-8 text-center text-[#64748B]">Semua tagihan pemeriksaan sudah lunas.</td>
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
                                                Cetak Nota PDF
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-lunas-row">
                                        <td colspan="4" class="px-4 py-6 text-center text-[#64748B]">Belum ada transaksi lunas hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <aside class="lg:col-span-5">
                    <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 sticky top-20">
                        <h3 class="font-display font-bold text-base text-[#0F172A]">Panel Pembayaran Kasir</h3>
                        <p class="text-xs text-[#64748B] mt-0.5 mb-5">Pilih salah satu tagihan di sebelah kiri untuk memproses pembayaran.</p>

                        <div id="checkout-empty" class="p-6 rounded-lg bg-[#F8FAFC] border border-dashed border-[#CBD5E1] text-center text-xs text-[#64748B]">
                            Belum ada tagihan yang dipilih.
                        </div>

                        <form id="checkout-form" method="POST" action="" class="hidden space-y-4">
                            @csrf
                            <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5 text-xs">
                                <div class="flex justify-between gap-2">
                                    <span class="text-[#64748B]">Pasien</span>
                                    <strong id="co-pasien" class="text-[#0F172A]">-</strong>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <span class="text-[#64748B]">Pemilik</span>
                                    <strong id="co-pemilik" class="text-[#0F172A]">-</strong>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <span class="text-[#64748B]">Dokter</span>
                                    <span id="co-dokter" class="text-[#0F172A]">-</span>
                                </div>
                                <div class="pt-1.5 border-t border-[#E2E8F0]">
                                    <span class="text-[#64748B] block">Tindakan & Catatan Obat:</span>
                                    <span id="co-tindakan" class="text-[#0F172A] font-medium block mt-0.5">-</span>
                                    <span id="co-obat" class="text-[#475569] block mt-0.5">-</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="co-jasa" class="block text-xs font-medium text-[#334155] mb-1">Biaya Jasa (Rp)</label>
                                    <input id="co-jasa" type="number" name="biaya_jasa" required min="0" value="0"
                                           oninput="hitungPreviewTotal()"
                                           class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                                </div>
                                <div>
                                    <label for="co-biaya-obat" class="block text-xs font-medium text-[#334155] mb-1">Biaya Obat (Rp)</label>
                                    <input id="co-biaya-obat" type="number" name="biaya_obat" min="0" value="0"
                                           oninput="hitungPreviewTotal()"
                                           class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                                </div>
                            </div>

                            <div>
                                <span class="block text-xs font-medium text-[#334155] mb-1.5">Metode Pembayaran</span>
                                <div class="grid grid-cols-4 gap-2">
                                    @foreach (['Tunai', 'QRIS', 'Transfer', 'Debit'] as $metode)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="metode_bayar" value="{{ $metode }}" class="peer sr-only" @checked($loop->first)>
                                            <span class="block text-center py-2 px-2 rounded-lg border border-[#CBD5E1] text-xs font-medium text-[#475569] peer-checked:bg-[#EFF6FF] peer-checked:border-[#1D4ED8] peer-checked:text-[#1D4ED8] transition">
                                                {{ $metode }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-between">
                                <span class="text-xs font-medium text-[#64748B]">Total Tagihan</span>
                                <span id="co-total-preview" class="font-display text-xl font-bold text-[#0F172A] tabular-nums">Rp 0</span>
                            </div>

                            <button type="submit" id="btn-konfirmasi-bayar"
                                class="w-full py-2.5 px-4 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white font-semibold text-sm transition">
                                Konfirmasi & Lunasi
                            </button>
                        </form>
                    </div>
                </aside>
            </div>
        </main>
    </div>

    <script>
        let selectedTagihan = null;
        let searchTimer = null;

        function selectTagihan(item) {
            selectedTagihan = item;
            document.getElementById('checkout-empty').classList.add('hidden');
            const form = document.getElementById('checkout-form');
            form.classList.remove('hidden');
            form.action = `/kasir/pembayaran/${item.id_pemeriksaan}`;

            document.getElementById('co-pasien').textContent = `${item.nama_hewan} (${item.jenis_hewan})`;
            document.getElementById('co-pemilik').textContent = item.nama_pemilik;
            document.getElementById('co-dokter').textContent = item.nama_dokter;
            document.getElementById('co-tindakan').textContent = item.tindakan_medis || '-';
            document.getElementById('co-obat').textContent = item.catatan_obat ? `Resep: ${item.catatan_obat}` : 'Tidak ada catatan obat';

            document.getElementById('co-jasa').value = 100000;
            document.getElementById('co-biaya-obat').value = 0;
            hitungPreviewTotal();
        }

        function hitungPreviewTotal() {
            const jasa = parseFloat(document.getElementById('co-jasa').value) || 0;
            const obat = parseFloat(document.getElementById('co-biaya-obat').value) || 0;
            document.getElementById('co-total-preview').textContent = 'Rp ' + (jasa + obat).toLocaleString('id-ID');
        }

        document.getElementById('checkout-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            if (!selectedTagihan) return;
            const btn = document.getElementById('btn-konfirmasi-bayar');
            btn.disabled = true;
            btn.textContent = 'Memproses...';

            const metode = this.querySelector('input[name="metode_bayar"]:checked').value;
            const res = await fetch(this.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    biaya_jasa: document.getElementById('co-jasa').value,
                    biaya_obat: document.getElementById('co-biaya-obat').value || 0,
                    metode_bayar: metode,
                }),
            });

            btn.disabled = false;
            btn.textContent = 'Konfirmasi & Lunasi';
            if (!res.ok) return;
            const data = await res.json();

            const alertBox = document.getElementById('kasir-alert');
            alertBox.textContent = data.message;
            alertBox.classList.remove('hidden');

            document.getElementById('checkout-form').classList.add('hidden');
            document.getElementById('checkout-empty').classList.remove('hidden');
            selectedTagihan = null;

            await refreshKasirData();
        });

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
                belumTbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-[#64748B]">Semua tagihan pemeriksaan sudah lunas.</td></tr>';
            } else {
                belumTbody.innerHTML = data.belum_lunas.map(t => `
                    <tr id="unpaid-row-${t.id_pemeriksaan}" class="hover:bg-[#F8FAFC] transition">
                        <td class="px-4 py-3.5">
                            <div class="font-medium text-[#0F172A]">${esc(t.nama_hewan)} (${esc(t.jenis_hewan)})</div>
                            <div class="text-xs text-[#64748B]">${esc(t.nama_pemilik)} · ${t.tanggal_periksa}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            <div class="font-medium text-[#0F172A]">${esc(t.nama_dokter)}</div>
                            <div class="text-[#64748B] mt-0.5">${esc(t.tindakan_medis)}</div>
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <button type="button" onclick='selectTagihan(${JSON.stringify(t)})' class="px-3 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium whitespace-nowrap">Proses Bayar</button>
                        </td>
                    </tr>
                `).join('');
            }

            const lunasTbody = document.getElementById('lunas-tbody');
            if (!data.lunas_hari_ini.length) {
                lunasTbody.innerHTML = '<tr><td colspan="4" class="px-4 py-6 text-center text-[#64748B]">Belum ada transaksi lunas hari ini.</td></tr>';
            } else {
                lunasTbody.innerHTML = data.lunas_hari_ini.map(paid => `
                    <tr class="hover:bg-[#F8FAFC]">
                        <td class="px-4 py-3.5">
                            <div class="font-medium text-[#0F172A]">${esc(paid.nama_hewan)}</div>
                            <div class="text-xs text-[#64748B]">${esc(paid.nama_pemilik)}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-[#475569]">${esc(paid.metode_bayar)}</td>
                        <td class="px-4 py-3.5 font-medium text-[#0F172A] tabular-nums">Rp ${Number(paid.total_biaya).toLocaleString('id-ID')}</td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <a href="/kasir/pembayaran/${paid.id_pembayaran}/nota" class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-medium whitespace-nowrap">Cetak Nota PDF</a>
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
