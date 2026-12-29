<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Base\PegawaiKlinik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AnggotaMalikaTest extends TestCase
{
    use RefreshDatabase;

    public function test_entitas_admin_mewarisi_pegawai_klinik_dan_override_polimorfik(): void
    {
        $this->assertTrue(class_exists(Admin::class), 'Model Admin belum dibuat.');
        $this->assertTrue(
            is_subclass_of(Admin::class, PegawaiKlinik::class),
            'Admin harus mewarisi PegawaiKlinik.'
        );

        $admin = new Admin([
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

        $admin = Admin::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dokters.index'))
            ->assertOk()
            ->assertSee('Drh. Andi Muhammad Nugua')
            ->assertSee('Kelola Admin')
            ->assertSee('Kelola Dokter')
            ->assertSee('Kelola Resepsionis')
            ->assertSee('Kelola Kasir')
            ->assertSee('Kelola Pemilik &amp; Hewan', false)
            ->assertSee('Kelola Antrean')
            ->assertSee('Kelola Pemeriksaan')
            ->assertSee('Kelola Pembayaran')
            ->assertSee('Laporan');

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

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_semua_master_staf(): void
    {
        $this->seed();

        $admin = Admin::where('username', 'admin')->firstOrFail();
        $staff = [
            [
                'table' => 'admins',
                'id' => 'id_admin',
                'resource' => 'admin.admins',
                'name_field' => 'nama_admin',
                'payload' => [
                    'username' => 'admin_baru',
                    'password' => 'password123',
                    'nama_admin' => 'Admin Baru',
                    'no_hp' => '081900004444',
                    'jabatan' => 'Supervisor',
                ],
            ],
            [
                'table' => 'dokters',
                'id' => 'id_dokter',
                'resource' => 'admin.dokters',
                'name_field' => 'nama_dokter',
                'payload' => [
                    'username' => 'dokter_crud',
                    'password' => 'password123',
                    'nama_dokter' => 'Drh. CRUD',
                    'no_hp' => '081900005555',
                    'spesialisasi' => 'Bedah',
                    'jadwal_praktik' => 'Senin - Jumat',
                ],
            ],
            [
                'table' => 'resepsionis',
                'id' => 'id_resepsionis',
                'resource' => 'admin.resepsionis',
                'name_field' => 'nama_resepsionis',
                'payload' => [
                    'username' => 'resepsionis_crud',
                    'password' => 'password123',
                    'nama_resepsionis' => 'Resepsionis CRUD',
                    'no_hp' => '081900006666',
                    'shift' => 'Siang',
                ],
            ],
            [
                'table' => 'kasirs',
                'id' => 'id_kasir',
                'resource' => 'admin.kasirs',
                'name_field' => 'nama_kasir',
                'payload' => [
                    'username' => 'kasir_crud',
                    'password' => 'password123',
                    'nama_kasir' => 'Kasir CRUD',
                    'no_hp' => '081900007777',
                    'loket' => 'Loket 3',
                ],
            ],
        ];

        foreach ($staff as $member) {
            $this->actingAs($admin, 'admin')
                ->get(route($member['resource'].'.index'))
                ->assertOk();
            $this->actingAs($admin, 'admin')
                ->get(route($member['resource'].'.create'))
                ->assertOk();

            $this->actingAs($admin, 'admin')
                ->post(route($member['resource'].'.store'), $member['payload'])
                ->assertSessionHasNoErrors();

            $record = DB::table($member['table'])->where('username', $member['payload']['username'])->first();
            $this->assertNotNull($record);
            $this->assertTrue(Hash::check('password123', $record->password));
            $this->actingAs($admin, 'admin')
                ->get(route($member['resource'].'.edit', $record->{$member['id']}))
                ->assertOk();

            $passwordHash = $record->password;
            $updatedName = $member['payload'][$member['name_field']].' Diperbarui';
            $updatePayload = array_merge($member['payload'], [
                $member['name_field'] => $updatedName,
                'password' => '',
            ]);

            $this->actingAs($admin, 'admin')
                ->put(route($member['resource'].'.update', $record->{$member['id']}), $updatePayload)
                ->assertSessionHasNoErrors();

            $this->assertDatabaseHas($member['table'], [
                $member['id'] => $record->{$member['id']},
                $member['name_field'] => $updatedName,
                'password' => $passwordHash,
            ]);

            $this->actingAs($admin, 'admin')
                ->delete(route($member['resource'].'.destroy', $record->{$member['id']}))
                ->assertSessionHas('success');

            $this->assertDatabaseMissing($member['table'], [$member['id'] => $record->{$member['id']}]);
        }
    }

    public function test_username_unik_dan_data_staf_yang_masih_direferensikan_tidak_dapat_dihapus(): void
    {
        $this->seed();

        $admin = Admin::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.admins.store'), [
                'username' => 'admin',
                'password' => 'password123',
                'nama_admin' => 'Admin Duplikat',
                'no_hp' => '081900008888',
                'jabatan' => 'Supervisor',
            ])
            ->assertSessionHasErrors('username');

        $this->from(route('admin.dokters.index'))
            ->actingAs($admin, 'admin')
            ->delete(route('admin.dokters.destroy', 1))
            ->assertRedirect(route('admin.dokters.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('dokters', ['id_dokter' => 1]);
    }
}
