@extends('layouts.app')

@section('title', 'Antrean Harian')
@section('heading', 'Antrean Harian')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-[#0F172A]">Antrean Kunjungan Hari Ini</h3>
            <p class="text-sm text-[#64748B]">Tanggal: {{ today()->translatedFormat('d F Y') }}</p>
        </div>
        <a href="{{ route('resepsionis.antreans.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-medium transition">
            + Daftarkan Antrean
        </a>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @php
            $filters = [
                null => 'Semua',
                'menunggu' => 'Menunggu',
                'diperiksa' => 'Diperiksa',
                'selesai' => 'Selesai',
            ];
        @endphp
        @foreach ($filters as $value =>$label)
            <a href="{{ route('resepsionis.antreans.index', $value ? ['status' => $value] : []) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $statusFilter ===$value ? 'bg-[#1D4ED8] text-white border-[#1D4ED8]' : 'bg-white text-[#475569] border-[#CBD5E1] hover:bg-[#F1F5F9]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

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
                            <td class="px-5 py-3 font-bold text-[#0F172A]">#{{ $antrean->nomor_antrean }}</td>
                            <td class="px-5 py-3 font-medium text-[#0F172A]">
                                {{ $antrean->hewan->nama_hewan ?? '-' }}
                                <span class="text-xs text-[#64748B] block">{{ $antrean->hewan->jenis_hewan ?? '' }}</span>
                            </td>
                            <td class="px-5 py-3 text-[#475569]">{{ $antrean->hewan->pemilik->nama_pemilik ?? '-' }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $antrean->dokter->nama_dokter ?? '-' }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $antrean->resepsionis->nama_resepsionis ?? 'Admin' }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize {{ $badgeClass }}">
                                    {{ $antrean->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <form method="POST" action="{{ route('resepsionis.antreans.status', $antrean) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="rounded-md border border-[#CBD5E1] px-2 py-1 text-xs bg-white">
                                        <option value="menunggu" @selected($antrean->status === 'menunggu')>Menunggu</option>
                                        <option value="diperiksa" @selected($antrean->status === 'diperiksa')>Diperiksa</option>
                                        <option value="selesai" @selected($antrean->status === 'selesai')>Selesai</option>
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 rounded-md bg-[#0F172A] hover:bg-[#334155] text-white text-xs font-medium transition">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-[#64748B]">Belum ada antrean hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
