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

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#0F172A]">Riwayat Pembayaran Lunas</h2>
                    <p class="text-sm text-[#64748B] mt-0.5">Cari transaksi sebelumnya dan cetak ulang nota pembayaran PDF.</p>
                </div>

                <form method="GET" action="{{ route('kasir.riwayat.index') }}" class="flex flex-wrap gap-2">
                    <select name="metode" onchange="this.form.submit()" class="rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-xs text-[#0F172A]">
                        <option value="">Semua Metode</option>
                        @foreach (['Tunai', 'QRIS', 'Transfer', 'Debit'] as $m)
                            <option value="{{ $m }}" @selected($metode === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari hewan / pemilik..."
                           class="rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium">Cari</button>
                </form>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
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
                        @forelse ($riwayats as $r)
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="px-4 py-3.5 tabular-nums text-[#64748B] whitespace-nowrap">{{ $r->tanggal_bayar }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-[#0F172A]">{{ $r->nama_hewan }} ({{ $r->jenis_hewan }})</div>
                                    <div class="text-xs text-[#64748B]">{{ $r->nama_pemilik }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-[#475569]">{{ $r->nama_kasir }}</td>
                                <td class="px-4 py-3.5 text-[#475569]">{{ $r->metode_bayar }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#0F172A] tabular-nums">Rp {{ number_format((float) $r->total_biaya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('kasir.pembayaran.nota', $r->id_pembayaran) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-medium whitespace-nowrap">
                                        Lihat Struk Nota
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-[#64748B]">Belum ada riwayat pembayaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
