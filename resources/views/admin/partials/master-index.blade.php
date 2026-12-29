    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-[#64748B]">Kelola data {{ strtolower($title) }} klinik.</p>
        <a href="{{ route($resource.'.create') }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-800">
            Tambah {{ $singular }}
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-[#E2E8F0] bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-teal-50 text-xs uppercase text-teal-900">
                <tr>
                    @foreach ($columns as $column)
                        <th scope="col" class="px-4 py-3 font-semibold">{{ $column['label'] }}</th>
                    @endforeach
                    <th scope="col" class="px-4 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($records as $record)
                    <tr class="hover:bg-slate-50">
                        @foreach ($columns as $column)
                            <td class="px-4 py-3">{{ $record->{$column['name']} }}</td>
                        @endforeach
                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="{{ route($resource.'.edit', $record->{$idField}) }}" class="font-medium text-teal-700 hover:text-teal-900">Edit</a>
                            <form method="POST" action="{{ route($resource.'.destroy', $record->{$idField}) }}" class="ml-3 inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-700 hover:text-red-900">Hapus</button>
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
