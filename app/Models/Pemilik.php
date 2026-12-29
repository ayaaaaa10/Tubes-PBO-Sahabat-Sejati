<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemilik extends Model
{
    protected $table = 'pemiliks';

    protected $primaryKey = 'id_pemilik';

    protected $fillable = [
        'nama_pemilik',
        'no_hp',
        'alamat',
    ];

    public function tampilInfo(): string
    {
        return "{$this->nama_pemilik} ({$this->no_hp})";
    }

    public function hewans(): HasMany
    {
        return $this->hasMany(Hewan::class, 'id_pemilik', 'id_pemilik');
    }
}
