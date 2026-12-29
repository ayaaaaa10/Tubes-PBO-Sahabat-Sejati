<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Klinik — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 p-6">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold text-teal-700 mb-4">Laporan Kunjungan & Pendapatan</h1>

        <form method="GET" class="bg-white border border-slate-300 rounded-xl p-4 mb-6 flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-xs font-medium mb-1">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" class="rounded border border-slate-300 px-3 py-1.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="rounded border border-slate-300 px-3 py-1.5 text-sm">
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-teal-700 text-white text-sm font-semibold">Filter</button>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-white border border-slate-300 rounded-xl p-5">
                <div class="text-sm text-slate-500">Total Kunjungan</div>
                <div class="text-2xl font-bold text-teal-700">{{ $totalKunjungan }}</div>
            </div>
            <div class="bg-white border border-slate-300 rounded-xl p-5">
                <div class="text-sm text-slate-500">Total Pendapatan Lunas</div>
                <div class="text-2xl font-bold text-teal-700">Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</body>
</html>
