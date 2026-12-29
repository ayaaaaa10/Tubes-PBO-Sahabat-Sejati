<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Praktik Dokter — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex">
    @include('dokter.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('dokter.partials.navbar', ['pageTitle' => 'Jadwal Praktik Dokter'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
        <div>
            <h2 class="font-display text-2xl font-bold text-slate-900">Jadwal Praktik Dokter</h2>
            <p class="text-sm text-slate-500 mt-0.5">Lihat jadwal praktik seluruh dokter dan ajukan permintaan perubahan jadwal ke Admin.</p>
        </div>

        <div id="jadwal-alert" class="{{ session('success') ? '' : 'hidden' }} p-3.5 rounded-xl bg-green-50 text-green-800 text-sm border border-green-200">
            {{ session('success') }}
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
                <h3 class="font-display text-lg font-bold text-blue-700">Ajukan Perubahan Jadwal ke Admin</h3>
                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm">
                    <div class="text-xs text-slate-500">Jadwal Anda Saat Ini</div>
                    <div class="font-semibold mt-0.5 text-slate-900">{{ $dokter->jadwal_praktik }}</div>
                </div>

                <form id="form-jadwal" method="POST" action="{{ route('dokter.jadwal.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="jadwal_baru" class="block text-sm font-medium text-slate-700 mb-1">Usulan Jadwal Baru</label>
                        <input id="jadwal_baru" type="text" name="jadwal_baru" value="{{ old('jadwal_baru') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-700"
                               placeholder="Contoh: Senin - Sabtu, 09:00 - 17:00">
                    </div>

                    <div>
                        <label for="alasan" class="block text-sm font-medium text-slate-700 mb-1">Alasan Perubahan (Opsional)</label>
                        <textarea id="alasan" name="alasan" rows="2"
                                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-700"
                                  placeholder="Jelaskan alasan pengajuan jadwal...">{{ old('alasan') }}</textarea>
                    </div>

                    <button type="submit" id="btn-jadwal-submit"
                        class="px-5 py-2.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm transition duration-150">
                        Kirim Permintaan ke Admin
                    </button>
                </form>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-6">
                <h3 class="font-display text-lg font-bold text-slate-900 mb-4">Daftar Jadwal Praktik Semua Dokter</h3>
                <div class="space-y-3">
                    @foreach ($semuaDokter as $d)
                        <div class="p-3.5 rounded-xl border {{ $d->id_dokter === $dokter->getId() ? 'border-blue-300 bg-blue-50/50' : 'border-slate-200 bg-slate-50' }}">
                            <div class="flex items-center justify-between gap-2">
                                <div class="font-semibold text-sm text-slate-900">
                                    {{ $d->nama_dokter }}
                                    @if ($d->id_dokter === $dokter->getId())
                                        <span class="ml-1 text-[11px] px-2 py-0.5 rounded-full bg-blue-100 text-blue-800">Anda</span>
                                    @endif
                                </div>
                                <span class="text-xs px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700 font-medium tabular-nums">
                                    {{ $d->antrean_aktif }} antrean aktif
                                </span>
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $d->spesialisasi }}</div>
                            <div class="text-xs font-medium text-slate-700 mt-1.5">Jam Praktik: {{ $d->jadwal_praktik }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 font-display font-bold text-base text-slate-900">
                Riwayat Pengajuan Perubahan Jadwal Saya
            </div>
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Tanggal Ajuan</th>
                        <th class="px-4 py-3">Jadwal Lama</th>
                        <th class="px-4 py-3">Usulan Jadwal Baru</th>
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody id="permintaan-tbody" class="divide-y divide-slate-200">
                    @forelse ($riwayatPermintaan as $req)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">{{ $req->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $req->jadwal_lama }}</td>
                            <td class="px-4 py-3 font-medium">{{ $req->jadwal_baru }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $req->alasan ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($req->status === 'menunggu')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu Admin</span>
                                @elseif ($req->status === 'disetujui')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Disetujui</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr id="empty-permintaan-row">
                            <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada pengajuan perubahan jadwal.</td>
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
                <tr class="bg-teal-50/40">
                    <td class="px-4 py-3 whitespace-nowrap tabular-nums">Baru saja</td>
                    <td class="px-4 py-3">${esc(p.jadwal_lama)}</td>
                    <td class="px-4 py-3 font-medium">${esc(p.jadwal_baru)}</td>
                    <td class="px-4 py-3 text-slate-500">${esc(p.alasan || '-')}</td>
                    <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu Admin</span></td>
                </tr>
            `);
            this.reset();
        });
        function esc(s) { return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
    </script>
</body>
</html>
