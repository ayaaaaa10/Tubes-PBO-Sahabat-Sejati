<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Kelola Data Pembayaran'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-5">
            <div>
                <h2 class="font-display text-xl font-bold text-[#0F172A]">Kelola Data Pembayaran</h2>
                <p class="text-sm text-[#64748B] mt-0.5">Saring transaksi kasir berdasarkan tanggal, status bayar, metode pembayaran, atau nama hewan/kasir.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-medium text-[#64748B]">Total Transaksi</div>
                    <div class="font-display text-2xl font-bold text-[#0F172A] mt-1 tabular-nums">{{ $pembayarans->count() }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-medium text-[#64748B]">Total Nominal Lunas</div>
                    <div class="font-display text-2xl font-bold text-[#1D4ED8] mt-1 tabular-nums">Rp {{ number_format((float) $pembayarans->where('status_bayar', 'lunas')->sum('total_biaya'), 0, ',', '.') }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-medium text-[#64748B]">Lunas / Belum Lunas</div>
                    <div class="font-display text-2xl font-bold text-[#0F172A] mt-1 tabular-nums">{{ $pembayarans->where('status_bayar', 'lunas')->count() }} / {{ $pembayarans->where('status_bayar', 'belum_lunas')->count() }}</div>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="bg-white border border-[#E2E8F0] rounded-xl p-4 space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    <div>
                        <label for="tanggal_awal" class="block text-xs font-medium text-[#475569] mb-1">Tanggal Awal</label>
                        <input id="tanggal_awal" type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    </div>
                    <div>
                        <label for="tanggal_akhir" class="block text-xs font-medium text-[#475569] mb-1">Tanggal Akhir</label>
                        <input id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    </div>
                    <div>
                        <label for="status_bayar" class="block text-xs font-medium text-[#475569] mb-1">Status Bayar</label>
                        <div class="relative">
                            <select id="status_bayar" name="status_bayar" class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                                <option value="">Semua Status</option>
                                <option value="lunas" @selected($statusBayar === 'lunas')>Lunas</option>
                                <option value="belum_lunas" @selected($statusBayar === 'belum_lunas')>Belum Lunas</option>
                            </select>
                            <svg class="pointer-events-none absolute right-2.5 top-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                    </div>
                    <div>
                        <label for="metode_bayar" class="block text-xs font-medium text-[#475569] mb-1">Metode Bayar</label>
                        <div class="relative">
                            <select id="metode_bayar" name="metode_bayar" class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                                <option value="">Semua Metode</option>
                                @foreach (['Tunai', 'QRIS', 'Transfer', 'Debit'] as $m)
                                    <option value="{{ $m }}" @selected($metodeBayar === $m)>{{ $m }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-2.5 top-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                    </div>
                    <div>
                        <label for="q" class="block text-xs font-medium text-[#475569] mb-1">Cari Hewan / Kasir</label>
                        <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Ketik kata kunci..." class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#F1F5F9]">
                    <a href="{{ route('admin.pembayaran.index') }}" class="px-3.5 py-1.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-xs font-medium text-[#0F172A]">Reset</a>
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold transition">Filter</button>
                </div>
            </form>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3 font-medium">Tanggal Bayar</th>
                                <th class="px-4 py-3 font-medium">Hewan</th>
                                <th class="px-4 py-3 font-medium">Kasir</th>
                                <th class="px-4 py-3 font-medium">Metode</th>
                                <th class="px-4 py-3 font-medium">Total</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @forelse ($pembayarans as $b)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="px-4 py-3.5 tabular-nums text-[#64748B]">{{ $b->tanggal_bayar }}</td>
                                    <td class="px-4 py-3.5 font-medium text-[#0F172A]">{{ $b->nama_hewan }}</td>
                                    <td class="px-4 py-3.5 text-[#475569]">{{ $b->nama_kasir }}</td>
                                    <td class="px-4 py-3.5 text-[#475569]">{{ $b->metode_bayar }}</td>
                                    <td class="px-4 py-3.5 tabular-nums font-medium text-[#0F172A]">Rp {{ number_format((float) $b->total_biaya, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3.5">
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium {{ $b->status_bayar === 'lunas' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                            {{ $b->status_bayar === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-[#64748B]">Tidak ada data pembayaran yang cocok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
