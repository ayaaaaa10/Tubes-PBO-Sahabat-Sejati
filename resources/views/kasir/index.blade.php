<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Kasir — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex">
    <aside class="w-72 shrink-0 bg-white border-r border-slate-200 flex flex-col justify-between min-h-screen">
        <div>
            <div class="p-5 border-b border-slate-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-700 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-display text-base font-bold text-slate-900 leading-tight">Sahabat Sejati</h1>
                        <p class="text-xs text-slate-500">Portal Kasir Klinik</p>
                    </div>
                </div>
                <div class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="text-sm font-semibold text-slate-900 truncate">{{ $kasir->getNama() }}</div>
                    <div class="text-xs text-slate-500 mt-0.5">{{ $kasir->loket }}</div>
                </div>
            </div>

            <nav class="p-4 space-y-1 text-sm">
                <a href="{{ route('kasir.pembayaran.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg bg-blue-50 text-blue-700 font-semibold border-l-4 border-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185Z"/>
                    </svg>
                    <span>Tagihan & Pembayaran</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-200 text-xs text-slate-500">
            <div class="font-medium text-slate-700">Klinik Hewan Sahabat Sejati</div>
            <div class="mt-0.5">Portal Kasir</div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <h2 class="font-display text-lg font-bold text-slate-900 truncate">Tagihan & Pembayaran</h2>
                <span class="hidden sm:inline-block text-xs text-slate-400">|</span>
                <span class="hidden sm:inline-block text-xs font-medium text-slate-500">{{ today()->translatedFormat('d F Y') }}</span>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F4F7FB] border border-slate-200 text-xs font-medium text-slate-700">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    {{ $kasir->getNama() }} ({{ $kasir->loket }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-xs font-semibold text-red-700 transition duration-150">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full space-y-6">
        <section class="bg-blue-700 text-white rounded-2xl p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-100">{{ today()->translatedFormat('l, d F Y') }} · {{ $kasir->loket }}</p>
                <h2 class="font-display text-2xl font-bold mt-1">Selamat Bertugas, {{ $kasir->getNama() }}</h2>
                <p class="text-sm text-blue-100 mt-1">Hitung biaya jasa & obat secara langsung, proses pelunasan, dan cetak nota resmi PDF.</p>
            </div>
        </section>

        <div id="kasir-alert" class="{{ session('success') ? '' : 'hidden' }} mb-5 p-3.5 rounded-xl bg-green-50 text-green-800 text-sm border border-green-200">
            {{ session('success') }}
        </div>

        @php
            $belumLunas = $tagihans->where('status_bayar', '!=', 'lunas')->count();
            $sudahLunas = $tagihans->where('status_bayar', 'lunas')->count();
            $totalPemasukan = $tagihans->where('status_bayar', 'lunas')->sum('total_biaya');
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <div class="text-xs font-medium text-slate-500">Menunggu Pembayaran</div>
                <div class="font-display text-3xl font-bold text-amber-700 mt-1 tabular-nums">{{ $belumLunas }}</div>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <div class="text-xs font-medium text-slate-500">Transaksi Lunas</div>
                <div class="font-display text-3xl font-bold text-green-700 mt-1 tabular-nums">{{ $sudahLunas }}</div>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <div class="text-xs font-medium text-slate-500">Total Pemasukan Tercatat</div>
                <div class="font-display text-2xl font-bold text-blue-700 mt-1 tabular-nums">Rp {{ number_format((float) $totalPemasukan, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pasien & Pemilik</th>
                        <th class="px-4 py-3">Dokter & Tindakan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Proses Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($tagihans as $t)
                        <tr id="row-pemeriksaan-{{ $t->id_pemeriksaan }}" class="hover:bg-slate-50">
                            <td class="px-4 py-3.5 tabular-nums whitespace-nowrap">{{ $t->tanggal_periksa }}</td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $t->nama_hewan }}</div>
                                <div class="text-xs text-slate-500">{{ $t->nama_pemilik }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-medium text-slate-800">{{ $t->nama_dokter }}</div>
                                <div class="text-xs text-slate-500">{{ $t->tindakan_medis }}</div>
                            </td>
                            <td class="px-4 py-3.5 status-cell">
                                @if ($t->status_bayar === 'lunas')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 tabular-nums">
                                        Lunas (Rp {{ number_format((float) $t->total_biaya, 0, ',', '.') }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        Belum Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 action-cell">
                                @if ($t->status_bayar === 'lunas' && $t->id_pembayaran)
                                    <a href="{{ route('kasir.pembayaran.nota', $t->id_pembayaran) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">
                                        Cetak Nota PDF
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('kasir.pembayaran.proses', $t->id_pemeriksaan) }}"
                                          class="kasir-pay-form flex flex-wrap gap-2 items-center" data-id="{{ $t->id_pemeriksaan }}">
                                        @csrf
                                        <input type="number" name="biaya_jasa" placeholder="Biaya Jasa" required min="0"
                                               oninput="updatePreview(this)"
                                               class="w-28 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs tabular-nums">
                                        <input type="number" name="biaya_obat" placeholder="Biaya Obat" min="0" value="0"
                                               oninput="updatePreview(this)"
                                               class="w-24 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs tabular-nums">
                                        <select name="metode_bayar" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                            <option value="Tunai">Tunai</option>
                                            <option value="QRIS">QRIS</option>
                                            <option value="Transfer">Transfer</option>
                                            <option value="Debit">Debit</option>
                                        </select>
                                        <span class="preview-total text-xs font-semibold text-blue-700 tabular-nums">Rp 0</span>
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold">
                                            Bayar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada tagihan pemeriksaan.</td>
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
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 tabular-nums">
                        Lunas (Rp ${Number(data.total_biaya).toLocaleString('id-ID')})
                    </span>
                `;
                row.querySelector('.action-cell').innerHTML = `
                    <a href="${data.nota_url}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">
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
