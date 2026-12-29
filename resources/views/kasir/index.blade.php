<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Kasir — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    <aside class="w-64 shrink-0 bg-white border-r border-[#E2E8F0] flex flex-col justify-between min-h-screen">
        <div>
            <div class="p-5 border-b border-[#E2E8F0]">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#1D4ED8] text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-display text-sm font-bold text-[#111827] leading-tight">Sahabat Sejati</h1>
                        <p class="text-[11px] text-[#6B7280]">Portal Kasir Klinik</p>
                    </div>
                </div>
                <div class="mt-4 p-3 rounded-lg bg-[#F9FAFB] border border-[#E5E7EB]">
                    <div class="text-xs font-semibold text-[#111827] truncate">{{ $kasir->getNama() }}</div>
                    <div class="text-[11px] text-[#6B7280] mt-0.5">{{ $kasir->loket }}</div>
                </div>
            </div>

            <nav class="p-3 space-y-1 text-sm">
                <a href="{{ route('kasir.pembayaran.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-lg bg-[#EFF6FF] text-[#1D4ED8] font-semibold">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185Z"/>
                    </svg>
                    <span>Tagihan & Pembayaran</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-[#E2E8F0] text-xs text-[#94A3B8]">
            Klinik Hewan Sahabat Sejati
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 bg-white border-b border-[#E5E7EB] px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-sm min-w-0">
                <span class="text-[#6B7280] hidden sm:inline">Portal Kasir</span>
                <span class="text-[#D1D5DB] hidden sm:inline">/</span>
                <h2 class="font-display text-sm font-semibold text-[#111827] truncate">Tagihan & Pembayaran</h2>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden md:inline-block text-xs text-[#6B7280]">{{ today()->translatedFormat('d M Y') }}</span>
                <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-md bg-[#F9FAFB] border border-[#E5E7EB] text-xs font-medium text-[#111827]">
                    {{ $kasir->getNama() }} ({{ $kasir->loket }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-[#D1D5DB] bg-white hover:bg-[#F9FAFB] text-xs font-medium text-[#111827] transition">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full space-y-6">
            <div id="kasir-alert" class="{{ session('success') ? '' : 'hidden' }} p-3.5 rounded-lg bg-emerald-50 text-emerald-800 text-sm border border-emerald-200">
                {{ session('success') }}
            </div>

            @php
                $belumLunas = $tagihans->where('status_bayar', '!=', 'lunas')->count();
                $sudahLunas = $tagihans->where('status_bayar', 'lunas')->count();
                $totalPemasukan = $tagihans->where('status_bayar', 'lunas')->sum('total_biaya');
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#6B7280]">Menunggu Pembayaran</div>
                    <div class="font-display text-3xl font-bold text-[#111827] mt-1.5 tabular-nums">{{ $belumLunas }}</div>
                </div>
                <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#6B7280]">Transaksi Lunas</div>
                    <div class="font-display text-3xl font-bold text-[#111827] mt-1.5 tabular-nums">{{ $sudahLunas }}</div>
                </div>
                <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#6B7280]">Total Pemasukan Tercatat</div>
                    <div class="font-display text-2xl font-bold text-[#111827] mt-1.5 tabular-nums">Rp {{ number_format((float) $totalPemasukan, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-white border border-[#E5E7EB] rounded-xl overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F9FAFB] text-[#6B7280] border-b border-[#E5E7EB] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                            <th class="px-4 py-3 font-medium">Dokter & Tindakan</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium">Proses Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @forelse ($tagihans as $t)
                            <tr id="row-pemeriksaan-{{ $t->id_pemeriksaan }}" class="hover:bg-[#F9FAFB]">
                                <td class="px-4 py-3.5 tabular-nums whitespace-nowrap text-[#6B7280]">{{ $t->tanggal_periksa }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-[#111827]">{{ $t->nama_hewan }}</div>
                                    <div class="text-xs text-[#6B7280]">{{ $t->nama_pemilik }}</div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-[#111827]">{{ $t->nama_dokter }}</div>
                                    <div class="text-xs text-[#6B7280]">{{ $t->tindakan_medis }}</div>
                                </td>
                                <td class="px-4 py-3.5 status-cell">
                                    @if ($t->status_bayar === 'lunas')
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums whitespace-nowrap">
                                            Lunas (Rp {{ number_format((float) $t->total_biaya, 0, ',', '.') }})
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                                            Belum Lunas
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 action-cell">
                                    @if ($t->status_bayar === 'lunas' && $t->id_pembayaran)
                                        <a href="{{ route('kasir.pembayaran.nota', $t->id_pembayaran) }}"
                                           class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-medium whitespace-nowrap">
                                            Cetak Nota PDF
                                        </a>
                                    @else
                                        <form method="POST" action="{{ route('kasir.pembayaran.proses', $t->id_pemeriksaan) }}"
                                              class="kasir-pay-form flex flex-wrap gap-2 items-center" data-id="{{ $t->id_pemeriksaan }}">
                                            @csrf
                                            <input type="number" name="biaya_jasa" placeholder="Biaya Jasa" required min="0"
                                                   oninput="updatePreview(this)"
                                                   class="w-28 rounded-lg border border-[#D1D5DB] px-2.5 py-1.5 text-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-[#18181B]">
                                            <input type="number" name="biaya_obat" placeholder="Biaya Obat" min="0" value="0"
                                                   oninput="updatePreview(this)"
                                                   class="w-24 rounded-lg border border-[#D1D5DB] px-2.5 py-1.5 text-xs tabular-nums focus:outline-none focus:ring-2 focus:ring-[#18181B]">
                                            <select name="metode_bayar" class="rounded-lg border border-[#D1D5DB] px-2.5 py-1.5 text-xs bg-white">
                                                <option value="Tunai">Tunai</option>
                                                <option value="QRIS">QRIS</option>
                                                <option value="Transfer">Transfer</option>
                                                <option value="Debit">Debit</option>
                                            </select>
                                            <span class="preview-total text-xs font-semibold text-[#111827] tabular-nums">Rp 0</span>
                                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium whitespace-nowrap">
                                                Bayar
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-[#6B7280]">Belum ada tagihan pemeriksaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        function updatePreview(input) {
            const form = input.closest('form');
            const jasa = parseFloat(form.querySelector('[name="biaya_jasa"]').value) || 0;
            const obat = parseFloat(form.querySelector('[name="biaya_obat"]').value) || 0;
            form.querySelector('.preview-total').textContent = 'Rp ' + (jasa + obat).toLocaleString('id-ID');
        }

        document.querySelectorAll('.kasir-pay-form').forEach(form => {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const id = this.dataset.id;
                const btn = this.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.textContent = 'Memproses...';

                const res = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        biaya_jasa: this.querySelector('[name="biaya_jasa"]').value,
                        biaya_obat: this.querySelector('[name="biaya_obat"]').value || 0,
                        metode_bayar: this.querySelector('[name="metode_bayar"]').value,
                    }),
                });

                if (!res.ok) {
                    btn.disabled = false;
                    btn.textContent = 'Bayar';
                    return;
                }

                const data = await res.json();
                const row = document.getElementById(`row-pemeriksaan-${id}`);
                row.querySelector('.status-cell').innerHTML = `
                    <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums whitespace-nowrap">
                        Lunas (Rp ${Number(data.total_biaya).toLocaleString('id-ID')})
                    </span>
                `;
                row.querySelector('.action-cell').innerHTML = `
                    <a href="${data.nota_url}" class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#D1D5DB] text-[#111827] hover:bg-[#F9FAFB] text-xs font-medium whitespace-nowrap">
                        Cetak Nota PDF
                    </a>
                `;

                const alertBox = document.getElementById('kasir-alert');
                alertBox.textContent = data.message;
                alertBox.classList.remove('hidden');
            });
        });
    </script>
</body>
</html>
