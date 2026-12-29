    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-[#64748B]">Kelola data {{ strtolower($title) }} klinik.</p>
        <a href="{{ route($resource.'.create') }}" class="rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] px-4 py-2 text-xs font-semibold text-white transition">
            + Tambah {{ $singular }}
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
            <div class="text-xs font-medium text-[#64748B]">Total {{ $title }}</div>
            <div class="font-display text-2xl font-bold text-[#0F172A] mt-1 tabular-nums">{{ $records->total() }}</div>
        </div>
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
            <div class="text-xs font-medium text-[#64748B]">Ditampilkan di Halaman Ini</div>
            <div class="font-display text-2xl font-bold text-[#1D4ED8] mt-1 tabular-nums">{{ $records->count() }}</div>
        </div>
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
            <div class="text-xs font-medium text-[#64748B]">Halaman Aktif</div>
            <div class="font-display text-2xl font-bold text-[#0F172A] mt-1 tabular-nums">{{ $records->currentPage() }} / {{ $records->lastPage() }}</div>
        </div>
    </div>

    <div id="ajax-master-notice" class="hidden rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700"></div>

    <div class="overflow-x-auto rounded-xl border border-[#E2E8F0] bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F8FAFC] text-[#64748B] border-b border-[#E2E8F0] text-xs uppercase">
                <tr>
                    @foreach ($columns as $column)
                        <th scope="col" class="px-4 py-3 font-medium">{{ $column['label'] }}</th>
                    @endforeach
                    <th scope="col" class="px-4 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($records as $record)
                    <tr class="hover:bg-[#F8FAFC] transition-opacity">
                        @foreach ($columns as $column)
                            <td class="px-4 py-3 text-[#0F172A]">{{ $record->{$column['name']} }}</td>
                        @endforeach
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route($resource.'.edit', $record->{$idField}) }}"
                               class="inline-flex items-center px-2.5 py-1 rounded-md border border-[#CBD5E1] bg-white text-[#1D4ED8] hover:bg-[#EFF6FF] text-xs font-medium transition">
                                Edit
                            </a>
                            <form method="POST" action="{{ route($resource.'.destroy', $record->{$idField}) }}" data-ajax-delete class="ml-1.5 inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-2.5 py-1 rounded-md border border-red-200 bg-white text-red-600 hover:bg-red-50 text-xs font-medium transition cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 1 }}" class="px-4 py-8 text-center text-[#64748B]">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $records->links() }}

    <script>
    (function () {
        document.querySelectorAll('form[data-ajax-delete]').forEach(function (form) {
            if (form.dataset.bound) return;
            form.dataset.bound = '1';

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (!confirm('Yakin ingin menghapus data ini?')) return;

                const row = form.closest('tr');
                if (row) row.style.opacity = '0.45';

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin'
                    });

                    if (res.ok) {
                        if (row) row.remove();
                        const notice = document.getElementById('ajax-master-notice');
                        if (notice) {
                            notice.textContent = 'Data berhasil dihapus.';
                            notice.classList.remove('hidden');
                        }
                    } else {
                        if (row) row.style.opacity = '1';
                        form.submit();
                    }
                } catch (err) {
                    if (row) row.style.opacity = '1';
                    form.submit();
                }
            });
        });
    })();
    </script>
