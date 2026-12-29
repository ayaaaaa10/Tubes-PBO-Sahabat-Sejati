@extends('layouts.app')

@section('title', 'Edit Hewan')
@section('heading', 'Edit Hewan')

@section('content')
    <div class="max-w-2xl bg-white border border-[#E2E8F0] rounded-xl p-6">
        <form method="POST" action="{{ route('resepsionis.hewans.update', $hewan) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="id_pemilik" class="block text-sm font-medium text-[#0F172A] mb-1">Pemilik</label>
                <div class="relative">
                    <select id="id_pemilik" name="id_pemilik" required
                            class="appearance-none w-full rounded-lg border border-[#CBD5E1] pl-3 pr-8 py-2 text-sm bg-white text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                        @foreach ($pemiliks as $pemilik)
                            <option value="{{ $pemilik->id_pemilik }}" @selected(old('id_pemilik', $hewan->id_pemilik) == $pemilik->id_pemilik)>
                                {{ $pemilik->tampilInfo() }}
                            </option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute right-2.5 top-3 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                </div>
                @error('id_pemilik') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nama_hewan" class="block text-sm font-medium text-[#0F172A] mb-1">Nama Hewan</label>
                    <input id="nama_hewan" name="nama_hewan" type="text" value="{{ old('nama_hewan', $hewan->nama_hewan) }}" required
                           class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    @error('nama_hewan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="jenis_hewan" class="block text-sm font-medium text-[#0F172A] mb-1">Jenis Hewan</label>
                    <input id="jenis_hewan" name="jenis_hewan" type="text" value="{{ old('jenis_hewan', $hewan->jenis_hewan) }}" required
                           class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    @error('jenis_hewan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="ras" class="block text-sm font-medium text-[#0F172A] mb-1">Ras</label>
                    <input id="ras" name="ras" type="text" value="{{ old('ras', $hewan->ras) }}" required
                           class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    @error('ras') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-sm font-medium text-[#0F172A] mb-1">Jenis Kelamin</label>
                    <div class="relative">
                        <select id="jenis_kelamin" name="jenis_kelamin" required
                                class="appearance-none w-full rounded-lg border border-[#CBD5E1] pl-3 pr-8 py-2 text-sm bg-white text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                            <option value="Jantan" @selected(old('jenis_kelamin', $hewan->jenis_kelamin) === 'Jantan')>Jantan</option>
                            <option value="Betina" @selected(old('jenis_kelamin', $hewan->jenis_kelamin) === 'Betina')>Betina</option>
                        </select>
                        <svg class="pointer-events-none absolute right-2.5 top-3 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </div>
                    @error('jenis_kelamin') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="umur" class="block text-sm font-medium text-[#0F172A] mb-1">Umur (tahun)</label>
                    <input id="umur" name="umur" type="number" min="0" value="{{ old('umur', $hewan->umur) }}" required
                           class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    @error('umur') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="berat_badan" class="block text-sm font-medium text-[#0F172A] mb-1">Berat Badan (kg)</label>
                    <input id="berat_badan" name="berat_badan" type="number" step="0.01" min="0.01" value="{{ old('berat_badan', $hewan->berat_badan) }}" required
                           class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    @error('berat_badan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-medium transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('resepsionis.hewans.index') }}"
                   class="px-4 py-2 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F1F5F9] text-sm font-medium text-[#0F172A] transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
