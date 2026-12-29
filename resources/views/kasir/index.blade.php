<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Kasir — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex">
    <aside class="w-64 bg-teal-700 text-white p-5 flex flex-col justify-between">
        <div>
            <h1 class="text-lg font-bold">Sahabat Sejati</h1>
            <p class="text-xs text-teal-100 mt-1">{{ $kasir->tampilInfo() }}</p>
            <nav class="mt-6 space-y-2 text-sm">
                <a href="{{ route('kasir.pembayaran.index') }}" class="block px-3 py-2 rounded-lg bg-teal-800 font-medium">
                    Tagihan & Pembayaran
                </a>
            </nav>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 rounded-lg bg-teal-800/70 hover:bg-teal-900 text-sm">
                Logout
            </button>
        </form>
    </aside>

    <main class="flex-1 p-6">
        <h2 class="text-2xl font-bold mb-6">Daftar Tagihan Pemeriksaan</h2>

        @if (session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white border border-slate-300 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-700 border-b border-slate-300">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Pasien & Pemilik</th>
                        <th class="px-4 py-3">Dokter & Tindakan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($tagihans as $t)
                        <tr>
                            <td class="px-4 py-3">{{ $t->tanggal_periksa }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $t->nama_hewan }}</div>
                                <div class="text-xs text-slate-500">{{ $t->nama_pemilik }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $t->nama_dokter }}</div>
                                <div class="text-xs text-slate-500">{{ $t->tindakan_medis }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @if ($t->status_bayar === 'lunas')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Lunas (Rp {{ number_format((float) $t->total_biaya, 0, ',', '.') }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        Belum Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($t->status_bayar === 'lunas' && $t->id_pembayaran)
                                    <a href="{{ route('kasir.pembayaran.nota', $t->id_pembayaran) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold">
                                        Cetak Nota PDF
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('kasir.pembayaran.proses', $t->id_pemeriksaan) }}" class="flex flex-wrap gap-2 items-center">
                                        @csrf
                                        <input type="number" name="biaya_jasa" placeholder="Jasa" required min="0"
                                               class="w-24 rounded border border-slate-300 px-2 py-1 text-xs">
                                        <input type="number" name="biaya_obat" placeholder="Obat" min="0" value="0"
                                               class="w-24 rounded border border-slate-300 px-2 py-1 text-xs">
                                        <select name="metode_bayar" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                            <option value="Tunai">Tunai</option>
                                            <option value="QRIS">QRIS</option>
                                            <option value="Transfer">Transfer</option>
                                            <option value="Debit">Debit</option>
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold">
                                            Bayar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada tagihan pemeriksaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
