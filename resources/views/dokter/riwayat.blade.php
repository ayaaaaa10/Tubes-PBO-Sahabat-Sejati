<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Rekam Medis — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Rekam Medis Hewan'])

        <main class="flex-1 p-6 lg:p-8 max-w-5xl w-full space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#111827]">Rekam Medis: {{ $hewan->nama_hewan }}</h2>
                    <p class="text-sm text-[#6B7280] mt-0.5">
                        {{ $hewan->jenis_hewan }} ({{ $hewan->ras }}) · {{ $hewan->jenis_kelamin }} · {{ $hewan->umur }} thn · {{ $hewan->berat_badan }} kg
                    </p>
                </div>
                <a href="{{ route('dokter.antrean.index') }}" class="px-3.5 py-2 rounded-lg border border-[#CBD5E1] bg-white text-xs font-medium text-[#1D4ED8] hover:bg-[#EFF6FF] whitespace-nowrap">
                    Kembali ke Antrean
                </a>
            </div>

            <div class="bg-white border border-[#E5E7EB] rounded-xl p-5 text-sm flex flex-wrap gap-6">
                <div><span class="text-[#6B7280]">Pemilik:</span> <strong class="text-[#111827]">{{ $hewan->nama_pemilik }}</strong></div>
                <div><span class="text-[#6B7280]">No. HP:</span> <strong class="text-[#111827] tabular-nums">{{ $hewan->no_hp }}</strong></div>
                <div><span class="text-[#6B7280]">Alamat:</span> <strong class="text-[#111827]">{{ $hewan->alamat }}</strong></div>
            </div>

            <div class="space-y-4">
                @forelse ($riwayat as $r)
                    <div class="bg-white border border-[#E5E7EB] rounded-xl p-5 text-sm space-y-2">
                        <div class="flex flex-wrap justify-between gap-2 border-b border-[#E5E7EB] pb-2.5">
                            <span class="font-display font-bold text-[#111827]">{{ $r->tanggal_periksa }}</span>
                            <span class="text-xs px-2.5 py-0.5 rounded-md bg-[#F3F4F6] text-[#4B5563] border border-[#E5E7EB] font-medium">
                                {{ $r->nama_dokter }} ({{ $r->spesialisasi }})
                            </span>
                        </div>
                        <p class="text-[#374151]"><strong>Keluhan:</strong> {{ $r->keluhan }}</p>
                        <p class="text-[#374151]"><strong>Diagnosa:</strong> {{ $r->diagnosa }}</p>
                        <p class="text-[#374151]"><strong>Tindakan Medis:</strong> {{ $r->tindakan_medis }}</p>
                        @if ($r->catatan_obat)
                            <p class="text-[#374151]"><strong>Catatan Obat:</strong> {{ $r->catatan_obat }}</p>
                        @endif
                    </div>
                @empty
                    <div class="bg-white border border-[#E5E7EB] rounded-xl p-8 text-center text-[#6B7280] text-sm">
                        Belum ada riwayat rekam medis untuk hewan ini.
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</body>
</html>
