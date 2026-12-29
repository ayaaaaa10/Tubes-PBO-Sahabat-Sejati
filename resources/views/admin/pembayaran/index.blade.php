<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Kelola Data Pembayaran'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-5">
            <h2 class="font-display text-xl font-bold text-[#111827]">Kelola Data Pembayaran</h2>
            <div class="bg-white border border-[#E5E7EB] rounded-xl overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F9FAFB] text-[#6B7280] border-b border-[#E5E7EB] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal Bayar</th>
                            <th class="px-4 py-3 font-medium">Hewan</th>
                            <th class="px-4 py-3 font-medium">Kasir</th>
                            <th class="px-4 py-3 font-medium">Total</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach ($pembayarans as $b)
                            <tr class="hover:bg-[#F9FAFB]">
                                <td class="px-4 py-3.5 tabular-nums text-[#6B7280]">{{ $b->tanggal_bayar }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#111827]">{{ $b->nama_hewan }}</td>
                                <td class="px-4 py-3.5 text-[#4B5563]">{{ $b->nama_kasir }}</td>
                                <td class="px-4 py-3.5 tabular-nums text-[#111827]">Rp {{ number_format((float) $b->total_biaya, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-md text-xs font-medium {{ $b->status_bayar === 'lunas' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                        {{ $b->status_bayar === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
                                    </span>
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
