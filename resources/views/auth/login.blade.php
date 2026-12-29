<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex flex-col items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white border border-[#E2E8F0] rounded-xl p-8">
        <div class="flex items-center gap-2.5 mb-6">
            <div class="w-8 h-8 rounded-lg bg-[#1D4ED8] text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
            </div>
            <span class="font-display font-bold text-sm text-[#0F172A]">Sahabat Sejati</span>
        </div>

        <h1 class="font-display text-xl font-bold text-[#0F172A] tracking-tight">Masuk ke Sahabat Sejati</h1>
        <p class="text-sm text-[#64748B] mt-1 mb-6">Gunakan akun staf Anda untuk melanjutkan.</p>

        @if ($errors->any())
            <div class="mb-5 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}" class="space-y-4">
            @csrf

            <div>
                <label for="username" class="block text-xs font-medium text-[#334155] mb-1.5">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                    class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm text-[#0F172A] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] transition"
                    placeholder="Masukkan username">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-[#334155] mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input id="password" type="password" name="password" required
                        class="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 pr-20 text-sm text-[#0F172A] bg-white focus:outline-none focus:ring-2 focus:ring-[#1D4ED8] focus:border-[#1D4ED8] transition"
                        placeholder="Masukkan kata sandi">
                    <button type="button" onclick="togglePassword(this)"
                        class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-[#64748B] hover:text-[#0F172A]">
                        Tampilkan
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 rounded-lg bg-[#1D4ED8] hover:bg-[#1E40AF] text-white font-semibold text-sm transition duration-150">
                Masuk
            </button>
        </form>
    </div>

    <p class="text-xs text-[#94A3B8] mt-6">Klinik Hewan Sahabat Sejati</p>

    <script>
        function togglePassword(btn) {
            const input = document.getElementById('password');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                btn.textContent = 'Tampilkan';
            }
        }
    </script>
</body>
</html>
