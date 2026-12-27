<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class AnggotaIlmiTest extends TestCase
{
    use RefreshDatabase;

    public function test_entitas_resepsionis_pemilik_hewan_dan_antrean_memenuhi_pbo(): void
    {
        $this->assertTrue(class_exists(\App\Models\Resepsionis::class), 'Model Resepsionis belum dibuat.');
        $this->assertTrue(class_exists(\App\Models\Pemilik::class), 'Model Pemilik belum dibuat.');
        $this->assertTrue(class_exists(\App\Models\Hewan::class), 'Model Hewan belum dibuat.');
        $this->assertTrue(class_exists(\App\Models\Antrean::class), 'Model Antrean belum dibuat.');

        $this->assertTrue(
            is_subclass_of(\App\Models\Resepsionis::class, \App\Models\Base\PegawaiKlinik::class),
            'Resepsionis harus mewarisi PegawaiKlinik.'
        );

        // Uji enkapsulasi validasi berat_badan pada Hewan
        $hewan = new \App\Models\Hewan();
        $this->expectException(InvalidArgumentException::class);
        $hewan->setBeratBadan(-2.5);
    }

    public function test_resepsionis_bisa_crud_pemilik_hewan_dan_daftar_antrean_harian(): void
    {
        $this->seed();

        $resepsionis = \App\Models\Resepsionis::where('username', 'resepsionis1')->firstOrFail();

        // 1. Tambah Pemilik
        $this->actingAs($resepsionis, 'resepsionis')
            ->post(route('resepsionis.pemiliks.store'), [
                'nama_pemilik' => 'Dewi Sartika',
                'no_hp' => '082200001111',
                'alamat' => 'Jl. Merdeka No. 10, Bandung',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('pemiliks', ['nama_pemilik' => 'Dewi Sartika']);
        $pemilik = \App\Models\Pemilik::where('nama_pemilik', 'Dewi Sartika')->firstOrFail();

        // 2. Tambah Hewan milik Pemilik tersebut
        $this->actingAs($resepsionis, 'resepsionis')
            ->post(route('resepsionis.hewans.store'), [
                'id_pemilik' => $pemilik->id_pemilik,
                'nama_hewan' => 'Kiko',
                'jenis_hewan' => 'Kucing',
                'ras' => 'Persia',
                'umur' => 2,
                'jenis_kelamin' => 'Jantan',
                'berat_badan' => 4.5,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('hewans', ['nama_hewan' => 'Kiko']);
        $hewan = \App\Models\Hewan::where('nama_hewan', 'Kiko')->firstOrFail();

        // 3. Daftarkan ke Antrean (seeder sudah punya 3 antrean hari ini -> otomatis jadi #4)
        $this->actingAs($resepsionis, 'resepsionis')
            ->post(route('resepsionis.antreans.store'), [
                'id_hewan' => $hewan->id_hewan,
                'id_dokter' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('antreans', [
            'id_hewan' => $hewan->id_hewan,
            'id_resepsionis' => $resepsionis->id_resepsionis,
            'nomor_antrean' => 4,
            'status' => 'menunggu',
        ]);
    }
}
