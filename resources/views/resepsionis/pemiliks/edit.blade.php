@extends('layouts.app')

@section('title', 'Edit Pemilik')
@section('heading', 'Edit Pemilik')

@section('content')
    <div class="max-w-2xl bg-white border border-[#E2E8F0] rounded-xl p-6">
        <form method="POST" action="{{ route('resepsionis.pemiliks.update', $pemilik) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_pemilik" class="block text-sm font-medium text-[#0F172A] mb-1">Nama Pemilik</label>
                <input id="nama_pemilik" name="nama_pemilik" type="text" value="{{ old('nama_pemilik', $pemilik->nama_pemilik) }}" required
                       class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                @error('nama_pemilik') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="no_hp" class="block text-sm font-medium text-[#0F172A] mb-1">No. HP</label>
                <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $pemilik->no_hp) }}" required
                       class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                @error('no_hp') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-[#0F172A] mb-1">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" required
                          class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">{{ old('alamat', $pemilik->alamat) }}</textarea>
                @error('alamat') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-sm font-medium transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('resepsionis.pemiliks.index') }}"
                   class="px-4 py-2 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F1F5F9] text-sm font-medium text-[#0F172A] transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
