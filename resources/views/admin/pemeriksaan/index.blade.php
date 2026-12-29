<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pemeriksaan — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F9FAFB] text-[#111827] flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Kelola Data Pemeriksaan'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-5">
            <h2 class="font-display text-xl font-bold text-[#111827]">Kelola Data Pemeriksaan</h2>
            <div class="bg-white border border-[#E5E7EB] rounded-xl overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F9FAFB] text-[#6B7280] border-b border-[#E5E7EB] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">Hewan</th>
                            <th class="px-4 py-3 font-medium">Dokter</th>
                            <th class="px-4 py-3 font-medium">Diagnosa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach ($pemeriksaans as $p)
                            <tr class="hover:bg-[#F9FAFB]">
                                <td class="px-4 py-3.5 tabular-nums text-[#6B7280]">{{ $p->tanggal_periksa }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#111827]">{{ $p->nama_hewan }}</td>
                                <td class="px-4 py-3.5 text-[#4B5563]">{{ $p->nama_dokter }}</td>
                                <td class="px-4 py-3.5 text-[#4B5563]">{{ $p->diagnosa }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
