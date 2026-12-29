<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pemeriksaan — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Kelola Data Pemeriksaan'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full">
        <h2 class="font-display text-2xl font-bold text-slate-900 mb-6">Kelola Data Pemeriksaan</h2>
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Hewan</th>
                        <th class="px-4 py-3">Dokter</th>
                        <th class="px-4 py-3">Diagnosa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($pemeriksaans as $p)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3.5 tabular-nums">{{ $p->tanggal_periksa }}</td>
                            <td class="px-4 py-3.5 font-semibold">{{ $p->nama_hewan }}</td>
                            <td class="px-4 py-3.5">{{ $p->nama_dokter }}</td>
                            <td class="px-4 py-3.5">{{ $p->diagnosa }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
    </div>
</body>
</html>
