<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Klinik Hewan Sahabat Sejati</title>
    @include('partials.head-assets')
</head>
<body class="min-h-screen bg-white text-slate-900">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-6 flex flex-col justify-between p-8 sm:p-12 lg:p-16">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-700 text-white flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </div>
                <div>
                    <span class="font-display font-bold text-base text-slate-900 block leading-tight">Sahabat Sejati</span>
                    <span class="text-xs text-slate-500">Klinik Hewan & Rekam Medis</span>
                </div>
            </div>

            <div class="w-full max-w-sm mx-auto my-12">
                <h1 class="font-display text-3xl font-bold text-slate-900 tracking-tight">Selamat Datang Kembali</h1>
                <p class="text-sm text-slate-500 mt-2 mb-8">Masuk menggunakan akun staf Anda. Sistem otomatis mengenali peran Admin, Resepsionis, Dokter, atau Kasir.</p>

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-2.5">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.proses') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="username" class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                                </svg>
                            </span>
                            <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                                class="w-full rounded-xl border border-slate-300 pl-10 pr-4 py-2.5 text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-700 focus:border-blue-700 transition"
                                placeholder="Masukkan username staf">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                                </svg>
                            </span>
                            <input id="password" type="password" name="password" required
                                class="w-full rounded-xl border border-slate-300 pl-10 pr-20 py-2.5 text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-700 focus:border-blue-700 transition"
                                placeholder="Masukkan kata sandi">
                            <button type="button" onclick="togglePassword(this)"
                                class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-slate-500 hover:text-blue-700">
                                Tampilkan
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm shadow-sm transition duration-150">
                        Masuk ke Portal
                    </button>
                </form>
            </div>

            <div class="text-xs text-slate-400">
                &copy; {{ date('Y') }} Klinik Hewan Sahabat Sejati · Sistem Operasional Lokal
            </div>
        </div>

        <div class="hidden lg:flex lg:col-span-6 bg-[#0F172A] text-white p-12 flex-col justify-between relative overflow-hidden">
            <div class="relative z-10">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-600/20 border border-blue-500/30 text-blue-200 text-xs font-semibold">
                    Sistem Informasi Klinik Hewan
                </span>
                <h2 class="font-display text-3xl font-bold mt-6 leading-snug max-w-md">
                    Alur Pemeriksaan & Kasir Terintegrasi dalam Satu Portal.
                </h2>
                <p class="text-sm text-slate-300 mt-3 max-w-md leading-relaxed">
                    Dari pendaftaran antrean resepsionis, pemeriksaan dokter beserta riwayat rekam medis hewan, hingga cetak nota resmi di kasir.
                </p>
            </div>

            <div class="relative z-10 bg-slate-800/70 border border-slate-700 rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-700 pb-3">
                    <span class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Alur Operasional Harian</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-medium">Aktif</span>
                </div>
                <div class="grid grid-cols-3 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-slate-900/70 border border-slate-700/80">
                        <div class="font-semibold text-white">1. Resepsionis</div>
                        <div class="text-slate-400 mt-1">Daftar pasien & antrean otomatis</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/70 border border-slate-700/80">
                        <div class="font-semibold text-white">2. Dokter Hewan</div>
                        <div class="text-slate-400 mt-1">Cek rekam medis & diagnosa</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/70 border border-slate-700/80">
                        <div class="font-semibold text-white">3. Kasir Klinik</div>
                        <div class="text-slate-400 mt-1">Hitung biaya & cetak nota PDF</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
