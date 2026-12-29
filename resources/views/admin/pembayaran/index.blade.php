<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pembayaran — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 p-6">
    <h1 class="text-2xl font-bold text-teal-700 mb-4">Kelola Data Pembayaran</h1>
    <div class="bg-white border border-slate-300 rounded-xl overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100 border-b border-slate-300">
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
                    <tr>
                        <td class="px-4 py-3">{{ $b->tanggal_bayar }}</td>
                        <td class="px-4 py-3">{{ $b->nama_hewan }}</td>
                        <td class="px-4 py-3">{{ $b->nama_kasir }}</td>
                        <td class="px-4 py-3">Rp {{ number_format((float) $b->total_biaya, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $b->status_bayar }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
