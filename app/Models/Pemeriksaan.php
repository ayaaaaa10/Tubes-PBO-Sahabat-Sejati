<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemeriksaan extends Model
{
    protected $table = 'pemeriksaans';

    protected $primaryKey = 'id_pemeriksaan';

    protected $fillable = [
        'id_antrean',
        'id_hewan',
        'id_dokter',
        'keluhan',
        'diagnosa',
        'tindakan_medis',
        'catatan_obat',
        'tanggal_periksa',
    ];

    public function getDetailTindakan(): string
    {
        return "{$this->diagnosa} — {$this->tindakan_medis}";
    }

    public function antrean(): BelongsTo
    {
        return $this->belongsTo(Antrean::class, 'id_antrean', 'id_antrean');
    }

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class, 'id_hewan', 'id_hewan');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id_dokter', 'id_dokter');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }
}
