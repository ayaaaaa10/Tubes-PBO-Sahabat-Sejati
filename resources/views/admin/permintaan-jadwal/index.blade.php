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
                <h2 class="font-display text-xl font-bold text-[#0F172A]">Permintaan Perubahan Jadwal Dokter</h2>
                <p class="text-sm text-[#64748B] mt-0.5">Setujui atau tolak usulan perubahan jadwal praktik dokter.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-medium text-[#64748B]">Menunggu Persetujuan</div>
                    <div class="font-display text-2xl font-bold text-[#1D4ED8] mt-1 tabular-nums">{{ $permintaans->where('status', 'menunggu')->count() }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-medium text-[#64748B]">Disetujui</div>
                    <div class="font-display text-2xl font-bold text-emerald-700 mt-1 tabular-nums">{{ $permintaans->where('status', 'disetujui')->count() }}</div>
                </div>
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                    <div class="text-xs font-medium text-[#64748B]">Ditolak</div>
                    <div class="font-display text-2xl font-bold text-[#0F172A] mt-1 tabular-nums">{{ $permintaans->where('status', 'ditolak')->count() }}</div>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.permintaan-jadwal.index') }}" class="bg-white border border-[#E2E8F0] rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
                <div>
                    <label for="id_dokter" class="block text-xs font-medium text-[#475569] mb-1">Dokter</label>
                    <div class="relative">
                        <select id="id_dokter" name="id_dokter" class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            <option value="">Semua Dokter</option>
                            @foreach ($dokters as $d)
                                <option value="{{ $d->id_dokter }}" @selected((string) $dokterId === (string) $d->id_dokter)>{{ $d->nama_dokter }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-2.5 top-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </div>
                </div>
                <div>
                    <label for="status" class="block text-xs font-medium text-[#475569] mb-1">Status</label>
                    <div class="relative">
                        <select id="status" name="status" class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                            <option value="">Semua Status</option>
                            <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
                            <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                        </select>
                        <svg class="pointer-events-none absolute right-2.5 top-2.5 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </div>
                </div>
                <div>
                    <label for="q" class="block text-xs font-medium text-[#475569] mb-1">Cari Jadwal / Alasan</label>
                    <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Ketik kata kunci..." class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-sm text-[#0F172A] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold transition">Filter</button>
                    <a href="{{ route('admin.permintaan-jadwal.index') }}" class="px-3.5 py-1.5 rounded-lg border border-[#CBD5E1] bg-white hover:bg-[#F8FAFC] text-xs font-medium text-[#0F172A]">Reset</a>
                </div>
            </form>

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
