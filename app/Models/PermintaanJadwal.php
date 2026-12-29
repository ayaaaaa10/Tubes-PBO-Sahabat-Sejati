<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanJadwal extends Model
{
    protected $table = 'permintaan_jadwals';

    protected $primaryKey = 'id_permintaan';

    protected $fillable = [
        'id_dokter',
        'jadwal_lama',
        'jadwal_baru',
        'alasan',
        'status',
    ];

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id_dokter', 'id_dokter');
    }
}
