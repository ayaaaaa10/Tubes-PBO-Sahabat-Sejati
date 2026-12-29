@extends('layouts.app')

@section('title', 'Antrean Harian')
@section('heading', 'Antrean Harian & Pantau Antrean')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-display text-lg font-bold text-[#0F172A]">Antrean Kunjungan Hari Ini</h3>
            <p class="text-sm text-[#64748B]">Tanggal: {{ today()->translatedFormat('d F Y') }}</p>
        </div>
    </div>

    {{-- Alert Status Kepadatan Antrean (<10 sedikit, 10-19 sedang, >=20 penuh) --}}
    <div role="status" class="rounded-xl border px-4 py-3.5 flex flex-wrap items-center justify-between gap-3 {{ $kepadatan['classes'] }}">
        <div class="flex items-center gap-3">
            <span class="px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wide {{ $kepadatan['badge'] }}">
                {{ $kepadatan['label'] }}
            </span>
            <span class="text-sm font-medium">{{ $kepadatan['desc'] }}</span>
        </div>
        <span class="text-xs font-semibold tabular-nums">Total: {{ $totalAntreanHariIni }} pasien</span>
    </div>

    {{-- Ringkasan Antrean Dokter yang Sedang Praktik Saat Ini --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h4 class="font-display text-sm font-bold text-[#0F172A]">Dokter Sedang Praktik Sekarang</h4>
            <span class="px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#1D4ED8] text-xs font-semibold tabular-nums">
                {{ $rekapDokter->count() }} dokter aktif
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse ($rekapDokter as $item)
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-display text-sm font-bold text-[#0F172A] truncate">{{ $item['dokter']->nama_dokter }}</div>
                            <div class="text-xs text-[#64748B] truncate">{{ $item['dokter']->spesialisasi }}</div>
                            <div class="text-[11px] text-[#1D4ED8] font-medium mt-0.5">{{ $item['dokter']->jadwal_praktik }}</div>
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-md bg-[#EFF6FF] text-[#1D4ED8] text-xs font-semibold tabular-nums">
                            {{ $item['menunggu'] }} antre
                        </span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-[#F1F5F9] text-xs">
                        <div class="bg-[#F8FAFC] rounded-lg p-2">
                            <div class="text-[#64748B]">Diperiksa</div>
                            <div class="font-semibold text-[#0F172A] mt-0.5 truncate">
                                {{ $item['sedang_nomor'] ? "#{$item['sedang_nomor']}" : 'Kosong' }}
                            </div>
                        </div>
                        <div class="bg-[#F8FAFC] rounded-lg p-2">
                            <div class="text-[#64748B]">Berikut</div>
                            <div class="font-semibold text-[#1D4ED8] mt-0.5">
                                {{ $item['berikutnya_nomor'] ? "#{$item['berikutnya_nomor']}" : '-' }}
                            </div>
                        </div>
                        <div class="bg-[#F8FAFC] rounded-lg p-2">
                            <div class="text-[#64748B]">Selesai</div>
                            <div class="font-semibold text-emerald-700 mt-0.5 tabular-nums">{{ $item['selesai'] }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="md:col-span-3 bg-white border border-[#E2E8F0] rounded-xl p-5 text-center text-sm text-[#64748B]">
                    Saat ini belum ada dokter yang berada dalam jadwal praktik.
                </div>
            @endforelse
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 pt-1">
            <div class="lg:col-span-8 bg-white border border-[#E2E8F0] rounded-xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-display text-sm font-bold text-[#0F172A]">Grafik Antrean per Dokter Aktif</h4>
                    <span class="text-[11px] text-[#64748B]">Aktif vs Selesai Hari Ini</span>
                </div>
                <div class="h-52">
                    <canvas id="chart-antrean-dokter"></canvas>
                </div>
            </div>
            <div class="lg:col-span-4 bg-white border border-[#E2E8F0] rounded-xl p-5">
                <div class="mb-3">
                    <h4 class="font-display text-sm font-bold text-[#0F172A]">Proporsi Status Hari Ini</h4>
                </div>
                <div class="h-52 flex items-center justify-center">
                    <canvas id="chart-antrean-status"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#64748B]">
        <span>Menampilkan antrean aktif (<strong>Menunggu</strong> &amp; <strong>Diperiksa</strong>). Pasien yang sudah selesai otomatis masuk ke halaman History Pasien.</span>
        <a href="{{ route('resepsionis.history.index') }}" class="font-semibold text-[#1D4ED8] hover:underline">Lihat History Pasien →</a>
    </div>

    {{-- Filter Status, Dokter & Pencarian --}}
    <form method="GET" action="{{ route('resepsionis.antreans.index') }}" class="bg-white border border-[#E2E8F0] rounded-xl p-4 flex flex-wrap items-end gap-3">
        <div>
            <label for="status" class="block text-xs font-medium text-[#475569] mb-1">Status</label>
            <div class="relative">
                <select id="status" name="status" class="appearance-none rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                    <option value="">Semua Aktif (Menunggu &amp; Diperiksa)</option>
                    <option value="menunggu" @selected($statusFilter === 'menunggu')>Menunggu</option>
                    <option value="diperiksa" @selected($statusFilter === 'diperiksa')>Diperiksa</option>
                </select>
                <svg class="pointer-events-none absolute right-2.5 top-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </div>
        </div>
        <div>
            <label for="id_dokter" class="block text-xs font-medium text-[#475569] mb-1">Dokter</label>
            <div class="relative">
                <select id="id_dokter" name="id_dokter" class="appearance-none rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                    <option value="">Semua Dokter</option>
                    @foreach ($dokters as $d)
                        <option value="{{ $d->id_dokter }}" @selected((string) $dokterFilter === (string) $d->id_dokter)>{{ $d->nama_dokter }}</option>
                    @endforeach
                </select>
                <svg class="pointer-events-none absolute right-2.5 top-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </div>
        </div>
        <div class="flex-1 min-w-[180px]">
            <label for="q" class="block text-xs font-medium text-[#475569] mb-1">Cari Hewan / Pemilik</label>
            <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Ketik nama hewan atau pemilik..."
                   class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A]">
        </div>
        <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold">Filter</button>
        <a href="{{ route('resepsionis.antreans.index') }}" class="px-3.5 py-1.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-xs font-medium text-[#0F172A]">Reset</a>
    </form>

    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">Pasien Hewan</th>
                        <th class="px-5 py-3">Pemilik</th>
                        <th class="px-5 py-3">Dokter</th>
                        <th class="px-5 py-3">Resepsionis</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($antreans as $antrean)
                        @php
                            $badgeClass = match ($antrean->status) {
                                'menunggu' => 'bg-amber-100 text-amber-800',
                                'diperiksa' => 'bg-blue-100 text-blue-700',
                                'selesai' => 'bg-green-100 text-green-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="px-5 py-3 font-bold text-[#0F172A] tabular-nums">#{{ $antrean->nomor_antrean }}</td>
                            <td class="px-5 py-3 font-medium text-[#0F172A]">
                                {{ $antrean->hewan->nama_hewan ?? '-' }}
                                <span class="text-xs text-[#64748B]">({{ $antrean->hewan->jenis_hewan ?? '-' }})</span>
                            </td>
                            <td class="px-5 py-3 text-[#475569]">{{ $antrean->hewan->pemilik->nama_pemilik ?? '-' }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $antrean->dokter->nama_dokter ?? '-' }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $antrean->resepsionis->nama_resepsionis ?? 'Admin' }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                                    {{ ucfirst($antrean->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <form method="POST" action="{{ route('resepsionis.antreans.status', $antrean) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <div class="relative inline-flex items-center">
                                        <select name="status" class="appearance-none rounded-md border border-[#CBD5E1] pl-2.5 pr-7 py-1 text-xs bg-white text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                                            @foreach (['menunggu', 'diperiksa', 'selesai'] as $statusOption)
                                                <option value="{{ $statusOption }}" @selected($antrean->status === $statusOption)>
                                                    {{ ucfirst($statusOption) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <svg class="pointer-events-none absolute right-2 w-3 h-3 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                    </div>
                                    <button type="submit"
                                            class="px-2.5 py-1 rounded-md bg-white border border-[#CBD5E1] text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-medium transition">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-[#64748B]">Belum ada antrean aktif pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === 'undefined') return;
            const dEl = document.getElementById('chart-antrean-dokter');
            if (dEl) {
                new Chart(dEl, {
                    type: 'bar',
                    data: {
                        labels: @json($chartDokterLabels),
                        datasets: [
                            { label: 'Aktif', data: @json($chartDokterAktif), backgroundColor: '#1D4ED8', borderRadius: 5, maxBarThickness: 28 },
                            { label: 'Selesai', data: @json($chartDokterSelesai), backgroundColor: '#10B981', borderRadius: 5, maxBarThickness: 28 },
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } },
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
                    }
                });
            }

            const sEl = document.getElementById('chart-antrean-status');
            if (sEl) {
                new Chart(sEl, {
                    type: 'doughnut',
                    data: {
                        labels: ['Menunggu', 'Diperiksa', 'Selesai'],
                        datasets: [{
                            data: @json($chartStatus),
                            backgroundColor: ['#F59E0B', '#1D4ED8', '#10B981'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }
                    }
                });
            }
        })();
    </script>
@endsection
