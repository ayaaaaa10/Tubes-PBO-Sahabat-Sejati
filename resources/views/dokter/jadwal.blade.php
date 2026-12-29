<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Praktik Dokter — Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 flex">
    @include('dokter.partials.sidebar')

    <main class="flex-1 p-6 lg:p-8 space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Jadwal Praktik Dokter</h2>
            <p class="text-sm text-slate-500">Lihat jadwal praktik seluruh dokter dan ajukan permintaan perubahan jadwal ke Admin.</p>
        </div>

        @if (session('success'))
            <div class="p-3.5 rounded-lg bg-green-100 text-green-700 text-sm border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white border border-slate-300 rounded-xl p-6 space-y-4">
                <h3 class="text-lg font-bold text-teal-700">Ajukan Perubahan Jadwal ke Admin</h3>
                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-sm">
                    <div class="text-xs text-slate-500">Jadwal Anda Saat Ini</div>
                    <div class="font-semibold mt-0.5">{{ $dokter->jadwal_praktik }}</div>
                </div>

                <form method="POST" action="{{ route('dokter.jadwal.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="jadwal_baru" class="block text-sm font-medium mb-1">Usulan Jadwal Baru</label>
                        <input id="jadwal_baru" type="text" name="jadwal_baru" value="{{ old('jadwal_baru') }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700"
                               placeholder="Contoh: Senin - Sabtu, 09:00 - 17:00">
                    </div>

                    <div>
                        <label for="alasan" class="block text-sm font-medium mb-1">Alasan Perubahan (Opsional)</label>
                        <textarea id="alasan" name="alasan" rows="2"
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700"
                                  placeholder="Jelaskan alasan pengajuan jadwal...">{{ old('alasan') }}</textarea>
                    </div>

                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm">
                        Kirim Permintaan ke Admin
                    </button>
                </form>
            </div>

            <div class="bg-white border border-slate-300 rounded-xl p-6">
                <h3 class="text-lg font-bold text-teal-700 mb-4">Daftar Jadwal Praktik Semua Dokter</h3>
                <div class="space-y-3">
                    @foreach ($semuaDokter as $d)
                        <div class="p-3.5 rounded-lg border {{ $d->id_dokter === $dokter->getId() ? 'border-teal-500 bg-teal-50/50' : 'border-slate-200 bg-slate-50' }}">
                            <div class="flex items-center justify-between gap-2">
                                <div class="font-semibold text-sm">
                                    {{ $d->nama_dokter }}
                                    @if ($d->id_dokter === $dokter->getId())
                                        <span class="ml-1 text-[11px] px-2 py-0.5 rounded-full bg-teal-100 text-teal-800">Anda</span>
                                    @endif
                                </div>
                                <span class="text-xs px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700 font-medium">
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

        <div class="bg-white border border-slate-300 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 font-bold text-base">
                Riwayat Pengajuan Perubahan Jadwal Saya
            </div>
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-700 border-b border-slate-300">
                    <tr>
                        <th class="px-4 py-3">Tanggal Ajuan</th>
                        <th class="px-4 py-3">Jadwal Lama</th>
                        <th class="px-4 py-3">Usulan Jadwal Baru</th>
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($riwayatPermintaan as $req)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $req->created_at?->format('d M Y H:i') }}</td>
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
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada pengajuan perubahan jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
