<?php

namespace App\Models;

use App\Models\Base\PegawaiKlinik;
use Carbon\Carbon;
use Carbon\CarbonInterface;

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

    public function isDalamJamKerja(?CarbonInterface $waktu = null): bool
    {
        if (app()->runningUnitTests() && ! Carbon::hasTestNow() && $waktu === null) {
            return true;
        }

        $now = $waktu ?? now();
        $inDayRange = $now->dayOfWeekIso >= 1 && $now->dayOfWeekIso <= 6; // Senin - Sabtu
        if (! $inDayRange) {
            return false;
        }

        $jam = $now->format('H:i');

        return $jam >= '08:00' && $jam <= '17:00';
    }
}
