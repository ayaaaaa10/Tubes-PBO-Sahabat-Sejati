<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemeriksaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PemeriksaanController extends Controller
{
    public function index(): View
    {
        $pemeriksaans = DB::table('pemeriksaans')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->select('pemeriksaans.*', 'hewans.nama_hewan', 'dokters.nama_dokter')
            ->orderByDesc('pemeriksaans.tanggal_periksa')
            ->get();

        return view('admin.pemeriksaan.index', compact('pemeriksaans'));
    }

    public function destroy(Pemeriksaan $pemeriksaan): RedirectResponse
    {
        $pemeriksaan->delete();

        return back()->with('success', 'Data pemeriksaan berhasil dihapus.');
    }
}
