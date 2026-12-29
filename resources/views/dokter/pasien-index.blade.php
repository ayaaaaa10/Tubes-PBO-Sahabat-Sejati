<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasien & Rekam Medis — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex">
    @include('dokter.partials.sidebar')

    <main class="flex-1 p-6 lg:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Daftar Pasien & Rekam Medis</h2>
                <p class="text-sm text-slate-500">Seluruh hewan terdaftar di klinik untuk referensi medis</p>
            </div>

            <form method="GET" action="{{ route('dokter.pasien.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama hewan / jenis / pemilik..."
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
                        <th class="px-4 py-3">Nama Hewan</th>
                        <th class="px-4 py-3">Jenis & Ras</th>
                        <th class="px-4 py-3">Umur / Berat</th>
                        <th class="px-4 py-3">Pemilik</th>
                        <th class="px-4 py-3">Total Periksa</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($hewans as $h)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold">{{ $h->nama_hewan }} ({{ $h->jenis_kelamin }})</td>
                            <td class="px-4 py-3">{{ $h->jenis_hewan }} · {{ $h->ras }}</td>
                            <td class="px-4 py-3">{{ $h->umur }} thn / {{ $h->berat_badan }} kg</td>
                            <td class="px-4 py-3">
                                <div>{{ $h->nama_pemilik }}</div>
                                <div class="text-xs text-slate-500">{{ $h->no_hp_pemilik }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-100 text-teal-800">
                                    {{ $h->total_periksa }}x periksa
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('dokter.riwayat.hewan', $h->id_hewan) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold">
                                    Lihat Rekam Medis
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Data pasien hewan belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
