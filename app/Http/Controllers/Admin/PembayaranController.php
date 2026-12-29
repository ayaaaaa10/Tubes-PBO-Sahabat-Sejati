<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $tanggalAwal = $request->query('tanggal_awal', '');
        $tanggalAkhir = $request->query('tanggal_akhir', '');
        $statusBayar = $request->query('status_bayar', '');
        $metodeBayar = $request->query('metode_bayar', '');
        $search = trim((string) $request->query('q', ''));

        $query = DB::table('pembayarans')
            ->join('kasirs', 'pembayarans.id_kasir', '=', 'kasirs.id_kasir')
            ->join('pemeriksaans', 'pembayarans.id_pemeriksaan', '=', 'pemeriksaans.id_pemeriksaan')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->select('pembayarans.*', 'kasirs.nama_kasir', 'hewans.nama_hewan');

        if ($tanggalAwal !== '') {
            $query->whereDate('pembayarans.tanggal_bayar', '>=', $tanggalAwal);
        }

        if ($tanggalAkhir !== '') {
            $query->whereDate('pembayarans.tanggal_bayar', '<=', $tanggalAkhir);
        }

        if (in_array($statusBayar, ['lunas', 'belum_lunas'], true)) {
            $query->where('pembayarans.status_bayar', $statusBayar);
        }

        if (in_array($metodeBayar, ['Tunai', 'QRIS', 'Transfer', 'Debit'], true)) {
            $query->where('pembayarans.metode_bayar', $metodeBayar);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('kasirs.nama_kasir', 'like', "%{$search}%");
            });
        }

        $pembayarans = $query->orderByDesc('pembayarans.tanggal_bayar')
            ->orderByDesc('pembayarans.id_pembayaran')
            ->get();

        return view('admin.pembayaran.index', compact(
            'pembayarans',
            'tanggalAwal',
            'tanggalAkhir',
            'statusBayar',
            'metodeBayar',
            'search'
        ));
    }

    public function destroy(Pembayaran $pembayaran): RedirectResponse
    {
        $pembayaran->delete();

        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
