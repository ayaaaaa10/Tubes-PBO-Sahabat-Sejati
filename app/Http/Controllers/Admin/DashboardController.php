<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalHewan = DB::table('hewans')->count();
        $totalPemilik = DB::table('pemiliks')->count();
        $kunjunganHariIni = DB::table('antreans')
            ->whereDate('tanggal_kunjungan', today()->toDateString())
            ->count();
        $antreanAktif = DB::table('antreans')
            ->whereDate('tanggal_kunjungan', today()->toDateString())
            ->whereIn('status', ['menunggu', 'diperiksa'])
            ->count();
        $pendapatanBulanIni = (float) DB::table('pembayarans')
            ->where('status_bayar', 'lunas')
            ->whereYear('tanggal_bayar', now()->year)
            ->whereMonth('tanggal_bayar', now()->month)
            ->sum('total_biaya');
        $permintaanPending = DB::table('permintaan_jadwals')
            ->where('status', 'menunggu')
            ->count();

        // Tren 7 hari terakhir
        $labels7Hari = [];
        $kunjungan7Hari = [];
        $pendapatan7Hari = [];

        for ($i = 6; $i >= 0; $i--) {
            $tgl = today()->subDays($i);
            $tglStr = $tgl->toDateString();
            $labels7Hari[] = $tgl->translatedFormat('d M');

            $kunjungan7Hari[] = DB::table('antreans')
                ->whereDate('tanggal_kunjungan', $tglStr)
                ->count();

            $pendapatan7Hari[] = (float) DB::table('pembayarans')
                ->where('status_bayar', 'lunas')
                ->whereDate('tanggal_bayar', $tglStr)
                ->sum('total_biaya');
        }

        // Distribusi metode bayar (lunas)
        $metodeRows = DB::table('pembayarans')
            ->where('status_bayar', 'lunas')
            ->select('metode_bayar', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(total_biaya) as total'))
            ->groupBy('metode_bayar')
            ->get()
            ->keyBy('metode_bayar');

        $metodeLabels = ['Tunai', 'QRIS', 'Transfer', 'Debit'];
        $metodeCounts = array_map(fn ($m) => (int) ($metodeRows[$m]->jumlah ?? 0), $metodeLabels);

        // Kunjungan terbaru
        $kunjunganTerbaru = DB::table('antreans')
            ->join('hewans', 'antreans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'antreans.id_dokter', '=', 'dokters.id_dokter')
            ->select('antreans.*', 'hewans.nama_hewan', 'pemiliks.nama_pemilik', 'dokters.nama_dokter')
            ->orderByDesc('antreans.tanggal_kunjungan')
            ->orderByDesc('antreans.id_antrean')
            ->limit(6)
            ->get();

        // Daftar dokter bertugas
        $dokters = Dokter::query()
            ->leftJoin('antreans', function ($join): void {
                $join->on('dokters.id_dokter', '=', 'antreans.id_dokter')
                    ->whereDate('antreans.tanggal_kunjungan', today()->toDateString())
                    ->whereIn('antreans.status', ['menunggu', 'diperiksa']);
            })
            ->select('dokters.id_dokter', 'dokters.nama_dokter', 'dokters.spesialisasi', 'dokters.jadwal_praktik', DB::raw('COUNT(antreans.id_antrean) as antrean_aktif'))
            ->groupBy('dokters.id_dokter', 'dokters.nama_dokter', 'dokters.spesialisasi', 'dokters.jadwal_praktik')
            ->orderBy('dokters.id_dokter')
            ->get();

        return view('admin.dashboard', compact(
            'totalHewan',
            'totalPemilik',
            'kunjunganHariIni',
            'antreanAktif',
            'pendapatanBulanIni',
            'permintaanPending',
            'labels7Hari',
            'kunjungan7Hari',
            'pendapatan7Hari',
            'metodeLabels',
            'metodeCounts',
            'kunjunganTerbaru',
            'dokters'
        ));
    }
}
