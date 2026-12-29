<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pemeriksaan — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 p-6">
    <h1 class="text-2xl font-bold text-teal-700 mb-4">Kelola Data Pemeriksaan</h1>
    <div class="bg-white border border-slate-300 rounded-xl overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100 border-b border-slate-300">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Hewan</th>
                    <th class="px-4 py-3">Dokter</th>
                    <th class="px-4 py-3">Diagnosa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($pemeriksaans as $p)
                    <tr>
                        <td class="px-4 py-3">{{ $p->tanggal_periksa }}</td>
                        <td class="px-4 py-3">{{ $p->nama_hewan }}</td>
                        <td class="px-4 py-3">{{ $p->nama_dokter }}</td>
                        <td class="px-4 py-3">{{ $p->diagnosa }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
