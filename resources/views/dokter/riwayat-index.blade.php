<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemeriksaan Dokter — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex">
    @include('dokter.partials.sidebar')

    <main class="flex-1 p-6 lg:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Riwayat Pemeriksaan Saya</h2>
                <p class="text-sm text-slate-500">Daftar seluruh pemeriksaan yang pernah dilakukan oleh {{ $dokter->getNama() }}</p>
            </div>

            <form method="GET" action="{{ route('dokter.riwayat.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari hewan / diagnosa / pemilik..."
                       class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                <button type="submit" class="px-4 py-2 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold">
                    Cari
                </button>
            </form>
        </div>

        <div class="bg-white border border-slate-300 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-700 border-b border-slate-300">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pasien & Pemilik</th>
                        <th class="px-4 py-3">Diagnosa</th>
                        <th class="px-4 py-3">Tindakan Medis</th>
                        <th class="px-4 py-3 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($pemeriksaans as $p)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap">{{ $p->tanggal_periksa }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $p->nama_hewan }} ({{ $p->jenis_hewan }})</div>
                                <div class="text-xs text-slate-500">Pemilik: {{ $p->nama_pemilik }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $p->diagnosa }}</td>
                            <td class="px-4 py-3">{{ $p->tindakan_medis }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('dokter.riwayat.hewan', $p->id_hewan) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium hover:bg-slate-100">
                                    Rekam Medis
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat pemeriksaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
