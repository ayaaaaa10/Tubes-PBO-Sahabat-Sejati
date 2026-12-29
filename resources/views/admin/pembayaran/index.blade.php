<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Kelola Data Pembayaran'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full">
        <h2 class="font-display text-2xl font-bold text-slate-900 mb-6">Kelola Data Pembayaran</h2>
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Tanggal Bayar</th>
                        <th class="px-4 py-3">Hewan</th>
                        <th class="px-4 py-3">Kasir</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($pembayarans as $b)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5 tabular-nums">{{ $b->tanggal_bayar }}</td>
                            <td class="px-4 py-3.5 font-semibold">{{ $b->nama_hewan }}</td>
                            <td class="px-4 py-3.5">{{ $b->nama_kasir }}</td>
                            <td class="px-4 py-3.5 tabular-nums">Rp {{ number_format((float) $b->total_biaya, 0, ',', '.') }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $b->status_bayar === 'lunas' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800' }}">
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
