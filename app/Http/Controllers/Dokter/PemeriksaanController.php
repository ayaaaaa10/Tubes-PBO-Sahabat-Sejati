<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Pemeriksaan;
use App\Models\PermintaanJadwal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PemeriksaanController extends Controller
{
    private function getWaitingCount(int $dokterId): int
    {
        return (int) DB::table('antreans')
            ->where('id_dokter', $dokterId)
            ->whereDate('tanggal_kunjungan', today()->toDateString())
            ->where('status', 'menunggu')
            ->count();
    }

    private function guardJamPraktik(Request $request, Dokter $dokter, string $pageTitle): View|JsonResponse|null
    {
        if ($dokter->isDalamJamPraktik()) {
            return null;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Di luar hari/jam kerja. Maaf, tidak bisa diakses.',
                'jadwal_praktik' => $dokter->jadwal_praktik,
            ], 403);
        }

        return view('dokter.di-luar-jam', [
            'dokter' => $dokter,
            'pageTitle' => $pageTitle,
            'waitingCount' => $this->getWaitingCount($dokter->getId()),
        ]);
    }

    public function indexAntrean(Request $request): View|JsonResponse
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        if ($blocked = $this->guardJamPraktik($request, $dokter, 'Antrean Hari Ini')) {
            return $blocked;
        }

        $statusFilter = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = DB::table('antreans')
            ->join('hewans', 'antreans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->where('antreans.id_dokter', $dokter->getId())
            ->whereDate('antreans.tanggal_kunjungan', today()->toDateString());

        $summary = [
            'menunggu' => (clone $baseQuery)->where('antreans.status', 'menunggu')->count(),
            'diperiksa' => (clone $baseQuery)->where('antreans.status', 'diperiksa')->count(),
            'selesai' => (clone $baseQuery)->where('antreans.status', 'selesai')->count(),
        ];
        $summary['sudah_dicek'] = $summary['selesai'];

        $aktifQuery = (clone $baseQuery)
            ->whereIn('antreans.status', ['menunggu', 'diperiksa'])
            ->select(
                'antreans.*',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'hewans.ras',
                'hewans.umur',
                'hewans.berat_badan',
                'pemiliks.nama_pemilik',
                'pemiliks.no_hp as no_hp_pemilik'
            );

        if (in_array($statusFilter, ['menunggu', 'diperiksa'], true)) {
            $aktifQuery->where('antreans.status', $statusFilter);
        }

        if ($search !== '') {
            $aktifQuery->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%");
            });
        }

        $antreanAktif = $aktifQuery->orderBy('antreans.nomor_antrean')->get();

        $selesaiQuery = DB::table('antreans')
            ->join('hewans', 'antreans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->leftJoin('pemeriksaans', 'antreans.id_antrean', '=', 'pemeriksaans.id_antrean')
            ->where('antreans.id_dokter', $dokter->getId())
            ->whereDate('antreans.tanggal_kunjungan', today()->toDateString())
            ->where('antreans.status', 'selesai')
            ->select(
                'antreans.*',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'hewans.ras',
                'pemiliks.nama_pemilik',
                'pemeriksaans.diagnosa',
                'pemeriksaans.tindakan_medis'
            );

        if ($search !== '') {
            $selesaiQuery->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%");
            });
        }

        $antreanSelesai = $selesaiQuery->orderByDesc('antreans.nomor_antrean')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'summary' => $summary,
                'antrean_aktif' => $antreanAktif,
                'antrean_selesai' => $antreanSelesai,
            ]);
        }

        $rekanDokter = Dokter::query()
            ->leftJoin('antreans', function ($join): void {
                $join->on('dokters.id_dokter', '=', 'antreans.id_dokter')
                    ->whereDate('antreans.tanggal_kunjungan', today()->toDateString())
                    ->whereIn('antreans.status', ['menunggu', 'diperiksa']);
            })
            ->where('dokters.spesialisasi', $dokter->spesialisasi)
            ->select('dokters.id_dokter', 'dokters.nama_dokter', 'dokters.spesialisasi', 'dokters.jadwal_praktik', DB::raw('COUNT(antreans.id_antrean) as antrean_aktif'))
            ->groupBy('dokters.id_dokter', 'dokters.nama_dokter', 'dokters.spesialisasi', 'dokters.jadwal_praktik')
            ->orderBy('dokters.id_dokter')
            ->get()
            ->filter(fn (Dokter $d): bool => $d->isDalamJamPraktik())
            ->values();

        return view('dokter.antrean', [
            'dokter' => $dokter,
            'antreanAktif' => $antreanAktif,
            'antreanSelesai' => $antreanSelesai,
            'summary' => $summary,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'waitingCount' => $summary['menunggu'],
            'rekanDokter' => $rekanDokter,
        ]);
    }

    public function indexRiwayat(Request $request): View|JsonResponse
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();
        $search = trim((string) $request->query('q', ''));

        $query = DB::table('pemeriksaans')
            ->join('hewans', 'pemeriksaans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->where('pemeriksaans.id_dokter', $dokter->getId())
            ->select(
                'pemeriksaans.*',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'hewans.ras',
                'pemiliks.nama_pemilik'
            );

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemeriksaans.diagnosa', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%");
            });
        }

        $pemeriksaans = $query->orderByDesc('pemeriksaans.tanggal_periksa')->orderByDesc('pemeriksaans.id_pemeriksaan')->get();

        if ($request->expectsJson()) {
            return response()->json(['pemeriksaans' => $pemeriksaans]);
        }

        return view('dokter.riwayat-index', [
            'dokter' => $dokter,
            'pemeriksaans' => $pemeriksaans,
            'search' => $search,
            'waitingCount' => $this->getWaitingCount($dokter->getId()),
        ]);
    }

    public function indexPasien(Request $request): View|JsonResponse
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();
        $search = trim((string) $request->query('q', ''));

        $query = DB::table('hewans')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->leftJoin('pemeriksaans', 'hewans.id_hewan', '=', 'pemeriksaans.id_hewan')
            ->select(
                'hewans.*',
                'pemiliks.nama_pemilik',
                'pemiliks.no_hp as no_hp_pemilik',
                DB::raw('COUNT(pemeriksaans.id_pemeriksaan) as total_periksa')
            )
            ->groupBy(
                'hewans.id_hewan',
                'hewans.id_pemilik',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'hewans.ras',
                'hewans.umur',
                'hewans.jenis_kelamin',
                'hewans.berat_badan',
                'hewans.created_at',
                'hewans.updated_at',
                'pemiliks.nama_pemilik',
                'pemiliks.no_hp'
            );

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('hewans.jenis_hewan', 'like', "%{$search}%");
            });
        }

        $hewans = $query->orderBy('hewans.nama_hewan')->get();

        if ($request->expectsJson()) {
            return response()->json(['hewans' => $hewans]);
        }

        return view('dokter.pasien-index', [
            'dokter' => $dokter,
            'hewans' => $hewans,
            'search' => $search,
            'waitingCount' => $this->getWaitingCount($dokter->getId()),
        ]);
    }

    public function showJadwal(Request $request): View
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        if ($blocked = $this->guardJamPraktik($request, $dokter, 'Jadwal Praktik Dokter')) {
            return $blocked;
        }

        $semuaDokter = Dokter::query()
            ->leftJoin('antreans', function ($join): void {
                $join->on('dokters.id_dokter', '=', 'antreans.id_dokter')
                    ->whereDate('antreans.tanggal_kunjungan', today()->toDateString())
                    ->whereIn('antreans.status', ['menunggu', 'diperiksa']);
            })
            ->select('dokters.*', DB::raw('COUNT(antreans.id_antrean) as antrean_aktif'))
            ->groupBy(
                'dokters.id_dokter',
                'dokters.username',
                'dokters.password',
                'dokters.nama_dokter',
                'dokters.no_hp',
                'dokters.spesialisasi',
                'dokters.jadwal_praktik',
                'dokters.created_at',
                'dokters.updated_at'
            )
            ->orderBy('dokters.id_dokter')
            ->get();

        $riwayatPermintaan = PermintaanJadwal::query()
            ->where('id_dokter', $dokter->getId())
            ->orderByDesc('id_permintaan')
            ->get();

        return view('dokter.jadwal', [
            'dokter' => $dokter,
            'semuaDokter' => $semuaDokter,
            'riwayatPermintaan' => $riwayatPermintaan,
            'waitingCount' => $this->getWaitingCount($dokter->getId()),
        ]);
    }

    public function updateJadwal(Request $request): RedirectResponse|JsonResponse|View
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        if ($blocked = $this->guardJamPraktik($request, $dokter, 'Jadwal Praktik Dokter')) {
            return $blocked;
        }

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        if ($request->filled('hari_mulai') || $request->filled('jam_mulai')) {
            $validated = $request->validate([
                'hari_mulai' => ['required', 'in:' . implode(',', $hariList)],
                'hari_selesai' => ['required', 'in:' . implode(',', $hariList)],
                'jam_mulai' => ['required', 'date_format:H:i'],
                'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
                'alasan' => ['nullable', 'string', 'max:500'],
            ]);

            $hariLabel = $validated['hari_mulai'] === $validated['hari_selesai']
                ? $validated['hari_mulai']
                : "{$validated['hari_mulai']} - {$validated['hari_selesai']}";
            $jadwalBaru = "{$hariLabel}, {$validated['jam_mulai']} - {$validated['jam_selesai']}";
        } else {
            $validated = $request->validate([
                'jadwal_baru' => ['required', 'string', 'max:255'],
                'alasan' => ['nullable', 'string', 'max:500'],
            ]);
            $jadwalBaru = $validated['jadwal_baru'];
        }

        $permintaan = PermintaanJadwal::create([
            'id_dokter' => $dokter->getId(),
            'jadwal_lama' => $dokter->jadwal_praktik,
            'jadwal_baru' => $jadwalBaru,
            'alasan' => $validated['alasan'] ?? null,
            'status' => 'menunggu',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Permintaan perubahan jadwal berhasil dikirim ke Admin untuk persetujuan.',
                'permintaan' => $permintaan,
            ]);
        }

        return redirect()
            ->route('dokter.jadwal.index')
            ->with('success', 'Permintaan perubahan jadwal berhasil dikirim ke Admin untuk persetujuan.');
    }

    public function riwayatHewan(int $id_hewan): View
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        $hewan = DB::table('hewans')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->where('hewans.id_hewan', $id_hewan)
            ->select('hewans.*', 'pemiliks.nama_pemilik', 'pemiliks.no_hp', 'pemiliks.alamat')
            ->firstOrFail();

        $riwayat = DB::table('pemeriksaans')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->where('pemeriksaans.id_hewan', $id_hewan)
            ->select('pemeriksaans.*', 'dokters.nama_dokter', 'dokters.spesialisasi')
            ->orderByDesc('pemeriksaans.tanggal_periksa')
            ->orderByDesc('pemeriksaans.id_pemeriksaan')
            ->get();

        return view('dokter.riwayat', [
            'dokter' => $dokter,
            'hewan' => $hewan,
            'riwayat' => $riwayat,
            'waitingCount' => $this->getWaitingCount($dokter->getId()),
        ]);
    }

    public function create(Request $request, int $id_antrean): View
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        if ($blocked = $this->guardJamPraktik($request, $dokter, 'Input Pemeriksaan')) {
            return $blocked;
        }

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
                'pemiliks.nama_pemilik',
                'pemiliks.no_hp as no_hp_pemilik',
                'pemiliks.alamat as alamat_pemilik'
            )
            ->firstOrFail();

        if ($antrean->status === 'menunggu') {
            DB::table('antreans')
                ->where('id_antrean', $id_antrean)
                ->update(['status' => 'diperiksa', 'updated_at' => now()]);
            $antrean->status = 'diperiksa';
        }

        $riwayat = DB::table('pemeriksaans')
            ->join('dokters', 'pemeriksaans.id_dokter', '=', 'dokters.id_dokter')
            ->where('pemeriksaans.id_hewan', $antrean->id_hewan)
            ->select('pemeriksaans.*', 'dokters.nama_dokter')
            ->orderByDesc('pemeriksaans.tanggal_periksa')
            ->get();

        return view('dokter.pemeriksaan-form', [
            'dokter' => $dokter,
            'antrean' => $antrean,
            'riwayat' => $riwayat,
            'waitingCount' => $this->getWaitingCount($dokter->getId()),
        ]);
    }

    public function store(Request $request, int $id_antrean): RedirectResponse|JsonResponse|View
    {
        /** @var Dokter $dokter */
        $dokter = Auth::guard('dokter')->user();

        if ($blocked = $this->guardJamPraktik($request, $dokter, 'Simpan Pemeriksaan')) {
            return $blocked;
        }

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
            ->with('success', 'Hasil pemeriksaan berhasil disimpan dan diteruskan ke kasir.');
    }
}
