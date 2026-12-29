<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use InvalidArgumentException;

class Antrean extends Model
{
    protected $table = 'antreans';

    protected $primaryKey = 'id_antrean';

    protected $fillable = [
        'id_hewan',
        'id_dokter',
        'id_resepsionis',
        'nomor_antrean',
        'tanggal_kunjungan',
        'status',
        'keluhan_awal',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];

    public function ubahStatus(string $status): void
    {
        $statusValid = ['menunggu', 'diperiksa', 'selesai'];

        if (! in_array($status, $statusValid, true)) {
            throw new InvalidArgumentException("Status antrean tidak valid: {$status}");
        }

        $this->status = $status;
        $this->save();
    }

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class, 'id_hewan', 'id_hewan');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id_dokter', 'id_dokter');
    }

    public function resepsionis(): BelongsTo
    {
        return $this->belongsTo(Resepsionis::class, 'id_resepsionis', 'id_resepsionis');
    }

    public function pemeriksaan(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class, 'id_antrean', 'id_antrean');
    }
}
