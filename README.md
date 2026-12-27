# 🐾 Sistem Informasi Operasional Klinik Hewan — *Sahabat Sejati*

> **Tugas Besar Pemrograman Berbasis Objek (PBO) 2026/2027**  
> **Single Source of Truth (SSOT) — Revisi Final Sesuai Evaluasi Dosen.**  
> Setiap entitas aktor (`Admin`, `Resepsionis`, `Dokter`, `Kasir`) **dipisah tabel dan ID-nya masing-masing** (tanpa tabel `users` gabungan dan tanpa kelas `Person`). Seluruh **Use Case, ERD, Class Diagram (lengkap dengan lokasi file kode & entitas), Prinsip PBO, dan Pembagian Tugas** disusun agar 100% bisa ditunjukkan langsung di dalam kode Laravel 13.

---

## 👥 Anggota Kelompok

| No | Nama Lengkap | Branch Tugas | Fokus Modul |
| :-: | :--- | :--- | :--- |
| **1** | **Malika Alya Fauziahaty** | `feat/malika-admin` | Layout Blade + Tailwind (Clinical Teal), CRUD Master Staf Admin (`Admin`, `Dokter`, `Resepsionis`, `Kasir`) |
| **2** | **Mochamad Ilmi Fasya Ar-Raffi** | `feat/ilmi-resepsionis` | Entitas `Pemilik`, `Hewan`, `Antrean` & Modul Resepsionis (CRUD Pemilik, Hewan/Pasien, Antrean Harian) |
| **3** | **Andi Muhammad Nugua** | `feat/nugua-core-transaksi` | **Core & Fitur Kompleks:** 9 Migrations & Seeders, Multi-Guard Auth (4 Role) & RBAC, OOP Base & Interface (`PegawaiKlinik`, `CetakNota`), Modul Dokter (Rekam Medis & Pemeriksaan), Modul Kasir (Pembayaran & PDF Nota), serta Laporan & Kelola Transaksi Admin |

---

## 📌 Gambaran Umum & Tech Stack

Aplikasi **Klinik Hewan Sahabat Sejati** adalah aplikasi web internal klinik hewan berbasis **Laravel 13 (PHP 8.4)** untuk mengelola operasional harian klinik secara lokal.

### Tech Stack
- **Backend Framework:** Laravel `v13.x` (`laravel/framework v13.49.0`)
- **Bahasa:** PHP `8.4+`
- **Frontend:** Blade Templates + Tailwind CSS (Vite)
- **Database:** SQLite (lokal) / MySQL / MariaDB via Eloquent ORM & Migrations (serta ekspor `.sql` untuk pengumpulan)
- **PDF Export:** `barryvdh/laravel-dompdf` (untuk implementasi `CetakNota`)

### Batasan Lingkup (Scope)
- **Lingkup Lokal / Internal:** Pasien (pemilik hewan) **tidak** dapat mendaftar atau login sendiri. Seluruh transaksi dicatat oleh staf internal klinik.
- **4 Aktor Internal (Tabel & ID Terpisah):**
  1. **Admin (`id_admin`):** Mengelola seluruh data master & operasional (**Semua Fitur Kelola**: Admin, Dokter, Resepsionis, Kasir, Pemilik, Hewan, Antrean, Pemeriksaan, Pembayaran) serta Laporan Kunjungan & Pendapatan. *(Lihat Dashboard dihapus sesuai evaluasi dosen).*
  2. **Resepsionis (`id_resepsionis`):** Mengelola data pemilik (`id_pemilik`) dan profil hewan (`id_hewan`), serta mendaftarkan & memantau antrean harian (`id_antrean`).
  3. **Dokter (`id_dokter`):** Melihat daftar antrean pasien yang ditujukan ke `id_dokter`-nya, melihat riwayat rekam medis `id_hewan`, dan mengisi pemeriksaan (`id_pemeriksaan`).
  4. **Kasir (`id_kasir`):** Melihat tagihan dari pemeriksaan yang selesai, menghitung biaya jasa & obat, memproses pembayaran (`id_pembayaran`), dan mencetak nota PDF.

---

## ✅ Pemetaan Prinsip PBO di Kode Program (Wajib Terlihat di Codingan)

| Prinsip PBO | Lokasi File di Codingan | Penjelasan Implementasi Nyata |
| :--- | :--- | :--- |
| **1. Enkapsulasi** | `app/Models/*.php`, `app/Services/PembayaranService.php` | Properti bisnis dan validasi dibungkus dengan visibility `protected`/`private` serta diakses lewat method getter/setter (misal `setBeratBadan()`, `ubahStatus()`, `hitungTotal()`). |
| **2. Pewarisan (*Inheritance*)** | `app/Models/Base/PegawaiKlinik.php` → `Admin.php`, `Resepsionis.php`, `Dokter.php`, `Kasir.php` | `abstract class PegawaiKlinik extends Authenticatable` menjadi parent class yang mewariskan atribut login (`username`, `password`, `no_hp`) dan perilaku dasar ke `Admin`, `Resepsionis`, `Dokter`, dan `Kasir`. |
| **3. Polimorfisme (*Polymorphism*)** | `PegawaiKlinik::tampilInfo()`, `PegawaiKlinik::getDashboardRoute()`, dan `Pembayaran::hitungTotal()` | • **Method Overriding:** `Admin`, `Resepsionis`, `Dokter`, dan `Kasir` meng-override `tampilInfo(): string` & `getDashboardRoute(): string` dengan output sesuai perannya.<br>• **Overloading / Variasi Parameter:** `Pembayaran::hitungTotal(float $biayaJasa, float $biayaObat = 0)` dapat dipanggil dengan 1 argumen (jasa saja) atau 2 argumen (jasa + obat). |
| **4. Asosiasi / Agregasi** | `app/Models/*.php` (Relasi Eloquent) | `Pemilik` (`1`) — (`1..*`) `Hewan`; `Resepsionis` (`1`) — (`0..*`) `Antrean`; `Dokter` (`1`) — (`0..*`) `Antrean`; `Hewan` (`1`) — (`0..*`) `Antrean`; `Antrean` (`1`) — (`0..1`) `Pemeriksaan`; `Pemeriksaan` (`1`) — (`0..1`) `Pembayaran`; `Kasir` (`1`) — (`0..*`) `Pembayaran`. |
| **5. Interface** | `app/Contracts/CetakNota.php` → `app/Models/Pembayaran.php` | `interface CetakNota` mendefinisikan kontrak `cetakNota(): Response`, dan diimplementasikan oleh kelas `Pembayaran` (`implements CetakNota`). |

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

## 🎯 Use Case Lengkap (Revisi Evaluasi Dosen)

> **Catatan Revisi:**
> - **Lihat Dashboard** pada Admin **dihapus**.
> - Admin memiliki akses ke **semua fitur Kelola** (Admin, Dokter, Resepsionis, Kasir, Pemilik, Hewan, Antrean, Pemeriksaan, Pembayaran) serta Laporan.
> - Setiap aktor staf (**Admin, Resepsionis, Dokter, Kasir**) berdiri sebagai entitas & tabel terpisah dengan ID masing-masing.

| Kode | Use Case | Aktor | Ringkasan Alur |
| :--- | :--- | :--- | :--- |
| **UC-01** | Login | Admin, Resepsionis, Dokter, Kasir | Login menggunakan `username` & `password`; sistem mengecek tabel masing-masing peran (multi-guard) |
| **UC-02** | Logout | Admin, Resepsionis, Dokter, Kasir | Mengakhiri sesi pengguna aktif dan kembali ke halaman login |
| **UC-03** | Kelola Data Admin | Admin | Tambah, Lihat, Ubah, Hapus data pada tabel `admins` (`id_admin`) |
| **UC-04** | Kelola Data Dokter | Admin | Tambah, Lihat, Ubah, Hapus data pada tabel `dokters` (`id_dokter`, spesialisasi, jadwal praktik) |
| **UC-05** | Kelola Data Resepsionis | Admin | Tambah, Lihat, Ubah, Hapus data pada tabel `resepsionis` (`id_resepsionis`, shift) |
| **UC-06** | Kelola Data Kasir | Admin | Tambah, Lihat, Ubah, Hapus data pada tabel `kasirs` (`id_kasir`, loket) |
| **UC-07** | Kelola Data Pemilik | Admin, Resepsionis | Tambah, Lihat, Ubah, Hapus data pemilik hewan (`id_pemilik`) |
| **UC-08** | Kelola Data Hewan (Pasien) | Admin, Resepsionis | Tambah, Lihat, Ubah, Hapus profil hewan peliharaan (`id_hewan`) yang terhubung ke `id_pemilik` |
| **UC-09** | Kelola Antrean Harian | Admin, Resepsionis | Mendaftarkan `id_hewan` ke `id_dokter` (mencatat `id_resepsionis`), penomoran otomatis harian, pantau/ubah/hapus antrean |
| **UC-10** | Kelola Data Pemeriksaan | Admin | Melihat, mengubah, atau menghapus data transaksi pemeriksaan klinik (`id_pemeriksaan`) |
| **UC-11** | Kelola Data Pembayaran | Admin | Melihat, mengubah, atau menghapus data transaksi pembayaran (`id_pembayaran`) |
| **UC-12** | Lihat Laporan Kunjungan & Pendapatan | Admin | Menampilkan rekap kunjungan pasien & total pendapatan klinik berdasarkan filter tanggal |
| **UC-13** | Lihat Antrean Dokter | Dokter | Melihat daftar antrean pasien hari ini khusus untuk `id_dokter` yang sedang login |
| **UC-14** | Lihat Riwayat Rekam Medis | Dokter | Melihat riwayat pemeriksaan sebelumnya berdasarkan `id_hewan` |
| **UC-15** | Isi Form Pemeriksaan | Dokter | Mengisi keluhan, diagnosa, tindakan medis, dan catatan obat (`<<include>>` UC-14), lalu mengubah status antrean menjadi `selesai` |
| **UC-16** | Lihat Daftar Tagihan | Kasir | Melihat daftar pemeriksaan yang sudah `selesai` dan belum berstatus `lunas` |
| **UC-17** | Proses Pembayaran | Kasir | Input `biaya_jasa` & `biaya_obat`, hitung total via `hitungTotal()`, pilih metode bayar, simpan dengan `id_kasir` dan status `lunas` |
| **UC-18** | Cetak Nota PDF | Kasir | Mencetak bukti pembayaran resmi ke format PDF via `CetakNota` (`<<extend>>` UC-17) |

```mermaid
flowchart LR
    Admin([👤 Admin])
    Resepsionis([👤 Resepsionis])
    Dokter([👤 Dokter])
    Kasir([👤 Kasir])

    subgraph Sistem_Klinik_Hewan ["Sistem Informasi Operasional Klinik Hewan (Laravel 13)"]
        UC01["UC-01: Login (Multi-Guard)"]
        UC02["UC-02: Logout"]

        UC03["UC-03: Kelola Data Admin"]
        UC04["UC-04: Kelola Data Dokter"]
        UC05["UC-05: Kelola Data Resepsionis"]
        UC06["UC-06: Kelola Data Kasir"]
        UC07["UC-07: Kelola Data Pemilik"]
        UC08["UC-08: Kelola Data Hewan"]
        UC09["UC-09: Kelola Antrean"]
        UC10["UC-10: Kelola Data Pemeriksaan"]
        UC11["UC-11: Kelola Data Pembayaran"]
        UC12["UC-12: Lihat Laporan"]

        UC13["UC-13: Lihat Antrean Dokter"]
        UC14["UC-14: Lihat Riwayat Rekam Medis"]
        UC15["UC-15: Isi Form Pemeriksaan"]

        UC16["UC-16: Lihat Daftar Tagihan"]
        UC17["UC-17: Proses Pembayaran"]
        UC18["UC-18: Cetak Nota PDF"]
    end

    Admin --> UC01
    Admin --> UC02
    Admin --> UC03
    Admin --> UC04
    Admin --> UC05
    Admin --> UC06
    Admin --> UC07
    Admin --> UC08
    Admin --> UC09
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12

    Resepsionis --> UC01
    Resepsionis --> UC02
    Resepsionis --> UC07
    Resepsionis --> UC08
    Resepsionis --> UC09

    Dokter --> UC01
    Dokter --> UC02
    Dokter --> UC13
    Dokter --> UC15
    UC15 -. "<<include>>" .-> UC14

    Kasir --> UC01
    Kasir --> UC02
    Kasir --> UC16
    Kasir --> UC17
    UC18 -. "<<extend>>" .-> UC17
```

---

## 🗄️ Entity Relationship Diagram (ERD — 9 Tabel Terpisah per Entitas)

> **Catatan Revisi:**
> - **Tidak ada tabel `users` gabungan.** Setiap peran staf (`admins`, `resepsionis`, `dokters`, `kasirs`) punya tabel, kredensial login, atribut profil, dan Primary Key masing-masing (`id_admin`, `id_resepsionis`, `id_dokter`, `id_kasir`) sehingga saat Admin membuka menu Kelola Dokter/Resepsionis/Kasir/Admin, seluruh data langsung muncul dari tabelnya masing-masing.
> - Seluruh tabel transaksi memakai FK spesifik peran (`id_resepsionis`, `id_dokter`, `id_kasir`, `id_hewan`, `id_pemilik`, `id_antrean`, `id_pemeriksaan`).

```mermaid
erDiagram
    admins {
        bigint id_admin PK "AUTO_INCREMENT"
        string username UK "NOT NULL"
        string password "NOT NULL"
        string nama_admin "NOT NULL"
        string no_hp "NOT NULL"
        string jabatan "NOT NULL"
        timestamps created_at_updated_at
    }

    resepsionis {
        bigint id_resepsionis PK "AUTO_INCREMENT"
        string username UK "NOT NULL"
        string password "NOT NULL"
        string nama_resepsionis "NOT NULL"
        string no_hp "NOT NULL"
        enum shift "Pagi | Siang | Sore"
        timestamps created_at_updated_at
    }

    dokters {
        bigint id_dokter PK "AUTO_INCREMENT"
        string username UK "NOT NULL"
        string password "NOT NULL"
        string nama_dokter "NOT NULL"
        string no_hp "NOT NULL"
        string spesialisasi "NOT NULL"
        string jadwal_praktik "NOT NULL"
        timestamps created_at_updated_at
    }

    kasirs {
        bigint id_kasir PK "AUTO_INCREMENT"
        string username UK "NOT NULL"
        string password "NOT NULL"
        string nama_kasir "NOT NULL"
        string no_hp "NOT NULL"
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
        text catatan_obat "NULLABLE"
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

    pemiliks ||--|{ hewans : "memiliki"
    hewans ||--o{ antreans : "didaftarkan"
    dokters ||--o{ antreans : "tujuan periksa"
    resepsionis ||--o{ antreans : "mendaftarkan"

    antreans ||--o| pemeriksaans : "menghasilkan"
    hewans ||--o{ pemeriksaans : "riwayat medis"
    dokters ||--o{ pemeriksaans : "memeriksa"

    pemeriksaans ||--o| pembayarans : "ditagihkan"
    kasirs ||--o{ pembayarans : "memproses"

    admins ||..o{ dokters : "kelola"
    admins ||..o{ resepsionis : "kelola"
    admins ||..o{ kasirs : "kelola"
```

---

## 🧩 Class Diagram (Lokasi File Kode, Entitas & Prinsip PBO)

Class Diagram di bawah ini memetakan **persis** struktur class PHP di dalam folder `app/` Laravel sehingga setiap relasi, pewarisan, polimorfisme, enkapsulasi, dan interface bisa langsung ditunjukkan di codingan saat presentasi.

```mermaid
classDiagram
    namespace App_Contracts_Interface {
        class CetakNota {
            <<Interface>>
            +cetakNota() Response
        }
    }

    namespace App_Models_Base {
        class PegawaiKlinik {
            <<Abstract>>
            #string username
            #string password
            #string no_hp
            +getId()* int
            +getNama()* string
            +getNoHp() string
            +getRole()* string
            +tampilInfo()* string
            +getDashboardRoute()* string
        }
    }

    namespace App_Models_Entities {
        class Admin {
            <<Entity>>
            -int id_admin
            -string nama_admin
            -string jabatan
            +getId() int
            +getNama() string
            +getRole() string
            +tampilInfo() string
            +getDashboardRoute() string
        }

        class Resepsionis {
            <<Entity>>
            -int id_resepsionis
            -string nama_resepsionis
            -string shift
            +getId() int
            +getNama() string
            +getRole() string
            +tampilInfo() string
            +getDashboardRoute() string
            +antreans() HasMany
        }

        class Dokter {
            <<Entity>>
            -int id_dokter
            -string nama_dokter
            -string spesialisasi
            -string jadwal_praktik
            +getId() int
            +getNama() string
            +getRole() string
            +aturJadwal(string jadwal) void
            +tampilInfo() string
            +getDashboardRoute() string
            +antreans() HasMany
            +pemeriksaans() HasMany
        }

        class Kasir {
            <<Entity>>
            -int id_kasir
            -string nama_kasir
            -string loket
            +getId() int
            +getNama() string
            +getRole() string
            +tampilInfo() string
            +getDashboardRoute() string
            +pembayarans() HasMany
        }

        class Pemilik {
            <<Entity>>
            -int id_pemilik
            -string nama_pemilik
            -string no_hp
            -string alamat
            +hewans() HasMany
            +tampilInfo() string
        }

        class Hewan {
            <<Entity>>
            -int id_hewan
            -int id_pemilik
            -string nama_hewan
            -string jenis_hewan
            -string ras
            -int umur
            -string jenis_kelamin
            -float berat_badan
            +setBeratBadan(float berat) void
            +pemilik() BelongsTo
            +antreans() HasMany
            +pemeriksaans() HasMany
        }

        class Antrean {
            <<Entity>>
            -int id_antrean
            -int id_hewan
            -int id_dokter
            -int id_resepsionis
            -int nomor_antrean
            -date tanggal_kunjungan
            -string status
            +ubahStatus(string status) void
            +hewan() BelongsTo
            +dokter() BelongsTo
            +resepsionis() BelongsTo
            +pemeriksaan() HasOne
        }

        class Pemeriksaan {
            <<Entity>>
            -int id_pemeriksaan
            -int id_antrean
            -int id_hewan
            -int id_dokter
            -string keluhan
            -string diagnosa
            -string tindakan_medis
            -string catatan_obat
            -date tanggal_periksa
            +getDetailTindakan() string
            +antrean() BelongsTo
            +hewan() BelongsTo
            +dokter() BelongsTo
            +pembayaran() HasOne
        }

        class Pembayaran {
            <<Entity>>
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
            +tandaiLunas(string metode) void
            +cetakNota() Response
            +pemeriksaan() BelongsTo
            +kasir() BelongsTo
        }
    }

    namespace App_Http_Controllers_Dan_Services {
        class AuthController {
            <<Controller>>
            +showLogin() View
            +login(Request r) RedirectResponse
            +logout(Request r) RedirectResponse
        }

        class AdminControllers {
            <<Controllers>>
            +AdminController (Kelola Admin)
            +DokterController (Kelola Dokter)
            +ResepsionisController (Kelola Resepsionis)
            +KasirController (Kelola Kasir)
            +PemeriksaanController (Kelola Pemeriksaan)
            +PembayaranController (Kelola Pembayaran)
            +LaporanController (Laporan)
        }

        class ResepsionisControllers {
            <<Controllers>>
            +PemilikController (Kelola Pemilik)
            +HewanController (Kelola Hewan)
            +AntreanController (Kelola Antrean)
        }

        class DokterPemeriksaanController {
            <<Controller>>
            +indexAntrean() View
            +riwayatHewan(int id_hewan) View
            +storePemeriksaan(Request r) RedirectResponse
        }

        class KasirPembayaranController {
            <<Controller>>
            +indexTagihan() View
            +prosesBayar(Request r) RedirectResponse
            +cetakNota(int id_pembayaran) Response
        }
    }

    PegawaiKlinik <|-- Admin : extends
    PegawaiKlinik <|-- Resepsionis : extends
    PegawaiKlinik <|-- Dokter : extends
    PegawaiKlinik <|-- Kasir : extends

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

    AuthController ..> PegawaiKlinik : authenticates
    AdminControllers ..> Admin : manages
    AdminControllers ..> Dokter : manages
    AdminControllers ..> Resepsionis : manages
    AdminControllers ..> Kasir : manages
    AdminControllers ..> Pemeriksaan : manages
    AdminControllers ..> Pembayaran : manages
    ResepsionisControllers ..> Pemilik : manages
    ResepsionisControllers ..> Hewan : manages
    ResepsionisControllers ..> Antrean : manages
    DokterPemeriksaanController ..> Pemeriksaan : creates
    KasirPembayaranController ..> Pembayaran : processes
```

---

## 📁 Struktur Folder Proyek (Laravel 13)

```text
Tubes-PBO-Sahabat-Sejati/
├── app/
│   ├── Contracts/
│   │   └── CetakNota.php                       # Interface cetak nota PDF
│   ├── Models/
│   │   ├── Base/
│   │   │   └── PegawaiKlinik.php               # Abstract parent class (Inheritance & Polymorphism)
│   │   ├── Admin.php                           # PK: id_admin
│   │   ├── Resepsionis.php                     # PK: id_resepsionis
│   │   ├── Dokter.php                          # PK: id_dokter
│   │   ├── Kasir.php                           # PK: id_kasir
│   │   ├── Pemilik.php                         # PK: id_pemilik
│   │   ├── Hewan.php                           # PK: id_hewan
│   │   ├── Antrean.php                         # PK: id_antrean
│   │   ├── Pemeriksaan.php                     # PK: id_pemeriksaan
│   │   └── Pembayaran.php                      # PK: id_pembayaran (implements CetakNota)
│   └── Http/
│       ├── Controllers/
│       │   ├── AuthController.php              # Multi-guard login (Admin/Resepsionis/Dokter/Kasir)
│       │   ├── Admin/
│       │   │   ├── AdminController.php
│       │   │   ├── DokterController.php
│       │   │   ├── ResepsionisController.php
│       │   │   ├── KasirController.php
│       │   │   ├── PemeriksaanController.php
│       │   │   ├── PembayaranController.php
│       │   │   └── LaporanController.php
│       │   ├── Resepsionis/
│       │   │   ├── PemilikController.php
│       │   │   ├── HewanController.php
│       │   │   └── AntreanController.php
│       │   ├── Dokter/
│       │   │   └── PemeriksaanController.php
│       │   └── Kasir/
│       │       └── PembayaranController.php
│       └── Middleware/
│           └── RoleMiddleware.php              # Guard & RBAC per peran
├── config/
│   └── auth.php                                # Konfigurasi 4 guard: admin, resepsionis, dokter, kasir
├── database/
│   ├── migrations/                             # 9 tabel sesuai ERD
│   └── seeders/                                # Dummy data 4 peran & data awal
├── resources/
│   └── views/
│       ├── layouts/app.blade.php               # Sidebar + Header (Clinical Teal)
│       ├── auth/login.blade.php
│       ├── admin/                              # kelola admins, dokters, resepsionis, kasirs, pemeriksaans, pembayarans, laporan
│       ├── resepsionis/                        # kelola pemiliks, hewans, antreans
│       ├── dokter/                             # antrean dokter, pemeriksaan, riwayat medis
│       └── kasir/                              # daftar tagihan, proses bayar, nota-pdf
├── routes/
│   └── web.php
└── README.md
```

---

## 🤝 Pembagian Tugas 3 Anggota

| Anggota | Tanggung Jawab File & Fitur |
| :--- | :--- |
| **1. Malika Alya Fauziahaty** | • **UI Layout:** `layouts/app.blade.php` (Sidebar, Navbar, Palet Clinical Teal & Badge Status)<br>• **Entitas:** `Admin` (mengimplementasikan method turunan dari `PegawaiKlinik`)<br>• **CRUD Master Admin:** `AdminController`, `DokterController`, `ResepsionisController`, `KasirController` + views `admin/admins`, `admin/dokters`, `admin/resepsionis`, `admin/kasirs` |
| **2. Mochamad Ilmi Fasya Ar-Raffi** | • **Entitas:** `Resepsionis`, `Pemilik`, `Hewan`, `Antrean`<br>• **Controller & Views Resepsionis:** `PemilikController`, `HewanController`, `AntreanController` (CRUD pemilik, profil hewan, daftar & pantau status antrean harian) + views `resepsionis/*` |
| **3. Andi Muhammad Nugua** | • **Database & Arsitektur:** Seluruh **9 Migrations & Seeders** (`admins`, `resepsionis`, `dokters`, `kasirs`, `pemiliks`, `hewans`, `antreans`, `pemeriksaans`, `pembayarans`)<br>• **Multi-Guard Auth & RBAC:** `config/auth.php` (4 guard terpisah), `AuthController`, `RoleMiddleware`, `login.blade.php`<br>• **Inti OOP & Kontrak:** `PegawaiKlinik` (abstract), `CetakNota` (interface), `Dokter`, `Kasir`, `Pemeriksaan`, `Pembayaran` (`hitungTotal` & `cetakNota` PDF)<br>• **Modul Transaksi & Laporan:** `Dokter\PemeriksaanController` (antrean dokter, riwayat rekam medis, isi pemeriksaan), `Kasir\PembayaranController` (tagihan, proses lunas, export PDF), `Admin\PemeriksaanController`, `Admin\PembayaranController`, `Admin\LaporanController` + views `dokter/*`, `kasir/*`, `admin/laporan` |

---

## 📚 Modul Pengerjaan Step-by-Step per Anggota

Setiap anggota memiliki panduan langkah demi langkah lengkap per berkas (disusun bergaya modul praktikum):

1. **[Modul 1 — Andi Muhammad Nugua (`feat/nugua-core-transaksi`)](docs/modul/MODUL-1-ANDI-MUHAMMAD-NUGUA.md)** *(Dikerjakan Pertama)*  
   Database 9 tabel, Multi-Guard Auth (4 peran), OOP Core (`PegawaiKlinik`, `CetakNota`), Modul Dokter, Modul Kasir (PDF), & Laporan Admin.
2. **[Modul 2 — Malika Alya Fauziahaty (`feat/malika-admin`)](docs/modul/MODUL-2-MALIKA-ALYA-FAUZIAHATY.md)**  
   Layout Blade Clinical Teal (`layouts/app.blade.php`), entitas `Admin`, dan CRUD Master Staf (`Admin`, `Dokter`, `Resepsionis`, `Kasir`).
3. **[Modul 3 — Mochamad Ilmi Fasya Ar-Raffi (`feat/ilmi-resepsionis`)](docs/modul/MODUL-3-MOCHAMAD-ILMI-FASYA.md)**  
   Entitas `Resepsionis`, `Pemilik`, `Hewan`, `Antrean`, dan CRUD Pasien serta Antrean Harian.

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
