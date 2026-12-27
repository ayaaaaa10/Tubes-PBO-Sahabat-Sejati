# 📘 Modul 1 · Andi Muhammad Nugua
**Fondasi Database (9 Tabel), Multi-Guard Auth, Inti PBO (`PegawaiKlinik` & `CetakNota`), Modul Dokter, Modul Kasir & Laporan**

> **Branch:** `feat/nugua-core-transaksi`  
> **Prioritas:** **Dikerjakan Pertama** (karena migrasi 9 tabel, auth 4 guard, dan parent class `PegawaiKlinik` menjadi fondasi bagi Modul 2 & Modul 3).

---

## 1. Overview

Modul ini membangun seluruh fondasi arsitektur PBO, database relasional 9 tabel, autentikasi 4 peran terpisah, serta alur transaksi inti klinik (pemeriksaan dokter, rekam medis, pembayaran kasir, cetak nota PDF, dan laporan admin).

### 1.1. Capaian Pembelajaran (Prinsip PBO yang Diimplementasikan)
Setelah menyelesaikan modul ini, kode program akan langsung membuktikan seluruh prinsip PBO:
1. **Enkapsulasi:** Properti `protected`/`private` dan validasi mutator/method bisnis pada entitas (`PegawaiKlinik`, `Pembayaran`, `Pemeriksaan`).
2. **Pewarisan (*Inheritance*):** `abstract class PegawaiKlinik` menjadi parent bagi `Admin`, `Resepsionis`, `Dokter`, dan `Kasir`.
3. **Polimorfisme:** Override `tampilInfo()` & `getDashboardRoute()` pada subclass `PegawaiKlinik`, serta `Pembayaran::hitungTotal(float $biayaJasa, float $biayaObat = 0)`.
4. **Asosiasi:** Relasi Eloquent antar 9 tabel dengan ID spesifik (`id_dokter`, `id_kasir`, `id_hewan`, `id_antrean`, `id_pemeriksaan`).
5. **Interface:** `App\Contracts\CetakNota` diimplementasikan oleh `App\Models\Pembayaran`.

### 1.2. Daftar Berkas yang Dibangun

| Berkas | Lokasi | Gunanya |
| :--- | :--- | :--- |
| 9 File Migration | `database/migrations/2026_*_create_*_table.php` | Membuat 9 tabel ERD tanpa tabel `users` gabungan |
| `DatabaseSeeder.php` | `database/seeders/DatabaseSeeder.php` | Mengisi akun dummy Admin, Resepsionis, Dokter, Kasir & data awal |
| `CetakNota.php` | `app/Contracts/CetakNota.php` | Interface kontrak cetak nota PDF |
| `PegawaiKlinik.php` | `app/Models/Base/PegawaiKlinik.php` | Abstract parent class untuk 4 peran pegawai |
| `Dokter.php`, `Kasir.php` | `app/Models/Dokter.php`, `app/Models/Kasir.php` | Subclass `PegawaiKlinik` (`id_dokter`, `id_kasir`) |
| `Pemeriksaan.php`, `Pembayaran.php` | `app/Models/Pemeriksaan.php`, `app/Models/Pembayaran.php` | Entitas transaksi medis & pembayaran (`implements CetakNota`) |
| `auth.php` | `config/auth.php` | Konfigurasi 4 guard (`admin`, `resepsionis`, `dokter`, `kasir`) |
| `AuthController.php` & `RoleMiddleware.php` | `app/Http/Controllers/AuthController.php`, `app/Http/Middleware/RoleMiddleware.php` | Login multi-guard & proteksi akses per role |
| `login.blade.php` | `resources/views/auth/login.blade.php` | Halaman login internal klinik |
| `Dokter\PemeriksaanController.php` | `app/Http/Controllers/Dokter/PemeriksaanController.php` | Antrean dokter, riwayat medis hewan, simpan pemeriksaan |
| `Kasir\PembayaranController.php` | `app/Http/Controllers/Kasir/PembayaranController.php` | Hitung tagihan, proses lunas, cetak nota PDF |
| `Admin\LaporanController.php` (+ Kelola Transaksi) | `app/Http/Controllers/Admin/` | Kelola pemeriksaan, pembayaran, dan laporan pendapatan |
| Views Dokter, Kasir, Laporan | `resources/views/dokter/`, `kasir/`, `admin/laporan/` | Antarmuka Blade + Tailwind CSS |

---

## 2. Getting Started

### 2.1. Menyegarkan `main` dan Membuat Branch
```bash
git checkout main
git pull origin main
git checkout -b feat/nugua-core-transaksi
```

### 2.2. Menyiapkan Environment & Package PDF
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
composer require barryvdh/laravel-dompdf
```

---

## 3. Task — Step by Step per Berkas

### Langkah 1 — Membuat 9 File Migration (Sesuai ERD)
Hapus migration bawaan `0001_01_01_000000_create_users_table.php` (karena tabel `users` gabungan tidak dipakai) atau biarkan tabel `sessions` saja, lalu buat 9 migration:

```bash
php artisan make:migration create_admins_table
php artisan make:migration create_resepsionis_table
php artisan make:migration create_dokters_table
php artisan make:migration create_kasirs_table
php artisan make:migration create_pemiliks_table
php artisan make:migration create_hewans_table
php artisan make:migration create_antreans_table
php artisan make:migration create_pemeriksaans_table
php artisan make:migration create_pembayarans_table
```

Isi masing-masing schema di `database/migrations/`:
1. `admins`: `$table->id('id_admin');`, `username` (unique), `password`, `nama_admin`, `no_hp`, `jabatan`, `timestamps()`.
2. `resepsionis`: `$table->id('id_resepsionis');`, `username` (unique), `password`, `nama_resepsionis`, `no_hp`, `enum('shift', ['Pagi', 'Siang', 'Sore'])`, `timestamps()`.
3. `dokters`: `$table->id('id_dokter');`, `username` (unique), `password`, `nama_dokter`, `no_hp`, `spesialisasi`, `jadwal_praktik`, `timestamps()`.
4. `kasirs`: `$table->id('id_kasir');`, `username` (unique), `password`, `nama_kasir`, `no_hp`, `loket`, `timestamps()`.
5. `pemiliks`: `$table->id('id_pemilik');`, `nama_pemilik`, `no_hp`, `text('alamat')`, `timestamps()`.
6. `hewans`: `$table->id('id_hewan');`, `foreignId('id_pemilik')->constrained('pemiliks', 'id_pemilik')->cascadeOnDelete()`, `nama_hewan`, `jenis_hewan`, `ras`, `integer('umur')`, `enum('jenis_kelamin', ['Jantan', 'Betina'])`, `decimal('berat_badan', 5, 2)`, `timestamps()`.
7. `antreans`: `$table->id('id_antrean');`, `foreignId('id_hewan')->constrained('hewans', 'id_hewan')`, `foreignId('id_dokter')->constrained('dokters', 'id_dokter')`, `foreignId('id_resepsionis')->constrained('resepsionis', 'id_resepsionis')`, `integer('nomor_antrean')`, `date('tanggal_kunjungan')`, `enum('status', ['menunggu', 'diperiksa', 'selesai'])->default('menunggu')`, `timestamps()`.
8. `pemeriksaans`: `$table->id('id_pemeriksaan');`, `foreignId('id_antrean')->unique()->constrained('antreans', 'id_antrean')`, `foreignId('id_hewan')->constrained('hewans', 'id_hewan')`, `foreignId('id_dokter')->constrained('dokters', 'id_dokter')`, `text('keluhan')`, `text('diagnosa')`, `text('tindakan_medis')`, `text('catatan_obat')->nullable()`, `date('tanggal_periksa')`, `timestamps()`.
9. `pembayarans`: `$table->id('id_pembayaran');`, `foreignId('id_pemeriksaan')->unique()->constrained('pemeriksaans', 'id_pemeriksaan')`, `foreignId('id_kasir')->constrained('kasirs', 'id_kasir')`, `decimal('biaya_jasa', 12, 2)`, `decimal('biaya_obat', 12, 2)->default(0)`, `decimal('total_biaya', 12, 2)`, `enum('metode_bayar', ['Tunai', 'QRIS', 'Transfer', 'Debit'])`, `enum('status_bayar', ['belum_lunas', 'lunas'])->default('belum_lunas')`, `dateTime('tanggal_bayar')->nullable()`, `timestamps()`.

> **Checkpoint 1:** Jalankan `php artisan migrate:fresh`. Pastikan 9 tabel terbuat tanpa error.

---

### Langkah 2 — Membuat Interface `CetakNota`
Buat file `app/Contracts/CetakNota.php`:

```php
<?php

namespace App\Contracts;

use Symfony\Component\HttpFoundation\Response;

interface CetakNota
{
    public function cetakNota(): Response;
}
```

---

### Langkah 3 — Membuat Abstract Parent Class `PegawaiKlinik`
Buat file `app/Models/Base/PegawaiKlinik.php`:

```php
<?php

namespace App\Models\Base;

use Illuminate\Foundation\Auth\User as Authenticatable;

abstract class PegawaiKlinik extends Authenticatable
{
    protected $hidden = ['password'];

    public function getNoHp(): string
    {
        return (string) $this->no_hp;
    }

    abstract public function getId(): int;
    abstract public function getNama(): string;
    abstract public function getRole(): string;
    abstract public function tampilInfo(): string;
    abstract public function getDashboardRoute(): string;
}
```

---

### Langkah 4 — Membuat Entitas `Dokter`, `Kasir`, `Pemeriksaan`, dan `Pembayaran`
1. `app/Models/Dokter.php` (`extends PegawaiKlinik`, `$table = 'dokters'`, `$primaryKey = 'id_dokter'`):
   - Implementasikan `getId()`, `getNama()`, `getRole()` (`'dokter'`), `tampilInfo()` (`"Drh. {$this->nama_dokter} — {$this->spesialisasi}"`), `getDashboardRoute()` (`'dokter.antrean.index'`).
   - Tambahkan method `aturJadwal(string $jadwal): void` dan relasi `antreans()`, `pemeriksaans()`.
2. `app/Models/Kasir.php` (`extends PegawaiKlinik`, `$table = 'kasirs'`, `$primaryKey = 'id_kasir'`):
   - Implementasikan `getId()`, `getNama()`, `getRole()` (`'kasir'`), `tampilInfo()` (`"{$this->nama_kasir} ({$this->loket})"`), `getDashboardRoute()` (`'kasir.pembayaran.index'`).
   - Tambahkan relasi `pembayarans()`.
3. `app/Models/Pemeriksaan.php` (`$table = 'pemeriksaans'`, `$primaryKey = 'id_pemeriksaan'`):
   - Method `getDetailTindakan(): string` dan relasi `antrean()`, `hewan()`, `dokter()`, `pembayaran()`.
4. `app/Models/Pembayaran.php` (`$table = 'pembayarans'`, `$primaryKey = 'id_pembayaran'`, `implements CetakNota`):
   - Method `hitungTotal(float $biayaJasa, float $biayaObat = 0): float`
   - Method `tandaiLunas(string $metode): void`
   - Method `cetakNota(): Response` menggunakan `Pdf::loadView('kasir.nota-pdf', ['pembayaran' => $this])->download(...)`

---

### Langkah 5 — Konfigurasi Multi-Guard Auth (`config/auth.php`), `AuthController` & `RoleMiddleware`
1. Di `config/auth.php`, daftarkan 4 `guards` (`admin`, `resepsionis`, `dokter`, `kasir`) dan 4 `providers` (`admins`, `resepsionis`, `dokters`, `kasirs`) yang masing-masing mengarah ke `App\Models\Admin`, `Resepsionis`, `Dokter`, `Kasir`.
2. Buat `app/Http/Controllers/AuthController.php`:
   - `showLogin()`: tampilkan `resources/views/auth/login.blade.php` (input `username`, `password`, `role`).
   - `login(Request $request)`: validasi role (`admin|resepsionis|dokter|kasir`), jalankan `Auth::guard($role)->attempt(...)`, lalu redirect menggunakan polimorfisme `redirect()->route($pegawai->getDashboardRoute())`.
   - `logout()`: logout dari semua guard aktif dan redirect ke `/login`.
3. Buat `app/Http/Middleware/RoleMiddleware.php` untuk mengecek `Auth::guard($role)->check()` (dan daftarkan alias `'role' => RoleMiddleware::class` di `bootstrap/app.php`).
4. Buat `resources/views/auth/login.blade.php` dengan palet Clinical Teal (`#0F766E`, `bg-slate-50`).

---

### Langkah 6 — Membuat `DatabaseSeeder.php`
Isi `database/seeders/DatabaseSeeder.php` dengan akun awal untuk keempat tabel (`admins`, `resepsionis`, `dokters`, `kasirs`) menggunakan `Hash::make('password123')`, plus data contoh `pemiliks` dan `hewans` agar semua anggota bisa langsung login dan testing.

> **Checkpoint 2:** Jalankan `php artisan migrate:fresh --seed`, lalu uji login di browser ke `/login` untuk akun Dokter dan Kasir.

---

### Langkah 7 — Modul Dokter (`PemeriksaanController` & Views)
1. Buat `app/Http/Controllers/Dokter/PemeriksaanController.php`:
   - `indexAntrean()`: ambil antrean hari ini milik `Auth::guard('dokter')->id()`.
   - `riwayatHewan(int $id_hewan)`: tampilkan profil hewan + seluruh histori `Pemeriksaan` sebelumnya.
   - `create(int $id_antrean)`: ubah status antrean menjadi `'diperiksa'` lalu tampilkan form pemeriksaan.
   - `store(Request $request, int $id_antrean)`: simpan `Pemeriksaan` baru, ubah status antrean menjadi `'selesai'`.
2. Buat views di `resources/views/dokter/`:
   - `antrean.blade.php`
   - `pemeriksaan-form.blade.php` (menampilkan riwayat rekam medis di panel samping)

---

### Langkah 8 — Modul Kasir (`PembayaranController` & Nota PDF)
1. Buat `app/Http/Controllers/Kasir/PembayaranController.php`:
   - `index()`: tampilkan daftar pemeriksaan yang `selesai` dan belum `lunas` + riwayat transaksi.
   - `proses(Request $request, int $id_pemeriksaan)`: buat/update `Pembayaran`, panggil `$pembayaran->hitungTotal($biayaJasa, $biayaObat)` dan `$pembayaran->tandaiLunas($metode)` dengan `id_kasir = Auth::guard('kasir')->id()`.
   - `cetakNota(int $id_pembayaran)`: panggil `return $pembayaran->cetakNota();` (memanfaatkan interface `CetakNota`).
2. Buat views di `resources/views/kasir/`:
   - `index.blade.php`
   - `nota-pdf.blade.php` (template struk resmi Klinik Hewan Sahabat Sejati).

---

### Langkah 9 — Modul Transaksi & Laporan Admin
1. Buat `app/Http/Controllers/Admin/PemeriksaanController.php`, `Admin/PembayaranController.php`, dan `Admin/LaporanController.php` (filter rentang `tanggal_awal`–`tanggal_akhir`, rekap total kunjungan & total pendapatan lunas).
2. Buat views di `resources/views/admin/pemeriksaan/`, `admin/pembayaran/`, dan `admin/laporan/index.blade.php`.

---

### Langkah 10 — Daftarkan Routes di `routes/web.php`
Daftarkan route `/login`, `/logout`, grup `middleware('role:dokter')`, `middleware('role:kasir')`, dan route laporan/transaksi di grup `middleware('role:admin')`.

> **Checkpoint 3:** Uji alur lengkap: login sebagai **Dokter** → periksa pasien → login sebagai **Kasir** → proses bayar → klik **Cetak Nota PDF** → pastikan file PDF terunduh rapi.

---

## 4. Mengumpulkan Pekerjaan

```bash
php artisan test
git add -A
git commit -m "feat: implementasi database 9 tabel, multi-guard auth, OOP core, dokter, kasir, dan laporan"
git push -u origin feat/nugua-core-transaksi
```
Buat Pull Request ke `main` agar **Malika** dan **Ilmi** bisa `git pull origin main` dan langsung mengerjakan modul masing-masing di atas fondasi ini.

---

## 5. Kemungkinan Masalah

| Masalah | Penyebab | Solusi |
| :--- | :--- | :--- |
| `SQLSTATE[HY000]: no such table` | Lupa menjalankan migrasi atau file SQLite belum ada | Jalankan `touch database/database.sqlite && php artisan migrate:fresh --seed` |
| `Auth::guard(...)->attempt()` selalu gagal | Password di seeder belum di-hash atau model tidak extend `Authenticatable` | Pastikan memakai `Hash::make(...)` dan `PegawaiKlinik extends Authenticatable` |
| PDF gagal render / error dompdf | Package `barryvdh/laravel-dompdf` belum terinstall | Jalankan `composer require barryvdh/laravel-dompdf` |
