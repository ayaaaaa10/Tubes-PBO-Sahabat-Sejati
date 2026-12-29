<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrean Dokter — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex">
    <aside class="w-64 bg-teal-700 text-white p-5 flex flex-col justify-between">
        <div>
            <h1 class="text-lg font-bold">Sahabat Sejati</h1>
            <p class="text-xs text-teal-100 mt-1">{{ $dokter->tampilInfo() }}</p>
            <nav class="mt-6 space-y-2 text-sm">
                <a href="{{ route('dokter.antrean.index') }}" class="block px-3 py-2 rounded-lg bg-teal-800 font-medium">
                    Antrean Hari Ini
                </a>
            </nav>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 rounded-lg bg-teal-800/70 hover:bg-teal-900 text-sm">
                Logout
            </button>
        </form>
    </aside>

    <main class="flex-1 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Daftar Antrean Pasien</h2>
                <p class="text-sm text-slate-500">Tanggal {{ today()->format('d M Y') }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white border border-slate-300 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-700 border-b border-slate-300">
                    <tr>
                        <th class="px-4 py-3">No. Antrean</th>
                        <th class="px-4 py-3">Hewan</th>
                        <th class="px-4 py-3">Pemilik</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($antreans as $item)
                        <tr>
                            <td class="px-4 py-3 font-semibold">#{{ $item->nomor_antrean }}</td>
                            <td class="px-4 py-3">{{ $item->nama_hewan }} ({{ $item->jenis_hewan }} - {{ $item->ras }})</td>
                            <td class="px-4 py-3">{{ $item->nama_pemilik }}</td>
                            <td class="px-4 py-3">
                                @if ($item->status === 'menunggu')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu</span>
                                @elseif ($item->status === 'diperiksa')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Diperiksa</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Selesai</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('dokter.riwayat.hewan', $item->id_hewan) }}"
                                   class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium hover:bg-slate-100">
                                    Riwayat Medis
                                </a>
                                @if ($item->status !== 'selesai')
                                    <a href="{{ route('dokter.pemeriksaan.create', $item->id_antrean) }}"
                                       class="px-3 py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold">
                                        Periksa
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada antrean hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
