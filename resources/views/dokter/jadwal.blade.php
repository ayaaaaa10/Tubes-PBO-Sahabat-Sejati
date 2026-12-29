<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Praktik Dokter — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex">
    @include('dokter.partials.sidebar')

    <main class="flex-1 p-6 lg:p-8">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold text-slate-800 mb-1">Jadwal Praktik Saya</h2>
            <p class="text-sm text-slate-500 mb-6">Perbarui jadwal praktik agar resepsionis dapat menjadwalkan antrean dengan akurat.</p>

            @if (session('success'))
                <div class="mb-5 p-3.5 rounded-lg bg-green-100 text-green-700 text-sm border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-slate-300 rounded-xl p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-slate-50 p-4 rounded-lg border border-slate-200">
                    <div>
                        <div class="text-xs text-slate-500">Nama Dokter</div>
                        <div class="font-semibold">{{ $dokter->getNama() }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500">Spesialisasi</div>
                        <div class="font-semibold">{{ $dokter->spesialisasi }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('dokter.jadwal.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="jadwal_praktik" class="block text-sm font-medium mb-1">Jadwal Praktik</label>
                        <input id="jadwal_praktik" type="text" name="jadwal_praktik"
                               value="{{ old('jadwal_praktik', $dokter->jadwal_praktik) }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700"
                               placeholder="Contoh: Senin - Jumat, 08:00 - 15:00">
                    </div>

                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm">
                        Simpan Jadwal Praktik
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
