<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use ReflectionClass;
use Tests\TestCase;

class AnggotaNuguaTest extends TestCase
{
    use RefreshDatabase;

    public function test_sembilan_tabel_erd_terbuat_dan_tabel_users_tidak_ada(): void
    {
        $this->assertFalse(Schema::hasTable('users'), 'Tabel gabungan users tidak boleh ada.');

        $expectedTables = [
            'admins' => 'id_admin',
            'resepsionis' => 'id_resepsionis',
            'dokters' => 'id_dokter',
            'kasirs' => 'id_kasir',
            'pemiliks' => 'id_pemilik',
            'hewans' => 'id_hewan',
            'antreans' => 'id_antrean',
            'pemeriksaans' => 'id_pemeriksaan',
            'pembayarans' => 'id_pembayaran',
        ];

        foreach ($expectedTables as $table => $pk) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} belum ada.");
            $this->assertTrue(Schema::hasColumn($table, $pk), "Primary key {$pk} pada tabel {$table} belum ada.");
        }
    }

    public function test_database_seeder_mengisi_data_awal_empat_peran_dan_transaksi(): void
    {
        $this->seed();

        $this->assertDatabaseCount('admins', 1);
        $this->assertDatabaseCount('resepsionis', 2);
        $this->assertDatabaseCount('dokters', 12);
        $this->assertDatabaseCount('kasirs', 2);
        $this->assertDatabaseCount('pemiliks', 3);
        $this->assertDatabaseCount('hewans', 4);
        $this->assertDatabaseCount('antreans', 3);
        $this->assertDatabaseCount('pemeriksaans', 1);
        $this->assertDatabaseCount('pembayarans', 1);
    }

    public function test_kontrak_interface_cetak_nota_dan_abstract_pegawai_klinik_ada(): void
    {
        $this->assertTrue(
            interface_exists(\App\Contracts\CetakNota::class),
            'Interface App\Contracts\CetakNota belum dibuat.'
        );

        $this->assertTrue(
            class_exists(\App\Models\Base\PegawaiKlinik::class),
            'Abstract class App\Models\Base\PegawaiKlinik belum dibuat.'
        );

        $reflection = new ReflectionClass(\App\Models\Base\PegawaiKlinik::class);
        $this->assertTrue($reflection->isAbstract(), 'PegawaiKlinik harus bersifat abstract.');
    }

    public function test_entitas_dokter_kasir_pemeriksaan_dan_pembayaran_memenuhi_prinsip_pbo(): void
    {
        $this->assertTrue(class_exists(\App\Models\Dokter::class), 'Model Dokter belum dibuat.');
        $this->assertTrue(class_exists(\App\Models\Kasir::class), 'Model Kasir belum dibuat.');
        $this->assertTrue(class_exists(\App\Models\Pemeriksaan::class), 'Model Pemeriksaan belum dibuat.');
        $this->assertTrue(class_exists(\App\Models\Pembayaran::class), 'Model Pembayaran belum dibuat.');

        $this->assertTrue(
            is_subclass_of(\App\Models\Dokter::class, \App\Models\Base\PegawaiKlinik::class),
            'Dokter harus mewarisi PegawaiKlinik.'
        );
        $this->assertTrue(
            is_subclass_of(\App\Models\Kasir::class, \App\Models\Base\PegawaiKlinik::class),
            'Kasir harus mewarisi PegawaiKlinik.'
        );
        $this->assertTrue(
            is_subclass_of(\App\Models\Pembayaran::class, \App\Contracts\CetakNota::class),
            'Pembayaran harus mengimplementasikan interface CetakNota.'
        );

        $pembayaran = new \App\Models\Pembayaran();
        $this->assertEquals(100000.0, $pembayaran->hitungTotal(100000));
        $this->assertEquals(150000.0, $pembayaran->hitungTotal(100000, 50000));
    }

    public function test_konfigurasi_empat_guard_auth_dan_halaman_login_tersedia(): void
    {
        $guards = array_keys(config('auth.guards', []));
        foreach (['admin', 'resepsionis', 'dokter', 'kasir'] as $guard) {
            $this->assertContains($guard, $guards, "Guard '{$guard}' belum didaftarkan di config/auth.php.");
        }

        $this->get('/login')->assertOk();
    }

    public function test_dokter_bisa_login_dan_mengisi_pemeriksaan(): void
    {
        $this->seed();

        $this->post('/login', [
            'username' => 'dokter1',
            'password' => 'password123',
        ])->assertRedirect();

        $this->assertAuthenticated('dokter');

        $dokter = \App\Models\Dokter::where('username', 'dokter1')->firstOrFail();

        $this->actingAs($dokter, 'dokter')
            ->get(route('dokter.antrean.index'))
            ->assertOk()
            ->assertSee('Antrean Aktif')
            ->assertSee('Pasien Selesai Diperiksa Hari Ini');

        $this->actingAs($dokter, 'dokter')
            ->getJson(route('dokter.antrean.index'))
            ->assertOk()
            ->assertJsonStructure(['summary' => ['menunggu', 'diperiksa', 'selesai', 'sudah_dicek'], 'antrean_aktif', 'antrean_selesai']);

        $this->actingAs($dokter, 'dokter')
            ->get(route('dokter.riwayat.index'))
            ->assertOk();

        $this->actingAs($dokter, 'dokter')
            ->get(route('dokter.pasien.index'))
            ->assertOk();

        $this->actingAs($dokter, 'dokter')
            ->get(route('dokter.jadwal.index'))
            ->assertOk()
            ->assertSee('Drh. Nadia Putri');

        $this->actingAs($dokter, 'dokter')
            ->put(route('dokter.jadwal.update'), [
                'jadwal_baru' => 'Senin - Sabtu, 09:00 - 17:00',
                'alasan' => 'Penyesuaian jam praktik',
            ])
            ->assertRedirect(route('dokter.jadwal.index'));

        $this->assertDatabaseHas('permintaan_jadwals', [
            'id_dokter' => $dokter->id_dokter,
            'jadwal_baru' => 'Senin - Sabtu, 09:00 - 17:00',
            'status' => 'menunggu',
        ]);

        // Jadwal dokter belum berubah sebelum Admin menyetujui
        $this->assertDatabaseHas('dokters', [
            'id_dokter' => $dokter->id_dokter,
            'jadwal_praktik' => 'Senin - Rabu, 08:00 - 15:00',
        ]);

        // Antrean #2 milik dokter1 (status awal: menunggu)
        $this->actingAs($dokter, 'dokter')
            ->post(route('dokter.pemeriksaan.store', 2), [
                'keluhan' => 'Demam dan lemas',
                'diagnosa' => 'Infeksi virus ringan',
                'tindakan_medis' => 'Injeksi antipiretik & vitamin',
                'catatan_obat' => 'Vitamin B kompleks 1x1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('pemeriksaans', [
            'id_antrean' => 2,
            'id_dokter' => $dokter->id_dokter,
        ]);
        $this->assertDatabaseHas('antreans', [
            'id_antrean' => 2,
            'status' => 'selesai',
        ]);
    }

    public function test_kasir_bisa_proses_pembayaran_dan_cetak_nota_pdf(): void
    {
        $this->seed();

        $kasir = \App\Models\Kasir::where('username', 'kasir1')->firstOrFail();

        $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.pembayaran.index'))
            ->assertOk();

        $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.riwayat.index'))
            ->assertOk()
            ->assertSee('Pembayaran Lunas Hari Ini')
            ->assertSee('Riwayat Pembayaran Sebelumnya');

        $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.rekap.index'))
            ->assertOk();

        $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.pembayaran.create', 1))
            ->assertOk()
            ->assertSee('Proses Pembayaran');

        $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.pembayaran.nota', 1))
            ->assertOk()
            ->assertSee('Struk Pembayaran Layanan Klinik');

        $response = $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.pembayaran.nota.pdf', 1));

        $response->assertOk();
        $this->assertStringContainsString(
            'application/pdf',
            strtolower((string) $response->headers->get('Content-Type'))
        );
    }

    public function test_sistem_otomatis_mengirim_antrean_ke_dokter_dengan_antrean_tersedikit(): void
    {
        $this->seed();

        // Seeder: dokter1 punya 1 antrean menunggu (#2), dokter2 punya 1 antrean menunggu (#3).
        // Tambahkan 1 antrean lagi ke dokter1 sehingga dokter1=2, dokter2=1.
        \Illuminate\Support\Facades\DB::table('antreans')->insert([
            'id_hewan' => 2,
            'id_dokter' => 1,
            'id_resepsionis' => 1,
            'nomor_antrean' => 4,
            'tanggal_kunjungan' => today()->toDateString(),
            'status' => 'menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $allocator = new \App\Services\AntreanAllocator();
        $dokterTerpilih = $allocator->pilihDokterTersedikit();

        $this->assertSame(3, $dokterTerpilih->getId());

        $idAntreanBaru = $allocator->daftarkanOtomatis(2, 1);
        $this->assertDatabaseHas('antreans', [
            'id_antrean' => $idAntreanBaru,
            'id_dokter' => 3,
            'nomor_antrean' => 5,
            'status' => 'menunggu',
        ]);
    }

    public function test_dokter_dibatasi_di_luar_hari_jam_praktik_kecuali_riwayat_rekam_medis(): void
    {
        $this->seed();

        $dokter = \App\Models\Dokter::where('username', 'dokter1')->firstOrFail();

        // Uji submit jadwal terstruktur (hari + jam)
        $this->actingAs($dokter, 'dokter')
            ->put(route('dokter.jadwal.update'), [
                'hari_mulai' => 'Selasa',
                'hari_selesai' => 'Rabu',
                'jam_mulai' => '08:00',
                'jam_selesai' => '15:00',
                'alasan' => 'Jadwal baru',
            ])
            ->assertRedirect(route('dokter.jadwal.index'));

        $this->assertDatabaseHas('permintaan_jadwals', [
            'id_dokter' => $dokter->id_dokter,
            'jadwal_baru' => 'Selasa - Rabu, 08:00 - 15:00',
            'status' => 'menunggu',
        ]);

        // Simulasikan Admin menyetujui jadwal Selasa - Rabu, 08:00 - 15:00
        $dokter->aturJadwal('Selasa - Rabu, 08:00 - 15:00');

        // Di luar hari/jam praktik (Kamis pukul 10:00) -> antrean & jadwal diblokir, riwayat tetap bisa
        $this->travelTo(\Carbon\Carbon::parse('2026-12-31 10:00:00')); // Kamis

        $this->actingAs($dokter, 'dokter')
            ->get(route('dokter.antrean.index'))
            ->assertOk()
            ->assertSee('Di Luar Hari / Jam Kerja');

        $this->actingAs($dokter, 'dokter')
            ->get(route('dokter.jadwal.index'))
            ->assertOk()
            ->assertSee('Di Luar Hari / Jam Kerja');

        $this->actingAs($dokter, 'dokter')
            ->get(route('dokter.riwayat.index'))
            ->assertOk()
            ->assertDontSee('Di Luar Hari / Jam Kerja');

        $this->actingAs($dokter, 'dokter')
            ->get(route('dokter.pasien.index'))
            ->assertOk()
            ->assertDontSee('Di Luar Hari / Jam Kerja');

        // Di dalam hari/jam praktik (Selasa pukul 10:00) -> antrean dapat diakses
        $this->travelTo(\Carbon\Carbon::parse('2026-12-29 10:00:00')); // Selasa

        $this->actingAs($dokter, 'dokter')
            ->get(route('dokter.antrean.index'))
            ->assertOk()
            ->assertSee('Antrean Aktif')
            ->assertDontSee('Di Luar Hari / Jam Kerja');

        $this->travelBack();
    }

    public function test_kasir_dinonaktifkan_di_luar_hari_jam_kerja(): void
    {
        $this->seed();

        $kasir = \App\Models\Kasir::where('username', 'kasir1')->firstOrFail();
        $admin = \App\Models\Admin::where('username', 'admin')->firstOrFail();

        // Di luar jam kerja (Selasa pukul 19:00) -> semua sistem kasir nonaktif, admin tetap aktif
        $this->travelTo(\Carbon\Carbon::parse('2026-12-29 19:00:00'));

        $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.pembayaran.index'))
            ->assertStatus(403)
            ->assertSee('Di Luar Hari / Jam Kerja');

        $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.riwayat.index'))
            ->assertStatus(403)
            ->assertSee('Di Luar Hari / Jam Kerja');

        $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.rekap.index'))
            ->assertStatus(403)
            ->assertSee('Di Luar Hari / Jam Kerja');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.laporan.index'))
            ->assertOk();

        // Di dalam jam kerja (Selasa pukul 10:00) -> kasir normal
        $this->travelTo(\Carbon\Carbon::parse('2026-12-29 10:00:00'));

        $this->actingAs($kasir, 'kasir')
            ->get(route('kasir.pembayaran.index'))
            ->assertOk()
            ->assertDontSee('Di Luar Hari / Jam Kerja');

        $this->travelBack();
    }

    public function test_resepsionis_pendaftaran_terpadu_dan_alert_kepadatan_antrean(): void
    {
        $this->seed();

        $resepsionis = \App\Models\Resepsionis::where('username', 'resepsionis1')->firstOrFail();

        // 1. Pendaftaran terpadu 1 form (Pemilik + Hewan + Antrean sekaligus)
        $this->actingAs($resepsionis, 'resepsionis')
            ->post(route('resepsionis.antreans.store'), [
                'mode' => 'baru',
                'nama_pemilik' => 'Siti Aisyah',
                'no_hp' => '081233445566',
                'alamat' => 'Jl. Asia Afrika No. 5',
                'nama_hewan' => 'Boba',
                'jenis_hewan' => 'Kucing',
                'ras' => 'Scottish Fold',
                'umur' => 1,
                'jenis_kelamin' => 'Betina',
                'berat_badan' => 3.2,
                'id_dokter' => 'auto',
            ])
            ->assertRedirect(route('resepsionis.antreans.index'));

        $this->assertDatabaseHas('pemiliks', ['nama_pemilik' => 'Siti Aisyah']);
        $this->assertDatabaseHas('hewans', ['nama_hewan' => 'Boba']);
        $hewan = \App\Models\Hewan::where('nama_hewan', 'Boba')->firstOrFail();
        $this->assertDatabaseHas('antreans', ['id_hewan' => $hewan->id_hewan, 'status' => 'menunggu']);

        // Total saat ini < 10 -> Antrean Sedikit
        $this->actingAs($resepsionis, 'resepsionis')
            ->get(route('resepsionis.antreans.index'))
            ->assertOk()
            ->assertSee('Antrean Sedikit');

        // Tambah hingga 15 antrean hari ini -> Antrean Sedang
        $currentCount = \App\Models\Antrean::whereDate('tanggal_kunjungan', today()->toDateString())->count();
        for ($i = $currentCount + 1; $i <= 15; $i++) {
            \App\Models\Antrean::create([
                'id_hewan' => $hewan->id_hewan,
                'id_dokter' => 1,
                'id_resepsionis' => $resepsionis->id_resepsionis,
                'nomor_antrean' => $i,
                'tanggal_kunjungan' => today()->toDateString(),
                'status' => 'menunggu',
            ]);
        }

        $this->actingAs($resepsionis, 'resepsionis')
            ->get(route('resepsionis.antreans.index'))
            ->assertOk()
            ->assertSee('Antrean Sedang');

        // Tambah hingga 20 antrean hari ini -> Antrean Penuh
        for ($i = 16; $i <= 20; $i++) {
            \App\Models\Antrean::create([
                'id_hewan' => $hewan->id_hewan,
                'id_dokter' => 1,
                'id_resepsionis' => $resepsionis->id_resepsionis,
                'nomor_antrean' => $i,
                'tanggal_kunjungan' => today()->toDateString(),
                'status' => 'menunggu',
            ]);
        }

        $this->actingAs($resepsionis, 'resepsionis')
            ->get(route('resepsionis.antreans.index'))
            ->assertOk()
            ->assertSee('Antrean Penuh');
    }

    public function test_alokasi_dokter_otomatis_sesuai_kategori_dan_jadwal_praktik(): void
    {
        $this->seed();

        // Pastikan setiap kategori punya 4 dokter (total 12 dokter)
        $this->assertSame(4, \App\Models\Dokter::where('spesialisasi', 'Hewan Kecil & Bedah Umum')->count());
        $this->assertSame(4, \App\Models\Dokter::where('spesialisasi', 'Vaksinasi & Penyakit Dalam')->count());
        $this->assertSame(4, \App\Models\Dokter::where('spesialisasi', 'Kesehatan Kulit, Gigi & Eksotik')->count());

        $resepsionis = \App\Models\Resepsionis::where('username', 'resepsionis1')->firstOrFail();

        // Selasa pukul 20:00 WIB -> dokter9 (Senin-Rabu 08-16), dokter11 & dokter12 (Kamis-Sabtu) di luar jadwal,
        // hanya dokter10 (Senin - Rabu, 13:00 - 23:00) yang sedang praktik pada kategori Kesehatan Kulit, Gigi & Eksotik
        $this->travelTo(\Carbon\Carbon::parse('2026-12-29 20:00:00'));

        $this->actingAs($resepsionis, 'resepsionis')
            ->post(route('resepsionis.antreans.store'), [
                'mode' => 'baru',
                'nama_pemilik' => 'Rina Kartika',
                'no_hp' => '081299887766',
                'alamat' => 'Jl. Dago No. 12',
                'nama_hewan' => 'Kiki',
                'jenis_hewan' => 'Kucing',
                'ras' => 'Anggora',
                'umur' => 2,
                'jenis_kelamin' => 'Betina',
                'berat_badan' => 3.5,
                'kategori_keluhan' => 'Kesehatan Kulit, Gigi & Eksotik',
                'keluhan_awal' => 'Gatal dan bulu rontok',
            ])
            ->assertRedirect(route('resepsionis.antreans.index'));

        $dokter10 = \App\Models\Dokter::where('username', 'dokter10')->firstOrFail();
        $hewan = \App\Models\Hewan::where('nama_hewan', 'Kiki')->firstOrFail();

        $this->assertDatabaseHas('antreans', [
            'id_hewan' => $hewan->id_hewan,
            'id_dokter' => $dokter10->getId(),
            'keluhan_awal' => 'Gatal dan bulu rontok',
        ]);

        // Dokter bisa langsung melihat keluhan awal di daftar antrean & form pemeriksaan
        $this->actingAs($dokter10, 'dokter')
            ->get(route('dokter.antrean.index'))
            ->assertOk()
            ->assertSee('Gatal dan bulu rontok');

        $antrean = \App\Models\Antrean::where('id_hewan', $hewan->id_hewan)->firstOrFail();
        $this->actingAs($dokter10, 'dokter')
            ->get(route('dokter.pemeriksaan.create', $antrean->id_antrean))
            ->assertOk()
            ->assertSee('Gatal dan bulu rontok');

        $this->travelBack();
    }
}
