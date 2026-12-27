# 🐾 Sistem Informasi Operasional Klinik Hewan — *Sahabat Sejati*

> **Tugas Besar Pemrograman Berbasis Objek (PBO) 2026/2027**  
> **Single Source of Truth (SSOT) — Pasca Evaluasi Dosen.**  
> Seluruh rancangan **Use Case, ERD, Class Diagram (lengkap dengan lokasi file kode & entitas), Warna UI, Arsitektur Laravel 13, dan Pembagian Tugas** di dokumen ini sudah direvisi sesuai masukan dosen.

---

## 👥 Anggota Kelompok

| No | Nama Lengkap | Branch Tugas | Fokus Modul |
| :-: | :--- | :--- | :--- |
| **1** | **Malika Alya Fauziahaty** | `feat/malika-admin` | Auth & RBAC, Layout Blade + Tailwind, Modul Admin (**Semua Fitur Kelola**: User, Admin, Dokter, Resepsionis, Kasir, Pasien, Antrean, Laporan) |
| **2** | **Mochamad Ilmi Fasya Ar-Raffi** | `feat/ilmi-resepsionis` | Database Migrations & Seeders (10 Tabel), Modul Resepsionis (Kelola Pemilik, Kelola Hewan/Pasien, Daftarkan Antrean) |
| **3** | **Andi Muhammad Nugua** | `feat/nugua-dokter-kasir` | Modul Dokter (Antrean Dokter, Rekam Medis, Pemeriksaan), Modul Kasir (Pembayaran, Cetak Nota PDF) |

---

## 📌 Gambaran Umum & Tech Stack

Aplikasi **Klinik Hewan Sahabat Sejati** adalah aplikasi internal klinik hewan berbasis **Laravel 13 (PHP 8.4)** untuk mengelola operasional harian klinik secara lokal.

### Tech Stack
- **Backend Framework:** Laravel `v13.x` (`laravel/framework v13.49.0`)
- **Bahasa:** PHP `8.4+` (OOP penuh: Inheritance, Polymorphism, Encapsulation, Association, Interface)
- **Frontend:** Blade Templates + Tailwind CSS (via Vite)
- **Database:** SQLite / MySQL / MariaDB via Eloquent ORM & Migrations (serta ekspor `.sql` untuk pengumpulan)
- **PDF Export:** `barryvdh/laravel-dompdf` (untuk `CetakNota`)

### Batasan Lingkup (Scope)
- **Lingkup Lokal / Internal:** Pasien (pemilik hewan) **tidak** dapat mendaftar atau login sendiri. Seluruh data dicatat oleh staf internal klinik.
- **4 Aktor Internal (masing-masing memiliki Entitas & ID sendiri):**
  1. **Admin (`id_admin`):** Super-pengelola yang dapat mengakses **seluruh fitur Kelola** (Kelola User, Dokter, Resepsionis, Kasir, Pemilik/Pasien, Antrean, serta Laporan). *(Catatan revisi: Use Case "Lihat Dashboard" dihapus sesuai evaluasi dosen).*
  2. **Resepsionis (`id_resepsionis`):** Mengelola data pemilik & profil hewan (pasien), serta mendaftarkan pasien ke antrean harian (tercatat `id_resepsionis` yang melayani).
  3. **Dokter (`id_dokter`):** Melihat daftar antrean pasien yang ditujukan kepadanya, melihat riwayat rekam medis hewan, dan mengisi hasil pemeriksaan.
  4. **Kasir (`id_kasir`):** Memproses pembayaran dari hasil pemeriksaan (tercatat `id_kasir` yang melayani), menghitung `biaya_jasa` + `biaya_obat`, dan mencetak nota PDF.

---

## 🔄 Alur Bisnis End-to-End (Kontrak Antar-Modul)

```text
[1. Resepsionis (id_resepsionis)]        [2. Dokter (id_dokter)]                  [3. Kasir (id_kasir)]
Kelola Pemilik (id_pemilik)              Buka Antrean (status: menunggu)          Lihat Pemeriksaan belum lunas
& Hewan/Pasien (id_hewan)                        │                                        │
        │                                        ▼                                        ▼
        ▼                                Klik "Periksa"                           Input biaya_jasa & biaya_obat
Buat Antrean (id_antrean)                (Antrean -> 'diperiksa')                 Panggil hitungTotal(...)
(simpan id_hewan, id_dokter,                     │                                        │
 id_resepsionis, status='menunggu')              ▼                                        ▼
                                         Cek Riwayat Medis (id_hewan)             Simpan Pembayaran (id_pembayaran)
                                         Simpan Pemeriksaan (id_pemeriksaan)      (simpan id_pemeriksaan, id_kasir,
                                         (Antrean -> 'selesai')                    status_bayar = 'lunas')
                                                                                          │
                                                                                          ▼
                                                                                  [Opsional] Cetak Nota PDF
```

---

## ✅ Kepatuhan Ketentuan Tugas Besar PBO 2026/2027

| No | Ketentuan Wajib | Status & Implementasi |
| :-: | :--- | :--- |
| **1** | **Kelompok maksimal 3 orang** | ✅ 3 anggota (Malika, Ilmi, Nugua) |
| **2** | **Topik unik di kelas** | ✅ Sistem Informasi Operasional Klinik Hewan (*Sahabat Sejati*) |
| **3** | **Prinsip PBO: Enkapsulasi** | ✅ Properti `protected`/`private` + getter/setter & method terenkapsulasi di Model/Service |
| **4** | **Prinsip PBO: Pewarisan (*Inheritance*)** | ✅ `User` menjadi **parent class** yang mewariskan atribut & autentikasi ke `Admin`, `Resepsionis`, `Dokter`, dan `Kasir` *(kelas `Person` dihapus)* |
| **5** | **Prinsip PBO: Polimorfisme** | ✅ **Overriding:** `tampilInfo(): string` pada `User`, `Admin`, `Resepsionis`, `Dokter`, `Kasir`<br>✅ **Fleksibilitas/Overloading:** `hitungTotal(float $biayaJasa, float $biayaObat = 0)` pada `Pembayaran` |
| **6** | **Prinsip PBO: Asosiasi** | ✅ Relasi antar entitas dengan ID spesifik (`id_admin`, `id_resepsionis`, `id_dokter`, `id_kasir`, `id_pemilik`, `id_hewan`, `id_antrean`, `id_pemeriksaan`, `id_pembayaran`) |
| **7** | **Prinsip PBO: Interface** | ✅ `App\Contracts\CetakNota` diimplementasikan oleh `App\Models\Pembayaran` / `PembayaranService` |
| **8** | **Minimal 3 Tabel & CRUD seluruh tabel** | ✅ **10 Tabel** dengan CRUD lengkap melalui Controller & Eloquent |
| **9** | **Menampilkan isi minimal 2 tabel** | ✅ Seluruh modul menampilkan data tabel ke UI Blade |
| **10** | **Pengumpulan (Dokumentasi, Archive, Laporan)** | ⚠️ **Catatan:** Aturan tertulis menyebutkan `.jar` (template Java); karena proyek ini menggunakan **Laravel 13**, pastikan konfirmasi ke dosen untuk pengumpulan source code Laravel + file `.sql` + dokumentasi PDF/DOCX + laporan sesuai outline |

---

## 🎨 Panduan Pewarnaan & UI (Tailwind CSS)

| Token | Nama | Hex | Class Tailwind | Penggunaan |
| :--- | :--- | :--- | :--- | :--- |
| `PRIMARY` | Clinical Teal | `#0F766E` | `bg-teal-700 text-white` | Sidebar, Header, Tombol utama (*Simpan*, *Daftar*, *Proses*) |
| `PRIMARY_DARK` | Deep Teal | `#115E59` | `hover:bg-teal-800` | Hover tombol utama, menu sidebar aktif |
| `PRIMARY_LIGHT` | Soft Mint | `#CCFBF1` | `bg-teal-100 text-teal-800` | Highlight baris tabel, aksen kartu |
| `SECONDARY` | Warm Amber | `#D97706` | `bg-amber-600 hover:bg-amber-700` | Tombol aksi sekunder (*Edit*, *Cetak Nota*) |
| `BG_APP` | Alabaster White | `#F8FAFC` | `bg-slate-50` | Background utama halaman |
| `BG_CARD` | Pure White | `#FFFFFF` | `bg-white` | Kartu, form input, container tabel |
| `BORDER` | Slate Border | `#CBD5E1` | `border-slate-300` | Garis tepi input, tabel, dan kartu |
| `TEXT_PRIMARY` | Charcoal Slate | `#1E293B` | `text-slate-800` | Judul halaman, isi tabel, teks utama |
| `TEXT_MUTED` | Cool Gray | `#64748B` | `text-slate-500` | Sub-judul, label sekunder |

### Warna Badge Status
- `menunggu` / `belum_lunas`: `bg-amber-100 text-amber-800` (`#FEF3C7` / `#B45309`)
- `diperiksa`: `bg-blue-100 text-blue-700` (`#DBEAFE` / `#1D4ED8`)
- `selesai` / `lunas`: `bg-green-100 text-green-700` (`#DCFCE7` / `#15803D`)
- `hapus` / `error`: `bg-red-100 text-red-700` (`#FEE2E2` / `#B91C1C`)

---

## 🎯 Use Case (Revisi Evaluasi Dosen)

> **Poin Revisi:**
> 1. **Lihat Dashboard** pada Admin **dihapus**, diganti agar **Admin dapat mengakses semua fitur Kelola** yang ada di sistem.
> 2. Aktor **Resepsionis** dan **Kasir** dipisah jelas dengan entitas/ID masing-masing.

| Kode | Use Case | Aktor | Deskripsi |
| :--- | :--- | :--- | :--- |
| **UC-01** | Login & Logout | Admin, Resepsionis, Dokter, Kasir | Autentikasi menggunakan akun `User` dan pengalihan sesuai role |
| **UC-02** | Kelola Akun User | Admin | CRUD akun login staf klinik (`users`) |
| **UC-03** | Kelola Data Admin | Admin | CRUD profil admin (`id_admin`) |
| **UC-04** | Kelola Data Dokter | Admin | CRUD data dokter (`id_dokter`), spesialisasi, dan jadwal praktik |
| **UC-05** | Kelola Data Resepsionis | Admin | CRUD data resepsionis (`id_resepsionis`) dan shift |
| **UC-06** | Kelola Data Kasir | Admin | CRUD data kasir (`id_kasir`) dan loket |
| **UC-07** | Kelola Data Pasien (Pemilik & Hewan) | Admin, Resepsionis | CRUD data pemilik (`id_pemilik`) dan profil hewan (`id_hewan`) |
| **UC-08** | Kelola Antrean | Admin, Resepsionis | Mendaftarkan hewan ke antrean (`id_antrean`), memilih `id_dokter`, memantau/mengubah status |
| **UC-09** | Lihat Antrean Dokter | Dokter | Melihat daftar antrean pasien yang ditujukan ke `id_dokter` terkait |
| **UC-10** | Kelola / Isi Pemeriksaan | Admin, Dokter | Mengisi keluhan, diagnosa, dan tindakan medis (`id_pemeriksaan`) (`<<include>>` UC-11) |
| **UC-11** | Lihat Riwayat Rekam Medis | Dokter | Melihat riwayat pemeriksaan sebelumnya berdasarkan `id_hewan` |
| **UC-12** | Kelola / Proses Pembayaran | Admin, Kasir | Menghitung `biaya_jasa` & `biaya_obat`, melunasi tagihan (`id_pembayaran`) |
| **UC-13** | Cetak Nota PDF | Kasir | Mencetak bukti pembayaran ke PDF (`<<extend>>` UC-12) |
| **UC-14** | Lihat Laporan Kunjungan & Transaksi | Admin | Rekap kunjungan pasien & pendapatan klinik per rentang tanggal |

```mermaid
flowchart LR
    Admin([👤 Admin])
    Resepsionis([👤 Resepsionis])
    Dokter([👤 Dokter])
    Kasir([👤 Kasir])

    subgraph Klinik_Hewan ["Sistem Informasi Klinik Hewan (Laravel 13)"]
        UC01["UC-01: Login & Logout"]
        UC02["UC-02: Kelola Akun User"]
        UC03["UC-03: Kelola Data Admin"]
        UC04["UC-04: Kelola Data Dokter"]
        UC05["UC-05: Kelola Data Resepsionis"]
        UC06["UC-06: Kelola Data Kasir"]
        UC07["UC-07: Kelola Data Pasien (Pemilik & Hewan)"]
        UC08["UC-08: Kelola Antrean"]
        UC09["UC-09: Lihat Antrean Dokter"]
        UC10["UC-10: Kelola / Isi Pemeriksaan"]
        UC11["UC-11: Lihat Riwayat Rekam Medis"]
        UC12["UC-12: Kelola / Proses Pembayaran"]
        UC13["UC-13: Cetak Nota PDF"]
        UC14["UC-14: Lihat Laporan"]
    end

    Admin --> UC01
    Admin --> UC02
    Admin --> UC03
    Admin --> UC04
    Admin --> UC05
    Admin --> UC06
    Admin --> UC07
    Admin --> UC08
    Admin --> UC10
    Admin --> UC12
    Admin --> UC14

    Resepsionis --> UC01
    Resepsionis --> UC07
    Resepsionis --> UC08

    Dokter --> UC01
    Dokter --> UC09
    Dokter --> UC10
    UC10 -. "<<include>>" .-> UC11

    Kasir --> UC01
    Kasir --> UC12
    UC13 -. "<<extend>>" .-> UC12
```

---

## 🗄️ Entity Relationship Diagram (ERD — Revisi ID Spesifik per Entitas)

> **Poin Revisi:**
> - Kelas/tabel `Person` dihapus dan digantikan oleh `users` (`id_user`) yang memiliki relasi 1-to-1 ke tabel peran masing-masing: `admins` (`id_admin`), `resepsionis` (`id_resepsionis`), `dokters` (`id_dokter`), dan `kasirs` (`id_kasir`).
> - Seluruh transaksi menggunakan **ID spesifik peran/entitas**: `antreans` memakai `id_hewan`, `id_dokter`, `id_resepsionis`; `pemeriksaans` memakai `id_antrean`, `id_hewan`, `id_dokter`; `pembayarans` memakai `id_pemeriksaan`, `id_kasir`.

```mermaid
erDiagram
    users {
        bigint id_user PK "AUTO_INCREMENT"
        string username UK "NOT NULL"
        string password "NOT NULL"
        string nama "NOT NULL"
        string no_hp "NOT NULL"
        enum role "admin | resepsionis | dokter | kasir"
        timestamps created_at_updated_at
    }

    admins {
        bigint id_admin PK "AUTO_INCREMENT"
        bigint id_user FK "UNIQUE, NOT NULL -> users.id_user"
        string jabatan "NOT NULL"
        timestamps created_at_updated_at
    }

    resepsionis {
        bigint id_resepsionis PK "AUTO_INCREMENT"
        bigint id_user FK "UNIQUE, NOT NULL -> users.id_user"
        string shift "Pagi | Siang | Sore"
        timestamps created_at_updated_at
    }

    dokters {
        bigint id_dokter PK "AUTO_INCREMENT"
        bigint id_user FK "UNIQUE, NOT NULL -> users.id_user"
        string spesialisasi "NOT NULL"
        string jadwal_praktik "NOT NULL"
        timestamps created_at_updated_at
    }

    kasirs {
        bigint id_kasir PK "AUTO_INCREMENT"
        bigint id_user FK "UNIQUE, NOT NULL -> users.id_user"
        string loket "Loket 1 | Loket 2"
        timestamps created_at_updated_at
    }

    pemiliks {
        bigint id_pemilik PK "AUTO_INCREMENT"
        string nama_pemilik "NOT NULL"
        string no_hp "NOT NULL"
        text alamat "NOT NULL"
        timestamps created_at_updated_at
    }

    hewans {
        bigint id_hewan PK "AUTO_INCREMENT"
        bigint id_pemilik FK "NOT NULL -> pemiliks.id_pemilik"
        string nama_hewan "NOT NULL"
        string jenis_hewan "NOT NULL"
        string ras "NOT NULL"
        int umur "NOT NULL"
        enum jenis_kelamin "Jantan | Betina"
        decimal berat_badan "DECIMAL(5,2)"
        timestamps created_at_updated_at
    }

    antreans {
        bigint id_antrean PK "AUTO_INCREMENT"
        bigint id_hewan FK "NOT NULL -> hewans.id_hewan"
        bigint id_dokter FK "NOT NULL -> dokters.id_dokter"
        bigint id_resepsionis FK "NOT NULL -> resepsionis.id_resepsionis"
        int nomor_antrean "NOT NULL"
        date tanggal_kunjungan "NOT NULL"
        enum status "menunggu | diperiksa | selesai"
        timestamps created_at_updated_at
    }

    pemeriksaans {
        bigint id_pemeriksaan PK "AUTO_INCREMENT"
        bigint id_antrean FK "UNIQUE, NOT NULL -> antreans.id_antrean"
        bigint id_hewan FK "NOT NULL -> hewans.id_hewan"
        bigint id_dokter FK "NOT NULL -> dokters.id_dokter"
        text keluhan "NOT NULL"
        text diagnosa "NOT NULL"
        text tindakan_medis "NOT NULL"
        date tanggal_periksa "NOT NULL"
        timestamps created_at_updated_at
    }

    pembayarans {
        bigint id_pembayaran PK "AUTO_INCREMENT"
        bigint id_pemeriksaan FK "UNIQUE, NOT NULL -> pemeriksaans.id_pemeriksaan"
        bigint id_kasir FK "NOT NULL -> kasirs.id_kasir"
        decimal biaya_jasa "DECIMAL(12,2)"
        decimal biaya_obat "DECIMAL(12,2) DEFAULT 0"
        decimal total_biaya "DECIMAL(12,2)"
        enum metode_bayar "Tunai | QRIS | Transfer | Debit"
        enum status_bayar "belum_lunas | lunas"
        datetime tanggal_bayar "NULLABLE"
        timestamps created_at_updated_at
    }

    users ||--o| admins : "akun admin"
    users ||--o| resepsionis : "akun resepsionis"
    users ||--o| dokters : "akun dokter"
    users ||--o| kasirs : "akun kasir"

    pemiliks ||--|{ hewans : "memiliki"
    hewans ||--o{ antreans : "didaftarkan"
    dokters ||--o{ antreans : "tujuan periksa"
    resepsionis ||--o{ antreans : "mendaftarkan"

    antreans ||--o| pemeriksaans : "menghasilkan"
    hewans ||--o{ pemeriksaans : "riwayat medis"
    dokters ||--o{ pemeriksaans : "memeriksa"

    pemeriksaans ||--o| pembayarans : "ditagihkan"
    kasirs ||--o{ pembayarans : "memproses"
```

---

## 🧩 Class Diagram (Lokasi Kode & Entitas)

> **Poin Revisi:** Setiap kelas di Class Diagram mencantumkan **stereotype & path file kode** (`app/Models/`, `app/Contracts/`, `app/Http/Controllers/`) sehingga jelas mana **Entitas**, mana **Interface**, dan mana **Controller/Service**. `Person` dihapus dan `User` menjadi parent class untuk `Admin`, `Resepsionis`, `Dokter`, dan `Kasir`.

```mermaid
classDiagram
    namespace Layer_Entitas_Models {
        class User {
            <<Entity | app/Models/User.php>>
            #int id_user
            #string username
            #string password
            #string nama
            #string no_hp
            #string role
            +login(string username, string password) bool
            +logout() void
            +tampilInfo() string
        }

        class Admin {
            <<Entity | app/Models/Admin.php>>
            -int id_admin
            -int id_user
            -string jabatan
            +tampilInfo() string
        }

        class Resepsionis {
            <<Entity | app/Models/Resepsionis.php>>
            -int id_resepsionis
            -int id_user
            -string shift
            +tampilInfo() string
        }

        class Dokter {
            <<Entity | app/Models/Dokter.php>>
            -int id_dokter
            -int id_user
            -string spesialisasi
            -string jadwal_praktik
            +aturJadwal(string jadwal) void
            +tampilInfo() string
        }

        class Kasir {
            <<Entity | app/Models/Kasir.php>>
            -int id_kasir
            -int id_user
            -string loket
            +tampilInfo() string
        }

        class Pemilik {
            <<Entity | app/Models/Pemilik.php>>
            -int id_pemilik
            -string nama_pemilik
            -string no_hp
            -string alamat
            +hewans() HasMany
        }

        class Hewan {
            <<Entity | app/Models/Hewan.php>>
            -int id_hewan
            -int id_pemilik
            -string nama_hewan
            -string jenis_hewan
            -string ras
            -int umur
            -string jenis_kelamin
            -float berat_badan
            +pemilik() BelongsTo
            +pemeriksaans() HasMany
        }

        class Antrean {
            <<Entity | app/Models/Antrean.php>>
            -int id_antrean
            -int id_hewan
            -int id_dokter
            -int id_resepsionis
            -int nomor_antrean
            -date tanggal_kunjungan
            -string status
            +ubahStatus(string status) void
        }

        class Pemeriksaan {
            <<Entity | app/Models/Pemeriksaan.php>>
            -int id_pemeriksaan
            -int id_antrean
            -int id_hewan
            -int id_dokter
            -string keluhan
            -string diagnosa
            -string tindakan_medis
            -date tanggal_periksa
        }

        class Pembayaran {
            <<Entity | app/Models/Pembayaran.php>>
            -int id_pembayaran
            -int id_pemeriksaan
            -int id_kasir
            -float biaya_jasa
            -float biaya_obat
            -float total_biaya
            -string metode_bayar
            -string status_bayar
            -datetime tanggal_bayar
            +hitungTotal(float biayaJasa, float biayaObat) float
            +cetakNota(Pembayaran p) Response
        }
    }

    namespace Layer_Kontrak_Interface {
        class CetakNota {
            <<Interface | app/Contracts/CetakNota.php>>
            +cetakNota(Pembayaran p) Response
        }
    }

    namespace Layer_Aplikasi_Controllers {
        class AuthController {
            <<Controller | app/Http/Controllers/AuthController.php>>
            +showLogin() View
            +login(Request r) RedirectResponse
            +logout(Request r) RedirectResponse
        }

        class AdminKelolaController {
            <<Controller | app/Http/Controllers/Admin/>>
            +UserController
            +DokterController
            +ResepsionisController
            +KasirController
            +LaporanController
        }

        class ResepsionisController {
            <<Controller | app/Http/Controllers/Resepsionis/>>
            +PemilikController
            +HewanController
            +AntreanController
        }

        class DokterPemeriksaanController {
            <<Controller | app/Http/Controllers/Dokter/PemeriksaanController.php>>
            +indexAntrean() View
            +riwayatHewan(int id_hewan) View
            +storePemeriksaan(Request r) RedirectResponse
        }

        class KasirPembayaranController {
            <<Controller | app/Http/Controllers/Kasir/PembayaranController.php>>
            +indexTagihan() View
            +prosesBayar(Request r) RedirectResponse
            +cetakNota(int id_pembayaran) Response
        }
    }

    User <|-- Admin : extends
    User <|-- Resepsionis : extends
    User <|-- Dokter : extends
    User <|-- Kasir : extends

    Pemilik "1" o-- "1..*" Hewan : memiliki
    Resepsionis "1" -- "0..*" Antrean : mendaftarkan
    Dokter "1" -- "0..*" Antrean : menangani
    Hewan "1" -- "0..*" Antrean : terdaftar

    Antrean "1" -- "0..1" Pemeriksaan : menghasilkan
    Dokter "1" -- "0..*" Pemeriksaan : memeriksa
    Hewan "1" -- "0..*" Pemeriksaan : riwayat medis

    Pemeriksaan "1" -- "0..1" Pembayaran : ditagihkan
    Kasir "1" -- "0..*" Pembayaran : memproses
    CetakNota <|.. Pembayaran : implements

    AuthController ..> User : uses
    AdminKelolaController ..> User : manages
    AdminKelolaController ..> Dokter : manages
    AdminKelolaController ..> Resepsionis : manages
    AdminKelolaController ..> Kasir : manages
    ResepsionisController ..> Pemilik : manages
    ResepsionisController ..> Hewan : manages
    ResepsionisController ..> Antrean : manages
    DokterPemeriksaanController ..> Pemeriksaan : manages
    KasirPembayaranController ..> Pembayaran : manages
```

---

## 📁 Struktur Folder Proyek (Laravel 13)

```text
Tubes-PBO-Sahabat-Sejati/
├── app/
│   ├── Contracts/
│   │   └── CetakNota.php                       # Interface cetak nota PDF
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── Admin/
│   │   │   │   ├── UserController.php
│   │   │   │   ├── AdminController.php
│   │   │   │   ├── DokterController.php
│   │   │   │   ├── ResepsionisController.php
│   │   │   │   ├── KasirController.php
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
│   │       └── RoleMiddleware.php              # RBAC per role
│   └── Models/                                 # Layer Entitas (OOP + Eloquent)
│       ├── User.php                            # Parent class (Admin, Resepsionis, Dokter, Kasir)
│       ├── Admin.php                           # id_admin
│       ├── Resepsionis.php                     # id_resepsionis
│       ├── Dokter.php                          # id_dokter
│       ├── Kasir.php                           # id_kasir
│       ├── Pemilik.php                         # id_pemilik
│       ├── Hewan.php                           # id_hewan
│       ├── Antrean.php                         # id_antrean
│       ├── Pemeriksaan.php                     # id_pemeriksaan
│       └── Pembayaran.php                      # id_pembayaran (implements CetakNota)
├── database/
│   ├── migrations/                             # 10 tabel sesuai ERD
│   └── seeders/                                # Dummy data 4 role & data awal
├── resources/
│   └── views/
│       ├── layouts/app.blade.php               # Sidebar + Header (Clinical Teal)
│       ├── auth/login.blade.php
│       ├── admin/                              # kelola users, admin, dokter, resepsionis, kasir, laporan
│       ├── resepsionis/                        # kelola pemilik, hewan, antrean
│       ├── dokter/                             # antrean dokter, pemeriksaan, riwayat medis
│       └── kasir/                              # tagihan pembayaran, nota-pdf
├── routes/
│   └── web.php
└── README.md
```

---

## 🤝 Pembagian Tugas 3 Anggota

| Anggota | Tanggung Jawab File & Fitur |
| :--- | :--- |
| **1. Malika Alya Fauziahaty** | • **Auth & RBAC:** `AuthController`, `RoleMiddleware`, `login.blade.php`, `layouts/app.blade.php`<br>• **Entitas OOP:** `User` (parent), `Admin`, `Dokter`<br>• **Controller & Views Admin (Semua Kelola):** `UserController`, `AdminController`, `DokterController`, `ResepsionisController`, `KasirController`, `LaporanController` + views `admin/*` |
| **2. Mochamad Ilmi Fasya Ar-Raffi** | • **Database:** Migrations & Seeders untuk **10 tabel** sesuai ERD (`id_user`, `id_admin`, `id_resepsionis`, `id_dokter`, `id_kasir`, `id_pemilik`, `id_hewan`, `id_antrean`, `id_pemeriksaan`, `id_pembayaran`)<br>• **Entitas OOP:** `Resepsionis`, `Pemilik`, `Hewan`, `Antrean`<br>• **Controller & Views Resepsionis:** `PemilikController`, `HewanController`, `AntreanController` + views `resepsionis/*` |
| **3. Andi Muhammad Nugua** | • **Contract & Entitas OOP:** `CetakNota`, `Kasir`, `Pemeriksaan`, `Pembayaran` (`hitungTotal`)<br>• **Controller & Views Dokter:** `PemeriksaanController` (antrean `id_dokter`, riwayat medis `id_hewan`, form pemeriksaan) + views `dokter/*`<br>• **Controller & Views Kasir:** `PembayaranController` (tagihan, proses bayar `id_kasir`, cetak nota PDF) + views `kasir/*` |

---

## 🛠️ Cara Menjalankan Project Laravel Lokal

```bash
git clone git@github.com:ayaaaaa10/Tubes-PBO-Sahabat-Sejati.git
cd Tubes-PBO-Sahabat-Sejati
git checkout feat/laravel-setup
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
