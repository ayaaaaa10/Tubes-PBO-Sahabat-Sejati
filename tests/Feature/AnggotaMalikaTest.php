<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnggotaMalikaTest extends TestCase
{
    use RefreshDatabase;

    public function test_entitas_admin_mewarisi_pegawai_klinik_dan_override_polimorfik(): void
    {
        $this->assertTrue(class_exists(\App\Models\Admin::class), 'Model Admin belum dibuat.');
        $this->assertTrue(
            is_subclass_of(\App\Models\Admin::class, \App\Models\Base\PegawaiKlinik::class),
            'Admin harus mewarisi PegawaiKlinik.'
        );

        $admin = new \App\Models\Admin([
            'nama_admin' => 'Malika Alya',
            'jabatan' => 'Kepala Operasional',
        ]);

        $this->assertSame('admin', $admin->getRole());
        $this->assertStringContainsString('Malika Alya', $admin->tampilInfo());
    }

    public function test_non_admin_ditolak_mengakses_halaman_kelola_admin(): void
    {
        $this->seed();

        $this->get('/admin/dokters')->assertRedirect('/login');
    }

    public function test_admin_bisa_crud_dokter_resepsionis_kasir_dan_admin(): void
    {
        $this->seed();

        $admin = \App\Models\Admin::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dokters.index'))
            ->assertOk()
            ->assertSee('Drh. Andi Muhammad Nugua');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.dokters.store'), [
                'username' => 'dokter_baru',
                'password' => 'password123',
                'nama_dokter' => 'Drh. Raka Pratama',
                'no_hp' => '081900001111',
                'spesialisasi' => 'Dermatologi Hewan',
                'jadwal_praktik' => 'Sabtu - Minggu, 09:00 - 16:00',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('dokters', ['username' => 'dokter_baru']);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.resepsionis.store'), [
                'username' => 'resepsionis_baru',
                'password' => 'password123',
                'nama_resepsionis' => 'Nadia Putri',
                'no_hp' => '081900002222',
                'shift' => 'Sore',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('resepsionis', ['username' => 'resepsionis_baru']);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.kasirs.store'), [
                'username' => 'kasir_baru',
                'password' => 'password123',
                'nama_kasir' => 'Bagas Saputra',
                'no_hp' => '081900003333',
                'loket' => 'Loket 3',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('kasirs', ['username' => 'kasir_baru']);
    }
}
