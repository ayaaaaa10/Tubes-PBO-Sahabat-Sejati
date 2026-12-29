<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Shift Kasir — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('kasir.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('kasir.partials.navbar', ['pageTitle' => 'Rekap Shift Kasir'])

        <main class="flex-1 p-6 lg:p-8 max-w-5xl w-full space-y-6">
            <div>
                <h2 class="font-display text-xl font-bold text-[#0F172A]">Rekap Shift Kasir Hari Ini</h2>
                <p class="text-sm text-[#64748B] mt-0.5">Ringkasan pemasukan per metode pembayaran ({{ today()->translatedFormat('d F Y') }}).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Total Transaksi Hari Ini</div>
                    <div class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">{{ $jumlahTransaksi }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#64748B]">Total Pemasukan Hari Ini</div>
                    <div class="font-display text-3xl font-bold text-[#0F172A] mt-1.5 tabular-nums">Rp {{ number_format($totalHariIni, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Metode Pembayaran</th>
                            <th class="px-4 py-3 font-medium">Jumlah Transaksi</th>
                            <th class="px-4 py-3 font-medium text-right">Total Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach (['Tunai', 'QRIS', 'Transfer', 'Debit'] as $m)
                            @php $row = $perMetode->get($m); @endphp
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="px-4 py-3.5 font-medium text-[#0F172A]">{{ $m }}</td>
                                <td class="px-4 py-3.5 text-[#475569] tabular-nums">{{ $row->jumlah ?? 0 }} transaksi</td>
                                <td class="px-4 py-3.5 text-right font-semibold text-[#0F172A] tabular-nums">
                                    Rp {{ number_format((float) ($row->total ?? 0), 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
