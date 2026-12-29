<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $today = $now->toDateString();
        $password = Hash::make('password123');

        // 1. Admins
        DB::table('admins')->insert([
            [
                'username' => 'admin',
                'password' => $password,
                'nama_admin' => 'Malika Alya Fauziahaty',
                'no_hp' => '081234567890',
                'jabatan' => 'Kepala Operasional Klinik',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 2. Resepsionis
        DB::table('resepsionis')->insert([
            [
                'username' => 'resepsionis1',
                'password' => $password,
                'nama_resepsionis' => 'Mochamad Ilmi Fasya',
                'no_hp' => '081298765431',
                'shift' => 'Pagi',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'resepsionis2',
                'password' => $password,
                'nama_resepsionis' => 'Siti Rahma',
                'no_hp' => '081298765432',
                'shift' => 'Siang',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 3. Dokters (3 Kategori x 4 Dokter = 12 Dokter: 2 Senin-Rabu, 2 Kamis-Sabtu per kategori)
        DB::table('dokters')->insert([
            // Kategori 1: Hewan Kecil & Bedah Umum (2 Senin-Rabu, 2 Kamis-Sabtu)
            [
                'username' => 'dokter1',
                'password' => $password,
                'nama_dokter' => 'Drh. Andi Muhammad Nugua',
                'no_hp' => '081311223344',
                'spesialisasi' => 'Hewan Kecil & Bedah Umum',
                'jadwal_praktik' => 'Senin - Rabu, 08:00 - 16:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            // Kategori 2: Vaksinasi & Penyakit Dalam (urutan ID 2 dipertahankan untuk konsistensi test)
            [
                'username' => 'dokter2',
                'password' => $password,
                'nama_dokter' => 'Drh. Nadia Putri',
                'no_hp' => '081311223355',
                'spesialisasi' => 'Vaksinasi & Penyakit Dalam',
                'jadwal_praktik' => 'Kamis - Sabtu, 08:00 - 16:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'dokter3',
                'password' => $password,
                'nama_dokter' => 'Drh. Bima Pratama',
                'no_hp' => '081311223303',
                'spesialisasi' => 'Hewan Kecil & Bedah Umum',
                'jadwal_praktik' => 'Senin - Rabu, 13:00 - 23:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'dokter4',
                'password' => $password,
                'nama_dokter' => 'Drh. Citra Lestari',
                'no_hp' => '081311223304',
                'spesialisasi' => 'Hewan Kecil & Bedah Umum',
                'jadwal_praktik' => 'Kamis - Sabtu, 08:00 - 16:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'dokter5',
                'password' => $password,
                'nama_dokter' => 'Drh. Dimas Wijaya',
                'no_hp' => '081311223305',
                'spesialisasi' => 'Hewan Kecil & Bedah Umum',
                'jadwal_praktik' => 'Kamis - Sabtu, 13:00 - 23:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'dokter6',
                'password' => $password,
                'nama_dokter' => 'Drh. Eka Saputra',
                'no_hp' => '081311223306',
                'spesialisasi' => 'Vaksinasi & Penyakit Dalam',
                'jadwal_praktik' => 'Senin - Rabu, 08:00 - 16:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'dokter7',
                'password' => $password,
                'nama_dokter' => 'Drh. Farah Nabila',
                'no_hp' => '081311223307',
                'spesialisasi' => 'Vaksinasi & Penyakit Dalam',
                'jadwal_praktik' => 'Senin - Rabu, 13:00 - 23:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'dokter8',
                'password' => $password,
                'nama_dokter' => 'Drh. Gilang Ramadhan',
                'no_hp' => '081311223308',
                'spesialisasi' => 'Vaksinasi & Penyakit Dalam',
                'jadwal_praktik' => 'Kamis - Sabtu, 13:00 - 23:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            // Kategori 3: Kesehatan Kulit, Gigi & Eksotik (2 Senin-Rabu, 2 Kamis-Sabtu)
            [
                'username' => 'dokter9',
                'password' => $password,
                'nama_dokter' => 'Drh. Hana Permata',
                'no_hp' => '081311223309',
                'spesialisasi' => 'Kesehatan Kulit, Gigi & Eksotik',
                'jadwal_praktik' => 'Senin - Rabu, 08:00 - 16:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'dokter10',
                'password' => $password,
                'nama_dokter' => 'Drh. Irfan Hakim',
                'no_hp' => '081311223310',
                'spesialisasi' => 'Kesehatan Kulit, Gigi & Eksotik',
                'jadwal_praktik' => 'Senin - Rabu, 13:00 - 23:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'dokter11',
                'password' => $password,
                'nama_dokter' => 'Drh. Jihan Aulia',
                'no_hp' => '081311223311',
                'spesialisasi' => 'Kesehatan Kulit, Gigi & Eksotik',
                'jadwal_praktik' => 'Kamis - Sabtu, 08:00 - 16:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'dokter12',
                'password' => $password,
                'nama_dokter' => 'Drh. Kevin Mahendra',
                'no_hp' => '081311223312',
                'spesialisasi' => 'Kesehatan Kulit, Gigi & Eksotik',
                'jadwal_praktik' => 'Kamis - Sabtu, 13:00 - 23:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 4. Kasirs
        DB::table('kasirs')->insert([
            [
                'username' => 'kasir1',
                'password' => $password,
                'nama_kasir' => 'Rizky Pratama',
                'no_hp' => '081555667788',
                'loket' => 'Loket 1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username' => 'kasir2',
                'password' => $password,
                'nama_kasir' => 'Dina Marlina',
                'no_hp' => '081555667799',
                'loket' => 'Loket 2',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 5. Pemiliks
        DB::table('pemiliks')->insert([
            [
                'nama_pemilik' => 'Budi Santoso',
                'no_hp' => '082111112222',
                'alamat' => 'Jl. Sukabirus No. 12, Dayeuhkolot, Bandung',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_pemilik' => 'Citra Lestari',
                'no_hp' => '082133334444',
                'alamat' => 'Jl. Telekomunikasi No. 5, Bojongsoang, Bandung',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_pemilik' => 'Hendra Wijaya',
                'no_hp' => '082155556666',
                'alamat' => 'Jl. Buah Batu No. 88, Bandung',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 6. Hewans
        DB::table('hewans')->insert([
            [
                'id_pemilik' => 1,
                'nama_hewan' => 'Mochi',
                'jenis_hewan' => 'Kucing',
                'ras' => 'British Shorthair',
                'umur' => 2,
                'jenis_kelamin' => 'Betina',
                'berat_badan' => 4.20,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_pemilik' => 1,
                'nama_hewan' => 'Oreo',
                'jenis_hewan' => 'Kucing',
                'ras' => 'Domestik',
                'umur' => 1,
                'jenis_kelamin' => 'Jantan',
                'berat_badan' => 3.50,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_pemilik' => 2,
                'nama_hewan' => 'Bruno',
                'jenis_hewan' => 'Anjing',
                'ras' => 'Golden Retriever',
                'umur' => 3,
                'jenis_kelamin' => 'Jantan',
                'berat_badan' => 24.50,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_pemilik' => 3,
                'nama_hewan' => 'Snowy',
                'jenis_hewan' => 'Kelinci',
                'ras' => 'Holland Lop',
                'umur' => 1,
                'jenis_kelamin' => 'Betina',
                'berat_badan' => 1.80,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 7. Antreans
        DB::table('antreans')->insert([
            [
                'id_hewan' => 1,
                'id_dokter' => 1,
                'id_resepsionis' => 1,
                'nomor_antrean' => 1,
                'tanggal_kunjungan' => $today,
                'status' => 'selesai',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_hewan' => 3,
                'id_dokter' => 1,
                'id_resepsionis' => 1,
                'nomor_antrean' => 2,
                'tanggal_kunjungan' => $today,
                'status' => 'menunggu',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id_hewan' => 4,
                'id_dokter' => 2,
                'id_resepsionis' => 2,
                'nomor_antrean' => 3,
                'tanggal_kunjungan' => $today,
                'status' => 'menunggu',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 8. Pemeriksaans (untuk antrean #1 yang sudah selesai)
        DB::table('pemeriksaans')->insert([
            [
                'id_antrean' => 1,
                'id_hewan' => 1,
                'id_dokter' => 1,
                'keluhan' => 'Nafsu makan menurun sejak 2 hari dan sering menggaruk telinga.',
                'diagnosa' => 'Otitis eksterna ringan (infeksi tungau telinga).',
                'tindakan_medis' => 'Pembersihan saluran telinga & pemberian obat tetes telinga.',
                'catatan_obat' => 'Otopet Ear Drops 2x sehari selama 5 hari.',
                'tanggal_periksa' => $today,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 9. Pembayarans (untuk pemeriksaan #1)
        DB::table('pembayarans')->insert([
            [
                'id_pemeriksaan' => 1,
                'id_kasir' => 1,
                'biaya_jasa' => 100000.00,
                'biaya_obat' => 50000.00,
                'total_biaya' => 150000.00,
                'metode_bayar' => 'QRIS',
                'status_bayar' => 'lunas',
                'tanggal_bayar' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
