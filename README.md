# 🐾 Sistem Informasi Operasional Klinik Hewan — *Sahabat Sejati*

> **Tugas Besar Pemrograman Berbasis Objek (PBO) 2026/2027**  
> **Single Source of Truth (SSOT)** untuk tim pengembang. Seluruh rancangan **Use Case, ERD, Class Diagram, Warna UI, dan Pembagian Tugas** di dokumen ini sudah diselaraskan agar konsisten antara kode Java Swing, database MySQL, dan bantuan AI coding assistant masing-masing anggota.

---

## 👥 Anggota Kelompok

| No | Nama Lengkap | GitHub / Branch | Fokus Modul |
| :-: | :--- | :--- | :--- |
| **1** | **Malika Alya Fauziahaty** | `feat/malika-admin` | Core OOP, Autentikasi & RBAC, Modul Admin (Dashboard, User, Dokter, Laporan) |
| **2** | **Mochamad Ilmi Fasya Ar-Raffi** | `feat/ilmi-resepsionis` | Database SQL & Dummy Data, Modul Resepsionis (Pemilik, Hewan, Antrean) |
| **3** | **Andi Muhammad Nugua** | `feat/nugua-dokter-kasir` | Modul Dokter (Antrean, Rekam Medis, Pemeriksaan), Modul Kasir (Pembayaran, Cetak Nota PDF), Build `.jar` |

---

## 📌 Gambaran Umum & Batasan Sistem

Aplikasi **Klinik Hewan Sahabat Sejati** adalah aplikasi desktop berbasis **Java Swing** dan **MySQL (JDBC)** untuk mengelola operasional harian klinik hewan secara lokal.

### Batasan Lingkup (Scope)
- **Lingkup Lokal / Internal:** Pasien (pemilik hewan) **tidak** dapat mendaftar atau login sendiri. Seluruh data diinput oleh staf internal klinik.
- **4 Aktor Internal (RBAC — Role-Based Access Control):**
  1. **Admin:** Mengelola akun user & role, mengelola data master dokter & jadwal praktik, memantau dashboard harian, dan melihat laporan kunjungan serta pendapatan.
  2. **Resepsionis:** Mengelola data pemilik & profil hewan peliharaan, mendaftarkan pasien ke antrean harian, memilih dokter tujuan, dan memantau status antrean.
  3. **Dokter:** Melihat antrean pasien yang ditugaskan kepadanya, memeriksa riwayat rekam medis hewan, dan mengisi hasil pemeriksaan (keluhan, diagnosa, tindakan medis).
  4. **Kasir:** Melihat daftar pemeriksaan yang selesai, menghitung & memproses pembayaran (`biaya_jasa` + `biaya_obat`), mengubah status menjadi `lunas`, dan mencetak nota PDF.

---

## 🔄 Alur Bisnis End-to-End (Kontrak Antar-Modul)

Agar modul Resepsionis, Dokter, dan Kasir terhubung tanpa miskomunikasi, seluruh anggota wajib mengikuti alur status berikut:

```text
[1. Resepsionis]                         [2. Dokter]                              [3. Kasir]
Input Pemilik & Hewan                    Buka Antrean (status: menunggu)          Lihat Pemeriksaan yang belum lunas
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

| Ketentuan Wajib | Implementasi di Proyek Ini |
| :--- | :--- |
| **Bahasa & GUI** | **Java (JDK 17+)** dengan **Java Swing** |
| **Database (DBMS)** | **MySQL / MariaDB** via JDBC (`mysql-connector-j`) + file `database/klinik_hewan.sql` |
| **Minimal 3 Tabel (Auth, Master, Transaksi)** | **7 Tabel**: Auth (`users`), Master (`dokters`, `pemiliks`, `hewans`), Transaksi (`antreans`, `pemeriksaans`, `pembayarans`) |
| **CRUD pada seluruh tabel** | Setiap tabel memiliki DAO lengkap (`create`, `read/getAll`, `update`, `delete`) |
| **Menampilkan isi minimal 2 tabel** | Seluruh modul menampilkan data ke `JTable` |
| **Dapat dijalankan via `.jar`** | Fat/Runnable JAR: `Tubes-PBO-Sahabat-Sejati.jar` |
| **PBO: Enkapsulasi** | Semua field model `private` dengan getter & setter |
| **PBO: Pewarisan (*Inheritance*)** | `abstract class Person` diturunkan ke `User`, `Dokter`, dan `Pemilik` |
| **PBO: Polimorfisme** | **Overriding:** `tampilInfo()` pada `User`, `Dokter`, `Pemilik`<br>**Overloading:** `hitungTotal(double biayaJasa)` & `hitungTotal(double biayaJasa, double biayaObat)` pada `Pembayaran` |
| **PBO: Asosiasi / Agregasi** | `Pemilik` 1 — 1..* `Hewan`, `Dokter` 1 — 0..* `Antrean`, `Hewan` 1 — 0..* `Antrean`, `Antrean` 1 — 0..1 `Pemeriksaan`, `Pemeriksaan` 1 — 0..1 `Pembayaran` |
| **PBO: Interface** | `<<interface>> CetakNota` diimplementasikan oleh `Pembayaran` |

---

## 🎨 Panduan Pewarnaan & UI (Design System)

Seluruh komponen Swing wajib mengambil konstanta warna dan font dari `ThemeColors.java` agar antarmuka konsisten di semua modul:

### Palet Warna Utama

| Token | Nama | Hex | RGB | Penggunaan di Swing |
| :--- | :--- | :--- | :--- | :--- |
| `PRIMARY` | Clinical Teal | `#0F766E` | `(15, 118, 110)` | Sidebar, Header, Tombol utama (*Simpan*, *Daftar*, *Proses*) |
| `PRIMARY_DARK` | Deep Teal | `#115E59` | `(17, 94, 89)` | Hover tombol utama, menu sidebar aktif |
| `PRIMARY_LIGHT` | Soft Mint | `#CCFBF1` | `(204, 251, 241)` | Highlight baris `JTable`, aksen kartu statistik |
| `SECONDARY` | Warm Amber | `#D97706` | `(217, 119, 6)` | Tombol aksi sekunder (*Edit*, *Cetak Nota*) |
| `BG_APP` | Alabaster White | `#F8FAFC` | `(248, 250, 252)` | Background panel konten utama |
| `BG_CARD` | Pure White | `#FFFFFF` | `(255, 255, 255)` | Panel kartu, form input, background `JTable` |
| `BORDER` | Slate Border | `#CBD5E1` | `(203, 213, 225)` | Border input field, garis tabel, border kartu |
| `TEXT_PRIMARY` | Charcoal Slate | `#1E293B` | `(30, 41, 59)` | Judul halaman, isi tabel, teks utama |
| `TEXT_MUTED` | Cool Gray | `#64748B` | `(100, 116, 139)` | Sub-judul, label sekunder, placeholder |

### Warna Badge Status

| Status | Hex Background | Hex Teks | Konteks |
| :--- | :--- | :--- | :--- |
| `menunggu` / `belum_lunas` | `#FEF3C7` | `#B45309` | Antrean menunggu & tagihan belum dibayar |
| `diperiksa` | `#DBEAFE` | `#1D4ED8` | Pasien sedang diperiksa dokter |
| `selesai` / `lunas` | `#DCFCE7` | `#15803D` | Pemeriksaan selesai & pembayaran lunas |
| `hapus` / `error` | `#FEE2E2` | `#B91C1C` | Tombol *Hapus*, alert validasi gagal |

### Standar Layout & Tipografi
- **Window Minimum:** `1200 x 720 px` (`SidebarPanel` lebar `240px`, area konten `CardLayout` fleksibel).
- **Font:** `SansSerif` / `Segoe UI` — Judul `Bold 20pt`, Sub-judul `Bold 14pt`, Tabel/Input `Plain 13pt`, Tombol `Bold 13pt` (tinggi `36px`).

---

## 🎯 Use Case (Revisi Selaras)

> **Catatan Revisi:** Use case di bawah telah dirapikan dari dokumen awal (memisahkan Login dari Manajemen User Admin, serta memperbaiki aktor pada UC Pembayaran menjadi **Kasir** dan UC Laporan menjadi **Admin**).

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

    subgraph Klinik_Hewan ["Sistem Informasi Klinik Hewan (Java Swing)"]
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

## 🗄️ Entity Relationship Diagram (ERD — Revisi Selaras)

> **Catatan Revisi:** Seluruh nama tabel dan kolom diseragamkan ke `snake_case`, PK diseragamkan menjadi `id`, kolom `no_hp` ditambahkan di `users` (selaras dengan `Person`), serta `biaya_jasa` dan `biaya_obat` ditambahkan di `pembayarans` agar cocok dengan method overloading `hitungTotal()`.

```mermaid
erDiagram
    users {
        int id PK "AUTO_INCREMENT"
        varchar username UK "NOT NULL"
        varchar password "NOT NULL"
        varchar nama "NOT NULL"
        varchar no_hp "NOT NULL"
        enum role "admin | resepsionis | dokter | kasir"
        timestamp created_at "DEFAULT CURRENT_TIMESTAMP"
    }

    dokters {
        int id PK "AUTO_INCREMENT"
        int user_id FK "NULLABLE, UNIQUE -> users.id"
        varchar nama "NOT NULL"
        varchar no_hp "NOT NULL"
        varchar spesialisasi "NOT NULL"
        varchar jadwal_praktik "NOT NULL"
    }

    pemiliks {
        int id PK "AUTO_INCREMENT"
        varchar nama "NOT NULL"
        varchar no_hp "NOT NULL"
        text alamat "NOT NULL"
    }

    hewans {
        int id PK "AUTO_INCREMENT"
        int pemilik_id FK "NOT NULL -> pemiliks.id"
        varchar nama_hewan "NOT NULL"
        varchar jenis_hewan "NOT NULL"
        varchar ras "NOT NULL"
        int umur "NOT NULL"
        enum jenis_kelamin "Jantan | Betina"
        decimal berat_badan "DECIMAL(5,2)"
    }

    antreans {
        int id PK "AUTO_INCREMENT"
        int hewan_id FK "NOT NULL -> hewans.id"
        int dokter_id FK "NOT NULL -> dokters.id"
        int nomor_antrean "NOT NULL"
        date tanggal_kunjungan "NOT NULL"
        enum status "menunggu | diperiksa | selesai"
    }

    pemeriksaans {
        int id PK "AUTO_INCREMENT"
        int antrean_id FK "UNIQUE, NOT NULL -> antreans.id"
        int hewan_id FK "NOT NULL -> hewans.id"
        int dokter_id FK "NOT NULL -> dokters.id"
        text keluhan "NOT NULL"
        text diagnosa "NOT NULL"
        text tindakan_medis "NOT NULL"
        date tanggal_periksa "NOT NULL"
    }

    pembayarans {
        int id PK "AUTO_INCREMENT"
        int pemeriksaan_id FK "UNIQUE, NOT NULL -> pemeriksaans.id"
        int kasir_id FK "NOT NULL -> users.id"
        decimal biaya_jasa "DECIMAL(12,2)"
        decimal biaya_obat "DECIMAL(12,2) DEFAULT 0"
        decimal total_biaya "DECIMAL(12,2)"
        enum metode_bayar "Tunai | QRIS | Transfer | Debit"
        enum status_bayar "belum_lunas | lunas"
        datetime tanggal_bayar "NULLABLE"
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

## 🧩 Class Diagram (Revisi Selaras dengan ERD & PBO)

> **Catatan Revisi:** `Person` dijadikan `abstract class`, seluruh atribut disinkronkan 1:1 dengan kolom ERD (`jenisKelamin`, `tanggalKunjungan`, `biayaJasa`, `biayaObat`, `tanggalBayar`), dan tipe data menggunakan tipe Java standar.

```mermaid
classDiagram
    class Person {
        <<abstract>>
        -int id
        -String nama
        -String noHp
        +tampilInfo()* String
    }

    class User {
        -String username
        -String password
        -String role
        -Timestamp createdAt
        +login(String username, String pass) boolean
        +logout() void
        +tampilInfo() String
    }

    class Dokter {
        -int userId
        -String spesialisasi
        -String jadwalPraktik
        +aturJadwal(String jadwal) void
        +tampilInfo() String
    }

    class Pemilik {
        -String alamat
        -List~Hewan~ daftarHewan
        +tambahHewan(Hewan h) void
        +tampilInfo() String
    }

    class Hewan {
        -int id
        -int pemilikId
        -String namaHewan
        -String jenisHewan
        -String ras
        -int umur
        -String jenisKelamin
        -double beratBadan
        +getRiwayatMedis() List~Pemeriksaan~
        +updateProfil() void
    }

    class Antrean {
        -int id
        -int hewanId
        -int dokterId
        -int nomorAntrean
        -LocalDate tanggalKunjungan
        -String status
        +daftarAntrean() void
        +ubahStatus(String status) void
    }

    class Pemeriksaan {
        -int id
        -int antreanId
        -int hewanId
        -int dokterId
        -String keluhan
        -String diagnosa
        -String tindakanMedis
        -LocalDate tanggalPeriksa
        +simpanRekamMedis() boolean
        +getDetailTindakan() String
    }

    class CetakNota {
        <<interface>>
        +cetakNota() File
    }

    class Pembayaran {
        -int id
        -int pemeriksaanId
        -int kasirId
        -double biayaJasa
        -double biayaObat
        -double totalBiaya
        -String metodeBayar
        -String statusBayar
        -LocalDateTime tanggalBayar
        +hitungTotal(double biayaJasa) double
        +hitungTotal(double biayaJasa, double biayaObat) double
        +cetakNota() File
    }

    Person <|-- User
    Person <|-- Dokter
    Person <|-- Pemilik

    Pemilik "1" o-- "1..*" Hewan : memiliki
    Dokter "1" -- "0..*" Antrean : menangani
    Hewan "1" -- "0..*" Antrean : mendaftar
    Antrean "1" -- "0..1" Pemeriksaan : menghasilkan
    Pemeriksaan "1" -- "0..1" Pembayaran : ditagihkan
    User "1" -- "0..*" Pembayaran : memproses
    CetakNota <|.. Pembayaran : implements
```

---

## 📁 Struktur Folder Proyek

```text
Tubes-PBO-Sahabat-Sejati/
├── database/
│   └── klinik_hewan.sql              # DDL 7 tabel + dummy data awal
├── lib/                              # mysql-connector-j.jar, openpdf.jar
├── src/
│   └── com/klinikhewan/
│       ├── Main.java
│       ├── config/
│       │   └── DatabaseConnection.java
│       ├── model/
│       │   ├── Person.java           # abstract superclass
│       │   ├── User.java
│       │   ├── Dokter.java
│       │   ├── Pemilik.java
│       │   ├── Hewan.java
│       │   ├── Antrean.java
│       │   ├── Pemeriksaan.java
│       │   ├── Pembayaran.java       # implements CetakNota
│       │   └── interfaces/
│       │       └── CetakNota.java
│       ├── dao/
│       │   ├── UserDAO.java
│       │   ├── DokterDAO.java
│       │   ├── PemilikDAO.java
│       │   ├── HewanDAO.java
│       │   ├── AntreanDAO.java
│       │   ├── PemeriksaanDAO.java
│       │   └── PembayaranDAO.java
│       ├── view/
│       │   ├── components/
│       │   │   ├── ThemeColors.java
│       │   │   ├── SidebarPanel.java
│       │   │   └── StatusBadgeRenderer.java
│       │   ├── LoginFrame.java
│       │   ├── MainFrame.java
│       │   ├── admin/
│       │   │   ├── DashboardPanel.java
│       │   │   ├── UserManagementPanel.java
│       │   │   ├── DokterManagementPanel.java
│       │   │   └── LaporanPanel.java
│       │   ├── resepsionis/
│       │   │   ├── PasienManagementPanel.java
│       │   │   └── AntreanPanel.java
│       │   ├── dokter/
│       │   │   ├── AntreanDokterPanel.java
│       │   │   └── PemeriksaanPanel.java
│       │   └── kasir/
│       │       └── PembayaranPanel.java
│       └── util/
│           ├── SessionManager.java
│           └── PdfGenerator.java
└── README.md
```

---

## 🤝 Pembagian Tugas 3 Anggota

| Anggota | Tanggung Jawab File & Fitur |
| :--- | :--- |
| **1. Malika Alya Fauziahaty** | • **Model:** `Person`, `User`, `Dokter`<br>• **Core:** `DatabaseConnection`, `SessionManager`, `ThemeColors`, `LoginFrame`, `MainFrame`, `SidebarPanel`<br>• **DAO:** `UserDAO`, `DokterDAO`<br>• **Panel Admin:** `DashboardPanel` (UC-03), `UserManagementPanel` (UC-02), `DokterManagementPanel` (UC-04), `LaporanPanel` (UC-12) |
| **2. Mochamad Ilmi Fasya Ar-Raffi** | • **Database:** `database/klinik_hewan.sql` (DDL + seed data 4 role, dokter, pemilik, hewan)<br>• **Model:** `Pemilik`, `Hewan`, `Antrean`<br>• **DAO:** `PemilikDAO`, `HewanDAO`, `AntreanDAO`<br>• **Panel Resepsionis:** `PasienManagementPanel` (UC-05), `AntreanPanel` (UC-06), `StatusBadgeRenderer` |
| **3. Andi Muhammad Nugua** | • **Model & Interface:** `Pemeriksaan`, `CetakNota`, `Pembayaran` (`hitungTotal` overloading)<br>• **DAO:** `PemeriksaanDAO`, `PembayaranDAO`<br>• **Util:** `PdfGenerator`<br>• **Panel Dokter & Kasir:** `AntreanDokterPanel` (UC-07), `PemeriksaanPanel` (UC-08, UC-09), `PembayaranPanel` (UC-10, UC-11)<br>• **Packaging:** Build `Tubes-PBO-Sahabat-Sejati.jar` |

---

## 🚀 Alur Kerja Git Kelompok

1. Tarik update terbaru sebelum mulai mengerjakan fitur:
   ```bash
   git pull origin main
   ```
2. Bekerja di branch masing-masing (`feat/malika-admin`, `feat/ilmi-resepsionis`, `feat/nugua-dokter-kasir`), lalu lakukan *Pull Request* / merge ke `main` setelah diuji.
3. Jalankan aplikasi dari JAR setelah build:
   ```bash
   java -jar Tubes-PBO-Sahabat-Sejati.jar
   ```
