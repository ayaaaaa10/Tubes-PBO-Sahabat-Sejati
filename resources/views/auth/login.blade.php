<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Klinik Hewan Sahabat Sejati</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4 text-slate-800">
    <div class="w-full max-w-md bg-white border border-slate-300 rounded-xl shadow-sm p-8">
        <div class="mb-6 text-center">
            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-teal-100 text-teal-800 mb-2">
                Sistem Internal Klinik
            </span>
            <h1 class="text-2xl font-bold text-teal-700">Klinik Hewan Sahabat Sejati</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk sesuai peran staf Anda</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}" class="space-y-4">
            @csrf

            <div>
                <label for="role" class="block text-sm font-medium text-slate-700 mb-1">Peran</label>
                <select id="role" name="role" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    <option value="resepsionis" @selected(old('role') === 'resepsionis')>Resepsionis</option>
                    <option value="dokter" @selected(old('role') === 'dokter')>Dokter</option>
                    <option value="kasir" @selected(old('role') === 'kasir')>Kasir</option>
                </select>
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700"
                    placeholder="Masukkan username">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700"
                    placeholder="Masukkan password">
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 rounded-lg bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm transition">
                Masuk ke Sistem
            </button>
        </form>
    </div>
</body>
</html>
