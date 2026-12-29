<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Pemeriksaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PemeriksaanController extends Controller
{
    public function indexAntrean(): View
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        $antreans = DB::table('antreans')
            ->join('hewans', 'antreans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->where('antreans.id_dokter', $dokter->getId())
            ->whereDate('antreans.tanggal_kunjungan', today()->toDateString())
            ->select(
                'antreans.*',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'hewans.ras',
                'pemiliks.nama_pemilik'
            )
            ->orderBy('antreans.nomor_antrean')
            ->get();

        return view('dokter.antrean', [
            'dokter' => $dokter,
            'antreans' => $antreans,
        ]);
    }

    public function riwayatHewan(int $id_hewan): View
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        $hewan = DB::table('hewans')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->where('hewans.id_hewan', $id_hewan)
            ->select('hewans.*', 'pemiliks.nama_pemilik', 'pemiliks.no_hp')
            ->firstOrFail();

        $riwayat = Pemeriksaan::query()
            ->where('id_hewan', $id_hewan)
            ->orderByDesc('tanggal_periksa')
            ->get();

        return view('dokter.riwayat', compact('dokter', 'hewan', 'riwayat'));
    }

    public function create(int $id_antrean): View
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        $antrean = DB::table('antreans')
            ->join('hewans', 'antreans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->where('antreans.id_antrean', $id_antrean)
            ->where('antreans.id_dokter', $dokter->getId())
            ->select(
                'antreans.*',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'hewans.ras',
                'hewans.umur',
                'hewans.jenis_kelamin',
                'hewans.berat_badan',
                'pemiliks.nama_pemilik'
            )
            ->firstOrFail();

        if ($antrean->status === 'menunggu') {
            DB::table('antreans')
                ->where('id_antrean', $id_antrean)
                ->update(['status' => 'diperiksa', 'updated_at' => now()]);
        }

        $riwayat = Pemeriksaan::query()
            ->where('id_hewan', $antrean->id_hewan)
            ->orderByDesc('tanggal_periksa')
            ->get();

        return view('dokter.pemeriksaan-form', [
            'dokter' => $dokter,
            'antrean' => $antrean,
            'riwayat' => $riwayat,
        ]);
    }

    public function store(Request $request, int $id_antrean): RedirectResponse
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        $antrean = DB::table('antreans')
            ->where('id_antrean', $id_antrean)
            ->where('id_dokter', $dokter->getId())
            ->firstOrFail();

        $validated = $request->validate([
            'keluhan' => ['required', 'string'],
            'diagnosa' => ['required', 'string'],
            'tindakan_medis' => ['required', 'string'],
            'catatan_obat' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $antrean, $dokter, $id_antrean): void {
            Pemeriksaan::create([
                'id_antrean' => $id_antrean,
                'id_hewan' => $antrean->id_hewan,
                'id_dokter' => $dokter->getId(),
                'keluhan' => $validated['keluhan'],
                'diagnosa' => $validated['diagnosa'],
                'tindakan_medis' => $validated['tindakan_medis'],
                'catatan_obat' => $validated['catatan_obat'] ?? null,
                'tanggal_periksa' => today()->toDateString(),
            ]);

            DB::table('antreans')
                ->where('id_antrean', $id_antrean)
                ->update(['status' => 'selesai', 'updated_at' => now()]);
        });

        return redirect()
            ->route('dokter.antrean.index')
            ->with('success', 'Hasil pemeriksaan berhasil disimpan.');
    }
}
