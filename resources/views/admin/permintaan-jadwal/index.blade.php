<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Perubahan Jadwal Dokter — Admin</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('admin.partials.navbar', ['pageTitle' => 'Permintaan Jadwal Dokter'])

        <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full space-y-6">
            <div>
                <h2 class="font-display text-xl font-bold text-[#111827]">Permintaan Perubahan Jadwal Dokter</h2>
                <p class="text-sm text-[#6B7280] mt-0.5">Setujui atau tolak usulan perubahan jadwal praktik dokter.</p>
            </div>

            <div id="admin-jadwal-alert" class="{{ session('success') ? '' : 'hidden' }} p-3.5 rounded-lg bg-emerald-50 text-emerald-800 text-sm border border-emerald-200">
                {{ session('success') }}
            </div>

            <div class="bg-white border border-[#E5E7EB] rounded-xl overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F9FAFB] text-[#6B7280] border-b border-[#E5E7EB] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 font-medium">Dokter</th>
                            <th class="px-4 py-3 font-medium">Jadwal Lama</th>
                            <th class="px-4 py-3 font-medium">Usulan Jadwal Baru</th>
                            <th class="px-4 py-3 font-medium">Alasan</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @forelse ($permintaans as $p)
                            <tr id="req-row-{{ $p->id_permintaan }}" class="hover:bg-[#F9FAFB]">
                                <td class="px-4 py-3.5 font-medium text-[#111827]">{{ $p->dokter->nama_dokter ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-[#4B5563]">{{ $p->jadwal_lama }}</td>
                                <td class="px-4 py-3.5 font-medium text-[#111827]">{{ $p->jadwal_baru }}</td>
                                <td class="px-4 py-3.5 text-[#6B7280]">{{ $p->alasan ?? '-' }}</td>
                                <td class="px-4 py-3.5 req-status">
                                    @if ($p->status === 'menunggu')
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>
                                    @elseif ($p->status === 'disetujui')
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-red-50 text-red-700 border border-red-200">Ditolak</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right space-x-2 req-actions whitespace-nowrap">
                                    @if ($p->status === 'menunggu')
                                        <button type="button" onclick="handleDecision({{ $p->id_permintaan }}, '{{ route('admin.permintaan-jadwal.setujui', $p) }}')"
                                            class="px-3 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-medium whitespace-nowrap">Setujui</button>
                                        <button type="button" onclick="handleDecision({{ $p->id_permintaan }}, '{{ route('admin.permintaan-jadwal.tolak', $p) }}')"
                                            class="px-3 py-1.5 rounded-lg bg-white border border-[#CBD5E1] text-[#0F172A] hover:bg-[#F1F5F9] text-xs font-medium whitespace-nowrap">Tolak</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-[#6B7280]">Belum ada permintaan perubahan jadwal.</td>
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
                ? '<span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>'
                : '<span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-red-50 text-red-700 border border-red-200">Ditolak</span>';
            row.querySelector('.req-actions').innerHTML = '';

            const alertBox = document.getElementById('admin-jadwal-alert');
            alertBox.textContent = data.message;
            alertBox.classList.remove('hidden');
        }
    </script>
</body>
</html>
