# 📗 Modul 2 · Malika Alya Fauziahaty
**Layout Utama Blade (Clinical Teal), Entitas `Admin`, dan CRUD Master Staf (`Admin`, `Dokter`, `Resepsionis`, `Kasir`)**

> **Branch:** `feat/malika-admin`  
> **Syarat Awal:** **Modul 1** sudah masuk ke `main` (migrasi 9 tabel, multi-guard auth, dan `PegawaiKlinik` sudah tersedia).

---

## 1. Overview

Modul ini membangun kerangka antarmuka utama aplikasi (`layouts/app.blade.php`) sesuai Design System **Clinical Teal** serta seluruh modul **Kelola Master Staf** untuk aktor **Admin** (Kelola Admin, Kelola Dokter, Kelola Resepsionis, dan Kelola Kasir).

### 1.1. Daftar Berkas yang Dibangun

| Berkas | Lokasi | Gunanya |
| :--- | :--- | :--- |
| `app.blade.php` | `resources/views/layouts/app.blade.php` | Layout utama (Sidebar RBAC per role, Header, Palet Clinical Teal `#0F766E`) |
| `Admin.php` | `app/Models/Admin.php` | Entitas `Admin` (`extends PegawaiKlinik`, PK `id_admin`) |
| `AdminController.php` | `app/Http/Controllers/Admin/AdminController.php` | CRUD tabel `admins` |
| `DokterController.php` | `app/Http/Controllers/Admin/DokterController.php` | CRUD tabel `dokters` (termasuk spesialisasi & jadwal praktik) |
| `ResepsionisController.php` | `app/Http/Controllers/Admin/ResepsionisController.php` | CRUD tabel `resepsionis` (termasuk shift) |
| `KasirController.php` | `app/Http/Controllers/Admin/KasirController.php` | CRUD tabel `kasirs` (termasuk loket) |
| Views Admin Master | `resources/views/admin/{admins,dokters,resepsionis,kasirs}/` | Halaman tabel (`index`), form tambah (`create`), dan edit (`edit`) |

---

## 2. Getting Started

### 2.1. Menyegarkan `main` dan Membuat Branch
```bash
git checkout main
git pull origin main
git checkout -b feat/malika-admin
```

### 2.2. Sinkronkan Dependency & Database Lokal
```bash
composer install
npm install
cp .env.example .env   # lewati jika .env sudah ada
php artisan key:generate
php artisan migrate --seed
npm run dev
```

---

## 3. Task — Step by Step per Berkas

### Langkah 1 — Membuat Layout Utama `resources/views/layouts/app.blade.php`
Buat layout Blade menggunakan Tailwind CSS dengan aturan warna dari `README.md`:
- **Sidebar kiri (`w-64 bg-teal-700 text-white`):**
  - Tampilkan info user aktif secara polimorfik (`$pegawai->tampilInfo()`).
  - Tampilkan menu sesuai guard yang login:
    - **Admin:** Kelola Admin, Kelola Dokter, Kelola Resepsionis, Kelola Kasir, Kelola Pemilik & Hewan, Kelola Antrean, Kelola Pemeriksaan, Kelola Pembayaran, Laporan.
    - **Resepsionis:** Data Pemilik, Data Hewan, Antrean Harian.
    - **Dokter:** Antrean Saya.
    - **Kasir:** Pembayaran & Nota.
  - Tombol **Logout** di bagian bawah sidebar.
- **Konten kanan (`flex-1 bg-slate-50 p-6`):** `@yield('content')` dan flash alert sukses/error (`bg-green-100 text-green-700` / `bg-red-100 text-red-700`).

---

### Langkah 2 — Membuat Entitas `app/Models/Admin.php`
Buat kelas `Admin` yang mewarisi `PegawaiKlinik`:

```php
<?php

namespace App\Models;

use App\Models\Base\PegawaiKlinik;

class Admin extends PegawaiKlinik
{
    protected $table = 'admins';
    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'username',
        'password',
        'nama_admin',
        'no_hp',
        'jabatan',
    ];

    public function getId(): int { return (int) $this->id_admin; }
    public function getNama(): string { return (string) $this->nama_admin; }
    public function getRole(): string { return 'admin'; }

    public function tampilInfo(): string
    {
        return "{$this->nama_admin} — {$this->jabatan}";
    }

    public function getDashboardRoute(): string
    {
        return 'admin.dokters.index';
    }
}
```

---

### Langkah 3 — Membuat `AdminController` & Views `admin/admins/`
1. Buat `app/Http/Controllers/Admin/AdminController.php` (`index`, `create`, `store`, `edit`, `update`, `destroy`).
   - Pastikan validasi `username` unik di tabel `admins`, dan hash password memakai `Hash::make($request->password)` saat `store` (serta opsional saat `update` jika diisi).
2. Buat views:
   - `resources/views/admin/admins/index.blade.php` (tampilkan `id_admin`, `username`, `nama_admin`, `no_hp`, `jabatan`, tombol Edit & Hapus)
   - `resources/views/admin/admins/create.blade.php`
   - `resources/views/admin/admins/edit.blade.php`

---

### Langkah 4 — Membuat `DokterController` & Views `admin/dokters/`
1. Buat `app/Http/Controllers/Admin/DokterController.php` (CRUD tabel `dokters` dengan field `username`, `password`, `nama_dokter`, `no_hp`, `spesialisasi`, `jadwal_praktik`).
2. Buat views di `resources/views/admin/dokters/` (`index.blade.php`, `create.blade.php`, `edit.blade.php`).
   - Pastikan saat Admin membuka `index.blade.php`, **seluruh data dokter langsung muncul** dari tabel `dokters` lengkap dengan `id_dokter`.

---

### Langkah 5 — Membuat `ResepsionisController` & Views `admin/resepsionis/`
1. Buat `app/Http/Controllers/Admin/ResepsionisController.php` (CRUD tabel `resepsionis` dengan field `username`, `password`, `nama_resepsionis`, `no_hp`, `shift` [`Pagi`, `Siang`, `Sore`]).
2. Buat views di `resources/views/admin/resepsionis/` (`index.blade.php`, `create.blade.php`, `edit.blade.php`).

---

### Langkah 6 — Membuat `KasirController` & Views `admin/kasirs/`
1. Buat `app/Http/Controllers/Admin/KasirController.php` (CRUD tabel `kasirs` dengan field `username`, `password`, `nama_kasir`, `no_hp`, `loket`).
2. Buat views di `resources/views/admin/kasirs/` (`index.blade.php`, `create.blade.php`, `edit.blade.php`).

---

### Langkah 7 — Daftarkan Route Admin di `routes/web.php`
Tambahkan resource route di dalam grup `Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(...)`:
- `Route::resource('admins', AdminController::class);`
- `Route::resource('dokters', DokterController::class);`
- `Route::resource('resepsionis', ResepsionisController::class);`
- `Route::resource('kasirs', KasirController::class);`

> **Checkpoint:** Login sebagai **Admin** → buka menu **Kelola Dokter**, **Kelola Resepsionis**, **Kelola Kasir**, dan **Kelola Admin** → coba Tambah, Edit, dan Hapus data di masing-masing menu.

---

## 4. Mengumpulkan Pekerjaan

```bash
git add -A
git commit -m "feat(admin): layout blade clinical teal dan CRUD master admin, dokter, resepsionis, kasir"
git push -u origin feat/malika-admin
```
Buat Pull Request ke `main` di GitHub.

---

## 5. Kemungkinan Masalah

| Masalah | Penyebab | Solusi |
| :--- | :--- | :--- |
| Gagal hapus dokter/kasir/resepsionis | Data sudah dipakai sebagai FK di `antreans` / `pembayarans` | Tangkap `QueryException` di `destroy()` dan tampilkan pesan flash error yang ramah |
| Warna Tailwind tidak muncul | Vite belum berjalan | Jalankan `npm run dev` di terminal terpisah |
