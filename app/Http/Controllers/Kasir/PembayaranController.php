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
    private function getUnpaidCount(): int
    {
        return (int) DB::table('pemeriksaans')
            ->leftJoin('pembayarans', 'pemeriksaans.id_pemeriksaan', '=', 'pembayarans.id_pemeriksaan')
            ->where(function ($q): void {
                $q->whereNull('pembayarans.id_pembayaran')
                    ->orWhere('pembayarans.status_bayar', '!=', 'lunas');
            })
            ->count();
    }

    public function index(Request $request): View|JsonResponse
    {
        /** @var Kasir $kasir */
        $kasir = Auth::guard('kasir')->user();
        $search = trim((string) $request->query('q', ''));

        $baseQuery = DB::table('pemeriksaans')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->leftJoin('pembayarans', 'pemeriksaans.id_pemeriksaan', '=', 'pembayarans.id_pemeriksaan')
            ->select(
                'pemeriksaans.id_pemeriksaan',
                'pemeriksaans.diagnosa',
                'pemeriksaans.tindakan_medis',
                'pemeriksaans.catatan_obat',
                'pemeriksaans.tanggal_periksa',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'pemiliks.nama_pemilik',
                'pemiliks.no_hp as no_hp_pemilik',
                'dokters.nama_dokter',
                'pembayarans.id_pembayaran',
                'pembayarans.biaya_jasa',
                'pembayarans.biaya_obat',
                'pembayarans.total_biaya',
                'pembayarans.metode_bayar',
                'pembayarans.status_bayar',
                'pembayarans.tanggal_bayar'
            );

        $belumLunasQuery = (clone $baseQuery)
            ->where(function ($q): void {
                $q->whereNull('pembayarans.id_pembayaran')
                    ->orWhere('pembayarans.status_bayar', '!=', 'lunas');
            });

        if ($search !== '') {
            $belumLunasQuery->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%");
            });
        }

        $tagihanBelumLunas = $belumLunasQuery->orderByDesc('pemeriksaans.id_pemeriksaan')->get();

        $lunasHariIni = (clone $baseQuery)
            ->where('pembayarans.status_bayar', 'lunas')
            ->whereDate('pembayarans.tanggal_bayar', today()->toDateString())
            ->orderByDesc('pembayarans.id_pembayaran')
            ->get();

        $summary = [
            'belum_lunas' => $tagihanBelumLunas->count(),
            'lunas_hari_ini' => $lunasHariIni->count(),
            'pemasukan_hari_ini' => (float) $lunasHariIni->sum('total_biaya'),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'summary' => $summary,
                'belum_lunas' => $tagihanBelumLunas,
                'lunas_hari_ini' => $lunasHariIni,
            ]);
        }

        return view('kasir.index', [
            'kasir' => $kasir,
            'tagihanBelumLunas' => $tagihanBelumLunas,
            'lunasHariIni' => $lunasHariIni,
            'summary' => $summary,
            'search' => $search,
            'unpaidCount' => $summary['belum_lunas'],
        ]);
    }

    public function riwayat(Request $request): View|JsonResponse
    {
        /** @var Kasir $kasir */
        $kasir = Auth::guard('kasir')->user();
        $search = trim((string) $request->query('q', ''));
        $metode = $request->query('metode');

        $query = DB::table('pembayarans')
            ->join('pemeriksaans', 'pembayarans.id_pemeriksaan', '=', 'pemeriksaans.id_pemeriksaan')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->join('kasirs', 'pembayarans.id_kasir', '=', 'kasirs.id_kasir')
            ->where('pembayarans.status_bayar', 'lunas')
            ->select(
                'pembayarans.*',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'pemiliks.nama_pemilik',
                'dokters.nama_dokter',
                'kasirs.nama_kasir'
            );

        if (in_array($metode, ['Tunai', 'QRIS', 'Transfer', 'Debit'], true)) {
            $query->where('pembayarans.metode_bayar', $metode);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%");
            });
        }

        $lunasHariIni = (clone $query)
            ->whereDate('pembayarans.tanggal_bayar', today()->toDateString())
            ->orderByDesc('pembayarans.tanggal_bayar')
            ->get();

        $riwayatSebelumnya = (clone $query)
            ->whereDate('pembayarans.tanggal_bayar', '<', today()->toDateString())
            ->orderByDesc('pembayarans.tanggal_bayar')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'hari_ini' => $lunasHariIni,
                'sebelumnya' => $riwayatSebelumnya,
            ]);
        }

        return view('kasir.riwayat', [
            'kasir' => $kasir,
            'lunasHariIni' => $lunasHariIni,
            'riwayatSebelumnya' => $riwayatSebelumnya,
            'search' => $search,
            'metode' => $metode,
            'unpaidCount' => $this->getUnpaidCount(),
        ]);
    }

    public function rekap(): View
    {
        /** @var Kasir $kasir */
        $kasir = Auth::guard('kasir')->user();

        $perMetode = DB::table('pembayarans')
            ->where('status_bayar', 'lunas')
            ->whereDate('tanggal_bayar', today()->toDateString())
            ->select('metode_bayar', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(total_biaya) as total'))
            ->groupBy('metode_bayar')
            ->get()
            ->keyBy('metode_bayar');

        $totalHariIni = (float) $perMetode->sum('total');
        $jumlahTransaksi = (int) $perMetode->sum('jumlah');

        return view('kasir.rekap', [
            'kasir' => $kasir,
            'perMetode' => $perMetode,
            'totalHariIni' => $totalHariIni,
            'jumlahTransaksi' => $jumlahTransaksi,
            'unpaidCount' => $this->getUnpaidCount(),
        ]);
    }

    public function create(int $id_pemeriksaan): View
    {
        /** @var Kasir $kasir */
        $kasir = Auth::guard('kasir')->user();

        $tagihan = DB::table('pemeriksaans')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->leftJoin('pembayarans', 'pemeriksaans.id_pemeriksaan', '=', 'pembayarans.id_pemeriksaan')
            ->where('pemeriksaans.id_pemeriksaan', $id_pemeriksaan)
            ->select(
                'pemeriksaans.*',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'hewans.ras',
                'pemiliks.nama_pemilik',
                'pemiliks.no_hp as no_hp_pemilik',
                'dokters.nama_dokter',
                'pembayarans.id_pembayaran',
                'pembayarans.status_bayar'
            )
            ->firstOrFail();

        return view('kasir.proses', [
            'kasir' => $kasir,
            'tagihan' => $tagihan,
            'unpaidCount' => $this->getUnpaidCount(),
        ]);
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
                'metode_bayar' => $pembayaran->metode_bayar,
                'nota_url' => route('kasir.pembayaran.nota', $pembayaran->id_pembayaran),
            ]);
        }

        return redirect()
            ->route('kasir.pembayaran.nota', $pembayaran->id_pembayaran)
            ->with('success', 'Pembayaran berhasil diproses dan lunas.');
    }

    public function showNota(int $id_pembayaran): View
    {
        /** @var Kasir $kasir */
        $kasir = Auth::guard('kasir')->user();

        $pembayaran = Pembayaran::findOrFail($id_pembayaran);

        $detail = DB::table('pembayarans')
            ->join('pemeriksaans', 'pembayarans.id_pemeriksaan', '=', 'pemeriksaans.id_pemeriksaan')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->join('kasirs', 'pembayarans.id_kasir', '=', 'kasirs.id_kasir')
            ->where('pembayarans.id_pembayaran', $id_pembayaran)
            ->select(
                'pembayarans.*',
                'pemeriksaans.diagnosa',
                'pemeriksaans.tindakan_medis',
                'pemeriksaans.catatan_obat',
                'pemeriksaans.tanggal_periksa',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'hewans.ras',
                'pemiliks.nama_pemilik',
                'pemiliks.no_hp as no_hp_pemilik',
                'dokters.nama_dokter',
                'kasirs.nama_kasir',
                'kasirs.loket'
            )
            ->firstOrFail();

        return view('kasir.nota', [
            'kasir' => $kasir,
            'pembayaran' => $pembayaran,
            'detail' => $detail,
            'unpaidCount' => $this->getUnpaidCount(),
        ]);
    }

    public function cetakNota(int $id_pembayaran): Response
    {
        $pembayaran = Pembayaran::findOrFail($id_pembayaran);

        return $pembayaran->cetakNota();
    }
}
