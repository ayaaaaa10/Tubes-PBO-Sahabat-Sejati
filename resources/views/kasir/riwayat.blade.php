<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembayaran — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('kasir.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('kasir.partials.navbar', ['pageTitle' => 'Riwayat Pembayaran'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#0F172A]">Riwayat Pembayaran Lunas</h2>
                    <p class="text-sm text-[#64748B] mt-0.5">Transaksi hari ini tampil di tabel atas dan otomatis berpindah ke riwayat pada hari berikutnya.</p>
                </div>

                <form method="GET" action="{{ route('kasir.riwayat.index') }}" class="flex flex-wrap items-center gap-2">
                    <div class="relative inline-flex items-center">
                        <select name="metode" onchange="this.form.submit()" class="appearance-none rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-2 text-xs font-medium text-[#0F172A] hover:border-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] cursor-pointer transition-colors">
                            <option value="">Semua Metode</option>
                            @foreach (['Tunai', 'QRIS', 'Transfer', 'Debit'] as $m)
                                <option value="{{ $m }}" @selected($metode === $m)>{{ $m }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </div>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari hewan / pemilik..."
                           class="rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-xs text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8]">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium transition-colors whitespace-nowrap">Cari</button>
                </form>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="px-4 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h3 class="font-display font-semibold text-sm text-[#0F172A]">Pembayaran Lunas Hari Ini</h3>
                    <span class="text-xs font-medium text-[#64748B] tabular-nums">{{ $lunasHariIni->count() }} transaksi</span>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal Bayar</th>
                            <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                            <th class="px-4 py-3 font-medium">Kasir</th>
                            <th class="px-4 py-3 font-medium">Metode</th>
                            <th class="px-4 py-3 font-medium">Total</th>
                            <th class="px-4 py-3 font-medium text-right">Nota</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($lunasHariIni as $r)
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="px-4 py-3.5 tabular-nums text-[#64748B] whitespace-nowrap">{{ $r->tanggal_bayar }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-[#0F172A]">{{ $r->nama_hewan }} ({{ $r->jenis_hewan }})</div>
                                    <div class="text-xs text-[#64748B]">{{ $r->nama_pemilik }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-[#475569]">{{ $r->nama_kasir }}</td>
                                <td class="px-4 py-3.5 text-[#475569]">{{ $r->metode_bayar }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#0F172A] tabular-nums">Rp {{ number_format((float) $r->total_biaya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                    <a href="{{ route('kasir.pembayaran.nota', $r->id_pembayaran) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-medium whitespace-nowrap">
                                        Struk Nota
                                    </a>
                                    <a href="{{ route('kasir.pembayaran.nota.pdf', $r->id_pembayaran) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-[#475569] hover:bg-[#F1F5F9] text-xs font-medium whitespace-nowrap">
                                        PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-[#64748B]">Belum ada pembayaran lunas hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="px-4 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h3 class="font-display font-semibold text-sm text-[#0F172A]">Riwayat Pembayaran Sebelumnya</h3>
                    <span class="text-xs font-medium text-[#64748B] tabular-nums">{{ $riwayatSebelumnya->count() }} transaksi</span>
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal Bayar</th>
                            <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                            <th class="px-4 py-3 font-medium">Kasir</th>
                            <th class="px-4 py-3 font-medium">Metode</th>
                            <th class="px-4 py-3 font-medium">Total</th>
                            <th class="px-4 py-3 font-medium text-right">Nota</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($riwayatSebelumnya as $r)
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="px-4 py-3.5 tabular-nums text-[#64748B] whitespace-nowrap">{{ $r->tanggal_bayar }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-[#0F172A]">{{ $r->nama_hewan }} ({{ $r->jenis_hewan }})</div>
                                    <div class="text-xs text-[#64748B]">{{ $r->nama_pemilik }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-[#475569]">{{ $r->nama_kasir }}</td>
                                <td class="px-4 py-3.5 text-[#475569]">{{ $r->metode_bayar }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#0F172A] tabular-nums">Rp {{ number_format((float) $r->total_biaya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                    <a href="{{ route('kasir.pembayaran.nota', $r->id_pembayaran) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-medium whitespace-nowrap">
                                        Struk Nota
                                    </a>
                                    <a href="{{ route('kasir.pembayaran.nota.pdf', $r->id_pembayaran) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-[#475569] hover:bg-[#F1F5F9] text-xs font-medium whitespace-nowrap">
                                        PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-[#64748B]">Belum ada riwayat pembayaran dari hari sebelumnya.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
