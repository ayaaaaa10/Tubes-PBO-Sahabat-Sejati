<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $tanggalAwal = $request->input('tanggal_awal', today()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->input('tanggal_akhir', today()->toDateString());

        $kunjungan = DB::table('antreans')
            ->join('hewans', 'antreans.id_hewan', '=', 'hewans.id_hewan')
            ->join('dokters', 'antreans.id_dokter', '=', 'dokters.id_dokter')
            ->whereBetween('antreans.tanggal_kunjungan', [$tanggalAwal, $tanggalAkhir])
            ->select('antreans.*', 'hewans.nama_hewan', 'dokters.nama_dokter')
            ->orderByDesc('antreans.tanggal_kunjungan')
            ->get();

        $totalPendapatan = DB::table('pembayarans')
            ->where('status_bayar', 'lunas')
            ->whereDate('tanggal_bayar', '>=', $tanggalAwal)
            ->whereDate('tanggal_bayar', '<=', $tanggalAkhir)
            ->sum('total_biaya');

        return view('admin.laporan.index', [
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'kunjungan' => $kunjungan,
            'totalKunjungan' => $kunjungan->count(),
            'totalPendapatan' => $totalPendapatan,
        ]);
    }
}
