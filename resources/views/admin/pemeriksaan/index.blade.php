<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pemeriksaan — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Kelola Data Pemeriksaan'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-5">
            <div>
                <h2 class="font-display text-xl font-bold text-[#0F172A]">Kelola Data Pemeriksaan</h2>
                <p class="text-sm text-[#64748B] mt-0.5">Pantau dan saring catatan pemeriksaan pasien berdasarkan tanggal, dokter, atau diagnosa.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-medium text-[#64748B]">Total Pemeriksaan</div>
                    <div class="font-display text-2xl font-bold text-[#0F172A] mt-1 tabular-nums">{{ $pemeriksaans->count() }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-medium text-[#64748B]">Pemeriksaan Hari Ini</div>
                    <div class="font-display text-2xl font-bold text-[#1D4ED8] mt-1 tabular-nums">{{ $pemeriksaans->where('tanggal_periksa', today()->toDateString())->count() }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-medium text-[#64748B]">Dokter Menangani</div>
                    <div class="font-display text-2xl font-bold text-[#0F172A] mt-1 tabular-nums">{{ $pemeriksaans->pluck('id_dokter')->unique()->count() }}</div>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.pemeriksaan.index') }}" class="bg-white border border-[#E2E8F0] rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label for="tanggal_awal" class="block text-xs font-medium text-[#475569] mb-1">Tanggal Awal</label>
                    <input id="tanggal_awal" type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                </div>
                <div>
                    <label for="tanggal_akhir" class="block text-xs font-medium text-[#475569] mb-1">Tanggal Akhir</label>
                    <input id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                </div>
                <div>
                    <label for="id_dokter" class="block text-xs font-medium text-[#475569] mb-1">Dokter</label>
                    <div class="relative">
                        <select id="id_dokter" name="id_dokter" class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            <option value="">Semua Dokter</option>
                            @foreach ($dokters as $d)
                                <option value="{{ $d->id_dokter }}" @selected((string) $dokterId === (string) $d->id_dokter)>{{ $d->nama_dokter }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-2.5 top-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </div>
                </div>
                <div>
                    <label for="q" class="block text-xs font-medium text-[#475569] mb-1">Cari Hewan / Diagnosa</label>
                    <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Ketik kata kunci..." class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold transition">Filter</button>
                    <a href="{{ route('admin.pemeriksaan.index') }}" class="px-3.5 py-1.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-xs font-medium text-[#0F172A]">Reset</a>
                </div>
            </form>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3 font-medium">Tanggal</th>
                                <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                                <th class="px-4 py-3 font-medium">Dokter</th>
                                <th class="px-4 py-3 font-medium">Diagnosa & Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @forelse ($pemeriksaans as $p)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="px-4 py-3.5 tabular-nums text-[#64748B] whitespace-nowrap">{{ $p->tanggal_periksa }}</td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-medium text-[#0F172A]">{{ $p->nama_hewan }}</div>
                                        <div class="text-xs text-[#64748B]">{{ $p->nama_pemilik }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-[#475569]">{{ $p->nama_dokter }}</td>
                                    <td class="px-4 py-3.5">
                                        <div class="text-[#0F172A]">{{ $p->diagnosa }}</div>
                                        <div class="text-xs text-[#64748B]">{{ $p->tindakan_medis }}</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-[#64748B]">Tidak ada data pemeriksaan yang cocok.</td>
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
