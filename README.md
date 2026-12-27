# 🐾 Sistem Informasi Operasional Klinik Hewan — *Sahabat Sejati*

> **Tugas Besar Pemrograman Berbasis Objek (PBO) 2026/2027**  
> **Single Source of Truth (SSOT)** untuk tim pengembang. Seluruh rancangan **Use Case, ERD, Class Diagram, Warna UI, Arsitektur Laravel 13, dan Pembagian Tugas** di dokumen ini sudah diselaraskan agar konsisten antara kode PHP/Laravel, database, dan bantuan AI coding assistant masing-masing anggota.

---

## 👥 Anggota Kelompok

| No | Nama Lengkap | Branch Tugas | Fokus Modul |
| :-: | :--- | :--- | :--- |
| **1** | **Malika Alya Fauziahaty** | `feat/malika-admin` | Auth & RBAC Middleware, Layout Blade + Tailwind, Modul Admin (Dashboard, User, Dokter, Laporan) |
| **2** | **Mochamad Ilmi Fasya Ar-Raffi** | `feat/ilmi-resepsionis` | Database Migrations & Seeders (7 Tabel), Modul Resepsionis (Pemilik, Hewan, Antrean) |
| **3** | **Andi Muhammad Nugua** | `feat/nugua-dokter-kasir` | Modul Dokter (Antrean, Rekam Medis, Pemeriksaan), Modul Kasir (Pembayaran, Cetak Nota PDF) |

---

## 📌 Gambaran Umum & Tech Stack

Aplikasi **Klinik Hewan Sahabat Sejati** adalah aplikasi web internal berbasis **Laravel 13 (PHP 8.4)** untuk mengelola operasional harian klinik hewan secara lokal.

### Tech Stack
- **Backend Framework:** Laravel `v13.x` (`laravel/framework v13.49.0`)
- **Bahasa:** PHP `8.4+` (OOP penuh: Interface, Abstract Class, Inheritance, Polymorphism, Encapsulation)
- **Frontend:** Blade Templates + Tailwind CSS (via Vite)
- **Database:** SQLite (default lokal siap pakai) / MySQL / MariaDB melalui Eloquent ORM & Migrations
- **PDF Export:** `barryvdh/laravel-dompdf` (untuk fitur `CetakNota`)

### Batasan Lingkup (Scope)
- **Lingkup Lokal / Internal:** Pasien (pemilik hewan) **tidak** dapat mendaftar atau login sendiri. Seluruh data diinput oleh staf internal klinik.
- **4 Aktor Internal (RBAC — Role-Based Access Control):**
  1. **Admin:** Mengelola akun user & role, mengelola data master dokter & jadwal praktik, memantau dashboard harian, dan melihat laporan kunjungan serta pendapatan.
  2. **Resepsionis:** Mengelola data pemilik & profil hewan peliharaan, mendaftarkan pasien ke antrean harian, memilih dokter tujuan, dan memantau status antrean.
  3. **Dokter:** Melihat antrean pasien yang ditugaskan kepadanya, memeriksa riwayat rekam medis hewan, dan mengisi hasil pemeriksaan (keluhan, diagnosa, tindakan medis).
  4. **Kasir:** Melihat daftar pemeriksaan yang selesai, menghitung & memproses pembayaran (`biaya_jasa` + `biaya_obat`), mengubah status menjadi `lunas`, dan mencetak nota PDF.

---

## 🔄 Alur Bisnis End-to-End (Kontrak Antar-Modul)

```text
[1. Resepsionis]                         [2. Dokter]                              [3. Kasir]
Input Pemilik & Hewan                    Buka Antrean (status: menunggu)          Lihat Pemeriksaan belum lunas
        │                                        │                                        │
        ▼                                        ▼                                        ▼
Buat Antrean                             Klik "Periksa"                           Input biaya_jasa & biaya_obat
(status = 'menunggu',                    (Antrean -> 'diperiksa')                 Panggil hitungTotal(...)
 nomor_antrean = max+1 hari ini)                 │                                        │
                                                 ▼                                        ▼
                                         Cek Riwayat Medis Hewan                  Simpan Pembayaran (status_bayar = 'lunas')
                                         Simpan Pemeriksaan                               │
                                         (Antrean -> 'selesai')                           ▼
                                                                                  [Opsional] Cetak Nota PDF
```

---

## ✅ Kepatuhan Ketentuan Tugas Besar PBO 2026/2027

| Ketentuan Wajib | Implementasi di Laravel 13 |
| :--- | :--- |
| **Aplikasi GUI + Database** | Web GUI (**Laravel Blade + Tailwind CSS**) + **SQLite / MySQL** via Eloquent ORM & Migrations |
| **Minimal 3 Tabel (Auth, Master, Transaksi)** | **7 Tabel**: Auth (`users`), Master (`dokters`, `pemiliks`, `hewans`), Transaksi (`antreans`, `pemeriksaans`, `pembayarans`) |
| **CRUD pada seluruh tabel** | Resource Controller + Form Request untuk seluruh entitas |
| **Menampilkan isi minimal 2 tabel** | Seluruh halaman modul menampilkan tabel data interaktif |
| **PBO: Enkapsulasi** | Properti `private`/`protected` + accessor/mutator & method terenkapsulasi pada Entity & Service |
| **PBO: Pewarisan (*Inheritance*)** | `App\Domain\Person` (`abstract class`) diturunkan ke `UserProfile`, `DokterProfile`, `PemilikProfile` (serta Eloquent Model mewarisi `Model`) |
| **PBO: Polimorfisme** | **Overriding:** `tampilInfo(): string` pada `UserProfile`, `DokterProfile`, `PemilikProfile`<br>**Fleksibilitas Parameter / Overloading:** `Pembayaran::hitungTotal(float $biayaJasa, float $biayaObat = 0)` |
| **PBO: Asosiasi / Agregasi** | Relasi Eloquent (`hasMany`, `belongsTo`, `hasOne`) antar `User`, `Dokter`, `Pemilik`, `Hewan`, `Antrean`, `Pemeriksaan`, `Pembayaran` |
| **PBO: Interface** | `App\Contracts\CetakNota` diimplementasikan oleh `App\Services\PembayaranService` / `Pembayaran` |

---

## 🎨 Panduan Pewarnaan & UI (Design System — Tailwind CSS)

Seluruh halaman Blade wajib menggunakan palet warna **Clinical Teal & Warm Neutral** berikut agar tampilan konsisten:

### Palet Warna Utama

| Token | Nama | Hex | Class Tailwind / CSS | Penggunaan |
| :--- | :--- | :--- | :--- | :--- |
| `PRIMARY` | Clinical Teal | `#0F766E` | `bg-teal-700 text-white` | Sidebar, Header, Tombol utama (*Simpan*, *Daftar*, *Proses*) |
| `PRIMARY_DARK` | Deep Teal | `#115E59` | `hover:bg-teal-800` | Hover tombol utama, menu sidebar aktif |
| `PRIMARY_LIGHT` | Soft Mint | `#CCFBF1` | `bg-teal-100 text-teal-800` | Highlight baris tabel, aksen kartu statistik |
| `SECONDARY` | Warm Amber | `#D97706` | `bg-amber-600 hover:bg-amber-700` | Tombol aksi sekunder (*Edit*, *Cetak Nota*) |
| `BG_APP` | Alabaster White | `#F8FAFC` | `bg-slate-50` | Background utama halaman |
| `BG_CARD` | Pure White | `#FFFFFF` | `bg-white` | Kartu, form input, container tabel |
| `BORDER` | Slate Border | `#CBD5E1` | `border-slate-300` | Garis tepi input, pembatas tabel, border kartu |
| `TEXT_PRIMARY` | Charcoal Slate | `#1E293B` | `text-slate-800` | Judul halaman, isi tabel, teks utama |
| `TEXT_MUTED` | Cool Gray | `#64748B` | `text-slate-500` | Sub-judul, label sekunder, timestamp |

### Warna Badge Status

| Status | Hex Background | Hex Teks | Class Tailwind |
| :--- | :--- | :--- | :--- |
| `menunggu` / `belum_lunas` | `#FEF3C7` | `#B45309` | `bg-amber-100 text-amber-800` |
| `diperiksa` | `#DBEAFE` | `#1D4ED8` | `bg-blue-100 text-blue-700` |
| `selesai` / `lunas` | `#DCFCE7` | `#15803D` | `bg-green-100 text-green-700` |
| `hapus` / `error` | `#FEE2E2` | `#B91C1C` | `bg-red-100 text-red-700` |

---

## 🎯 Use Case (Revisi Selaras)

| Kode | Use Case | Aktor | Modul | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| **UC-01** | Login & Logout | Admin, Resepsionis, Dokter, Kasir | Autentikasi | Validasi username/password dan pengalihan dashboard sesuai `role` (RBAC) |
| **UC-02** | Kelola Akun User | Admin | Manajemen User | CRUD akun staf klinik (`admin`, `resepsionis`, `dokter`, `kasir`) |
| **UC-03** | Lihat Dashboard | Admin | Dashboard | Menampilkan ringkasan pasien hari ini, antrean aktif, dan total kunjungan |
| **UC-04** | Kelola Data Dokter | Admin | Manajemen Dokter | CRUD data dokter hewan, spesialisasi, dan jadwal praktik |
| **UC-05** | Kelola Data Pasien | Resepsionis | Manajemen Pasien | CRUD data pemilik dan profil hewan peliharaan |
| **UC-06** | Daftarkan Antrean | Resepsionis | Antrean | Mendaftarkan hewan ke antrean harian, memilih dokter, dan memantau status |
| **UC-07** | Lihat Antrean Dokter | Dokter | Pemeriksaan | Melihat daftar antrean pasien yang ditujukan ke dokter yang sedang login |
| **UC-08** | Isi Pemeriksaan | Dokter | Pemeriksaan | Mengisi keluhan, diagnosa, dan tindakan medis (`<<include>>` UC-09) |
| **UC-09** | Lihat Riwayat Rekam Medis | Dokter | Pemeriksaan | Melihat riwayat pemeriksaan hewan dari kunjungan sebelumnya |
| **UC-10** | Proses Pembayaran | Kasir | Pembayaran | Menghitung `biaya_jasa` & `biaya_obat`, memilih metode bayar, dan melunasi tagihan |
| **UC-11** | Cetak Nota | Kasir | Pembayaran | Mencetak bukti pembayaran ke PDF (`<<extend>>` UC-10) |
| **UC-12** | Lihat Laporan | Admin | Laporan | Rekap kunjungan pasien dan total pendapatan berdasarkan rentang tanggal |

```mermaid
flowchart LR
    Admin([👤 Admin])
    Resepsionis([👤 Resepsionis])
    Dokter([👤 Dokter])
    Kasir([👤 Kasir])

    subgraph Klinik_Hewan ["Sistem Informasi Klinik Hewan (Laravel 13)"]
        UC01["UC-01: Login & Logout"]
        UC02["UC-02: Kelola Akun User"]
        UC03["UC-03: Lihat Dashboard"]
        UC04["UC-04: Kelola Data Dokter"]
        UC12["UC-12: Lihat Laporan"]

        UC05["UC-05: Kelola Data Pasien"]
        UC06["UC-06: Daftarkan Antrean"]

        UC07["UC-07: Lihat Antrean Dokter"]
        UC08["UC-08: Isi Pemeriksaan"]
        UC09["UC-09: Lihat Riwayat Rekam Medis"]

        UC10["UC-10: Proses Pembayaran"]
        UC11["UC-11: Cetak Nota PDF"]
    end

    Admin --> UC01
    Admin --> UC02
    Admin --> UC03
    Admin --> UC04
    Admin --> UC12

    Resepsionis --> UC01
    Resepsionis --> UC05
    Resepsionis --> UC06

    Dokter --> UC01
    Dokter --> UC07
    Dokter --> UC08
    UC08 -. "<<include>>" .-> UC09

    Kasir --> UC01
    Kasir --> UC10
    UC11 -. "<<extend>>" .-> UC10
```

---

## 🗄️ Entity Relationship Diagram (ERD — Selaras Migrations)

```mermaid
erDiagram
    users {
        bigint id PK "AUTO_INCREMENT"
        string username UK "NOT NULL"
        string password "NOT NULL"
        string nama "NOT NULL"
        string no_hp "NOT NULL"
        enum role "admin | resepsionis | dokter | kasir"
        timestamps created_at_updated_at
    }

    dokters {
        bigint id PK "AUTO_INCREMENT"
        bigint user_id FK "NULLABLE, UNIQUE -> users.id"
        string nama "NOT NULL"
        string no_hp "NOT NULL"
        string spesialisasi "NOT NULL"
        string jadwal_praktik "NOT NULL"
        timestamps created_at_updated_at
    }

    pemiliks {
        bigint id PK "AUTO_INCREMENT"
        string nama "NOT NULL"
        string no_hp "NOT NULL"
        text alamat "NOT NULL"
        timestamps created_at_updated_at
    }

    hewans {
        bigint id PK "AUTO_INCREMENT"
        bigint pemilik_id FK "NOT NULL -> pemiliks.id"
        string nama_hewan "NOT NULL"
        string jenis_hewan "NOT NULL"
        string ras "NOT NULL"
        int umur "NOT NULL"
        enum jenis_kelamin "Jantan | Betina"
        decimal berat_badan "DECIMAL(5,2)"
        timestamps created_at_updated_at
    }

    antreans {
        bigint id PK "AUTO_INCREMENT"
        bigint hewan_id FK "NOT NULL -> hewans.id"
        bigint dokter_id FK "NOT NULL -> dokters.id"
        int nomor_antrean "NOT NULL"
        date tanggal_kunjungan "NOT NULL"
        enum status "menunggu | diperiksa | selesai"
        timestamps created_at_updated_at
    }

    pemeriksaans {
        bigint id PK "AUTO_INCREMENT"
        bigint antrean_id FK "UNIQUE, NOT NULL -> antreans.id"
        bigint hewan_id FK "NOT NULL -> hewans.id"
        bigint dokter_id FK "NOT NULL -> dokters.id"
        text keluhan "NOT NULL"
        text diagnosa "NOT NULL"
        text tindakan_medis "NOT NULL"
        date tanggal_periksa "NOT NULL"
        timestamps created_at_updated_at
    }

    pembayarans {
        bigint id PK "AUTO_INCREMENT"
        bigint pemeriksaan_id FK "UNIQUE, NOT NULL -> pemeriksaans.id"
        bigint kasir_id FK "NOT NULL -> users.id"
        decimal biaya_jasa "DECIMAL(12,2)"
        decimal biaya_obat "DECIMAL(12,2) DEFAULT 0"
        decimal total_biaya "DECIMAL(12,2)"
        enum metode_bayar "Tunai | QRIS | Transfer | Debit"
        enum status_bayar "belum_lunas | lunas"
        datetime tanggal_bayar "NULLABLE"
        timestamps created_at_updated_at
    }

    users ||--o| dokters : "akun login dokter"
    users ||--o{ pembayarans : "memproses (kasir_id)"
    pemiliks ||--|{ hewans : "memiliki"
    hewans ||--o{ antreans : "terdaftar di"
    dokters ||--o{ antreans : "menangani"
    antreans ||--o| pemeriksaans : "menghasilkan"
    hewans ||--o{ pemeriksaans : "riwayat medis"
    dokters ||--o{ pemeriksaans : "memeriksa"
    pemeriksaans ||--o| pembayarans : "ditagihkan ke"
```

---

## 🧩 Class Diagram (PBO + Laravel Models & Contracts)

```mermaid
classDiagram
    class Person {
        <<abstract>>
        #int id
        #string nama
        #string noHp
        +tampilInfo()* string
    }

    class UserProfile {
        -string username
        -string role
        +tampilInfo() string
    }

    class DokterProfile {
        -string spesialisasi
        -string jadwalPraktik
        +aturJadwal(string jadwal) void
        +tampilInfo() string
    }

    class PemilikProfile {
        -string alamat
        -array daftarHewan
        +tambahHewan(Hewan h) void
        +tampilInfo() string
    }

    class Hewan {
        +int id
        +int pemilikId
        +string namaHewan
        +string jenisHewan
        +string ras
        +int umur
        +string jenisKelamin
        +float beratBadan
        +pemilik() BelongsTo
        +pemeriksaans() HasMany
    }

    class Antrean {
        +int id
        +int hewanId
        +int dokterId
        +int nomorAntrean
        +date tanggalKunjungan
        +string status
        +hewan() BelongsTo
        +dokter() BelongsTo
        +pemeriksaan() HasOne
    }

    class Pemeriksaan {
        +int id
        +int antreanId
        +int hewanId
        +int dokterId
        +string keluhan
        +string diagnosa
        +string tindakanMedis
        +date tanggalPeriksa
        +antrean() BelongsTo
        +pembayaran() HasOne
    }

    class CetakNota {
        <<interface>>
        +cetakNota(Pembayaran pembayaran) Response
    }

    class Pembayaran {
        +int id
        +int pemeriksaanId
        +int kasirId
        +float biayaJasa
        +float biayaObat
        +float totalBiaya
        +string metodeBayar
        +string statusBayar
        +datetime tanggalBayar
        +hitungTotal(float biayaJasa, float biayaObat) float
        +cetakNota(Pembayaran pembayaran) Response
    }

    Person <|-- UserProfile
    Person <|-- DokterProfile
    Person <|-- PemilikProfile

    PemilikProfile "1" o-- "1..*" Hewan : memiliki
    DokterProfile "1" -- "0..*" Antrean : menangani
    Hewan "1" -- "0..*" Antrean : mendaftar
    Antrean "1" -- "0..1" Pemeriksaan : menghasilkan
    Pemeriksaan "1" -- "0..1" Pembayaran : ditagihkan
    UserProfile "1" -- "0..*" Pembayaran : memproses
    CetakNota <|.. Pembayaran : implements
```

---

## 📁 Struktur Folder Laravel 13 (Target Pengembangan)

```text
Tubes-PBO-Sahabat-Sejati/
├── app/
│   ├── Contracts/
│   │   └── CetakNota.php                  # Interface cetak nota PDF
│   ├── Domain/
│   │   ├── Person.php                     # Abstract class Person (OOP)
│   │   ├── UserProfile.php                # Extends Person
│   │   ├── DokterProfile.php              # Extends Person
│   │   └── PemilikProfile.php             # Extends Person
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── DokterController.php
│   │   │   │   └── LaporanController.php
│   │   │   ├── Resepsionis/
│   │   │   │   ├── PemilikController.php
│   │   │   │   ├── HewanController.php
│   │   │   │   └── AntreanController.php
│   │   │   ├── Dokter/
│   │   │   │   └── PemeriksaanController.php
│   │   │   └── Kasir/
│   │   │       └── PembayaranController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php         # RBAC per role
│   └── Models/
│       ├── User.php
│       ├── Dokter.php
│       ├── Pemilik.php
│       ├── Hewan.php
│       ├── Antrean.php
│       ├── Pemeriksaan.php
│       └── Pembayaran.php                 # Implements CetakNota
├── database/
│   ├── migrations/                        # 7 tabel sesuai ERD
│   └── seeders/                           # Dummy data 4 role & data awal
├── resources/
│   └── views/
│       ├── layouts/app.blade.php          # Sidebar + Header (Clinical Teal)
│       ├── auth/login.blade.php
│       ├── admin/                         # dashboard, users, dokters, laporan
│       ├── resepsionis/                   # pemiliks, hewans, antreans
│       ├── dokter/                        # antrean, pemeriksaan, riwayat
│       └── kasir/                         # pembayaran, nota-pdf
├── routes/
│   └── web.php
└── README.md
```

---

## 🤝 Pembagian Tugas 3 Anggota

| Anggota | Tanggung Jawab File & Fitur |
| :--- | :--- |
| **1. Malika Alya Fauziahaty** | • **Auth & RBAC:** `AuthController`, `RoleMiddleware`, `login.blade.php`<br>• **Layout:** `layouts/app.blade.php` (Sidebar + Palet Clinical Teal)<br>• **OOP Domain:** `Person`, `UserProfile`, `DokterProfile`<br>• **Admin:** `DashboardController`, `UserController`, `DokterController`, `LaporanController` + views `admin/*` |
| **2. Mochamad Ilmi Fasya Ar-Raffi** | • **Database:** Migrations & Seeders untuk seluruh 7 tabel<br>• **OOP Domain & Model:** `PemilikProfile`, `Pemilik`, `Hewan`, `Antrean`<br>• **Resepsionis:** `PemilikController`, `HewanController`, `AntreanController` + views `resepsionis/*` |
| **3. Andi Muhammad Nugua** | • **Contract & Model:** `CetakNota`, `Pemeriksaan`, `Pembayaran` (`hitungTotal`)<br>• **Dokter:** `PemeriksaanController` (antrean dokter, riwayat medis, form pemeriksaan) + views `dokter/*`<br>• **Kasir:** `PembayaranController` (pembayaran & cetak nota PDF) + views `kasir/*` |

---

## 🛠️ Cara Menjalankan Project Laravel Lokal

1. Clone repository dan masuk ke folder proyek:
   ```bash
   git clone git@github.com:ayaaaaa10/Tubes-PBO-Sahabat-Sejati.git
   cd Tubes-PBO-Sahabat-Sejati
   ```
2. Install dependency PHP & JS:
   ```bash
   composer install
   npm install
   ```
3. Salin `.env` dan generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Jalankan migrasi database:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server pengembangan:
   ```bash
   php artisan serve
   npm run dev
   ```
