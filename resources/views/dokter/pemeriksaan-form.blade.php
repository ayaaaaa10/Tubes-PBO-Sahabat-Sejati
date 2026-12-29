<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemeriksaan — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 p-6">
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-teal-700">Form Pemeriksaan Pasien (#{{ $antrean->nomor_antrean }})</h1>
                <p class="text-sm text-slate-500">{{ $dokter->tampilInfo() }}</p>
            </div>
            <a href="{{ route('dokter.antrean.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm hover:bg-slate-100">
                Kembali ke Antrean
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-slate-300 rounded-xl p-6">
                <h2 class="font-bold text-lg mb-4">Input Hasil Pemeriksaan</h2>
                <form method="POST" action="{{ route('dokter.pemeriksaan.store', $antrean->id_antrean) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Keluhan</label>
                        <textarea name="keluhan" rows="3" required class="w-full rounded-lg border border-slate-300 p-2.5 text-sm">{{ old('keluhan') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Diagnosa</label>
                        <textarea name="diagnosa" rows="3" required class="w-full rounded-lg border border-slate-300 p-2.5 text-sm">{{ old('diagnosa') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tindakan Medis</label>
                        <textarea name="tindakan_medis" rows="3" required class="w-full rounded-lg border border-slate-300 p-2.5 text-sm">{{ old('tindakan_medis') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Catatan Obat (Opsional)</label>
                        <textarea name="catatan_obat" rows="2" class="w-full rounded-lg border border-slate-300 p-2.5 text-sm">{{ old('catatan_obat') }}</textarea>
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm">
                        Simpan Pemeriksaan
                    </button>
                </form>
            </div>

            <div class="space-y-4">
                <div class="bg-white border border-slate-300 rounded-xl p-5">
                    <h3 class="font-bold text-base mb-2">Profil Hewan</h3>
                    <p class="text-sm"><strong>Nama:</strong> {{ $antrean->nama_hewan }}</p>
                    <p class="text-sm"><strong>Jenis/Ras:</strong> {{ $antrean->jenis_hewan }} ({{ $antrean->ras }})</p>
                    <p class="text-sm"><strong>Umur / Berat:</strong> {{ $antrean->umur }} thn / {{ $antrean->berat_badan }} kg</p>
                    <p class="text-sm"><strong>Pemilik:</strong> {{ $antrean->nama_pemilik }}</p>
                </div>

                <div class="bg-white border border-slate-300 rounded-xl p-5">
                    <h3 class="font-bold text-base mb-3">Riwayat Rekam Medis</h3>
                    <div class="space-y-3">
                        @forelse ($riwayat as $r)
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs space-y-1">
                                <div class="font-semibold text-teal-700">{{ $r->tanggal_periksa }}</div>
                                <div><strong>Diagnosa:</strong> {{ $r->diagnosa }}</div>
                                <div><strong>Tindakan:</strong> {{ $r->tindakan_medis }}</div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada riwayat pemeriksaan sebelumnya.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
