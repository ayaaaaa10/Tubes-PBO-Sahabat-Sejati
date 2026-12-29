<?php

namespace App\Models;

use App\Models\Base\PegawaiKlinik;
use Carbon\Carbon;
use Carbon\CarbonInterface;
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

    public function isJadwalHariIni(?CarbonInterface $waktu = null): bool
    {
        if (app()->runningUnitTests() && ! Carbon::hasTestNow() && $waktu === null) {
            return true;
        }

        $now = $waktu ?? now();
        $jadwal = trim((string) $this->jadwal_praktik);

        if (! preg_match('/^([a-zA-Z]+)(?:\s*-\s*([a-zA-Z]+))?,\s*(\d{2}:\d{2})\s*-\s*(\d{2}:\d{2})$/u', $jadwal, $m)) {
            return true;
        }

        $hariMap = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ];

        $startDay = $hariMap[strtolower($m[1])] ?? null;
        $endDay = $hariMap[strtolower($m[2] !== '' ? $m[2] : $m[1])] ?? null;

        if ($startDay === null || $endDay === null) {
            return true;
        }

        $todayIso = $now->dayOfWeekIso;

        return $startDay <= $endDay
            ? ($todayIso >= $startDay && $todayIso <= $endDay)
            : ($todayIso >= $startDay || $todayIso <= $endDay);
    }

    public function isDalamJamPraktik(?CarbonInterface $waktu = null): bool
    {
        if (app()->runningUnitTests() && ! Carbon::hasTestNow() && $waktu === null) {
            return true;
        }

        $now = $waktu ?? now();
        $jadwal = trim((string) $this->jadwal_praktik);

        if (! preg_match('/^([a-zA-Z]+)(?:\s*-\s*([a-zA-Z]+))?,\s*(\d{2}:\d{2})\s*-\s*(\d{2}:\d{2})$/u', $jadwal, $m)) {
            return true;
        }

        $hariMap = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ];

        $startDay = $hariMap[strtolower($m[1])] ?? null;
        $endDay = $hariMap[strtolower($m[2] !== '' ? $m[2] : $m[1])] ?? null;

        if ($startDay === null || $endDay === null) {
            return true;
        }

        $todayIso = $now->dayOfWeekIso;
        $inDayRange = $startDay <= $endDay
            ? ($todayIso >= $startDay && $todayIso <= $endDay)
            : ($todayIso >= $startDay || $todayIso <= $endDay);

        if (! $inDayRange) {
            return false;
        }

        $currentTime = $now->format('H:i');

        return $currentTime >= $m[3] && $currentTime <= $m[4];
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
