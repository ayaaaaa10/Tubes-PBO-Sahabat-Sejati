    @if ($errors->any())
        <div role="alert" class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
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
                    <label for="{{ $field['name'] }}" class="block text-xs font-medium text-[#0F172A]">{{ $field['label'] }}</label>
                    @if ($field['type'] === 'select')
                        <div class="relative">
                            <select id="{{ $field['name'] }}" name="{{ $field['name'] }}" required class="appearance-none w-full rounded-lg border border-[#CBD5E1] bg-white pl-3 pr-8 py-2 text-sm text-[#0F172A] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
                                @foreach ($field['options'] as $option)
                                    <option value="{{ $option }}" @selected($value === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-2.5 top-3 w-3.5 h-3.5 text-[#64748B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </div>
                    @else
                        <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}"
                               value="{{ $value }}" @required($field['type'] !== 'password' || ! $editing)
                               @if ($field['type'] === 'password') minlength="8" autocomplete="new-password" @else autocomplete="off" @endif
                               class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-[#0F172A] focus:border-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#1D4ED8]">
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

        <div class="flex flex-wrap gap-2.5 border-t border-[#E2E8F0] pt-4">
            <button type="submit" class="rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] px-4 py-2 text-xs font-semibold text-white transition">
                Simpan
            </button>
            <a href="{{ route($resource.'.index') }}" class="rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-xs font-medium text-[#0F172A] hover:bg-[#F8FAFC] transition">
                Batal
            </a>
        </div>
    </form>
