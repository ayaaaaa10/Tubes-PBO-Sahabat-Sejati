@extends('layouts.app')

@section('title', 'Data Hewan')
@section('heading', 'Data Hewan')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-[#0F172A]">Daftar Pasien Hewan</h3>
            <p class="text-sm text-[#64748B]">Kelola profil hewan peliharaan beserta pemiliknya.</p>
        </div>
        <a href="{{ route('resepsionis.hewans.create') }}"
           class="inline-flex items-center px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-medium transition">
            + Tambah Hewan
        </a>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Nama Hewan</th>
                        <th class="px-5 py-3">Pemilik</th>
                        <th class="px-5 py-3">Jenis / Ras</th>
                        <th class="px-5 py-3">Umur</th>
                        <th class="px-5 py-3">Kelamin</th>
                        <th class="px-5 py-3">Berat</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($hewans as $hewan)
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="px-5 py-3 font-medium text-[#0F172A]">{{ $hewan->nama_hewan }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $hewan->pemilik->nama_pemilik ?? '-' }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $hewan->jenis_hewan }} ({{ $hewan->ras }})</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $hewan->umur }} th</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $hewan->jenis_kelamin }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ number_format((float) $hewan->berat_badan, 2) }} kg</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('resepsionis.hewans.edit', $hewan) }}"
                                   class="text-[#1D4ED8] hover:underline font-medium">Edit</a>
                                <form method="POST" action="{{ route('resepsionis.hewans.destroy', $hewan) }}"
                                      class="inline" onsubmit="return confirm('Hapus data hewan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-[#64748B]">Belum ada data hewan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $hewans->links() }}
@endsection
