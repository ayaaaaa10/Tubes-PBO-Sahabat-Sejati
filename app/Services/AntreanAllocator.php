<?php

namespace App\Services;

use App\Models\Dokter;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class AntreanAllocator
{
    /**
     * Memilih dokter dengan jumlah antrean aktif ('menunggu' / 'diperiksa')
     * paling sedikit pada tanggal tertentu.
     * Jika $spesialisasi diisi, hanya mencari dokter pada kategori tersebut
     * dan memprioritaskan dokter yang sedang berada dalam jadwal praktik.
     */
    public function pilihDokterTersedikit(
        ?string $tanggal = null,
        ?string $spesialisasi = null,
        ?CarbonInterface $waktu = null
    ): Dokter {
        $tanggal = $tanggal ?? today()->toDateString();

        $query = Dokter::query()
            ->leftJoin('antreans', function ($join) use ($tanggal): void {
                $join->on('dokters.id_dokter', '=', 'antreans.id_dokter')
                    ->whereDate('antreans.tanggal_kunjungan', $tanggal)
                    ->whereIn('antreans.status', ['menunggu', 'diperiksa']);
            })
            ->select('dokters.*', DB::raw('COUNT(antreans.id_antrean) as total_antrean_aktif'))
            ->groupBy(
                'dokters.id_dokter',
                'dokters.username',
                'dokters.password',
                'dokters.nama_dokter',
                'dokters.no_hp',
                'dokters.spesialisasi',
                'dokters.jadwal_praktik',
                'dokters.created_at',
                'dokters.updated_at'
            )
            ->orderBy('total_antrean_aktif', 'asc')
            ->orderBy('dokters.id_dokter', 'asc');

        if ($spesialisasi !== null && $spesialisasi !== '') {
            $query->where('dokters.spesialisasi', $spesialisasi);
        }

        $kandidat = $query->get();

        if ($kandidat->isEmpty() && $spesialisasi !== null && $spesialisasi !== '') {
            return $this->pilihDokterTersedikit($tanggal, null, $waktu);
        }

        $sedangPraktik = $kandidat->filter(fn (Dokter $d): bool => $d->isDalamJamPraktik($waktu));

        if ($sedangPraktik->isNotEmpty()) {
            return $sedangPraktik->first();
        }

        return $kandidat->firstOrFail();
    }

    /**
     * Mendaftarkan pasien hewan ke antrean hari ini dan otomatis mengirimnya
     * ke dokter dengan antrean paling sedikit.
     */
    public function daftarkanOtomatis(
        int $idHewan,
        ?int $idResepsionis = null,
        ?string $tanggal = null,
        ?string $spesialisasi = null
    ): int {
        $tanggal = $tanggal ?? today()->toDateString();
        $dokter = $this->pilihDokterTersedikit($tanggal, $spesialisasi);

        $nomorBerikutnya = (int) (DB::table('antreans')
            ->whereDate('tanggal_kunjungan', $tanggal)
            ->max('nomor_antrean') ?? 0) + 1;

        return DB::table('antreans')->insertGetId([
            'id_hewan' => $idHewan,
            'id_dokter' => $dokter->getId(),
            'id_resepsionis' => $idResepsionis,
            'nomor_antrean' => $nomorBerikutnya,
            'tanggal_kunjungan' => $tanggal,
            'status' => 'menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
