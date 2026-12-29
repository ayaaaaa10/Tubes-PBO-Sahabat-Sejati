@extends('layouts.app')

@section('title', 'Pendaftaran & Antrean')
@section('heading', 'Pendaftaran Pasien & Antrean')

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="flex flex-wrap gap-2">
            <button type="button" id="tab-baru"
                    class="px-4 py-2 rounded-lg text-xs font-semibold border transition bg-[#1D4ED8] text-white border-[#1D4ED8] cursor-pointer">
                Pendaftaran Pasien Baru (Sekaligus Masuk Antrean)
            </button>
            <button type="button" id="tab-lama"
                    class="px-4 py-2 rounded-lg text-xs font-semibold border transition bg-white text-[#475569] border-[#CBD5E1] hover:bg-[#F8FAFC] cursor-pointer">
                Pasien Hewan Sudah Terdaftar
            </button>
        </div>

        @if ($errors->any())
            <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Periksa kembali data pendaftaran:</p>
                <ul class="mt-1 list-disc list-inside text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('resepsionis.antreans.store') }}" class="bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-6">
            @csrf
            <input type="hidden" name="mode" id="input-mode" value="{{ old('mode', 'baru') }}">

            {{-- PANEL PASIEN LAMA --}}
            <div id="panel-lama" class="hidden space-y-4">
                <div>
                    <label for="id_hewan" class="block text-xs font-medium text-[#0F172A] mb-1">Pilih Pasien Hewan Terdaftar</label>
                    <div class="relative">
                        <select id="id_hewan" name="id_hewan"
                                class="appearance-none w-full rounded-lg border border-[#CBD5E1] pl-3 pr-8 py-2 text-sm bg-white text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                            <option value="">-- Pilih Hewan --</option>
                            @foreach ($hewans as $hewan)
                                <option value="{{ $hewan->id_hewan }}" @selected(old('id_hewan') == $hewan->id_hewan)>
                                    {{ $hewan->nama_hewan }} ({{ $hewan->jenis_hewan }}) — Pemilik: {{ $hewan->pemilik->nama_pemilik ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-2.5 top-3 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </div>
                </div>
            </div>

            {{-- PANEL PASIEN BARU TERPADU --}}
            <div id="panel-baru" class="space-y-6">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E2E8F0] pb-2">
                        <h3 class="font-display text-sm font-bold text-[#0F172A]">1. Data Pemilik</h3>
                        <div class="relative">
                            <select id="id_pemilik_lama" name="id_pemilik_lama"
                                    class="appearance-none rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-xs text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                                <option value="">+ Buat Pemilik Baru</option>
                                @foreach ($pemiliks as $p)
                                    <option value="{{ $p->id_pemilik }}" @selected(old('id_pemilik_lama') == $p->id_pemilik)>
                                        Pemilik Lama: {{ $p->nama_pemilik }} ({{ $p->no_hp }})
                                    </option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-2.5 top-2 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                    </div>

                    <div id="pemilik-baru-fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama_pemilik" class="block text-xs font-medium text-[#0F172A] mb-1">Nama Pemilik</label>
                            <input id="nama_pemilik" type="text" name="nama_pemilik" value="{{ old('nama_pemilik') }}"
                                   class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]"
                                   placeholder="Contoh: Budi Santoso">
                        </div>
                        <div>
                            <label for="no_hp" class="block text-xs font-medium text-[#0F172A] mb-1">No. HP</label>
                            <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}"
                                   class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]"
                                   placeholder="0812xxxxxxxx">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="alamat" class="block text-xs font-medium text-[#0F172A] mb-1">Alamat</label>
                            <input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}"
                                   class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]"
                                   placeholder="Alamat lengkap pemilik">
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-display text-sm font-bold text-[#0F172A] border-b border-[#E2E8F0] pb-2">2. Data Pasien Hewan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama_hewan" class="block text-xs font-medium text-[#0F172A] mb-1">Nama Hewan</label>
                            <input id="nama_hewan" type="text" name="nama_hewan" value="{{ old('nama_hewan') }}"
                                   class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]"
                                   placeholder="Contoh: Milo">
                        </div>
                        <div>
                            <label for="jenis_hewan" class="block text-xs font-medium text-[#0F172A] mb-1">Jenis Hewan</label>
                            <input id="jenis_hewan" type="text" name="jenis_hewan" value="{{ old('jenis_hewan') }}"
                                   class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]"
                                   placeholder="Kucing / Anjing / Kelinci">
                        </div>
                        <div>
                            <label for="ras" class="block text-xs font-medium text-[#0F172A] mb-1">Ras</label>
                            <input id="ras" type="text" name="ras" value="{{ old('ras') }}"
                                   class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]"
                                   placeholder="Contoh: Persia">
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <label for="umur" class="block text-xs font-medium text-[#0F172A] mb-1">Umur (thn)</label>
                                <input id="umur" type="number" min="0" name="umur" value="{{ old('umur', 1) }}"
                                       class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            </div>
                            <div>
                                <label for="jenis_kelamin" class="block text-xs font-medium text-[#0F172A] mb-1">Kelamin</label>
                                <div class="relative">
                                    <select id="jenis_kelamin" name="jenis_kelamin"
                                            class="appearance-none w-full rounded-lg border border-[#CBD5E1] pl-2.5 pr-7 py-2 text-sm bg-white text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                                        <option value="Jantan" @selected(old('jenis_kelamin') === 'Jantan')>Jantan</option>
                                        <option value="Betina" @selected(old('jenis_kelamin') === 'Betina')>Betina</option>
                                    </select>
                                    <svg class="pointer-events-none absolute right-2 top-3 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                </div>
                            </div>
                            <div>
                                <label for="berat_badan" class="block text-xs font-medium text-[#0F172A] mb-1">Berat (kg)</label>
                                <input id="berat_badan" type="number" step="0.1" min="0.1" name="berat_badan" value="{{ old('berat_badan', '3.0') }}"
                                       class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KATEGORI KELUHAN (DOKTER DIPILIH OTOMATIS BERDASARKAN JADWAL PRAKTIK & ANTREAN TERSEDIKIT) --}}
            <div class="space-y-4 border-t border-[#E2E8F0] pt-4">
                <div>
                    <label for="kategori_keluhan" class="block text-xs font-medium text-[#0F172A] mb-1">Kategori Keluhan / Spesialisasi</label>
                    <div class="relative">
                        <select id="kategori_keluhan" name="kategori_keluhan" required
                                class="appearance-none w-full rounded-lg border border-[#CBD5E1] pl-3 pr-8 py-2 text-sm bg-white text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                            @foreach ($kategoriList as $kat)
                                @php($info = $infoKategori[$kat] ?? ['total_dokter' => 0, 'sedang_praktik' => 0])
                                <option value="{{ $kat }}" @selected(old('kategori_keluhan') === $kat)>
                                    {{ $kat }} ({{ $info['sedang_praktik'] }}/{{ $info['total_dokter'] }} dokter sedang praktik)
                                </option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-2.5 top-3 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </div>
                    <p class="text-[11px] text-[#64748B] mt-1.5">
                        Tidak perlu memilih dokter manual. Sistem otomatis mencarikan dokter sesuai kategori ini yang <strong>sedang dalam jadwal praktik</strong> dan memiliki <strong>antrean paling sedikit</strong>.
                    </p>
                </div>

                <div>
                    <label for="keluhan_awal" class="block text-xs font-medium text-[#0F172A] mb-1">Keluhan Awal Pasien (Opsional)</label>
                    <textarea id="keluhan_awal" name="keluhan_awal" rows="2"
                              class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]"
                              placeholder="Contoh: Kucing lemas sejak kemarin, tidak mau makan, muntah 2x...">{{ old('keluhan_awal') }}</textarea>
                    <p class="text-[11px] text-[#64748B] mt-1">
                        Keluhan ini langsung tampil di layar Dokter sebelum pemeriksaan dimulai agar estimasi waktu konsultasi lebih singkat.
                    </p>
                </div>

                @if (\Illuminate\Support\Facades\Auth::guard('admin')->check())
                    <div>
                        <label for="id_resepsionis" class="block text-xs font-medium text-[#0F172A] mb-1">Resepsionis Jaga (Opsional)</label>
                        <div class="relative">
                            <select id="id_resepsionis" name="id_resepsionis"
                                    class="appearance-none w-full rounded-lg border border-[#CBD5E1] pl-3 pr-8 py-2 text-sm bg-white text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] cursor-pointer">
                                <option value="">-- Kosongkan / Input oleh Admin --</option>
                                @foreach ($resepsionisList as $resepsionis)
                                    <option value="{{ $resepsionis->id_resepsionis }}" @selected(old('id_resepsionis') == $resepsionis->id_resepsionis)>
                                        {{ $resepsionis->tampilInfo() }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-2.5 top-3 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold transition cursor-pointer">
                    Simpan &amp; Masuk Antrean
                </button>
                <a href="{{ route('resepsionis.antreans.index') }}"
                   class="px-4 py-2.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F1F5F9] text-xs font-medium text-[#0F172A] transition">
                    Batal
                </a>
            </div>
        </form>

        {{-- Alert Ketersediaan Antrean di Bawah Form --}}
        <div role="status" class="rounded-xl border px-4 py-3.5 flex flex-wrap items-center justify-between gap-3 {{ $kepadatan['classes'] }}">
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wide {{ $kepadatan['badge'] }}">
                    {{ $kepadatan['label'] }}
                </span>
                <span class="text-sm font-medium">{{ $kepadatan['desc'] }}</span>
            </div>
            <span class="text-xs font-semibold tabular-nums">
                {{ $totalAntreanHariIni }} / 20 pasien
            </span>
        </div>
    </div>

    <script>
        (function () {
            const modeInput = document.getElementById('input-mode');
            const tabBaru = document.getElementById('tab-baru');
            const tabLama = document.getElementById('tab-lama');
            const panelBaru = document.getElementById('panel-baru');
            const panelLama = document.getElementById('panel-lama');
            const pemilikLamaSelect = document.getElementById('id_pemilik_lama');
            const pemilikBaruFields = document.getElementById('pemilik-baru-fields');

            function setMode(mode) {
                modeInput.value = mode;
                const isBaru = mode === 'baru';
                panelBaru.classList.toggle('hidden', !isBaru);
                panelLama.classList.toggle('hidden', isBaru);
                tabBaru.className = isBaru
                    ? 'px-4 py-2 rounded-lg text-xs font-semibold border transition bg-[#1D4ED8] text-white border-[#1D4ED8] cursor-pointer'
                    : 'px-4 py-2 rounded-lg text-xs font-semibold border transition bg-white text-[#475569] border-[#CBD5E1] hover:bg-[#F8FAFC] cursor-pointer';
                tabLama.className = !isBaru
                    ? 'px-4 py-2 rounded-lg text-xs font-semibold border transition bg-[#1D4ED8] text-white border-[#1D4ED8] cursor-pointer'
                    : 'px-4 py-2 rounded-lg text-xs font-semibold border transition bg-white text-[#475569] border-[#CBD5E1] hover:bg-[#F8FAFC] cursor-pointer';
            }

            tabBaru.addEventListener('click', () => setMode('baru'));
            tabLama.addEventListener('click', () => setMode('lama'));
            setMode(modeInput.value || 'baru');

            function togglePemilikBaru() {
                if (!pemilikLamaSelect || !pemilikBaruFields) return;
                pemilikBaruFields.classList.toggle('hidden', pemilikLamaSelect.value !== '');
            }
            pemilikLamaSelect?.addEventListener('change', togglePemilikBaru);
            togglePemilikBaru();
        })();
    </script>
@endsection
