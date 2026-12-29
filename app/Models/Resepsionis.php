<?php

namespace App\Models;

use App\Models\Base\PegawaiKlinik;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resepsionis extends PegawaiKlinik
{
    protected $table = 'resepsionis';

    protected $primaryKey = 'id_resepsionis';

    protected $fillable = [
        'username',
        'password',
        'nama_resepsionis',
        'no_hp',
        'shift',
    ];

    public function getId(): int
    {
        return (int) $this->id_resepsionis;
    }

    public function getNama(): string
    {
        return (string) $this->nama_resepsionis;
    }

    public function getRole(): string
    {
        return 'resepsionis';
    }

    public function tampilInfo(): string
    {
        return "{$this->nama_resepsionis} (Shift {$this->shift})";
    }

    public function getDashboardRoute(): string
    {
        return 'resepsionis.antreans.index';
    }

    public function antreans(): HasMany
    {
        return $this->hasMany(Antrean::class, 'id_resepsionis', 'id_resepsionis');
    }
}
