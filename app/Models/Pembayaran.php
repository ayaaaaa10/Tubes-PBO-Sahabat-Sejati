<?php

namespace App\Models;

use App\Contracts\CetakNota;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class Pembayaran extends Model implements CetakNota
{
    protected $table = 'pembayarans';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_pemeriksaan',
        'id_kasir',
        'biaya_jasa',
        'biaya_obat',
        'total_biaya',
        'metode_bayar',
        'status_bayar',
        'tanggal_bayar',
    ];

    public function hitungTotal(float $biayaJasa, float $biayaObat = 0): float
    {
        $total = max(0, $biayaJasa) + max(0, $biayaObat);
        $this->biaya_jasa = $biayaJasa;
        $this->biaya_obat = $biayaObat;
        $this->total_biaya = $total;

        return $total;
    }

    public function tandaiLunas(string $metode): void
    {
        $this->metode_bayar = $metode;
        $this->status_bayar = 'lunas';
        $this->tanggal_bayar = now();
        $this->save();
    }

    public function cetakNota(): Response
    {
        $detail = DB::table('pembayarans')
            ->join('pemeriksaans', 'pembayarans.id_pemeriksaan', '=', 'pemeriksaans.id_pemeriksaan')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->join('kasirs', 'pembayarans.id_kasir', '=', 'kasirs.id_kasir')
            ->where('pembayarans.id_pembayaran', $this->id_pembayaran)
            ->select(
                'pembayarans.*',
                'pemeriksaans.diagnosa',
                'pemeriksaans.tindakan_medis',
                'pemeriksaans.tanggal_periksa',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'pemiliks.nama_pemilik',
                'pemiliks.no_hp as no_hp_pemilik',
                'dokters.nama_dokter',
                'kasirs.nama_kasir',
                'kasirs.loket'
            )
            ->first();

        return Pdf::loadView('kasir.nota-pdf', [
            'pembayaran' => $this,
            'detail' => $detail,
        ])->download("nota-pembayaran-{$this->id_pembayaran}.pdf");
    }

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(Kasir::class, 'id_kasir', 'id_kasir');
    }
}
