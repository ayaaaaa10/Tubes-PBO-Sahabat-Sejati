<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BulkPasienSeeder extends Seeder
{
    /**
     * Seeder data dummy massal: 200 pasien hewan beserta pemilik,
     * antrean lintas hari (30 hari terakhir + hari ini), pemeriksaan, dan pembayaran.
     *
     * Jalankan dengan:
     * php artisan db:seed --class=BulkPasienSeeder
     */
    public function run(): void
    {
        $dokterIds = DB::table('dokters')->pluck('id_dokter')->all();
        $resepsionisIds = DB::table('resepsionis')->pluck('id_resepsionis')->all();
        $kasirIds = DB::table('kasirs')->pluck('id_kasir')->all();

        if ($dokterIds === [] || $kasirIds === []) {
            $this->call(DatabaseSeeder::class);
            $dokterIds = DB::table('dokters')->pluck('id_dokter')->all();
            $resepsionisIds = DB::table('resepsionis')->pluck('id_resepsionis')->all();
            $kasirIds = DB::table('kasirs')->pluck('id_kasir')->all();
        }

        $namaDepan = [
            'Adi', 'Agus', 'Ahmad', 'Alya', 'Andi', 'Angga', 'Anisa', 'Arief', 'Bagas', 'Bayu',
            'Budi', 'Cahya', 'Citra', 'Deni', 'Desi', 'Dewi', 'Dian', 'Dimas', 'Dina', 'Eka',
            'Eko', 'Fajar', 'Farah', 'Fauzan', 'Fitri', 'Galih', 'Gita', 'Hadi', 'Hana', 'Hendra',
            'Ilham', 'Indah', 'Intan', 'Irfan', 'Joko', 'Kartika', 'Kevin', 'Laila', 'Lestari', 'Lutfi',
            'Maya', 'Mega', 'Nadia', 'Naufal', 'Nisa', 'Novita', 'Putra', 'Putri', 'Raka', 'Rani',
            'Ratna', 'Reza', 'Rina', 'Rizky', 'Sari', 'Satria', 'Siti', 'Tari', 'Teguh', 'Wulan',
        ];
        $namaBelakang = [
            'Pratama', 'Saputra', 'Wijaya', 'Lestari', 'Kusuma', 'Hidayat', 'Nugroho', 'Ramadhan',
            'Santoso', 'Permata', 'Utami', 'Maulana', 'Fauzi', 'Setiawan', 'Rahmawati', 'Kurniawan',
            'Syahputra', 'Anggraini', 'Purnama', 'Hakim',
        ];
        $jalanList = [
            'Jl. Merdeka', 'Jl. Asia Afrika', 'Jl. Dago', 'Jl. Riau', 'Jl. Buah Batu',
            'Jl. Setiabudi', 'Jl. Pasteur', 'Jl. Cihampelas', 'Jl. Sudirman', 'Jl. Ahmad Yani',
        ];

        $namaHewanList = [
            'Milo', 'Mochi', 'Luna', 'Coco', 'Oreo', 'Simba', 'Nala', 'Boba', 'Kiko', 'Bella',
            'Charlie', 'Max', 'Molly', 'Chiko', 'Toby', 'Zoe', 'Leo', 'Bruno', 'Poppy', 'Loki',
            'Snowy', 'Cleo', 'Biscuit', 'Pudding', 'Ginger', 'Misty', 'Rocky', 'Ruby', 'Shadow', 'Sunny',
        ];
        $jenisRas = [
            ['jenis' => 'Kucing', 'ras' => ['Persia', 'Anggora', 'Domestik', 'Scottish Fold', 'British Shorthair', 'Maine Coon']],
            ['jenis' => 'Anjing', 'ras' => ['Poodle', 'Golden Retriever', 'Shih Tzu', 'Pomeranian', 'Beagle', 'Chihuahua']],
            ['jenis' => 'Kelinci', 'ras' => ['Holland Lop', 'Anggora', 'Rex', 'Flemish Giant']],
            ['jenis' => 'Burung', 'ras' => ['Lovebird', 'Kenari', 'Parkit', 'Cockatiel']],
        ];

        $keluhanList = [
            'Nafsu makan menurun sejak 2 hari dan tampak lemas',
            'Gatal-gatal pada kulit, sering menggaruk dan bulu rontok',
            'Muntah 2 kali sejak pagi dan feses agak lembek',
            'Jadwal vaksinasi tahunan dan cek kesehatan rutin',
            'Bersin-bersin dan keluar cairan bening dari hidung',
            'Telinga sering digaruk dan tampak kemerahan',
            'Luka lecet di kaki akibat bermain di luar rumah',
            'Pemeriksaan gigi, karang gigi, dan bau mulut',
            'Demam ringan dan kurang aktif sejak kemarin sore',
            'Kontrol pasca pengobatan minggu lalu',
        ];
        $diagnosaList = [
            'Infeksi saluran pencernaan ringan (gastroenteritis)',
            'Dermatitis alergi & infeksi jamur kulit ringan',
            'Infeksi saluran pernapasan atas (flu ringan)',
            'Kondisi sehat — layak vaksinasi',
            'Otitis eksterna ringan pada telinga',
            'Luka superfisial jaringan lunak',
            'Plak & gingivitis ringan',
            'Keletihan & dehidrasi ringan',
        ];
        $tindakanList = [
            'Pemberian terapi cairan, vitamin, dan injeksi anti-radang',
            'Pembersihan area kulit dan pemberian salep antijamur',
            'Pemberian antibiotik spektrum luas dan multivitamin',
            'Penyuntikan vaksin lengkap dan observasi 15 menit',
            'Pembersihan saluran telinga dan tetes telinga',
            'Pembersihan luka dengan antiseptik dan balut steril',
            'Scaling gigi ringan dan cairan kumur antiseptik',
        ];
        $obatList = [
            'Vitamin B Kompleks 1x1, Probiotik 2x1',
            'Salep Ketoconazole oles 2x sehari',
            'Amoxicillin Sirup 2x1 selama 5 hari',
            'Kartu vaksin & vitamin penambah daya tahan tubuh',
            'Obat tetes telinga 2 tetes pagi & malam',
            'Antiseptik semprot & suplemen pemulihan luka',
            null,
        ];
        $metodeList = ['Tunai', 'QRIS', 'Transfer', 'Debit'];

        $nomorPerTanggal = DB::table('antreans')
            ->select('tanggal_kunjungan', DB::raw('MAX(nomor_antrean) as max_no'))
            ->groupBy('tanggal_kunjungan')
            ->pluck('max_no', 'tanggal_kunjungan')
            ->toArray();

        DB::transaction(function () use (
            $dokterIds,
            $resepsionisIds,
            $kasirIds,
            $namaDepan,
            $namaBelakang,
            $jalanList,
            $namaHewanList,
            $jenisRas,
            $keluhanList,
            $diagnosaList,
            $tindakanList,
            $obatList,
            $metodeList,
            &$nomorPerTanggal
        ): void {
            $pemilikIds = [];
            $now = now();
            $dokterAktifIds = \App\Models\Dokter::all()
                ->filter(fn (\App\Models\Dokter $d): bool => $d->isDalamJamPraktik())
                ->pluck('id_dokter')
                ->all();

            // Buat 140 pemilik baru (sebagian punya 2 hewan agar total tepat 200 pasien hewan)
            for ($p = 1; $p <= 140; $p++) {
                $nama = $namaDepan[array_rand($namaDepan)] . ' ' . $namaBelakang[array_rand($namaBelakang)];
                $jalan = $jalanList[array_rand($jalanList)] . ' No. ' . random_int(1, 220) . ', Bandung';
                $hp = '08' . random_int(11, 99) . str_pad((string) random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT);

                $pemilikIds[] = DB::table('pemiliks')->insertGetId([
                    'nama_pemilik' => $nama,
                    'no_hp' => $hp,
                    'alamat' => $jalan,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Buat tepat 200 pasien hewan + 200 antrean + pemeriksaan & pembayaran
            for ($i = 1; $i <= 200; $i++) {
                $pemilikId = $pemilikIds[($i - 1) % count($pemilikIds)];
                $kat = $jenisRas[array_rand($jenisRas)];
                $ras = $kat['ras'][array_rand($kat['ras'])];
                $namaHewan = $namaHewanList[array_rand($namaHewanList)] . ' ' . $i;

                $hewanId = DB::table('hewans')->insertGetId([
                    'id_pemilik' => $pemilikId,
                    'nama_hewan' => $namaHewan,
                    'jenis_hewan' => $kat['jenis'],
                    'ras' => $ras,
                    'umur' => random_int(1, 10),
                    'jenis_kelamin' => random_int(0, 1) === 1 ? 'Jantan' : 'Betina',
                    'berat_badan' => random_int(12, 180) / 10,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Sebar kunjungan dari 29 hari lalu hingga hari ini (30 hari)
                $daysAgo = $i <= 12 ? 0 : random_int(1, 29);
                $tgl = today()->subDays($daysAgo)->toDateString();
                $nomorPerTanggal[$tgl] = ($nomorPerTanggal[$tgl] ?? 0) + 1;
                $nomorAntrean = $nomorPerTanggal[$tgl];

                // Untuk hari ini: campur menunggu/diperiksa/selesai; hari lalu: selesai
                $statusAntrean = $daysAgo === 0
                    ? ($i <= 6 ? 'menunggu' : ($i <= 9 ? 'diperiksa' : 'selesai'))
                    : 'selesai';

                $dokterId = ($daysAgo === 0 && $dokterAktifIds !== [])
                    ? $dokterAktifIds[array_rand($dokterAktifIds)]
                    : $dokterIds[array_rand($dokterIds)];
                $resepsionisId = $resepsionisIds !== [] ? $resepsionisIds[array_rand($resepsionisIds)] : null;
                $keluhan = $keluhanList[array_rand($keluhanList)];

                $antreanId = DB::table('antreans')->insertGetId([
                    'id_hewan' => $hewanId,
                    'id_dokter' => $dokterId,
                    'id_resepsionis' => $resepsionisId,
                    'nomor_antrean' => $nomorAntrean,
                    'tanggal_kunjungan' => $tgl,
                    'status' => $statusAntrean,
                    'keluhan_awal' => $keluhan,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                if ($statusAntrean === 'selesai') {
                    $pemeriksaanId = DB::table('pemeriksaans')->insertGetId([
                        'id_antrean' => $antreanId,
                        'id_hewan' => $hewanId,
                        'id_dokter' => $dokterId,
                        'keluhan' => $keluhan,
                        'diagnosa' => $diagnosaList[array_rand($diagnosaList)],
                        'tindakan_medis' => $tindakanList[array_rand($tindakanList)],
                        'catatan_obat' => $obatList[array_rand($obatList)],
                        'tanggal_periksa' => $tgl,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    // Sebagian kecil transaksi terbaru belum lunas agar menu Tagihan Menunggu Kasir terisi
                    $isBelumLunas = $daysAgo === 0 && $i >= 11;
                    $biayaJasa = random_int(5, 25) * 10000;
                    $biayaObat = random_int(0, 12) * 10000;
                    $total = $biayaJasa + $biayaObat;

                    DB::table('pembayarans')->insert([
                        'id_pemeriksaan' => $pemeriksaanId,
                        'id_kasir' => $kasirIds[array_rand($kasirIds)],
                        'biaya_jasa' => $biayaJasa,
                        'biaya_obat' => $biayaObat,
                        'total_biaya' => $total,
                        'metode_bayar' => $metodeList[array_rand($metodeList)],
                        'status_bayar' => $isBelumLunas ? 'belum_lunas' : 'lunas',
                        'tanggal_bayar' => $isBelumLunas ? null : "{$tgl} " . sprintf('%02d:%02d:00', random_int(9, 17), random_int(0, 59)),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        });
    }
}
