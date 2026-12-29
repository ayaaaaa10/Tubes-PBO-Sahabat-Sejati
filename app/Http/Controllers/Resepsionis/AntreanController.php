<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\Dokter;
use App\Models\Hewan;
use App\Models\Resepsionis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AntreanController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');
        $tanggalHariIni = today()->toDateString();

        $antreans = Antrean::with(['hewan.pemilik', 'dokter', 'resepsionis'])
            ->whereDate('tanggal_kunjungan', $tanggalHariIni)
            ->when(
                in_array($statusFilter, ['menunggu', 'diperiksa', 'selesai'], true),
                fn ($query) => $query->where('status', $statusFilter)
            )
            ->orderBy('nomor_antrean')
            ->get();

        return view('resepsionis.antreans.index', compact('antreans', 'statusFilter'));
    }

    public function create(): View
    {
        $hewans = Hewan::with('pemilik')->orderBy('nama_hewan')->get();
        $dokters = Dokter::orderBy('nama_dokter')->get();
        $resepsionisList = Resepsionis::orderBy('nama_resepsionis')->get();

        return view('resepsionis.antreans.create', compact('hewans', 'dokters', 'resepsionisList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_hewan' => ['required', 'exists:hewans,id_hewan'],
            'id_dokter' => ['required', 'exists:dokters,id_dokter'],
            'id_resepsionis' => ['nullable', 'exists:resepsionis,id_resepsionis'],
        ]);

        $tanggalHariIni = today()->toDateString();
        $nomorBerikutnya = (int) (Antrean::whereDate('tanggal_kunjungan', $tanggalHariIni)
            ->max('nomor_antrean') ?? 0) + 1;

        $idResepsionis = Auth::guard('resepsionis')->check()
            ? Auth::guard('resepsionis')->id()
            : ($validated['id_resepsionis'] ?? null);

        Antrean::create([
            'id_hewan' => $validated['id_hewan'],
            'id_dokter' => $validated['id_dokter'],
            'id_resepsionis' => $idResepsionis,
            'nomor_antrean' => $nomorBerikutnya,
            'tanggal_kunjungan' => $tanggalHariIni,
            'status' => 'menunggu',
        ]);

        return to_route('resepsionis.antreans.index')
            ->with('success', "Antrean #{$nomorBerikutnya} berhasil didaftarkan.");
    }

    public function updateStatus(Request $request, Antrean $antrean): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'diperiksa', 'selesai'])],
        ]);

        $antrean->ubahStatus($validated['status']);

        return back()->with('success', "Status antrean #{$antrean->nomor_antrean} diperbarui menjadi {$validated['status']}.");
    }

    public function destroy(Antrean $antrean): RedirectResponse
    {
        $antrean->delete();

        return to_route('resepsionis.antreans.index')
            ->with('success', 'Data antrean berhasil dihapus.');
    }
}
