<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Rekam Medis — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Rekam Medis Hewan'])

        <main class="flex-1 p-6 lg:p-8 max-w-5xl w-full">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="font-display text-2xl font-bold text-slate-900">Rekam Medis: {{ $hewan->nama_hewan }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">
                    {{ $hewan->jenis_hewan }} ({{ $hewan->ras }}) · {{ $hewan->jenis_kelamin }} · {{ $hewan->umur }} thn · {{ $hewan->berat_badan }} kg
                </p>
            </div>
            <a href="{{ route('dokter.antrean.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-medium hover:bg-slate-100">
                Kembali ke Antrean
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 mb-6 text-sm flex flex-wrap gap-6">
            <div><span class="text-slate-500">Pemilik:</span> <strong class="text-slate-900">{{ $hewan->nama_pemilik }}</strong></div>
            <div><span class="text-slate-500">No. HP:</span> <strong class="text-slate-900 tabular-nums">{{ $hewan->no_hp }}</strong></div>
            <div><span class="text-slate-500">Alamat:</span> <strong class="text-slate-900">{{ $hewan->alamat }}</strong></div>
        </div>

        <div class="space-y-4">
            @forelse ($riwayat as $r)
                <div class="bg-white border border-slate-200 rounded-xl p-5 text-sm space-y-2">
                    <div class="flex flex-wrap justify-between gap-2 border-b border-slate-200 pb-2.5">
                        <span class="font-display font-bold text-blue-700">{{ $r->tanggal_periksa }}</span>
                        <span class="text-xs px-2.5 py-1 rounded-full bg-blue-50 text-blue-800 border border-blue-200 font-medium">
                            {{ $r->nama_dokter }} ({{ $r->spesialisasi }})
                        </span>
                    </div>
                    <p><strong>Keluhan:</strong> {{ $r->keluhan }}</p>
                    <p><strong>Diagnosa:</strong> {{ $r->diagnosa }}</p>
                    <p><strong>Tindakan Medis:</strong> {{ $r->tindakan_medis }}</p>
                    @if ($r->catatan_obat)
                        <p><strong>Catatan Obat:</strong> {{ $r->catatan_obat }}</p>
                    @endif
                </div>
            @empty
                <div class="bg-white border border-slate-200 rounded-xl p-8 text-center text-slate-500 text-sm">
                    Belum ada riwayat rekam medis untuk hewan ini.
                </div>
            @endforelse
        </div>
    </main>
    </div>
</body>
</html>
