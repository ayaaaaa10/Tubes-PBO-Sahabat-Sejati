<?php

namespace App\Models;

use App\Models\Base\PegawaiKlinik;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends PegawaiKlinik
{
    protected $table = 'dokters';

    protected $primaryKey = 'id_dokter';

    protected $fillable = [
        'username',
        'password',
        'nama_dokter',
        'no_hp',
        'spesialisasi',
        'jadwal_praktik',
    ];

    public function getId(): int
    {
        return (int) $this->id_dokter;
    }

    public function getNama(): string
    {
        return (string) $this->nama_dokter;
    }

    public function getRole(): string
    {
        return 'dokter';
    }

    public function aturJadwal(string $jadwal): void
    {
        $this->jadwal_praktik = $jadwal;
        $this->save();
    }

    public function tampilInfo(): string
    {
        return "{$this->nama_dokter} — {$this->spesialisasi}";
    }

    public function getDashboardRoute(): string
    {
        return 'dokter.antrean.index';
    }

    public function antreans(): HasMany
    {
        return $this->hasMany(Antrean::class, 'id_dokter', 'id_dokter');
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'id_dokter', 'id_dokter');
    }
}
