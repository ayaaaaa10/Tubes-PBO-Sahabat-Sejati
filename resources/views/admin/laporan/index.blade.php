<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Klinik — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F9FAFB] text-[#111827] flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Laporan Kunjungan & Pendapatan'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
            <div>
                <h2 class="font-display text-xl font-bold text-[#111827]">Laporan Kunjungan & Pendapatan</h2>
                <p class="text-sm text-[#6B7280] mt-0.5">Rekapitulasi kunjungan pasien dan pendapatan lunas klinik.</p>
            </div>

            <form id="form-laporan" method="GET" class="bg-white border border-[#E5E7EB] rounded-xl p-4 flex flex-wrap gap-4 items-end">
                <div>
                    <label for="tanggal_awal" class="block text-xs font-medium text-[#4B5563] mb-1">Tanggal Awal</label>
                    <input id="tanggal_awal" type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" class="rounded-lg border border-[#D1D5DB] px-3 py-1.5 text-sm">
                </div>
                <div>
                    <label for="tanggal_akhir" class="block text-xs font-medium text-[#4B5563] mb-1">Tanggal Akhir</label>
                    <input id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="rounded-lg border border-[#D1D5DB] px-3 py-1.5 text-sm">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#18181B] hover:bg-[#27272A] text-white text-sm font-medium">
                    Terapkan Filter
                </button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#6B7280]">Total Kunjungan</div>
                    <div id="lap-kunjungan" class="font-display text-3xl font-bold text-[#111827] mt-1.5 tabular-nums">{{ $totalKunjungan }}</div>
                </div>
                <div class="bg-white border border-[#E5E7EB] rounded-xl p-5">
                    <div class="text-xs font-medium text-[#6B7280]">Total Pendapatan Lunas</div>
                    <div id="lap-pendapatan" class="font-display text-3xl font-bold text-[#111827] mt-1.5 tabular-nums">Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('form-laporan').addEventListener('submit', async function (e) {
            e.preventDefault();
            const params = new URLSearchParams(new FormData(this));
            const res = await fetch(`{{ route('admin.laporan.index') }}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            document.getElementById('lap-kunjungan').textContent = data.totalKunjungan;
            document.getElementById('lap-pendapatan').textContent = 'Rp ' + Number(data.totalPendapatan).toLocaleString('id-ID');
        });
    </script>
</body>
</html>
