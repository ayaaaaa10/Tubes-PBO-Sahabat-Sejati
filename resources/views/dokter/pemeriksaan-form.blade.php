<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemeriksaan — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex">
    @include('dokter.partials.sidebar')

    <main class="flex-1 p-6 lg:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Pemeriksaan Pasien (#{{ $antrean->nomor_antrean }})</h2>
                <p class="text-sm text-slate-500">Pasien {{ $antrean->nama_hewan }} · Pemilik {{ $antrean->nama_pemilik }}</p>
            </div>
            <a href="{{ route('dokter.antrean.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm hover:bg-slate-100">
                Kembali ke Antrean
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-lg bg-red-100 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-slate-300 rounded-xl p-6">
                <h3 class="font-bold text-lg text-teal-700 mb-4">Form Hasil Pemeriksaan</h3>
                <form method="POST" action="{{ route('dokter.pemeriksaan.store', $antrean->id_antrean) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Keluhan Utama</label>
                        <textarea name="keluhan" rows="3" required class="w-full rounded-lg border border-slate-300 p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700" placeholder="Jelaskan keluhan hewan...">{{ old('keluhan') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Diagnosa Dokter</label>
                        <textarea name="diagnosa" rows="3" required class="w-full rounded-lg border border-slate-300 p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700" placeholder="Hasil diagnosa klinis...">{{ old('diagnosa') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tindakan Medis</label>
                        <textarea name="tindakan_medis" rows="3" required class="w-full rounded-lg border border-slate-300 p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700" placeholder="Tindakan/terapi yang diberikan...">{{ old('tindakan_medis') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Catatan Obat / Resep (Opsional)</label>
                        <textarea name="catatan_obat" rows="2" class="w-full rounded-lg border border-slate-300 p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700" placeholder="Nama obat dan dosis...">{{ old('catatan_obat') }}</textarea>
                    </div>
                    <div class="pt-2 flex gap-3">
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm">
                            Simpan Pemeriksaan & Selesaikan
                        </button>
                        <a href="{{ route('dokter.antrean.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-sm">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

            <div class="space-y-4">
                <div class="bg-white border border-slate-300 rounded-xl p-5 space-y-2 text-sm">
                    <h3 class="font-bold text-base text-teal-700 mb-2">Profil Pasien & Pemilik</h3>
                    <p><strong>Hewan:</strong> {{ $antrean->nama_hewan }} ({{ $antrean->jenis_kelamin }})</p>
                    <p><strong>Jenis / Ras:</strong> {{ $antrean->jenis_hewan }} / {{ $antrean->ras }}</p>
                    <p><strong>Umur / Berat:</strong> {{ $antrean->umur }} tahun / {{ $antrean->berat_badan }} kg</p>
                    <hr class="my-2 border-slate-200">
                    <p><strong>Pemilik:</strong> {{ $antrean->nama_pemilik }}</p>
                    <p><strong>No. HP:</strong> {{ $antrean->no_hp_pemilik }}</p>
                    <p><strong>Alamat:</strong> {{ $antrean->alamat_pemilik }}</p>
                </div>

                <div class="bg-white border border-slate-300 rounded-xl p-5">
                    <h3 class="font-bold text-base text-teal-700 mb-3">Riwayat Rekam Medis</h3>
                    <div class="space-y-3 max-h-80 overflow-y-auto">
                        @forelse ($riwayat as $r)
                            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs space-y-1">
                                <div class="font-semibold text-teal-700">{{ $r->tanggal_periksa }} · {{ $r->nama_dokter }}</div>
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
    </main>
</body>
</html>
