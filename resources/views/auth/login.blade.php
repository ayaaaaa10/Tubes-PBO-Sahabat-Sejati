<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Klinik Hewan Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-[#F4F7FB] text-slate-900 flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12">
        <div class="md:col-span-5 bg-blue-700 text-white p-8 flex flex-col justify-between">
            <div>
                <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-100">Portal Internal Klinik</p>
                <h1 class="font-display text-2xl font-bold mt-2 leading-snug">Klinik Hewan Sahabat Sejati</h1>
                <p class="text-sm text-blue-100 mt-3 leading-relaxed">
                    Sistem operasional terpadu untuk pendaftaran pasien, antrean pemeriksaan dokter, rekam medis, dan kasir klinik.
                </p>
            </div>
            <div class="pt-6 border-t border-blue-600/60 text-xs text-blue-100">
                Akses staf otomatis dikenali berdasarkan akun Anda.
            </div>
        </div>

        <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
            <h2 class="font-display text-2xl font-bold text-slate-900">Masuk ke Sistem</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6">Gunakan username dan kata sandi staf klinik Anda.</p>

            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-700 focus:border-blue-700"
                        placeholder="Contoh: dokter1">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-16 text-sm focus:outline-none focus:ring-2 focus:ring-blue-700 focus:border-blue-700"
                            placeholder="Masukkan kata sandi">
                        <button type="button" onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-slate-500 hover:text-slate-800">
                            Tampilkan
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm transition duration-150">
                    Masuk ke Portal
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const btn = event.currentTarget;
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
