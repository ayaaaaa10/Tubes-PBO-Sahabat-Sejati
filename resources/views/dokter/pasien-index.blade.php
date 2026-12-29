<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasien & Rekam Medis — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F9FAFB] text-[#111827] flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Pasien & Rekam Medis'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#111827]">Pasien & Rekam Medis</h2>
                    <p class="text-sm text-[#6B7280] mt-0.5">Seluruh hewan terdaftar di klinik untuk referensi medis</p>
                </div>

                <div class="relative min-w-[260px]">
                    <input id="search-pasien" type="text" value="{{ $search }}" placeholder="Cari nama hewan, jenis, pemilik..."
                           class="w-full rounded-lg border border-[#D1D5DB] bg-white pl-3.5 pr-9 py-2 text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#18181B]">
                    <svg class="w-4 h-4 text-[#9CA3AF] absolute right-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white border border-[#E5E7EB] rounded-xl overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F9FAFB] text-[#6B7280] border-b border-[#E5E7EB] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama Hewan</th>
                            <th class="px-4 py-3 font-medium">Jenis & Ras</th>
                            <th class="px-4 py-3 font-medium">Umur / Berat</th>
                            <th class="px-4 py-3 font-medium">Pemilik</th>
                            <th class="px-4 py-3 font-medium">Kunjungan</th>
                            <th class="px-4 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pasien-tbody" class="divide-y divide-[#E5E7EB]">
                        @forelse ($hewans as $h)
                            <tr class="hover:bg-[#F9FAFB]">
                                <td class="px-4 py-3.5 font-medium text-[#111827]">{{ $h->nama_hewan }} ({{ $h->jenis_kelamin }})</td>
                                <td class="px-4 py-3.5 text-[#4B5563]">{{ $h->jenis_hewan }} · {{ $h->ras }}</td>
                                <td class="px-4 py-3.5 tabular-nums text-[#4B5563]">{{ $h->umur }} thn / {{ $h->berat_badan }} kg</td>
                                <td class="px-4 py-3.5">
                                    <div class="text-[#111827]">{{ $h->nama_pemilik }}</div>
                                    <div class="text-xs text-[#6B7280] tabular-nums">{{ $h->no_hp_pemilik }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-sm text-[#4B5563] tabular-nums">
                                    {{ $h->total_periksa }} kali
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('dokter.riwayat.hewan', $h->id_hewan) }}"
                                       class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#D1D5DB] text-[#111827] hover:bg-[#F9FAFB] text-xs font-medium whitespace-nowrap">
                                        Rekam Medis
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-[#6B7280]">Data pasien hewan belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        let timer = null;
        document.getElementById('search-pasien').addEventListener('input', function () {
            clearTimeout(timer);
            const q = this.value.trim();
            timer = setTimeout(async () => {
                const res = await fetch(`{{ route('dokter.pasien.index') }}?q=${encodeURIComponent(q)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                const tbody = document.getElementById('pasien-tbody');
                if (!data.hewans.length) {
                    tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-[#6B7280]">Data pasien tidak ditemukan.</td></tr>';
                    return;
                }
                tbody.innerHTML = data.hewans.map(h => `
                    <tr class="hover:bg-[#F9FAFB]">
                        <td class="px-4 py-3.5 font-medium text-[#111827]">${esc(h.nama_hewan)} (${esc(h.jenis_kelamin)})</td>
                        <td class="px-4 py-3.5 text-[#4B5563]">${esc(h.jenis_hewan)} · ${esc(h.ras)}</td>
                        <td class="px-4 py-3.5 tabular-nums text-[#4B5563]">${h.umur} thn / ${h.berat_badan} kg</td>
                        <td class="px-4 py-3.5">
                            <div class="text-[#111827]">${esc(h.nama_pemilik)}</div>
                            <div class="text-xs text-[#6B7280] tabular-nums">${esc(h.no_hp_pemilik)}</div>
                        </td>
                        <td class="px-4 py-3.5 text-sm text-[#4B5563] tabular-nums">${h.total_periksa} kali</td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap"><a href="/dokter/hewan/${h.id_hewan}/riwayat" class="inline-block px-3 py-1.5 rounded-lg bg-white border border-[#D1D5DB] text-[#111827] hover:bg-[#F9FAFB] text-xs font-medium whitespace-nowrap">Rekam Medis</a></td>
                    </tr>
                `).join('');
            }, 250);
        });
        function esc(s) { return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
    </script>
</body>
</html>
