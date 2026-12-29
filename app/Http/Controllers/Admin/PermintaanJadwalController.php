<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\PermintaanJadwal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermintaanJadwalController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', '');
        $dokterId = $request->query('id_dokter', '');
        $search = trim((string) $request->query('q', ''));

        $query = PermintaanJadwal::with('dokter')->orderByDesc('id_permintaan');

        if (in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        if ($dokterId !== '') {
            $query->where('id_dokter', (int) $dokterId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('jadwal_baru', 'like', "%{$search}%")
                    ->orWhere('jadwal_lama', 'like', "%{$search}%")
                    ->orWhere('alasan', 'like', "%{$search}%")
                    ->orWhereHas('dokter', fn ($d) => $d->where('nama_dokter', 'like', "%{$search}%"));
            });
        }

        return view('admin.permintaan-jadwal.index', [
            'permintaans' => $query->get(),
            'dokters' => Dokter::orderBy('nama_dokter')->get(['id_dokter', 'nama_dokter']),
            'status' => $status,
            'dokterId' => $dokterId,
            'search' => $search,
        ]);
    }

    public function setujui(Request $request, PermintaanJadwal $permintaan): RedirectResponse|JsonResponse
    {
        if ($permintaan->status === 'menunggu') {
            $permintaan->dokter->aturJadwal($permintaan->jadwal_baru);
            $permintaan->update(['status' => 'disetujui']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Perubahan jadwal dokter telah disetujui dan diterapkan.',
                'status' => 'disetujui',
            ]);
        }

        return back()->with('success', 'Perubahan jadwal dokter telah disetujui dan diterapkan.');
    }

    public function tolak(Request $request, PermintaanJadwal $permintaan): RedirectResponse|JsonResponse
    {
        if ($permintaan->status === 'menunggu') {
            $permintaan->update(['status' => 'ditolak']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Permintaan perubahan jadwal telah ditolak.',
                'status' => 'ditolak',
            ]);
        }

        return back()->with('success', 'Permintaan perubahan jadwal telah ditolak.');
    }
}
