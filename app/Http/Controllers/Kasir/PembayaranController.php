<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Kasir;
use App\Models\Pembayaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PembayaranController extends Controller
{
    public function index(): View
    {
        /** @var Kasir $kasir */
        $kasir = Auth::guard('kasir')->user();

        $tagihans = DB::table('pemeriksaans')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->leftJoin('pembayarans', 'pemeriksaans.id_pemeriksaan', '=', 'pembayarans.id_pemeriksaan')
            ->select(
                'pemeriksaans.id_pemeriksaan',
                'pemeriksaans.diagnosa',
                'pemeriksaans.tindakan_medis',
                'pemeriksaans.tanggal_periksa',
                'hewans.nama_hewan',
                'pemiliks.nama_pemilik',
                'dokters.nama_dokter',
                'pembayarans.id_pembayaran',
                'pembayarans.total_biaya',
                'pembayarans.metode_bayar',
                'pembayarans.status_bayar'
            )
            ->orderByDesc('pemeriksaans.id_pemeriksaan')
            ->get();

        return view('kasir.index', compact('kasir', 'tagihans'));
    }

    public function proses(Request $request, int $id_pemeriksaan): RedirectResponse|JsonResponse
    {
        /** @var Kasir $kasir */
        $kasir = Auth::guard('kasir')->user();

        $validated = $request->validate([
            'biaya_jasa' => ['required', 'numeric', 'min:0'],
            'biaya_obat' => ['nullable', 'numeric', 'min:0'],
            'metode_bayar' => ['required', 'in:Tunai,QRIS,Transfer,Debit'],
        ]);

        $pembayaran = Pembayaran::firstOrNew(['id_pemeriksaan' => $id_pemeriksaan]);
        $pembayaran->id_kasir = $kasir->getId();
        $pembayaran->hitungTotal(
            (float) $validated['biaya_jasa'],
            (float) ($validated['biaya_obat'] ?? 0)
        );
        $pembayaran->tandaiLunas($validated['metode_bayar']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pembayaran berhasil diproses dan lunas.',
                'id_pembayaran' => $pembayaran->id_pembayaran,
                'total_biaya' => (float) $pembayaran->total_biaya,
                'nota_url' => route('kasir.pembayaran.nota', $pembayaran->id_pembayaran),
            ]);
        }

        return redirect()
            ->route('kasir.pembayaran.index')
            ->with('success', 'Pembayaran berhasil diproses dan lunas.');
    }

    public function cetakNota(int $id_pembayaran): Response
    {
        $pembayaran = Pembayaran::findOrFail($id_pembayaran);

        return $pembayaran->cetakNota();
    }
}
