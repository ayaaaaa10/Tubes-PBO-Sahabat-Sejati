<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrean Dokter — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex">
    @include('dokter.partials.sidebar')

    <main class="flex-1 p-6 lg:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Daftar Antrean Pasien</h2>
                <p class="text-sm text-slate-500">Antrean khusus {{ $dokter->getNama() }} — {{ today()->format('d M Y') }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-5 p-3.5 rounded-lg bg-green-100 text-green-700 text-sm border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white border border-slate-300 rounded-xl p-4">
                <div class="text-xs font-medium text-slate-500 uppercase">Menunggu Diperiksa</div>
                <div class="text-2xl font-bold text-amber-700 mt-1">{{ $summary['menunggu'] }}</div>
            </div>
            <div class="bg-white border border-slate-300 rounded-xl p-4">
                <div class="text-xs font-medium text-slate-500 uppercase">Sedang Diperiksa</div>
                <div class="text-2xl font-bold text-blue-700 mt-1">{{ $summary['diperiksa'] }}</div>
            </div>
            <div class="bg-white border border-slate-300 rounded-xl p-4">
                <div class="text-xs font-medium text-slate-500 uppercase">Selesai Hari Ini</div>
                <div class="text-2xl font-bold text-green-700 mt-1">{{ $summary['selesai'] }}</div>
            </div>
        </div>

        <form method="GET" action="{{ route('dokter.antrean.index') }}"
              class="bg-white border border-slate-300 rounded-xl p-4 mb-5 flex flex-wrap gap-3 items-center justify-between">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dokter.antrean.index') }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !$statusFilter ? 'bg-teal-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua
                </a>
                <a href="{{ route('dokter.antrean.index', ['status' => 'menunggu', 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $statusFilter === 'menunggu' ? 'bg-amber-600 text-white' : 'bg-amber-100 text-amber-800' }}">
                    Menunggu
                </a>
                <a href="{{ route('dokter.antrean.index', ['status' => 'diperiksa', 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $statusFilter === 'diperiksa' ? 'bg-blue-700 text-white' : 'bg-blue-100 text-blue-700' }}">
                    Diperiksa
                </a>
                <a href="{{ route('dokter.antrean.index', ['status' => 'selesai', 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $statusFilter === 'selesai' ? 'bg-green-700 text-white' : 'bg-green-100 text-green-700' }}">
                    Selesai
                </a>
            </div>

            <div class="flex gap-2">
                @if ($statusFilter)
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                @endif
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama hewan / pemilik..."
                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                <button type="submit" class="px-4 py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold">
                    Cari
                </button>
            </div>
        </form>

        <div class="bg-white border border-slate-300 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-700 border-b border-slate-300">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Pasien Hewan</th>
                        <th class="px-4 py-3">Pemilik</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($antreans as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-bold text-teal-700">#{{ $item->nomor_antrean }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $item->nama_hewan }}</div>
                                <div class="text-xs text-slate-500">{{ $item->jenis_hewan }} · {{ $item->ras }} · {{ $item->umur }} thn ({{ $item->berat_badan }} kg)</div>
                            </td>
                            <td class="px-4 py-3">
                                <div>{{ $item->nama_pemilik }}</div>
                                <div class="text-xs text-slate-500">{{ $item->no_hp_pemilik }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @if ($item->status === 'menunggu')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu</span>
                                @elseif ($item->status === 'diperiksa')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Diperiksa</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Selesai</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('dokter.riwayat.hewan', $item->id_hewan) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium hover:bg-slate-100">
                                    Riwayat Medis
                                </a>
                                @if ($item->status !== 'selesai')
                                    <a href="{{ route('dokter.pemeriksaan.create', $item->id_antrean) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold">
                                        {{ $item->status === 'diperiksa' ? 'Lanjutkan Periksa' : 'Periksa' }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada antrean yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
