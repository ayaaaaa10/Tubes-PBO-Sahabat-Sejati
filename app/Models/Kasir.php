<?php

namespace App\Models;

use App\Models\Base\PegawaiKlinik;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kasir extends PegawaiKlinik
{
    protected $table = 'kasirs';

    protected $primaryKey = 'id_kasir';

    protected $fillable = [
        'username',
        'password',
        'nama_kasir',
        'no_hp',
        'loket',
    ];

    public function getId(): int
    {
        return (int) $this->id_kasir;
    }

    public function getNama(): string
    {
        return (string) $this->nama_kasir;
    }

    public function getRole(): string
    {
        return 'kasir';
    }

    public function tampilInfo(): string
    {
        return "{$this->nama_kasir} ({$this->loket})";
    }

    public function getDashboardRoute(): string
    {
        return 'kasir.pembayaran.index';
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_kasir', 'id_kasir');
    }
}
