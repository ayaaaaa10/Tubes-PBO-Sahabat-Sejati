<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Praktik Dokter — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F9FAFB] text-[#111827] flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Jadwal Praktik Dokter'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
            <div>
                <h2 class="font-display text-xl font-bold text-[#111827]">Jadwal Praktik Dokter</h2>
                <p class="text-sm text-[#6B7280] mt-0.5">Lihat jadwal praktik seluruh dokter dan ajukan permintaan perubahan jadwal ke Admin.</p>
            </div>

            <div id="jadwal-alert" class="{{ session('success') ? '' : 'hidden' }} p-3.5 rounded-lg bg-emerald-50 text-emerald-800 text-sm border border-emerald-200">
                {{ session('success') }}
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white border border-[#E5E7EB] rounded-xl p-6 space-y-4">
                    <h3 class="font-display text-base font-bold text-[#111827]">Ajukan Perubahan Jadwal ke Admin</h3>
                    <div class="p-3.5 rounded-lg bg-[#F9FAFB] border border-[#E5E7EB] text-sm">
                        <div class="text-xs text-[#6B7280]">Jadwal Anda Saat Ini</div>
                        <div class="font-medium mt-0.5 text-[#111827]">{{ $dokter->jadwal_praktik }}</div>
                    </div>

                    <form id="form-jadwal" method="POST" action="{{ route('dokter.jadwal.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="jadwal_baru" class="block text-xs font-medium text-[#374151] mb-1.5">Usulan Jadwal Baru</label>
                            <input id="jadwal_baru" type="text" name="jadwal_baru" value="{{ old('jadwal_baru') }}" required
                                   class="w-full rounded-lg border border-[#D1D5DB] px-3 py-2 text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#18181B]"
                                   placeholder="Contoh: Senin - Sabtu, 09:00 - 17:00">
                        </div>

                        <div>
                            <label for="alasan" class="block text-xs font-medium text-[#374151] mb-1.5">Alasan Perubahan (Opsional)</label>
                            <textarea id="alasan" name="alasan" rows="2"
                                      class="w-full rounded-lg border border-[#D1D5DB] px-3 py-2 text-sm text-[#111827] focus:outline-none focus:ring-2 focus:ring-[#18181B]"
                                      placeholder="Jelaskan alasan pengajuan jadwal...">{{ old('alasan') }}</textarea>
                        </div>

                        <button type="submit" id="btn-jadwal-submit"
                            class="px-4 py-2.5 rounded-lg bg-[#18181B] hover:bg-[#27272A] text-white font-medium text-sm transition duration-150">
                            Kirim Permintaan ke Admin
                        </button>
                    </form>
                </div>

                <div class="bg-white border border-[#E5E7EB] rounded-xl p-6">
                    <h3 class="font-display text-base font-bold text-[#111827] mb-4">Daftar Jadwal Praktik Semua Dokter</h3>
                    <div class="space-y-3">
                        @foreach ($semuaDokter as $d)
                            <div class="p-3.5 rounded-lg border border-[#E5E7EB] bg-[#F9FAFB]">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="font-medium text-sm text-[#111827]">
                                        {{ $d->nama_dokter }}
                                        @if ($d->id_dokter === $dokter->getId())
                                            <span class="ml-1.5 text-[11px] px-2 py-0.5 rounded bg-[#F3F4F6] text-[#4B5563] border border-[#E5E7EB]">Anda</span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-[#4B5563] font-medium tabular-nums">
                                        {{ $d->antrean_aktif }} antrean aktif
                                    </span>
                                </div>
                                <div class="text-xs text-[#6B7280] mt-0.5">{{ $d->spesialisasi }}</div>
                                <div class="text-xs font-medium text-[#374151] mt-1.5">Jam Praktik: {{ $d->jadwal_praktik }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#E5E7EB] rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-[#E5E7EB] font-display font-semibold text-sm text-[#111827]">
                    Riwayat Pengajuan Perubahan Jadwal Saya
                </div>
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F9FAFB] text-[#6B7280] border-b border-[#E5E7EB] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Tanggal Ajuan</th>
                            <th class="px-4 py-3 font-medium">Jadwal Lama</th>
                            <th class="px-4 py-3 font-medium">Usulan Jadwal Baru</th>
                            <th class="px-4 py-3 font-medium">Alasan</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody id="permintaan-tbody" class="divide-y divide-[#E5E7EB]">
                        @forelse ($riwayatPermintaan as $req)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap tabular-nums text-[#6B7280]">{{ $req->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3 text-[#4B5563]">{{ $req->jadwal_lama }}</td>
                                <td class="px-4 py-3 font-medium text-[#111827]">{{ $req->jadwal_baru }}</td>
                                <td class="px-4 py-3 text-[#6B7280]">{{ $req->alasan ?? '-' }}</td>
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
                                <td colspan="5" class="px-4 py-6 text-center text-[#6B7280]">Belum ada pengajuan perubahan jadwal.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('form-jadwal').addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('btn-jadwal-submit');
            const jadwalBaru = document.getElementById('jadwal_baru').value.trim();
            const alasan = document.getElementById('alasan').value.trim();
            btn.disabled = true;
            btn.textContent = 'Mengirim...';

            const res = await fetch(this.action, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ jadwal_baru: jadwalBaru, alasan: alasan || null }),
            });

            btn.disabled = false;
            btn.textContent = 'Kirim Permintaan ke Admin';

            if (!res.ok) return;
            const data = await res.json();

            const alertBox = document.getElementById('jadwal-alert');
            alertBox.textContent = data.message;
            alertBox.classList.remove('hidden');

            document.getElementById('empty-permintaan-row')?.remove();
            const tbody = document.getElementById('permintaan-tbody');
            const p = data.permintaan;
            tbody.insertAdjacentHTML('afterbegin', `
                <tr class="bg-[#F9FAFB]">
                    <td class="px-4 py-3 whitespace-nowrap tabular-nums text-[#6B7280]">Baru saja</td>
                    <td class="px-4 py-3 text-[#4B5563]">${esc(p.jadwal_lama)}</td>
                    <td class="px-4 py-3 font-medium text-[#111827]">${esc(p.jadwal_baru)}</td>
                    <td class="px-4 py-3 text-[#6B7280]">${esc(p.alasan || '-')}</td>
                    <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu Admin</span></td>
                </tr>
            `);
            this.reset();
        });
        function esc(s) { return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
    </script>
</body>
</html>
