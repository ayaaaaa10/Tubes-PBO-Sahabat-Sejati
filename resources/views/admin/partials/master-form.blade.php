    @if ($errors->any())
        <div role="alert" class="rounded-lg bg-red-100 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $editing ? route($resource.'.update', $record->{$idField}) : route($resource.'.store') }}" class="max-w-3xl space-y-5 rounded-xl border border-[#E2E8F0] bg-white p-6">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            @foreach ($fields as $field)
                @php
                    $value = $field['type'] === 'password' ? '' : old($field['name'], $record->{$field['name']} ?? '');
                @endphp
                <div class="space-y-1.5">
                    <label for="{{ $field['name'] }}" class="block text-sm font-medium text-[#0F172A]">{{ $field['label'] }}</label>
                    @if ($field['type'] === 'select')
                        <select id="{{ $field['name'] }}" name="{{ $field['name'] }}" required class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-100">
                            @foreach ($field['options'] as $option)
                                <option value="{{ $option }}" @selected($value === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    @else
                        <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}"
                               value="{{ $value }}" @required($field['type'] !== 'password' || ! $editing)
                               @if ($field['type'] === 'password') minlength="8" autocomplete="{{ $editing ? 'new-password' : 'new-password' }}" @else autocomplete="off" @endif
                               class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-100">
                    @endif
                    @if (isset($field['hint']))
                        <p class="text-xs text-[#64748B]">{{ $field['hint'] }}</p>
                    @endif
                    @error($field['name'])
                        <p class="text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap gap-3 border-t border-[#E2E8F0] pt-4">
            <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-800">
                Simpan
            </button>
            <a href="{{ route($resource.'.index') }}" class="rounded-lg border border-[#CBD5E1] px-4 py-2 text-sm font-medium text-[#334155] hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
