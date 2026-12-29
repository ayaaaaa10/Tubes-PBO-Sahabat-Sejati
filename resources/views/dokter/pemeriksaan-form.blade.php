<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemeriksaan — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Form Pemeriksaan Pasien'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#0F172A]">Pemeriksaan Pasien (#{{ $antrean->nomor_antrean }})</h2>
                    <p class="text-sm text-[#64748B] mt-0.5">Pasien {{ $antrean->nama_hewan }} · Pemilik {{ $antrean->nama_pemilik }}</p>
                </div>
                <a href="{{ route('dokter.antrean.index') }}" class="px-3.5 py-2 rounded-lg border border-[#CBD5E1] bg-white text-xs font-medium text-[#1D4ED8] hover:bg-[#EFF6FF] whitespace-nowrap">
                    Kembali ke Antrean
                </a>
            </div>

            @if ($errors->any())
                <div class="p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 bg-white border border-[#E5E7EB] rounded-xl p-6">
                    <h3 class="font-display font-bold text-base text-[#111827] mb-4">Form Hasil Pemeriksaan</h3>
                    @if (! empty($antrean->keluhan_awal))
                        <div class="mb-4 p-3 rounded-lg bg-[#EFF6FF] border border-[#BFDBFE] text-xs text-[#1E40AF]">
                            <span class="font-semibold">Keluhan Awal (dari Resepsionis):</span> {{ $antrean->keluhan_awal }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('dokter.pemeriksaan.store', $antrean->id_antrean) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="keluhan" class="block text-xs font-medium text-[#374151] mb-1.5">Keluhan Utama</label>
                            <textarea id="keluhan" name="keluhan" rows="3" required class="w-full rounded-lg border border-[#D1D5DB] p-3 text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#18181B]" placeholder="Jelaskan keluhan hewan...">{{ old('keluhan', $antrean->keluhan_awal) }}</textarea>
                        </div>
                        <div>
                            <label for="diagnosa" class="block text-xs font-medium text-[#374151] mb-1.5">Diagnosa Dokter</label>
                            <textarea id="diagnosa" name="diagnosa" rows="3" required class="w-full rounded-lg border border-[#D1D5DB] p-3 text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#18181B]" placeholder="Hasil diagnosa klinis...">{{ old('diagnosa') }}</textarea>
                        </div>
                        <div>
                            <label for="tindakan_medis" class="block text-xs font-medium text-[#374151] mb-1.5">Tindakan Medis</label>
                            <textarea id="tindakan_medis" name="tindakan_medis" rows="3" required class="w-full rounded-lg border border-[#D1D5DB] p-3 text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#18181B]" placeholder="Tindakan/terapi yang diberikan...">{{ old('tindakan_medis') }}</textarea>
                        </div>
                        <div>
                            <label for="catatan_obat" class="block text-xs font-medium text-[#374151] mb-1.5">Catatan Obat / Resep (Opsional)</label>
                            <textarea id="catatan_obat" name="catatan_obat" rows="2" class="w-full rounded-lg border border-[#D1D5DB] p-3 text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#18181B]" placeholder="Nama obat dan dosis...">{{ old('catatan_obat') }}</textarea>
                        </div>
                        <div class="pt-2 flex gap-3">
                            <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white font-medium text-sm transition duration-150">
                                Simpan Pemeriksaan & Selesaikan
                            </button>
                            <a href="{{ route('dokter.antrean.index') }}" class="px-5 py-2.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-sm font-medium text-[#0F172A]">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>

                <div class="lg:col-span-5 space-y-4">
                    <div class="bg-white border border-[#E5E7EB] rounded-xl p-5 space-y-2 text-sm">
                        <h3 class="font-display font-bold text-sm text-[#111827] mb-2">Profil Pasien & Pemilik</h3>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="p-2.5 rounded-lg bg-[#F9FAFB] border border-[#E5E7EB]"><span class="text-[#6B7280] block">Hewan</span><strong class="text-[#111827]">{{ $antrean->nama_hewan }} ({{ $antrean->jenis_kelamin }})</strong></div>
                            <div class="p-2.5 rounded-lg bg-[#F9FAFB] border border-[#E5E7EB]"><span class="text-[#6B7280] block">Jenis / Ras</span><strong class="text-[#111827]">{{ $antrean->jenis_hewan }} / {{ $antrean->ras }}</strong></div>
                            <div class="p-2.5 rounded-lg bg-[#F9FAFB] border border-[#E5E7EB]"><span class="text-[#6B7280] block">Umur / Berat</span><strong class="text-[#111827]">{{ $antrean->umur }} thn / {{ $antrean->berat_badan }} kg</strong></div>
                            <div class="p-2.5 rounded-lg bg-[#F9FAFB] border border-[#E5E7EB]"><span class="text-[#6B7280] block">Pemilik</span><strong class="text-[#111827]">{{ $antrean->nama_pemilik }}</strong></div>
                        </div>
                        <p class="text-xs text-[#6B7280] pt-1">No. HP: {{ $antrean->no_hp_pemilik }} · {{ $antrean->alamat_pemilik }}</p>
                    </div>

                    <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                        <h3 class="font-display font-bold text-sm text-[#111827] mb-3">Riwayat Rekam Medis</h3>
                        <div class="space-y-3 max-h-80 overflow-y-auto">
                            @forelse ($riwayat as $r)
                                <div class="p-3 rounded-lg bg-[#F9FAFB] border border-[#E5E7EB] text-xs space-y-1">
                                    <div class="font-semibold text-[#111827]">{{ $r->tanggal_periksa }} · {{ $r->nama_dokter }}</div>
                                    <div class="text-[#4B5563]"><strong>Diagnosa:</strong> {{ $r->diagnosa }}</div>
                                    <div class="text-[#4B5563]"><strong>Tindakan:</strong> {{ $r->tindakan_medis }}</div>
                                </div>
                            @empty
                                <p class="text-xs text-[#6B7280]">Belum ada riwayat pemeriksaan sebelumnya.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
