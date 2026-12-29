<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Praktik Dokter — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Jadwal Praktik Dokter'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
            <div>
                <h2 class="font-display text-xl font-bold text-[#0F172A]">Jadwal Praktik Dokter</h2>
                <p class="text-sm text-[#64748B] mt-0.5">Lihat jadwal praktik seluruh dokter dan ajukan permintaan perubahan jadwal ke Admin.</p>
            </div>

            <div id="jadwal-alert" class="{{ session('success') ? '' : 'hidden' }} p-3.5 rounded-lg bg-emerald-50 text-emerald-800 text-sm border border-emerald-200">
                {{ session('success') }}
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-4">
                    <h3 class="font-display text-base font-bold text-[#0F172A]">Ajukan Perubahan Jadwal ke Admin</h3>
                    <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-sm">
                        <div class="text-xs text-[#64748B]">Jadwal Anda Saat Ini</div>
                        <div class="font-medium mt-0.5 text-[#0F172A]">{{ $dokter->jadwal_praktik }}</div>
                    </div>

                    <form id="form-jadwal" method="POST" action="{{ route('dokter.jadwal.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="hari_mulai" class="block text-xs font-medium text-[#334155] mb-1.5">Hari Mulai</label>
                                <div class="relative">
                                    <select id="hari_mulai" name="hari_mulai" required
                                            class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-2 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                            <option value="{{ $hari }}" @selected(old('hari_mulai', 'Senin') === $hari)>{{ $hari }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="pointer-events-none absolute right-2.5 top-3 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </div>
                            </div>

                            <div>
                                <label for="hari_selesai" class="block text-xs font-medium text-[#334155] mb-1.5">Hari Selesai</label>
                                <div class="relative">
                                    <select id="hari_selesai" name="hari_selesai" required
                                            class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-2 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                            <option value="{{ $hari }}" @selected(old('hari_selesai', 'Jumat') === $hari)>{{ $hari }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="pointer-events-none absolute right-2.5 top-3 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="jam_mulai" class="block text-xs font-medium text-[#334155] mb-1.5">Jam Mulai</label>
                                <input id="jam_mulai" type="time" name="jam_mulai" value="{{ old('jam_mulai', '08:00') }}" required
                                       class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            </div>
                            <div>
                                <label for="jam_selesai" class="block text-xs font-medium text-[#334155] mb-1.5">Jam Selesai</label>
                                <input id="jam_selesai" type="time" name="jam_selesai" value="{{ old('jam_selesai', '15:00') }}" required
                                       class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            </div>
                        </div>

                        <div class="px-3 py-2 rounded-lg bg-[#EFF6FF] border border-[#BFDBFE] text-xs text-[#1E40AF]">
                            Pratinjau Jadwal Baru: <strong id="jadwal-preview">Senin - Jumat, 08:00 - 15:00</strong>
                        </div>

                        <div>
                            <label for="alasan" class="block text-xs font-medium text-[#334155] mb-1.5">Alasan Perubahan (Opsional)</label>
                            <textarea id="alasan" name="alasan" rows="2"
                                      class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]"
                                      placeholder="Jelaskan alasan pengajuan jadwal...">{{ old('alasan') }}</textarea>
                        </div>

                        <button type="submit" id="btn-jadwal-submit"
                            class="px-4 py-2.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white font-medium text-sm transition duration-150">
                            Kirim Permintaan ke Admin
                        </button>
                    </form>
                </div>

                <div class="bg-white border border-[#E2E8F0] rounded-xl p-6">
                    <h3 class="font-display text-base font-bold text-[#0F172A] mb-4">Daftar Jadwal Praktik Semua Dokter</h3>
                    <div class="space-y-3">
                        @foreach ($semuaDokter as $d)
                            <div class="p-3.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC]">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="font-medium text-sm text-[#0F172A]">
                                        {{ $d->nama_dokter }}
                                        @if ($d->id_dokter === $dokter->getId())
                                            <span class="ml-1.5 text-[11px] px-2 py-0.5 rounded bg-[#EFF6FF] text-[#1D4ED8] font-medium">Anda</span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-[#475569] font-medium tabular-nums">
                                        {{ $d->antrean_aktif }} antrean aktif
                                    </span>
                                </div>
                                <div class="text-xs text-[#64748B] mt-0.5">{{ $d->spesialisasi }}</div>
                                <div class="text-xs font-medium text-[#334155] mt-1.5">Jam Praktik: {{ $d->jadwal_praktik }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E2E8F0] font-display font-semibold text-sm text-[#0F172A]">
                    Riwayat Pengajuan Perubahan Jadwal Saya
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal Ajuan</th>
                            <th class="px-4 py-3 font-medium">Jadwal Lama</th>
                            <th class="px-4 py-3 font-medium">Usulan Jadwal Baru</th>
                            <th class="px-4 py-3 font-medium">Alasan</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody id="permintaan-tbody" class="divide-y divide-[#E2E8F0]">
                        @forelse ($riwayatPermintaan as $req)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap tabular-nums text-[#64748B]">{{ $req->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3 text-[#475569]">{{ $req->jadwal_lama }}</td>
                                <td class="px-4 py-3 font-medium text-[#0F172A]">{{ $req->jadwal_baru }}</td>
                                <td class="px-4 py-3 text-[#64748B]">{{ $req->alasan ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if ($req->status === 'menunggu')
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu Admin</span>
                                    @elseif ($req->status === 'disetujui')
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-red-50 text-red-700 border border-red-200">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr id="empty-permintaan-row">
                                <td colspan="5" class="px-4 py-6 text-center text-[#64748B]">Belum ada pengajuan perubahan jadwal.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        function updatePreview() {
            const hm = document.getElementById('hari_mulai').value;
            const hs = document.getElementById('hari_selesai').value;
            const jm = document.getElementById('jam_mulai').value || '08:00';
            const js = document.getElementById('jam_selesai').value || '15:00';
            const hari = hm === hs ? hm : `${hm} - ${hs}`;
            document.getElementById('jadwal-preview').textContent = `${hari}, ${jm} - ${js}`;
        }

        ['hari_mulai', 'hari_selesai', 'jam_mulai', 'jam_selesai'].forEach(id => {
            document.getElementById(id)?.addEventListener('change', updatePreview);
            document.getElementById(id)?.addEventListener('input', updatePreview);
        });
        updatePreview();

        document.getElementById('form-jadwal').addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('btn-jadwal-submit');
            const hariMulai = document.getElementById('hari_mulai').value;
            const hariSelesai = document.getElementById('hari_selesai').value;
            const jamMulai = document.getElementById('jam_mulai').value;
            const jamSelesai = document.getElementById('jam_selesai').value;
            const alasan = document.getElementById('alasan').value.trim();
            const alertBox = document.getElementById('jadwal-alert');

            btn.disabled = true;
            btn.textContent = 'Mengirim...';

            const res = await fetch(this.action, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    hari_mulai: hariMulai,
                    hari_selesai: hariSelesai,
                    jam_mulai: jamMulai,
                    jam_selesai: jamSelesai,
                    alasan: alasan || null,
                }),
            });

            btn.disabled = false;
            btn.textContent = 'Kirim Permintaan ke Admin';

            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                alertBox.className = 'p-3.5 rounded-lg bg-red-50 text-red-700 text-sm border border-red-200';
                alertBox.textContent = data.message || 'Gagal mengirim permintaan jadwal. Pastikan jam selesai lebih besar dari jam mulai.';
                alertBox.classList.remove('hidden');
                return;
            }

            alertBox.className = 'p-3.5 rounded-lg bg-emerald-50 text-emerald-800 text-sm border border-emerald-200';
            alertBox.textContent = data.message;
            alertBox.classList.remove('hidden');

            document.getElementById('empty-permintaan-row')?.remove();
            const tbody = document.getElementById('permintaan-tbody');
            const p = data.permintaan;
            tbody.insertAdjacentHTML('afterbegin', `
                <tr class="bg-[#F8FAFC]">
                    <td class="px-4 py-3 whitespace-nowrap tabular-nums text-[#64748B]">Baru saja</td>
                    <td class="px-4 py-3 text-[#475569]">${esc(p.jadwal_lama)}</td>
                    <td class="px-4 py-3 font-medium text-[#0F172A]">${esc(p.jadwal_baru)}</td>
                    <td class="px-4 py-3 text-[#64748B]">${esc(p.alasan || '-')}</td>
                    <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu Admin</span></td>
                </tr>
            `);
            document.getElementById('alasan').value = '';
        });
        function esc(s) { return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
    </script>
</body>
</html>
