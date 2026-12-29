<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(): View
    {
        $pembayarans = DB::table('pembayarans')
            ->join('kasirs', 'pembayarans.id_kasir', '=', 'kasirs.id_kasir')
            ->join('pemeriksaans', 'pembayarans.id_pemeriksaan', '=', 'pemeriksaans.id_pemeriksaan')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->select('pembayarans.*', 'kasirs.nama_kasir', 'hewans.nama_hewan')
            ->orderByDesc('pembayarans.tanggal_bayar')
            ->get();

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    public function destroy(Pembayaran $pembayaran): RedirectResponse
    {
        $pembayaran->delete();

        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
