<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;

class Hewan extends Model
{
    protected $table = 'hewans';

    protected $primaryKey = 'id_hewan';

    protected $fillable = [
        'id_pemilik',
        'nama_hewan',
        'jenis_hewan',
        'ras',
        'umur',
        'jenis_kelamin',
        'berat_badan',
    ];

    public function setBeratBadan(float $berat): void
    {
        if ($berat <= 0) {
            throw new InvalidArgumentException('Berat badan hewan harus lebih besar dari 0.');
        }

        $this->attributes['berat_badan'] = $berat;
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(Pemilik::class, 'id_pemilik', 'id_pemilik');
    }

    public function antreans(): HasMany
    {
        return $this->hasMany(Antrean::class, 'id_hewan', 'id_hewan');
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'id_hewan', 'id_hewan');
    }
}
