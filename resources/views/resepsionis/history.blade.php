@extends('layouts.app')

@section('title', 'History Pasien')
@section('heading', 'History Kunjungan Pasien')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="font-display text-lg font-bold text-[#0F172A]">Seluruh History Pasien (Selesai Diperiksa)</h3>
            <p class="text-sm text-[#64748B]">Pasien yang pemeriksaannya sudah selesai otomatis berpindah dari Antrean Harian ke halaman ini.</p>
        </div>
        <a href="{{ route('resepsionis.antreans.index') }}"
           class="px-4 py-2 rounded-lg bg-white border border-[#CBD5E1] hover:bg-[#F8FAFC] text-xs font-semibold text-[#1D4ED8] transition">
            ← Kembali ke Antrean Aktif
        </a>
    </div>

    {{-- 3 Kartu Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
            <div class="text-xs font-medium text-[#64748B]">Total Kunjungan Selesai</div>
            <div class="font-display text-2xl font-bold text-[#0F172A] mt-1 tabular-nums">{{ $totalSelesai }}</div>
        </div>
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
            <div class="text-xs font-medium text-[#64748B]">Selesai Hari Ini</div>
            <div class="font-display text-2xl font-bold text-[#1D4ED8] mt-1 tabular-nums">{{ $selesaiHariIni }}</div>
        </div>
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
            <div class="text-xs font-medium text-[#64748B]">Sudah Lunas di Kasir</div>
            <div class="font-display text-2xl font-bold text-emerald-700 mt-1 tabular-nums">{{ $sudahLunas }}</div>
        </div>
    </div>

    {{-- 2 Grafik History Pasien --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-8 bg-white border border-[#E2E8F0] rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-display text-sm font-bold text-[#0F172A]">Grafik Kunjungan Selesai (7 Hari Terakhir)</h4>
                <span class="px-2 py-0.5 rounded bg-[#EFF6FF] text-[#1D4ED8] text-[11px] font-semibold">7 Hari</span>
            </div>
            <div class="h-56">
                <canvas id="chart-history-trend"></canvas>
            </div>
        </div>
        <div class="lg:col-span-4 bg-white border border-[#E2E8F0] rounded-xl p-5">
            <div class="mb-3">
                <h4 class="font-display text-sm font-bold text-[#0F172A]">Distribusi Jenis Hewan</h4>
            </div>
            <div class="h-56 flex items-center justify-center">
                <canvas id="chart-history-jenis"></canvas>
            </div>
        </div>
    </div>

    {{-- Filter Tanggal & Pencarian --}}
    <form method="GET" action="{{ route('resepsionis.history.index') }}" class="bg-white border border-[#E2E8F0] rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
        <div>
            <label for="tanggal_awal" class="block text-xs font-medium text-[#475569] mb-1">Tanggal Awal</label>
            <input id="tanggal_awal" type="date" name="tanggal_awal" value="{{ $tanggalAwal }}"
                   class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A]">
        </div>
        <div>
            <label for="tanggal_akhir" class="block text-xs font-medium text-[#475569] mb-1">Tanggal Akhir</label>
            <input id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}"
                   class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A]">
        </div>
        <div>
            <label for="q" class="block text-xs font-medium text-[#475569] mb-1">Cari Hewan / Pemilik / Dokter</label>
            <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Ketik kata kunci..."
                   class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A]">
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold">Filter</button>
            <a href="{{ route('resepsionis.history.index') }}" class="px-3.5 py-1.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-xs font-medium text-[#0F172A]">Reset</a>
        </div>
    </form>

    {{-- Tabel Seluruh History Pasien --}}
    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 font-medium">Tanggal</th>
                        <th class="px-4 py-3 font-medium">Antrean</th>
                        <th class="px-4 py-3 font-medium">Pasien & Pemilik</th>
                        <th class="px-4 py-3 font-medium">Dokter</th>
                        <th class="px-4 py-3 font-medium">Diagnosa</th>
                        <th class="px-4 py-3 font-medium">Status Kasir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($riwayat as $row)
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="px-4 py-3 text-xs tabular-nums text-[#64748B] whitespace-nowrap">{{ $row->tanggal_kunjungan }}</td>
                            <td class="px-4 py-3 font-semibold text-[#0F172A] tabular-nums">#{{ $row->nomor_antrean }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-[#0F172A]">{{ $row->nama_hewan }} <span class="text-xs text-[#64748B]">({{ $row->jenis_hewan }})</span></div>
                                <div class="text-xs text-[#64748B]">{{ $row->nama_pemilik }} · {{ $row->no_hp_pemilik }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-[#475569]">
                                <div class="font-medium text-[#0F172A]">{{ $row->nama_dokter }}</div>
                                <div>{{ $row->spesialisasi }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-[#475569]">{{ $row->diagnosa ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($row->status_bayar === 'lunas')
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                                        Lunas (Rp {{ number_format((float) $row->total_biaya, 0, ',', '.') }})
                                    </span>
                                @elseif ($row->status_bayar === 'belum_lunas')
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">
                                        Menunggu Kasir
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#EFF6FF] border border-[#BFDBFE] text-[#1D4ED8] text-xs font-medium">
                                        Diteruskan ke Kasir
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-[#64748B]">Belum ada riwayat kunjungan selesai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $riwayat->links() }}

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === 'undefined') return;
            const tEl = document.getElementById('chart-history-trend');
            if (tEl) {
                new Chart(tEl, {
                    type: 'line',
                    data: {
                        labels: @json($trendLabels),
                        datasets: [{
                            label: 'Kunjungan Selesai',
                            data: @json($trendCounts),
                            borderColor: '#1D4ED8',
                            backgroundColor: 'rgba(29, 78, 216, 0.1)',
                            fill: true,
                            tension: 0.3,
                            borderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
                    }
                });
            }

            const jEl = document.getElementById('chart-history-jenis');
            if (jEl) {
                new Chart(jEl, {
                    type: 'doughnut',
                    data: {
                        labels: @json($jenisLabels),
                        datasets: [{
                            data: @json($jenisCounts),
                            backgroundColor: ['#1D4ED8', '#0EA5E9', '#10B981', '#F59E0B', '#64748B'],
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
