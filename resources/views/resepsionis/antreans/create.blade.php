@extends('layouts.app')

@section('title', 'Daftarkan Antrean')
@section('heading', 'Daftarkan Antrean')

@section('content')
    <div class="max-w-2xl bg-white border border-[#E2E8F0] rounded-xl p-6">
        <form method="POST" action="{{ route('resepsionis.antreans.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="id_hewan" class="block text-sm font-medium text-[#0F172A] mb-1">Pasien Hewan</label>
                <select id="id_hewan" name="id_hewan" required
                        class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    <option value="">-- Pilih Hewan --</option>
                    @foreach ($hewans as $hewan)
                        <option value="{{ $hewan->id_hewan }}" @selected(old('id_hewan') == $hewan->id_hewan)>
                            {{ $hewan->nama_hewan }} ({{ $hewan->jenis_hewan }}) — Pemilik: {{ $hewan->pemilik->nama_pemilik ?? '-' }}
                        </option>
                    @endforeach
                </select>
                @error('id_hewan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="id_dokter" class="block text-sm font-medium text-[#0F172A] mb-1">Dokter Pemeriksa</label>
                <select id="id_dokter" name="id_dokter" required
                        class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                    <option value="">-- Pilih Dokter --</option>
                    @foreach ($dokters as $dokter)
                        <option value="{{ $dokter->id_dokter }}" @selected(old('id_dokter') == $dokter->id_dokter)>
                            {{ $dokter->tampilInfo() }}
                        </option>
                    @endforeach
                </select>
                @error('id_dokter') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            @if (\Illuminate\Support\Facades\Auth::guard('admin')->check())
                <div>
                    <label for="id_resepsionis" class="block text-sm font-medium text-[#0F172A] mb-1">Resepsionis Jaga (Opsional)</label>
                    <select id="id_resepsionis" name="id_resepsionis"
                            class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                        <option value="">-- Kosongkan / Input oleh Admin --</option>
                        @foreach ($resepsionisList as $resepsionis)
                            <option value="{{ $resepsionis->id_resepsionis }}" @selected(old('id_resepsionis') == $resepsionis->id_resepsionis)>
                                {{ $resepsionis->tampilInfo() }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_resepsionis') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            @endif

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-medium transition">
                    Daftarkan Antrean
                </button>
                <a href="{{ route('resepsionis.antreans.index') }}"
                   class="px-4 py-2 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F1F5F9] text-sm font-medium text-[#0F172A] transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
