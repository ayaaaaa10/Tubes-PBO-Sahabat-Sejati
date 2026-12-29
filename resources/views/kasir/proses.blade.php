<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Pembayaran — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('kasir.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('kasir.partials.navbar', ['pageTitle' => 'Proses Pembayaran'])

        <main class="flex-1 p-6 lg:p-8 max-w-4xl w-full space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#0F172A]">Proses Pembayaran #{{ $tagihan->id_pemeriksaan }}</h2>
                    <p class="text-sm text-[#64748B] mt-0.5">Periksa rincian tindakan dokter dan input biaya layanan klinik.</p>
                </div>
                <a href="{{ route('kasir.pembayaran.index') }}"
                   class="px-3.5 py-2 rounded-lg border border-[#CBD5E1] bg-white text-xs font-medium text-[#1D4ED8] hover:bg-[#EFF6FF] whitespace-nowrap">
                    Kembali ke Daftar Tagihan
                </a>
            </div>

            @if ($errors->any())
                <div class="p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <div class="md:col-span-5 bg-white border border-[#E2E8F0] rounded-xl p-5 space-y-3 text-sm">
                    <h3 class="font-display font-bold text-sm text-[#0F172A]">Ringkasan Pemeriksaan</h3>
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] space-y-2 text-xs">
                        <div class="flex justify-between gap-2">
                            <span class="text-[#64748B]">Pasien</span>
                            <strong class="text-[#0F172A]">{{ $tagihan->nama_hewan }} ({{ $tagihan->jenis_hewan }})</strong>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-[#64748B]">Pemilik</span>
                            <strong class="text-[#0F172A]">{{ $tagihan->nama_pemilik }}</strong>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-[#64748B]">No. HP</span>
                            <span class="text-[#475569] tabular-nums">{{ $tagihan->no_hp_pemilik }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-[#64748B]">Dokter</span>
                            <span class="text-[#0F172A]">{{ $tagihan->nama_dokter }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-[#64748B]">Tanggal</span>
                            <span class="text-[#475569] tabular-nums">{{ $tagihan->tanggal_periksa }}</span>
                        </div>
                    </div>

                    <div class="text-xs space-y-2 pt-1">
                        <div>
                            <span class="text-[#64748B] block">Diagnosa</span>
                            <p class="font-medium text-[#0F172A] mt-0.5">{{ $tagihan->diagnosa }}</p>
                        </div>
                        <div>
                            <span class="text-[#64748B] block">Tindakan Medis</span>
                            <p class="font-medium text-[#0F172A] mt-0.5">{{ $tagihan->tindakan_medis }}</p>
                        </div>
                        <div>
                            <span class="text-[#64748B] block">Catatan Obat / Resep</span>
                            <p class="text-[#475569] mt-0.5">{{ $tagihan->catatan_obat ?? 'Tidak ada catatan obat' }}</p>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-7 bg-white border border-[#E2E8F0] rounded-xl p-6">
                    <h3 class="font-display font-bold text-base text-[#0F172A] mb-4">Rincian Tagihan</h3>
                    <form method="POST" action="{{ route('kasir.pembayaran.proses', $tagihan->id_pemeriksaan) }}" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="biaya_jasa" class="block text-xs font-medium text-[#334155] mb-1.5">Biaya Jasa (Rp)</label>
                                <input id="biaya_jasa" type="number" name="biaya_jasa" required min="0" value="{{ old('biaya_jasa', 100000) }}"
                                       oninput="hitungPreviewTotal()"
                                       class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            </div>
                            <div>
                                <label for="biaya_obat" class="block text-xs font-medium text-[#334155] mb-1.5">Biaya Obat (Rp)</label>
                                <input id="biaya_obat" type="number" name="biaya_obat" min="0" value="{{ old('biaya_obat', 0) }}"
                                       oninput="hitungPreviewTotal()"
                                       class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            </div>
                        </div>

                        <div>
                            <span class="block text-xs font-medium text-[#334155] mb-1.5">Metode Pembayaran</span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach (['Tunai', 'QRIS', 'Transfer', 'Debit'] as $metode)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="metode_bayar" value="{{ $metode }}" class="peer sr-only" @checked(old('metode_bayar', 'Tunai') === $metode)>
                                        <span class="block text-center py-2 px-3 rounded-lg border border-[#CBD5E1] text-xs font-medium text-[#475569] peer-checked:bg-[#EFF6FF] peer-checked:border-[#1D4ED8] peer-checked:text-[#1D4ED8] transition">
                                            {{ $metode }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="p-4 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-between">
                            <span class="text-sm font-medium text-[#64748B]">Total yang Harus Dibayar</span>
                            <span id="total-preview" class="font-display text-2xl font-bold text-[#0F172A] tabular-nums">Rp 100.000</span>
                        </div>

                        <div class="pt-2 flex gap-3">
                            <button type="submit"
                                class="flex-1 py-2.5 px-4 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white font-semibold text-sm transition">
                                Konfirmasi Bayar & Buka Struk Nota
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        function hitungPreviewTotal() {
            const jasa = parseFloat(document.getElementById('biaya_jasa').value) || 0;
            const obat = parseFloat(document.getElementById('biaya_obat').value) || 0;
            document.getElementById('total-preview').textContent = 'Rp ' + (jasa + obat).toLocaleString('id-ID');
        }
        hitungPreviewTotal();
    </script>
</body>
</html>
