# 📙 Modul 3 · Mochamad Ilmi Fasya Ar-Raffi
**Entitas `Resepsionis`, `Pemilik`, `Hewan`, `Antrean`, serta Modul Resepsionis (CRUD Pasien & Antrean Harian)**

> **Branch:** `feat/ilmi-resepsionis`  
> **Syarat Awal:** **Modul 1** sudah masuk ke `main` (migrasi 9 tabel, multi-guard auth, dan `PegawaiKlinik` sudah tersedia).

---

## 1. Overview

Modul ini membangun entitas dan fitur operasional **Resepsionis**: mengelola data pemilik hewan (`id_pemilik`), profil hewan peliharaan (`id_hewan`), serta mendaftarkan dan memantau antrean kunjungan harian (`id_antrean`) dengan mencatat `id_resepsionis` yang melayani.

### 1.1. Daftar Berkas yang Dibangun

| Berkas | Lokasi | Gunanya |
| :--- | :--- | :--- |
| `Resepsionis.php` | `app/Models/Resepsionis.php` | Entitas `Resepsionis` (`extends PegawaiKlinik`, PK `id_resepsionis`) |
| `Pemilik.php` | `app/Models/Pemilik.php` | Entitas pemilik hewan (PK `id_pemilik`, relasi `hasMany(Hewan)`) |
| `Hewan.php` | `app/Models/Hewan.php` | Entitas pasien hewan (PK `id_hewan`, enkapsulasi validasi `berat_badan`) |
| `Antrean.php` | `app/Models/Antrean.php` | Entitas antrean harian (PK `id_antrean`, method `ubahStatus()`) |
| `PemilikController.php` | `app/Http/Controllers/Resepsionis/PemilikController.php` | CRUD tabel `pemiliks` |
| `HewanController.php` | `app/Http/Controllers/Resepsionis/HewanController.php` | CRUD tabel `hewans` terhubung ke `id_pemilik` |
| `AntreanController.php` | `app/Http/Controllers/Resepsionis/AntreanController.php` | Pendaftaran antrean harian (auto nomor urut) & pantau status |
| Views Resepsionis | `resources/views/resepsionis/{pemiliks,hewans,antreans}/` | Antarmuka Blade + Tailwind CSS |

---

## 2. Getting Started

### 2.1. Menyegarkan `main` dan Membuat Branch
```bash
git checkout main
git pull origin main
git checkout -b feat/ilmi-resepsionis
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

### Langkah 1 — Membuat Entitas `app/Models/Resepsionis.php`
Buat kelas `Resepsionis` yang mewarisi `PegawaiKlinik`:

```php
<?php

namespace App\Models;

use App\Models\Base\PegawaiKlinik;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resepsionis extends PegawaiKlinik
{
    protected $table = 'resepsionis';
    protected $primaryKey = 'id_resepsionis';

    protected $fillable = [
        'username',
        'password',
        'nama_resepsionis',
        'no_hp',
        'shift',
    ];

    public function getId(): int { return (int) $this->id_resepsionis; }
    public function getNama(): string { return (string) $this->nama_resepsionis; }
    public function getRole(): string { return 'resepsionis'; }

    public function tampilInfo(): string
    {
        return "{$this->nama_resepsionis} (Shift {$this->shift})";
    }

    public function getDashboardRoute(): string
    {
        return 'resepsionis.antreans.index';
    }

    public function antreans(): HasMany
    {
        return $this->hasMany(Antrean::class, 'id_resepsionis', 'id_resepsionis');
    }
}
```

---

### Langkah 2 — Membuat Entitas `Pemilik`, `Hewan`, dan `Antrean`
1. `app/Models/Pemilik.php`:
   - `$table = 'pemiliks'`, `$primaryKey = 'id_pemilik'`
   - Relasi `hewans(): HasMany` dan method `tampilInfo(): string`.
2. `app/Models/Hewan.php`:
   - `$table = 'hewans'`, `$primaryKey = 'id_hewan'`
   - Terapkan enkapsulasi pada `setBeratBadan(float $berat): void` (lempar `\InvalidArgumentException` jika `$berat <= 0`).
   - Relasi `pemilik(): BelongsTo`, `antreans(): HasMany`, `pemeriksaans(): HasMany`.
3. `app/Models/Antrean.php`:
   - `$table = 'antreans'`, `$primaryKey = 'id_antrean'`
   - Method `ubahStatus(string $status): void` (validasi hanya `'menunggu' | 'diperiksa' | 'selesai'`).
   - Relasi `hewan()`, `dokter()`, `resepsionis()`, `pemeriksaan()`.

---

### Langkah 3 — Membuat `PemilikController` & Views `resepsionis/pemiliks/`
1. Buat `app/Http/Controllers/Resepsionis/PemilikController.php` (`index`, `create`, `store`, `edit`, `update`, `destroy`).
   - Di `index`, tampilkan jumlah hewan milik masing-masing pemilik (`Pemilik::withCount('hewans')`).
2. Buat views: `index.blade.php`, `create.blade.php`, `edit.blade.php`.

---

### Langkah 4 — Membuat `HewanController` & Views `resepsionis/hewans/`
1. Buat `app/Http/Controllers/Resepsionis/HewanController.php`:
   - `create` / `edit`: kirim daftar `Pemilik` untuk dropdown pilihan `id_pemilik`.
   - `store` / `update`: validasi `jenis_kelamin` (`Jantan` / `Betina`), `umur >= 0`, `berat_badan > 0`.
2. Buat views: `index.blade.php`, `create.blade.php`, `edit.blade.php`.

---

### Langkah 5 — Membuat `AntreanController` & Views `resepsionis/antreans/`
1. Buat `app/Http/Controllers/Resepsionis/AntreanController.php`:
   - `index()`: tampilkan antrean hari ini (`tanggal_kunjungan = today()`) beserta filter status.
   - `create()`: kirim daftar `Hewan::with('pemilik')` dan daftar `Dokter`.
   - `store(Request $request)`:
     - Hitung nomor antrean otomatis hari ini: `(Antrean::whereDate('tanggal_kunjungan', today())->max('nomor_antrean') ?? 0) + 1`.
     - Simpan `id_resepsionis` dari user yang login (atau `null`/pilihan jika diakses oleh Admin).
     - Set `status = 'menunggu'`.
   - `updateStatus(Request $request, Antrean $antrean)`: panggil `$antrean->ubahStatus($request->status)`.
2. Buat views di `resources/views/resepsionis/antreans/` (`index.blade.php`, `create.blade.php`) dengan badge warna status:
   - `menunggu`: `bg-amber-100 text-amber-800`
   - `diperiksa`: `bg-blue-100 text-blue-700`
   - `selesai`: `bg-green-100 text-green-700`

---

### Langkah 6 — Daftarkan Route di `routes/web.php`
Daftarkan route untuk Resepsionis (dan pastikan **Admin** juga bisa mengaksesnya sesuai hasil evaluasi dosen: `role:admin,resepsionis`):
- `Route::resource('pemiliks', PemilikController::class);`
- `Route::resource('hewans', HewanController::class);`
- `Route::resource('antreans', AntreanController::class);`
- `Route::patch('antreans/{antrean}/status', [AntreanController::class, 'updateStatus'])->name('antreans.status');`

> **Checkpoint:** Login sebagai **Resepsionis** → tambah 1 data Pemilik → tambah 1 data Hewan → daftarkan ke Antrean Dokter → cek nomor antrean otomatis muncul `#1` dengan badge kuning `menunggu`.

---

## 4. Mengumpulkan Pekerjaan

```bash
git add -A
git commit -m "feat(resepsionis): entitas dan CRUD pemilik, hewan, serta antrean harian"
git push -u origin feat/ilmi-resepsionis
```
Buat Pull Request ke `main` di GitHub.

---

## 5. Kemungkinan Masalah

| Masalah | Penyebab | Solusi |
| :--- | :--- | :--- |
| Nomor antrean selalu kembali ke 1 | `tanggal_kunjungan` tidak tersimpan sebagai format `Y-m-d` | Pastikan menggunakan `today()->toDateString()` saat query dan insert |
| Error `id_resepsionis cannot be null` saat Admin buat antrean | Admin login lewat guard `admin`, bukan `resepsionis` | Izinkan `id_resepsionis` nullable di migration atau pilih resepsionis jaga dari dropdown jika diakses Admin |
