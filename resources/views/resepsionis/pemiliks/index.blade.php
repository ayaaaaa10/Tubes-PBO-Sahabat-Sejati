@extends('layouts.app')

@section('title', 'Data Pemilik')
@section('heading', 'Data Pemilik')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-[#0F172A]">Daftar Pemilik Hewan</h3>
            <p class="text-sm text-[#64748B]">Kelola data pemilik yang terdaftar di klinik.</p>
        </div>
        <a href="{{ route('resepsionis.pemiliks.create') }}"
           class="inline-flex items-center px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-medium transition">
            + Tambah Pemilik
        </a>
    </div>

    <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[#64748B] text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3">Nama Pemilik</th>
                        <th class="px-5 py-3">No. HP</th>
                        <th class="px-5 py-3">Alamat</th>
                        <th class="px-5 py-3 text-center">Jumlah Hewan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($pemiliks as $pemilik)
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="px-5 py-3 font-medium text-[#0F172A]">{{ $pemilik->nama_pemilik }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $pemilik->no_hp }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $pemilik->alamat }}</td>
                            <td class="px-5 py-3 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                    {{ $pemilik->hewans_count }} ekor
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('resepsionis.pemiliks.edit', $pemilik) }}"
                                   class="text-[#1D4ED8] hover:underline font-medium">Edit</a>
                                <form method="POST" action="{{ route('resepsionis.pemiliks.destroy', $pemilik) }}"
                                      class="inline" onsubmit="return confirm('Hapus data pemilik ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-[#64748B]">Belum ada data pemilik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $pemiliks->links() }}
@endsection
