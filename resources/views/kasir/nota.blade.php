<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Nota #{{ $pembayaran->id_pembayaran }} — Sahabat Sejati</title>
    @include('partials.head-assets')
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #FFFFFF !important; }
            .print-area { border: none !important; box-shadow: none !important; margin: 0 auto !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    <div class="no-print">
        @include('kasir.partials.sidebar')
    </div>

    <div class="flex-1 flex flex-col min-w-0">
        <div class="no-print">
            @include('kasir.partials.navbar', ['pageTitle' => 'Struk Nota Pembayaran'])
        </div>

        <main class="flex-1 p-6 lg:p-8 max-w-2xl w-full mx-auto space-y-5">
            @if (session('success'))
                <div class="no-print p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="no-print flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('kasir.pembayaran.index') }}"
                   class="px-3.5 py-2 rounded-lg border border-[#CBD5E1] bg-white text-xs font-medium text-[#0F172A] hover:bg-[#F1F5F9]">
                    Kembali ke Tagihan
                </a>
                <div class="flex items-center gap-2">
                    <a href="{{ route('kasir.pembayaran.nota.pdf', $pembayaran->id_pembayaran) }}"
                       class="px-3.5 py-2 rounded-lg border border-[#CBD5E1] bg-white text-xs font-medium text-[#1D4ED8] hover:bg-[#EFF6FF]">
                        Unduh PDF
                    </a>
                    <button type="button" onclick="window.print()"
                       class="px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold">
                        Print Struk Nota
                    </button>
                </div>
            </div>

            <div class="print-area bg-white border border-[#E2E8F0] rounded-xl p-8 space-y-6">
                <div class="flex items-start justify-between border-b border-dashed border-[#CBD5E1] pb-5">
                    <div>
                        <h1 class="font-display text-lg font-bold text-[#0F172A]">Klinik Hewan Sahabat Sejati</h1>
                        <p class="text-xs text-[#64748B] mt-0.5">Struk Pembayaran Layanan Klinik</p>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-semibold text-[#0F172A] tabular-nums">No. Nota #{{ str_pad((string) $pembayaran->id_pembayaran, 5, '0', STR_PAD_LEFT) }}</div>
                        <div class="text-xs text-[#64748B] mt-0.5 tabular-nums">{{ $pembayaran->tanggal_bayar }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div class="space-y-1">
                        <div class="text-[#64748B]">Pemilik & Pasien</div>
                        <div class="font-semibold text-[#0F172A]">{{ $detail->nama_pemilik }}</div>
                        <div class="text-[#475569]">{{ $detail->nama_hewan }} ({{ $detail->jenis_hewan }} · {{ $detail->ras }})</div>
                        <div class="text-[#64748B] tabular-nums">{{ $detail->no_hp_pemilik }}</div>
                    </div>
                    <div class="space-y-1 text-right">
                        <div class="text-[#64748B]">Petugas Klinik</div>
                        <div class="font-semibold text-[#0F172A]">{{ $detail->nama_dokter }}</div>
                        <div class="text-[#475569]">Kasir: {{ $detail->nama_kasir }} ({{ $detail->loket }})</div>
                        <div class="text-[#64748B]">Metode: <strong class="text-[#0F172A]">{{ $pembayaran->metode_bayar }}</strong></div>
                    </div>
                </div>

                <div class="border-t border-b border-dashed border-[#CBD5E1] py-4 space-y-2.5 text-sm">
                    <div class="flex justify-between gap-4">
                        <div>
                            <div class="font-medium text-[#0F172A]">Biaya Jasa Pemeriksaan</div>
                            <div class="text-xs text-[#64748B]">{{ $detail->tindakan_medis }}</div>
                        </div>
                        <div class="font-medium text-[#0F172A] tabular-nums whitespace-nowrap">
                            Rp {{ number_format((float) $pembayaran->biaya_jasa, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="flex justify-between gap-4">
                        <div>
                            <div class="font-medium text-[#0F172A]">Biaya Obat</div>
                            <div class="text-xs text-[#64748B]">{{ $detail->catatan_obat ?? '-' }}</div>
                        </div>
                        <div class="font-medium text-[#0F172A] tabular-nums whitespace-nowrap">
                            Rp {{ number_format((float) $pembayaran->biaya_obat, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        STATUS: {{ strtoupper($pembayaran->status_bayar) }}
                    </span>
                    <div class="text-right">
                        <div class="text-xs text-[#64748B]">Total Dibayar</div>
                        <div class="font-display text-2xl font-bold text-[#0F172A] tabular-nums">
                            Rp {{ number_format((float) $pembayaran->total_biaya, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E2E8F0] text-center text-xs text-[#94A3B8]">
                    Terima kasih telah mempercayakan kesehatan hewan peliharaan Anda kepada Klinik Hewan Sahabat Sejati.
                </div>
            </div>
        </main>
    </div>
</body>
</html>
