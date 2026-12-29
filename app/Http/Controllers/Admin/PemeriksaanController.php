<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Pemeriksaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PemeriksaanController extends Controller
{
    public function index(Request $request): View
    {
        $tanggalAwal = $request->query('tanggal_awal', '');
        $tanggalAkhir = $request->query('tanggal_akhir', '');
        $dokterId = $request->query('id_dokter', '');
        $search = trim((string) $request->query('q', ''));

        $query = DB::table('pemeriksaans')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->select(
                'pemeriksaans.*',
                'hewans.nama_hewan',
                'pemiliks.nama_pemilik',
                'dokters.nama_dokter'
            );

        if ($tanggalAwal !== '') {
            $query->whereDate('pemeriksaans.tanggal_periksa', '>=', $tanggalAwal);
        }

        if ($tanggalAkhir !== '') {
            $query->whereDate('pemeriksaans.tanggal_periksa', '<=', $tanggalAkhir);
        }

        if ($dokterId !== '') {
            $query->where('pemeriksaans.id_dokter', (int) $dokterId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('pemeriksaans.diagnosa', 'like', "%{$search}%")
                    ->orWhere('pemeriksaans.tindakan_medis', 'like', "%{$search}%");
            });
        }

        $pemeriksaans = $query->orderByDesc('pemeriksaans.tanggal_periksa')
            ->orderByDesc('pemeriksaans.id_pemeriksaan')
            ->get();

        return view('admin.pemeriksaan.index', [
            'pemeriksaans' => $pemeriksaans,
            'dokters' => Dokter::orderBy('nama_dokter')->get(['id_dokter', 'nama_dokter']),
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'dokterId' => $dokterId,
            'search' => $search,
        ]);
    }

    public function destroy(Pemeriksaan $pemeriksaan): RedirectResponse
    {
        $pemeriksaan->delete();

        return back()->with('success', 'Data pemeriksaan berhasil dihapus.');
    }
}
