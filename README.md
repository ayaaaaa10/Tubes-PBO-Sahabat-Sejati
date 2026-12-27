# 🐾 Sistem Informasi Operasional Klinik Hewan — *Sahabat Sejati*

> **Tugas Besar Pemrograman Berbasis Objek (PBO) 2026/2027**  
> Aplikasi desktop berbasis **Java Swing** dan **Database Relasional (MySQL)** untuk mengelola operasional harian klinik hewan secara lokal (internal staf klinik).

---

## 👥 Anggota Kelompok

| No | Nama Lengkap | Peran Utama (Pembagian Tugas) |
| :-: | :--- | :--- |
| **1** | **Malika Alya Fauziahaty** | Core OOP, Autentikasi & RBAC, Modul Admin (Dashboard, Manajemen User, Dokter, Laporan) |
| **2** | **Mochamad Ilmi Fasya Ar-Raffi** | Database & DAO, Modul Resepsionis (Data Pemilik, Profil Hewan, Pendaftaran Antrean) |
| **3** | **Andi Muhammad Nugua** | Modul Dokter (Antrean, Rekam Medis, Pemeriksaan), Modul Kasir (Pembayaran & Cetak Nota PDF), Packaging `.jar` |

*(Detail pembagian tugas per kelas, tabel, dan UI tersedia di bagian [Pembagian Tugas 3 Anggota](#-pembagian-tugas-3-anggota).)*

---

## 📌 Gambaran Umum & Batasan Sistem

Aplikasi **Klinik Hewan Sahabat Sejati** dirancang untuk membantu alur kerja internal klinik hewan secara terintegrasi, mulai dari pendaftaran pasien oleh resepsionis, antrean harian, pemeriksaan oleh dokter hewan, hingga pembayaran dan pencetakan nota oleh kasir.

### Batasan Lingkup (Scope)
- **Lingkup Lokal / Internal:** Pasien (pemilik hewan) **tidak** dapat mendaftar atau mengakses sistem secara mandiri. Seluruh pencatatan dilakukan oleh staf internal klinik.
- **4 Aktor Internal (RBAC — Role-Based Access Control):**
  1. **Admin:** Mengelola akun user & hak akses, data master dokter & jadwal praktik, memantau dashboard harian, dan melihat laporan kunjungan serta pendapatan.
  2. **Resepsionis:** Mengelola data pemilik & profil hewan peliharaan, mendaftarkan pasien ke antrean harian, memilih dokter tujuan, dan memantau status antrean.
  3. **Dokter:** Melihat daftar antrean pasien yang ditugaskan, memeriksa riwayat rekam medis hewan, dan mengisi form hasil pemeriksaan.
  4. **Kasir:** Melihat tagihan dari hasil pemeriksaan, memproses transaksi pembayaran, dan mencetak nota pembayaran (PDF).

---

## ✅ Kepatuhan Ketentuan Tugas Besar PBO 2026/2027

Checklist pemenuhan syarat minimal dari dokumen *Aturan Tugas Besar PBO 2026/2027*:

| Ketentuan | Status / Rencana Implementasi |
| :--- | :--- |
| **Bahasa & GUI** | **Java (JDK 17+)** dengan **Java Swing** (`JFrame`, `JPanel`, `JTable`, dll.) |
| **Database (DBMS)** | **MySQL / MariaDB** via JDBC (`mysql-connector-j`) + ekspor file `database/klinik_hewan.sql` |
| **Minimal 3 Tabel (Auth, Master, Transaksi)** | Menggunakan **7 tabel**: Auth (`users`), Master (`dokters`, `pemiliks`, `hewans`), Transaksi (`antreans`, `pemeriksaans`, `pembayarans`) |
| **CRUD pada seluruh tabel** | Setiap modul memiliki operasi Create, Read, Update, Delete melalui layer DAO |
| **Menampilkan isi minimal 2 tabel** | Seluruh modul menampilkan data dalam `JTable` (Antrean, Pasien, Dokter, Pemeriksaan, Pembayaran, Laporan) |
| **Dapat dijalankan via `.jar`** | Fat/Runnable JAR (`Tubes-PBO-Sahabat-Sejati.jar`) |
| **Prinsip PBO: Enkapsulasi** | Seluruh atribut model bersifat `private` dengan *getter* dan *setter* tervalidasi |
| **Prinsip PBO: Pewarisan (*Inheritance*)** | `User`, `Dokter`, dan `Pemilik` mewarisi superclass `Person` |
| **Prinsip PBO: Polimorfisme** | **Overriding:** `tampilInfo()` pada `Person`, `User`, `Dokter`, `Pemilik`<br>**Overloading:** `hitungTotal(double biayaJasa)` & `hitungTotal(double biayaJasa, double biayaObat)` pada `Pembayaran` |
| **Prinsip PBO: Asosiasi** | Relasi antar objek (`Pemilik`–`Hewan`, `Dokter`–`Antrean`, `Hewan`–`Antrean`, `Antrean`–`Pemeriksaan`, `Pemeriksaan`–`Pembayaran`, `User`–`Pembayaran`) |
| **Prinsip PBO: Interface** | `<<interface>> CetakNota` diimplementasikan oleh kelas `Pembayaran` |

### Berkas Pengumpulan Akhir
- [ ] **Dokumentasi Aplikasi** (`.pdf`/`.docx`) — cara menjalankan, daftar fitur, panduan pengguna
- [ ] **Laporan Tugas Besar** — sesuai outline: *Latar Belakang, Rumusan, Tujuan, Gambaran Umum, Desain Sistem (ERD, Use Case, Class Diagram), Screenshot & Penjelasan Fitur, Kesimpulan*
- [ ] **Archive (`.zip`/`.rar`)** berisi:
  - Source code project IDE
  - File database (`klinik_hewan.sql`)
  - Runnable JAR (`Tubes-PBO-Sahabat-Sejati.jar`)

---

## 🎨 Panduan Pewarnaan & UI (Design System)

Agar tampilan antarmuka Java Swing yang dikerjakan oleh 3 anggota tetap konsisten, gunakan palet warna **Clinical Teal & Warm Neutral** berikut ini (sudah disiapkan di kelas utilitas `ThemeColors.java`):

### Palet Warna Utama

| Token | Nama Warna | Hex | RGB | Penggunaan di Java Swing |
| :--- | :--- | :--- | :--- | :--- |
| `PRIMARY` | **Clinical Teal** | `#0F766E` | `(15, 118, 110)` | Sidebar, Header utama, Tombol aksi utama (*Simpan*, *Daftar*, *Proses*) |
| `PRIMARY_DARK` | **Deep Teal** | `#115E59` | `(17, 94, 89)` | Hover state tombol utama, menu sidebar aktif |
| `PRIMARY_LIGHT` | **Soft Mint** | `#CCFBF1` | `(204, 251, 241)` | Highlight baris terpilih, badge info ringan, aksen kartu statistik |
| `SECONDARY` | **Warm Amber** | `#D97706` | `(217, 119, 6)` | Tombol aksi sekunder (*Edit*, *Cetak Nota*), highlight perhatian |
| `BG_APP` | **Alabaster White** | `#F8FAFC` | `(248, 250, 252)` | Background utama area konten (*Main Content Panel*) |
| `BG_CARD` | **Pure White** | `#FFFFFF` | `(255, 255, 255)` | Panel kartu, form input, background `JTable` |
| `BORDER` | **Slate Border** | `#CBD5E1` | `(203, 213, 225)` | Garis tepi input field, pembatas tabel, border kartu |
| `TEXT_PRIMARY` | **Charcoal Slate** | `#1E293B` | `(30, 41, 59)` | Judul halaman, isi tabel, teks utama |
| `TEXT_MUTED` | **Cool Gray** | `#64748B` | `(100, 116, 139)` | Label sub-judul, placeholder, timestamp |

### Warna Status (Badge / Tag)

| Status | Hex Background | Hex Teks | Konteks |
| :--- | :--- | :--- | :--- |
| **Menunggu / Belum Bayar** | `#FEF3C7` | `#B45309` | Antrean status `menunggu`, Pembayaran `belum_lunas` |
| **Diperiksa / Proses** | `#DBEAFE` | `#1D4ED8` | Antrean status `diperiksa` |
| **Selesai / Lunas** | `#DCFCE7` | `#15803D` | Antrean status `selesai`, Pembayaran `lunas` |
| **Hapus / Error / Batal** | `#FEE2E2` | `#B91C1C` | Tombol *Hapus*, pesan validasi gagal |

### Tipografi & Spacing Standar (Swing)
- **Font Utama:** `Segoe UI` (Windows) / `SF Pro Text` atau `SansSerif` (macOS/Linux)
  - Judul Halaman: `Bold, 20pt`
  - Sub-judul / Header Kartu: `Bold, 14pt`
  - Teks Normal / Tabel / Input: `Plain, 13pt`
  - Tombol: `Bold, 13pt` (tinggi standar `36px`, padding horizontal `16px`)
- **Ukuran Window Minimum:** `1200 x 720 px` (Sidebar kiri `240px`, Konten kanan fleksibel).

---

## 🎯 Use Case & Alur Modul

Sistem dibagi ke dalam **8 modul** dan **11 Use Case** utama:

### Daftar Use Case

| Kode | Use Case | Aktor | Modul | Ringkasan |
| :--- | :--- | :--- | :--- | :--- |
| **UC-01** | Login & Manajemen User | Admin, Resepsionis, Dokter, Kasir | Login & User | Autentikasi masuk/keluar & pengelolaan akun/role oleh Admin |
| **UC-02** | Lihat Dashboard | Admin | Dashboard | Ringkasan jumlah pasien harian, antrean aktif, dan kunjungan |
| **UC-03** | Kelola Data Dokter | Admin | Manajemen Dokter | CRUD data dokter hewan, spesialisasi, dan jadwal praktik |
| **UC-04** | Kelola Data Pasien | Resepsionis *(Dokter: view)* | Manajemen Pasien | CRUD data pemilik dan profil hewan peliharaan |
| **UC-05** | Daftarkan Antrean | Resepsionis | Pendaftaran Antrean | Mendaftarkan hewan ke antrean harian & memilih dokter tujuan |
| **UC-06** | Lihat Antrean | Dokter | Pendaftaran Antrean | Melihat daftar pasien yang menunggu sesuai urutan antrean |
| **UC-07** | Isi Pemeriksaan | Dokter | Pemeriksaan | Mengisi keluhan, diagnosa, dan tindakan medis (`<<include>>` UC-08) |
| **UC-08** | Lihat Riwayat Rekam Medis | Dokter | Pemeriksaan | Melihat riwayat pemeriksaan hewan sebelumnya |
| **UC-09** | Proses Pembayaran | Kasir | Pembayaran | Menghitung total biaya layanan & mencatat pelunasan |
| **UC-10** | Cetak Nota | Kasir | Pembayaran | Mencetak bukti pembayaran PDF (`<<extend>>` UC-09) |
| **UC-11** | Lihat Laporan | Admin | Laporan | Rekap kunjungan pasien & transaksi pembayaran berdasarkan periode |

### Diagram Alur Use Case

```mermaid
flowchart LR
    Admin([👤 Admin])
    Resepsionis([👤 Resepsionis])
    Dokter([👤 Dokter])
    Kasir([👤 Kasir])

    subgraph Sistem_Klinik_Hewan ["Sistem Informasi Klinik Hewan"]
        UC01["UC-01: Login & Manajemen User"]
        UC02["UC-02: Lihat Dashboard"]
        UC03["UC-03: Kelola Data Dokter"]
        UC11["UC-11: Lihat Laporan"]

        UC04["UC-04: Kelola Data Pasien"]
        UC05["UC-05: Daftarkan Antrean"]

        UC06["UC-06: Lihat Antrean"]
        UC07["UC-07: Isi Pemeriksaan"]
        UC08["UC-08: Lihat Riwayat Rekam Medis"]

        UC09["UC-09: Proses Pembayaran"]
        UC10["UC-10: Cetak Nota"]
    end

    Admin --> UC01
    Admin --> UC02
    Admin --> UC03
    Admin --> UC11

    Resepsionis --> UC01
    Resepsionis --> UC04
    Resepsionis --> UC05

    Dokter --> UC01
    Dokter --> UC06
    Dokter --> UC07
    UC07 -. "<<include>>" .-> UC08

    Kasir --> UC01
    Kasir --> UC09
    UC10 -. "<<extend>>" .-> UC09
```

---

## 🗄️ Entity Relationship Diagram (ERD)

Database terdiri dari **7 tabel** yang saling berelasi:

```mermaid
erDiagram
    USERS {
        int id PK
        varchar username
        varchar password
        varchar nama_lengkap
        enum role "admin | resepsionis | dokter | kasir"
        timestamp created_at
    }

    DOKTERS {
        int id PK
        int users_id FK
        varchar nama_dokter
        varchar spesialisasi
        varchar no_hp
        varchar jadwal_praktik
    }

    PEMILIKS {
        int id PK
        varchar nama_pemilik
        varchar no_hp
        text alamat
    }

    HEWANS {
        int id PK
        int pemilik_id FK
        varchar nama_hewan
        varchar jenis_hewan
        varchar ras
        int umur
        varchar jenis_kelamin
        decimal berat_badan
    }

    ANTREANS {
        int id PK
        int hewan_id FK
        int dokter_id FK
        int nomor_antrean
        date tanggal_kunjungan
        enum status "menunggu | diperiksa | selesai"
    }

    PEMERIKSAANS {
        int id PK
        int antrean_id FK
        int hewan_id FK
        int dokter_id FK
        text keluhan
        text diagnosa
        text tindakan_medis
        date tanggal_periksa
    }

    PEMBAYARANS {
        int unique_id PK
        int pemeriksaan_id FK
        int kasir_id FK
        decimal total_biaya
        varchar metode_bayar
        enum status_bayar "belum_lunas | lunas"
        datetime tanggal_bayar
    }

    USERS ||--o| DOKTERS : "memiliki profil"
    USERS ||--o{ PEMBAYARANS : "memproses (kasir_id)"
    PEMILIKS ||--|{ HEWANS : "memiliki"
    HEWANS ||--o{ ANTREANS : "terdaftar di"
    DOKTERS ||--o{ ANTREANS : "menangani"
    ANTREANS ||--o| PEMERIKSAANS : "menghasilkan"
    HEWANS ||--o{ PEMERIKSAANS : "riwayat medis"
    DOKTERS ||--o{ PEMERIKSAANS : "memeriksa"
    PEMERIKSAANS ||--o| PEMBAYARANS : "ditagihkan ke"
```

---

## 🧩 Class Diagram (Model Domain & Prinsip PBO)

Desain kelas di bawah ini menerapkan **Enkapsulasi**, **Pewarisan**, **Polimorfisme**, **Asosiasi**, dan **Interface** sesuai aturan Tugas Besar PBO:

```mermaid
classDiagram
    class Person {
        -int id
        -String nama
        -String noHp
        +tampilInfo() String
    }

    class User {
        -String username
        -String password
        -Role role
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
        -Date tanggalKunjungan
        -StatusAntrean status
        +daftarAntrean() void
        +ubahStatus(StatusAntrean status) void
    }

    class Pemeriksaan {
        -int id
        -int antreanId
        -int hewanId
        -int dokterId
        -String keluhan
        -String diagnosa
        -String tindakanMedis
        -Date tanggalPeriksa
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
        -double totalBiaya
        -String metodeBayar
        -StatusBayar status
        -Timestamp tanggalBayar
        +hitungTotal(double biayaJasa) double
        +hitungTotal(double biayaJasa, double obat) double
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

### Ringkasan Penerapan 5 Prinsip PBO
1. **Enkapsulasi:** Semua field pada model (`Person`, `User`, `Dokter`, `Pemilik`, `Hewan`, `Antrean`, `Pemeriksaan`, `Pembayaran`) dideklarasikan `private` dan diakses melalui getter/setter.
2. **Pewarisan (*Inheritance*):** `Person` menjadi parent class bagi `User`, `Dokter`, dan `Pemilik` untuk mewarisi `id`, `nama`, `noHp`, dan `tampilInfo()`.
3. **Polimorfisme:**
   - *Method Overriding:* `tampilInfo()` di-override di `User`, `Dokter`, dan `Pemilik` agar menampilkan detail spesifik masing-masing peran.
   - *Method Overloading:* `hitungTotal(double biayaJasa)` dan `hitungTotal(double biayaJasa, double biayaObat)` pada kelas `Pembayaran`.
4. **Asosiasi & Agregasi:** Hubungan antar objek seperti `Pemilik` memiliki `List<Hewan>`, `Antrean` menghubungkan `Hewan` dan `Dokter`, serta `Pemeriksaan` terhubung ke `Pembayaran`.
5. **Interface:** `CetakNota` mendefinisikan kontrak `cetakNota()` yang diimplementasikan oleh kelas `Pembayaran`.

---

## 📁 Struktur Folder Proyek (Java Swing + JDBC)

Gunakan struktur package berikut agar kode terorganisir dan meminimalkan konflik saat merge Git:

```text
Tubes-PBO-Sahabat-Sejati/
├── database/
│   └── klinik_hewan.sql              # DDL & dummy data awal (7 tabel)
├── lib/                              # Library eksternal (mysql-connector-j, itextpdf/openpdf)
├── src/
│   └── com/klinikhewan/
│       ├── Main.java                 # Entry point aplikasi
│       ├── config/
│       │   └── DatabaseConnection.java   # Koneksi JDBC MySQL (Singleton)
│       ├── model/
│       │   ├── Person.java           # Superclass
│       │   ├── User.java             # Subclass Person
│       │   ├── Dokter.java           # Subclass Person
│       │   ├── Pemilik.java          # Subclass Person
│       │   ├── Hewan.java
│       │   ├── Antrean.java
│       │   ├── Pemeriksaan.java
│       │   ├── Pembayaran.java       # Implements CetakNota
│       │   └── interfaces/
│       │       └── CetakNota.java    # Interface cetak nota PDF
│       ├── dao/                      # Data Access Object (CRUD SQL per tabel)
│       │   ├── UserDAO.java
│       │   ├── DokterDAO.java
│       │   ├── PemilikDAO.java
│       │   ├── HewanDAO.java
│       │   ├── AntreanDAO.java
│       │   ├── PemeriksaanDAO.java
│       │   └── PembayaranDAO.java
│       ├── view/                     # Java Swing UI
│       │   ├── components/
│       │   │   ├── ThemeColors.java  # Konstanta palet warna & font
│       │   │   ├── SidebarPanel.java # Navigasi sesuai role (RBAC)
│       │   │   └── StatusBadgeRenderer.java
│       │   ├── LoginFrame.java
│       │   ├── MainFrame.java        # Shell utama (Sidebar + CardLayout)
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
│           ├── SessionManager.java   # Menyimpan user yang sedang login
│           └── PdfGenerator.java     # Helper export nota pembayaran ke PDF
└── README.md
```

---

## 🤝 Pembagian Tugas 3 Anggota

Pembagian dibagi secara vertikal (Model + DAO + UI per modul) sehingga setiap anggota bisa bekerja paralel tanpa saling menunggu:

### 👤 Anggota 1 — Malika Alya Fauziahaty
**Fokus:** *Fondasi Aplikasi, Autentikasi & Modul Admin*
- **Model & Interface:** `Person.java`, `User.java`, `Dokter.java`
- **Config & Util:** `DatabaseConnection.java`, `SessionManager.java`, `ThemeColors.java`
- **DAO:** `UserDAO.java`, `DokterDAO.java`
- **UI (Swing):**
  - `LoginFrame.java` & `MainFrame.java` (termasuk `SidebarPanel.java` berbasis RBAC)
  - `DashboardPanel.java` (UC-02: ringkasan pasien harian, antrean aktif, total kunjungan)
  - `UserManagementPanel.java` (UC-01: CRUD akun user & role)
  - `DokterManagementPanel.java` (UC-03: CRUD data dokter, spesialisasi, jadwal praktik)
  - `LaporanPanel.java` (UC-11: rekap kunjungan & pendapatan per rentang tanggal)

### 👤 Anggota 2 — Mochamad Ilmi Fasya Ar-Raffi
**Fokus:** *Database Schema & Modul Resepsionis (Pasien & Antrean)*
- **Database:** Membuat file `database/klinik_hewan.sql` (CREATE TABLE lengkap dengan PK/FK + data dummy awal untuk testing 4 role)
- **Model:** `Pemilik.java`, `Hewan.java`, `Antrean.java`
- **DAO:** `PemilikDAO.java`, `HewanDAO.java`, `AntreanDAO.java`
- **UI (Swing):**
  - `PasienManagementPanel.java` (UC-04: CRUD data pemilik dan profil hewan peliharaan)
  - `AntreanPanel.java` (UC-05: daftar antrean harian, pilih dokter tujuan, penomoran otomatis harian, pantau/ubah status antrean)
  - `StatusBadgeRenderer.java` (komponen pewarnaan status di `JTable`)

### 👤 Anggota 3 — Andi Muhammad Nugua
**Fokus:** *Modul Dokter, Modul Kasir (Pembayaran + PDF) & Packaging*
- **Model & Interface:** `Pemeriksaan.java`, `CetakNota.java`, `Pembayaran.java` (termasuk overloading `hitungTotal`)
- **DAO:** `PemeriksaanDAO.java`, `PembayaranDAO.java`
- **Util:** `PdfGenerator.java` (implementasi cetak nota PDF)
- **UI (Swing):**
  - `AntreanDokterPanel.java` (UC-06: lihat antrean pasien yang ditugaskan ke dokter login)
  - `PemeriksaanPanel.java` (UC-07 & UC-08: lihat riwayat rekam medis hewan & isi form keluhan, diagnosa, tindakan medis)
  - `PembayaranPanel.java` (UC-09 & UC-10: lihat tagihan dari pemeriksaan selesai, proses bayar, update status lunas, cetak nota PDF)
- **Build & Deliverable:** Konfigurasi build runnable `.jar` (`Tubes-PBO-Sahabat-Sejati.jar`) dan memastikan seluruh dependency terbawa.

---

## 🚀 Alur Kerja Git Kelompok (Agar Tidak Konflik)

1. Selalu tarik perubahan terbaru sebelum mulai ngoding:
   ```bash
   git pull origin main
   ```
2. Kerjakan fitur di branch masing-masing:
   ```bash
   git checkout -b feat/malika-admin
   git checkout -b feat/ilmi-resepsionis
   git checkout -b feat/nugua-dokter-kasir
   ```
3. Commit berkala dengan pesan yang jelas (`feat: ...`, `fix: ...`, `docs: ...`), lalu merge ke `main` setelah diuji.

---

## 🛠️ Cara Menjalankan (Template Setelah Kode Selesai)

1. Import `database/klinik_hewan.sql` ke MySQL/MariaDB.
2. Sesuaikan konfigurasi database (host, port, user, password) di `DatabaseConnection.java`.
3. Jalankan melalui IDE (`Main.java`) atau jalankan file JAR:
   ```bash
   java -jar Tubes-PBO-Sahabat-Sejati.jar
   ```
