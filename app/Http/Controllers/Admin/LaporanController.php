<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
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
        $dokterId = $request->input('id_dokter');
        $status = $request->input('status');
        $search = trim((string) $request->input('q', ''));

        $kunjunganQuery = DB::table('antreans')
            ->join('hewans', 'antreans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'antreans.id_dokter', '=', 'dokters.id_dokter')
            ->whereBetween('antreans.tanggal_kunjungan', [$tanggalAwal, $tanggalAkhir])
            ->select(
                'antreans.*',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'pemiliks.nama_pemilik',
                'dokters.nama_dokter'
            );

        if ($dokterId !== null && $dokterId !== '') {
            $kunjunganQuery->where('antreans.id_dokter', (int) $dokterId);
        }

        if (in_array($status, ['menunggu', 'diperiksa', 'selesai'], true)) {
            $kunjunganQuery->where('antreans.status', $status);
        }

        if ($search !== '') {
            $kunjunganQuery->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('dokters.nama_dokter', 'like', "%{$search}%");
            });
        }

        $kunjungan = $kunjunganQuery
            ->orderByDesc('antreans.tanggal_kunjungan')
            ->orderByDesc('antreans.id_antrean')
            ->get();

        $pendapatanQuery = DB::table('pembayarans')
            ->join('pemeriksaans', 'pembayarans.id_pemeriksaan', '=', 'pemeriksaans.id_pemeriksaan')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->where('pembayarans.status_bayar', 'lunas')
            ->whereDate('pembayarans.tanggal_bayar', '>=', $tanggalAwal)
            ->whereDate('pembayarans.tanggal_bayar', '<=', $tanggalAkhir);

        if ($dokterId !== null && $dokterId !== '') {
            $pendapatanQuery->where('pemeriksaans.id_dokter', (int) $dokterId);
        }

        if ($search !== '') {
            $pendapatanQuery->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%");
            });
        }

        $totalPendapatan = $pendapatanQuery->sum('pembayarans.total_biaya');

        return [
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'dokterId' => $dokterId,
            'status' => $status,
            'search' => $search,
            'dokters' => Dokter::orderBy('nama_dokter')->get(['id_dokter', 'nama_dokter']),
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
