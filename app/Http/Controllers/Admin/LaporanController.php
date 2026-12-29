<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    private function buildData(Request $request): array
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

        return [
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'kunjungan' => $kunjungan,
            'totalKunjungan' => $kunjungan->count(),
            'totalPendapatan' => (float) $totalPendapatan,
        ];
    }

    public function index(Request $request): View|JsonResponse
    {
        $data = $this->buildData($request);

        if ($request->expectsJson()) {
            return response()->json($data);
        }

        return view('admin.laporan.index', $data);
    }

    public function exportPdf(Request $request): Response
    {
        $data = $this->buildData($request);

        return Pdf::loadView('admin.laporan.pdf', $data)
            ->download("laporan-klinik-{$data['tanggalAwal']}-sd-{$data['tanggalAkhir']}.pdf");
    }
}
