<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Perubahan Jadwal Dokter — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Permintaan Jadwal Dokter'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
        <div>
            <h2 class="font-display text-2xl font-bold text-slate-900">Permintaan Perubahan Jadwal Dokter</h2>
            <p class="text-sm text-slate-500 mt-0.5">Setujui atau tolak usulan perubahan jadwal praktik dokter.</p>
        </div>

        <div id="admin-jadwal-alert" class="{{ session('success') ? '' : 'hidden' }} p-3.5 rounded-xl bg-green-50 text-green-800 text-sm border border-green-200">
            {{ session('success') }}
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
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
                        <tr id="req-row-{{ $p->id_permintaan }}">
                            <td class="px-4 py-3.5 font-semibold text-slate-900">{{ $p->dokter->nama_dokter ?? '-' }}</td>
                            <td class="px-4 py-3.5">{{ $p->jadwal_lama }}</td>
                            <td class="px-4 py-3.5 font-medium">{{ $p->jadwal_baru }}</td>
                            <td class="px-4 py-3.5 text-slate-500">{{ $p->alasan ?? '-' }}</td>
                            <td class="px-4 py-3.5 req-status">
                                @if ($p->status === 'menunggu')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu</span>
                                @elseif ($p->status === 'disetujui')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Disetujui</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right space-x-2 req-actions">
                                @if ($p->status === 'menunggu')
                                    <button type="button" onclick="handleDecision({{ $p->id_permintaan }}, '{{ route('admin.permintaan-jadwal.setujui', $p) }}')"
                                        class="px-3 py-1.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold">Setujui</button>
                                    <button type="button" onclick="handleDecision({{ $p->id_permintaan }}, '{{ route('admin.permintaan-jadwal.tolak', $p) }}')"
                                        class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">Tolak</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada permintaan perubahan jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
    </div>

    <script>
        async function handleDecision(id, url) {
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            });
            if (!res.ok) return;
            const data = await res.json();
            const row = document.getElementById(`req-row-${id}`);
            row.querySelector('.req-status').innerHTML = data.status === 'disetujui'
                ? '<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Disetujui</span>'
                : '<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Ditolak</span>';
            row.querySelector('.req-actions').innerHTML = '';

            const alertBox = document.getElementById('admin-jadwal-alert');
            alertBox.textContent = data.message;
            alertBox.classList.remove('hidden');
        }
    </script>
</body>
</html>
