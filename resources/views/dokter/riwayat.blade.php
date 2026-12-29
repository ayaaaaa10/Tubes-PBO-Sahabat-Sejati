<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Medis — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 p-6">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-teal-700">Riwayat Rekam Medis: {{ $hewan->nama_hewan }}</h1>
                <p class="text-sm text-slate-500">Pemilik: {{ $hewan->nama_pemilik }} ({{ $hewan->no_hp }})</p>
            </div>
            <a href="{{ route('dokter.antrean.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm hover:bg-slate-100">
                Kembali
            </a>
        </div>

        <div class="space-y-4">
            @forelse ($riwayat as $r)
                <div class="bg-white border border-slate-300 rounded-xl p-5 text-sm space-y-1">
                    <div class="font-bold text-teal-700">{{ $r->tanggal_periksa }}</div>
                    <p><strong>Keluhan:</strong> {{ $r->keluhan }}</p>
                    <p><strong>Diagnosa:</strong> {{ $r->diagnosa }}</p>
                    <p><strong>Tindakan Medis:</strong> {{ $r->tindakan_medis }}</p>
                    @if ($r->catatan_obat)
                        <p><strong>Catatan Obat:</strong> {{ $r->catatan_obat }}</p>
                    @endif
                </div>
            @empty
                <div class="bg-white border border-slate-300 rounded-xl p-6 text-center text-slate-500 text-sm">
                    Belum ada riwayat rekam medis untuk hewan ini.
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
