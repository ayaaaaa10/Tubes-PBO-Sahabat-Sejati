<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Permintaan Perubahan Jadwal Dokter — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 p-6">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold text-teal-700 mb-4">Permintaan Perubahan Jadwal Dokter</h1>

        @if (session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white border border-slate-300 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 border-b border-slate-300">
                    <tr>
                        <th class="px-4 py-3">Dokter</th>
                        <th class="px-4 py-3">Jadwal Lama</th>
                        <th class="px-4 py-3">Usulan Jadwal Baru</th>
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($permintaans as $p)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $p->dokter->nama_dokter ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $p->jadwal_lama }}</td>
                            <td class="px-4 py-3 font-medium">{{ $p->jadwal_baru }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $p->alasan ?? '-' }}</td>
                            <td class="px-4 py-3">{{ ucfirst($p->status) }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                @if ($p->status === 'menunggu')
                                    <form method="POST" action="{{ route('admin.permintaan-jadwal.setujui', $p) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 rounded bg-teal-700 text-white text-xs font-semibold">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.permintaan-jadwal.tolak', $p) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white text-xs font-semibold">Tolak</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada permintaan perubahan jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
