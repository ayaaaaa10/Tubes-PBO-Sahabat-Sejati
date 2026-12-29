<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermintaanJadwal;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PermintaanJadwalController extends Controller
{
    public function index(): View
    {
        $permintaans = PermintaanJadwal::with('dokter')
            ->orderByDesc('id_permintaan')
            ->get();

        return view('admin.permintaan-jadwal.index', compact('permintaans'));
    }

    public function setujui(PermintaanJadwal $permintaan): RedirectResponse
    {
        if ($permintaan->status === 'menunggu') {
            $permintaan->dokter->aturJadwal($permintaan->jadwal_baru);
            $permintaan->update(['status' => 'disetujui']);
        }

        return back()->with('success', 'Perubahan jadwal dokter telah disetujui dan diterapkan.');
    }

    public function tolak(PermintaanJadwal $permintaan): RedirectResponse
    {
        if ($permintaan->status === 'menunggu') {
            $permintaan->update(['status' => 'ditolak']);
        }

        return back()->with('success', 'Permintaan perubahan jadwal telah ditolak.');
    }
}
