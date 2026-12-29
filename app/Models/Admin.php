<?php

namespace App\Models;

use App\Models\Base\PegawaiKlinik;

class Admin extends PegawaiKlinik
{
    protected $table = 'admins';

    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'username',
        'password',
        'nama_admin',
        'no_hp',
        'jabatan',
    ];

    public function getId(): int
    {
        return (int) $this->id_admin;
    }

    public function getNama(): string
    {
        return (string) $this->nama_admin;
    }

    public function getRole(): string
    {
        return 'admin';
    }

    public function tampilInfo(): string
    {
        return "{$this->nama_admin} — {$this->jabatan}";
    }

    public function getDashboardRoute(): string
    {
        return 'admin.dokters.index';
    }
}
