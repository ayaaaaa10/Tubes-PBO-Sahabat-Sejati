<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\Dokter;
use App\Models\Hewan;
use App\Models\Pemilik;
use App\Models\Resepsionis;
use App\Services\AntreanAllocator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AntreanController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $statusFilter = $request->query('status');
        $dokterFilter = $request->query('id_dokter');
        $search = trim((string) $request->query('q', ''));
        $tanggalHariIni = today()->toDateString();

        $allToday = Antrean::with(['hewan.pemilik', 'dokter', 'resepsionis'])
            ->whereDate('tanggal_kunjungan', $tanggalHariIni)
            ->orderBy('nomor_antrean')
            ->get();

        $semuaDokter = Dokter::orderBy('id_dokter')->get();

        // Dokter yang jadwalnya jatuh pada hari ini (agar antrean hari ini tidak hilang di luar shift/jam tutup)
        $dokters = $semuaDokter
            ->filter(fn (Dokter $d): bool => $d->isJadwalHariIni())
            ->values();

        // Dokter yang sedang aktif tepat pada jam sekarang (untuk kartu "Dokter Sedang Praktik Sekarang")
        $dokterSedangPraktik = $semuaDokter
            ->filter(fn (Dokter $d): bool => $d->isDalamJamPraktik())
            ->values();

        $hariIniDokterIds = $dokters->pluck('id_dokter')->all();
        $allToday = $allToday->whereIn('id_dokter', $hariIniDokterIds)->values();

        $totalAntreanHariIni = $allToday->count();
        $kepadatan = match (true) {
            $totalAntreanHariIni < 10 => [
                'level' => 'sedikit',
                'label' => 'Antrean Sedikit',
                'desc' => "Terdapat {$totalAntreanHariIni} antrean aktif hari ini (< 10). Waktu tunggu relatif cepat.",
                'classes' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                'badge' => 'bg-emerald-100 text-emerald-800',
            ],
            $totalAntreanHariIni < 20 => [
                'level' => 'sedang',
                'label' => 'Antrean Sedang',
                'desc' => "Terdapat {$totalAntreanHariIni} antrean aktif hari ini (10–19). Klinik dalam kondisi cukup ramai.",
                'classes' => 'bg-amber-50 border-amber-200 text-amber-800',
                'badge' => 'bg-amber-100 text-amber-800',
            ],
            default => [
                'level' => 'penuh',
                'label' => 'Antrean Penuh',
                'desc' => "Terdapat {$totalAntreanHariIni} antrean aktif hari ini (≥ 20). Antrean sudah penuh, informasikan perkiraan waktu tunggu ke pemilik.",
                'classes' => 'bg-red-50 border-red-200 text-red-800',
                'badge' => 'bg-red-100 text-red-800',
            ],
        };

        $rekapDokter = $dokterSedangPraktik
            ->map(function (Dokter $d) use ($allToday) {
                $milikDokter = $allToday->where('id_dokter', $d->id_dokter);
                $sedang = $milikDokter->firstWhere('status', 'diperiksa');
                $berikutnya = $milikDokter->firstWhere('status', 'menunggu');

                return [
                    'dokter' => $d,
                    'menunggu' => $milikDokter->where('status', 'menunggu')->count(),
                    'diperiksa' => $milikDokter->where('status', 'diperiksa')->count(),
                    'selesai' => $milikDokter->where('status', 'selesai')->count(),
                    'sedang_nomor' => $sedang?->nomor_antrean,
                    'sedang_hewan' => $sedang?->hewan?->nama_hewan,
                    'berikutnya_nomor' => $berikutnya?->nomor_antrean,
                ];
            })
            ->values();

        $antreans = $allToday
            ->when(
                in_array($statusFilter, ['menunggu', 'diperiksa'], true),
                fn ($col) => $col->where('status', $statusFilter),
                fn ($col) => $col->whereIn('status', ['menunggu', 'diperiksa'])
            )
            ->when(
                $dokterFilter !== null && $dokterFilter !== '',
                fn ($col) => $col->where('id_dokter', (int) $dokterFilter)
            )
            ->when($search !== '', function ($col) use ($search) {
                $q = mb_strtolower($search);

                return $col->filter(function (Antrean $a) use ($q): bool {
                    return str_contains(mb_strtolower((string) $a->hewan?->nama_hewan), $q)
                        || str_contains(mb_strtolower((string) $a->hewan?->pemilik?->nama_pemilik), $q)
                        || str_contains(mb_strtolower((string) $a->dokter?->nama_dokter), $q);
                });
            })
            ->values();

        $chartDokterLabels = $rekapDokter->map(fn ($r) => $r['dokter']->nama_dokter)->values();
        $chartDokterAktif = $rekapDokter->map(fn ($r) => $r['menunggu'] + $r['diperiksa'])->values();
        $chartDokterSelesai = $rekapDokter->map(fn ($r) => $r['selesai'])->values();
        $chartStatus = [
            $allToday->where('status', 'menunggu')->count(),
            $allToday->where('status', 'diperiksa')->count(),
            $allToday->where('status', 'selesai')->count(),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'total_hari_ini' => $totalAntreanHariIni,
                'kepadatan' => $kepadatan,
                'antreans' => $antreans,
            ]);
        }

        return view('resepsionis.antreans.index', compact(
            'antreans',
            'statusFilter',
            'dokterFilter',
            'search',
            'totalAntreanHariIni',
            'kepadatan',
            'rekapDokter',
            'dokters',
            'chartDokterLabels',
            'chartDokterAktif',
            'chartDokterSelesai',
            'chartStatus'
        ));
    }

    public function history(Request $request): View
    {
        $tanggalAwal = $request->query('tanggal_awal', '');
        $tanggalAkhir = $request->query('tanggal_akhir', '');
        $search = trim((string) $request->query('q', ''));

        $query = DB::table('antreans')
            ->join('hewans', 'antreans.id_hewan', '=', 'hewans.id_hewan')
            ->join('pemiliks', 'hewans.id_pemilik', '=', 'pemiliks.id_pemilik')
            ->join('dokters', 'antreans.id_dokter', '=', 'dokters.id_dokter')
            ->leftJoin('pemeriksaans', 'antreans.id_antrean', '=', 'pemeriksaans.id_antrean')
            ->leftJoin('pembayarans', 'pemeriksaans.id_pemeriksaan', '=', 'pembayarans.id_pemeriksaan')
            ->where('antreans.status', 'selesai')
            ->select(
                'antreans.*',
                'hewans.nama_hewan',
                'hewans.jenis_hewan',
                'hewans.ras',
                'pemiliks.nama_pemilik',
                'pemiliks.no_hp as no_hp_pemilik',
                'dokters.nama_dokter',
                'dokters.spesialisasi',
                'pemeriksaans.diagnosa',
                'pemeriksaans.tindakan_medis',
                'pembayarans.status_bayar',
                'pembayarans.total_biaya'
            );

        if ($tanggalAwal !== '') {
            $query->whereDate('antreans.tanggal_kunjungan', '>=', $tanggalAwal);
        }

        if ($tanggalAkhir !== '') {
            $query->whereDate('antreans.tanggal_kunjungan', '<=', $tanggalAkhir);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('hewans.nama_hewan', 'like', "%{$search}%")
                    ->orWhere('pemiliks.nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('dokters.nama_dokter', 'like', "%{$search}%")
                    ->orWhere('pemeriksaans.diagnosa', 'like', "%{$search}%");
            });
        }

        $riwayat = $query->orderByDesc('antreans.tanggal_kunjungan')
            ->orderByDesc('antreans.id_antrean')
            ->paginate(15)
            ->withQueryString();

        $totalSelesai = DB::table('antreans')->where('status', 'selesai')->count();
        $selesaiHariIni = DB::table('antreans')
            ->where('status', 'selesai')
            ->whereDate('tanggal_kunjungan', today()->toDateString())
            ->count();
        $sudahLunas = DB::table('pembayarans')->where('status_bayar', 'lunas')->count();

        // Grafik 7 hari terakhir
        $trendLabels = [];
        $trendCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = today()->subDays($i);
            $trendLabels[] = $tgl->translatedFormat('d M');
            $trendCounts[] = DB::table('antreans')
                ->where('status', 'selesai')
                ->whereDate('tanggal_kunjungan', $tgl->toDateString())
                ->count();
        }

        // Grafik jenis hewan pada history selesai
        $jenisRows = DB::table('antreans')
            ->join('hewans', 'antreans.id_hewan', '=', 'hewans.id_hewan')
            ->where('antreans.status', 'selesai')
            ->select('hewans.jenis_hewan', DB::raw('COUNT(*) as total'))
            ->groupBy('hewans.jenis_hewan')
            ->orderByDesc('total')
            ->get();

        $jenisLabels = $jenisRows->pluck('jenis_hewan')->values();
        $jenisCounts = $jenisRows->pluck('total')->map(fn ($v) => (int) $v)->values();

        return view('resepsionis.history', compact(
            'riwayat',
            'tanggalAwal',
            'tanggalAkhir',
            'search',
            'totalSelesai',
            'selesaiHariIni',
            'sudahLunas',
            'trendLabels',
            'trendCounts',
            'jenisLabels',
            'jenisCounts'
        ));
    }

    public function create(): View
    {
        $pemiliks = Pemilik::orderBy('nama_pemilik')->get();
        $hewans = Hewan::with('pemilik')->orderBy('nama_hewan')->get();
        $dokters = Dokter::orderBy('nama_dokter')->get();
        $kategoriList = $dokters->pluck('spesialisasi')->unique()->sort()->values();
        $infoKategori = $kategoriList->mapWithKeys(function (string $kat) use ($dokters): array {
            $dalamKategori = $dokters->where('spesialisasi', $kat);
            $aktif = $dalamKategori->filter(fn (Dokter $d): bool => $d->isDalamJamPraktik())->count();

            return [$kat => [
                'total_dokter' => $dalamKategori->count(),
                'sedang_praktik' => $aktif,
            ]];
        });
        $resepsionisList = Resepsionis::orderBy('nama_resepsionis')->get();

        $totalAntreanHariIni = Antrean::whereDate('tanggal_kunjungan', today()->toDateString())->count();
        $batasPenuh = 20;
        $sisaSlot = max(0, $batasPenuh - $totalAntreanHariIni);
        $kepadatan = match (true) {
            $totalAntreanHariIni < 10 => [
                'label' => 'Antrean Sedikit (Tersedia)',
                'desc' => "Saat ini baru {$totalAntreanHariIni} antrean hari ini. Tersedia {$sisaSlot} slot sebelum penuh.",
                'classes' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                'badge' => 'bg-emerald-100 text-emerald-800',
            ],
            $totalAntreanHariIni < 20 => [
                'label' => 'Antrean Sedang (Tersedia)',
                'desc' => "Saat ini ada {$totalAntreanHariIni} antrean hari ini. Tersedia {$sisaSlot} slot lagi sebelum penuh.",
                'classes' => 'bg-amber-50 border-amber-200 text-amber-800',
                'badge' => 'bg-amber-100 text-amber-800',
            ],
            default => [
                'label' => 'Antrean Penuh',
                'desc' => "Saat ini sudah {$totalAntreanHariIni} antrean hari ini (≥ 20). Antrean hari ini sudah penuh.",
                'classes' => 'bg-red-50 border-red-200 text-red-800',
                'badge' => 'bg-red-100 text-red-800',
            ],
        };

        return view('resepsionis.antreans.create', compact(
            'pemiliks',
            'hewans',
            'dokters',
            'kategoriList',
            'infoKategori',
            'resepsionisList',
            'totalAntreanHariIni',
            'sisaSlot',
            'kepadatan'
        ));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $tanggalHariIni = today()->toDateString();
        $mode = $request->input('mode', $request->filled('id_hewan') ? 'lama' : 'baru');

        if ($mode === 'lama' || ($request->filled('id_hewan') && ! $request->filled('nama_hewan'))) {
            $validated = $request->validate([
                'id_hewan' => ['required', 'exists:hewans,id_hewan'],
                'kategori_keluhan' => ['nullable', 'string', 'max:255'],
                'keluhan_awal' => ['nullable', 'string', 'max:1000'],
                'id_dokter' => ['nullable'],
                'id_resepsionis' => ['nullable', 'exists:resepsionis,id_resepsionis'],
            ]);

            $allocator = new AntreanAllocator();
            if (! empty($validated['kategori_keluhan'])) {
                $dokter = $allocator->pilihDokterTersedikit($tanggalHariIni, $validated['kategori_keluhan']);
            } elseif (! empty($validated['id_dokter']) && $validated['id_dokter'] !== 'auto') {
                $dokter = Dokter::findOrFail((int) $validated['id_dokter']);
            } else {
                $dokter = $allocator->pilihDokterTersedikit($tanggalHariIni);
            }

            $nomorBerikutnya = (int) (Antrean::whereDate('tanggal_kunjungan', $tanggalHariIni)
                ->max('nomor_antrean') ?? 0) + 1;

            $idResepsionis = Auth::guard('resepsionis')->check()
                ? Auth::guard('resepsionis')->id()
                : ($validated['id_resepsionis'] ?? null);

            $hewan = Hewan::with('pemilik')->findOrFail($validated['id_hewan']);

            Antrean::create([
                'id_hewan' => $validated['id_hewan'],
                'id_dokter' => $dokter->getId(),
                'id_resepsionis' => $idResepsionis,
                'nomor_antrean' => $nomorBerikutnya,
                'tanggal_kunjungan' => $tanggalHariIni,
                'status' => 'menunggu',
                'keluhan_awal' => $validated['keluhan_awal'] ?? null,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'nomor_antrean' => $nomorBerikutnya,
                    'tanggal_kunjungan' => today()->translatedFormat('d M Y'),
                    'nama_pemilik' => $hewan->pemilik->nama_pemilik ?? '-',
                    'no_hp_pemilik' => $hewan->pemilik->no_hp ?? '-',
                    'nama_hewan' => $hewan->nama_hewan,
                    'jenis_hewan' => "{$hewan->jenis_hewan} ({$hewan->ras})",
                    'dokter_nama' => $dokter->nama_dokter,
                    'dokter_spesialisasi' => $dokter->spesialisasi,
                    'dokter_jadwal' => $dokter->jadwal_praktik,
                    'keluhan_awal' => $validated['keluhan_awal'] ?? null,
                    'redirect_url' => route('resepsionis.antreans.index'),
                ]);
            }

            return redirect()->route('resepsionis.antreans.index')
                ->with('success', "Antrean #{$nomorBerikutnya} berhasil didaftarkan ke {$dokter->nama_dokter} ({$dokter->spesialisasi}).");
        }

        // Mode Terpadu: Pemilik (baru / pilih yang ada) + Hewan Baru + langsung masuk Antrean
        $pakaiPemilikLama = $request->filled('id_pemilik_lama');
        $rules = [
            'id_pemilik_lama' => ['nullable', 'exists:pemiliks,id_pemilik'],
            'nama_hewan' => ['required', 'string', 'max:255'],
            'jenis_hewan' => ['required', 'string', 'max:255'],
            'ras' => ['required', 'string', 'max:255'],
            'umur' => ['required', 'integer', 'min:0'],
            'jenis_kelamin' => ['required', Rule::in(['Jantan', 'Betina'])],
            'berat_badan' => ['required', 'numeric', 'min:0.1'],
            'kategori_keluhan' => ['required_without:id_dokter', 'nullable', 'string', 'max:255'],
            'keluhan_awal' => ['nullable', 'string', 'max:1000'],
            'id_dokter' => ['nullable'],
            'id_resepsionis' => ['nullable', 'exists:resepsionis,id_resepsionis'],
        ];

        if (! $pakaiPemilikLama) {
            $rules['nama_pemilik'] = ['required', 'string', 'max:255'];
            $rules['no_hp'] = ['required', 'string', 'max:20'];
            $rules['alamat'] = ['required', 'string'];
        }

        $validated = $request->validate($rules);

        $idResepsionis = Auth::guard('resepsionis')->check()
            ? Auth::guard('resepsionis')->id()
            : ($validated['id_resepsionis'] ?? null);

        $result = DB::transaction(function () use ($validated, $pakaiPemilikLama, $tanggalHariIni, $idResepsionis): array {
            if ($pakaiPemilikLama) {
                $pemilikId = (int) $validated['id_pemilik_lama'];
            } else {
                $pemilik = Pemilik::create([
                    'nama_pemilik' => $validated['nama_pemilik'],
                    'no_hp' => $validated['no_hp'],
                    'alamat' => $validated['alamat'],
                ]);
                $pemilikId = $pemilik->id_pemilik;
            }

            $hewan = Hewan::create([
                'id_pemilik' => $pemilikId,
                'nama_hewan' => $validated['nama_hewan'],
                'jenis_hewan' => $validated['jenis_hewan'],
                'ras' => $validated['ras'],
                'umur' => $validated['umur'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'berat_badan' => $validated['berat_badan'],
            ]);

            $allocator = new AntreanAllocator();
            if (! empty($validated['kategori_keluhan'])) {
                $dokter = $allocator->pilihDokterTersedikit($tanggalHariIni, $validated['kategori_keluhan']);
            } elseif (! empty($validated['id_dokter']) && $validated['id_dokter'] !== 'auto') {
                $dokter = Dokter::findOrFail((int) $validated['id_dokter']);
            } else {
                $dokter = $allocator->pilihDokterTersedikit($tanggalHariIni);
            }

            $nomorBerikutnya = (int) (Antrean::whereDate('tanggal_kunjungan', $tanggalHariIni)
                ->max('nomor_antrean') ?? 0) + 1;

            Antrean::create([
                'id_hewan' => $hewan->id_hewan,
                'id_dokter' => $dokter->getId(),
                'id_resepsionis' => $idResepsionis,
                'nomor_antrean' => $nomorBerikutnya,
                'tanggal_kunjungan' => $tanggalHariIni,
                'status' => 'menunggu',
                'keluhan_awal' => $validated['keluhan_awal'] ?? null,
            ]);

            $pemilikObj = Pemilik::find($pemilikId);

            return [
                'nomor' => $nomorBerikutnya,
                'hewan' => $hewan->nama_hewan,
                'jenis' => "{$hewan->jenis_hewan} ({$hewan->ras})",
                'pemilik' => $pemilikObj?->nama_pemilik ?? '-',
                'no_hp' => $pemilikObj?->no_hp ?? '-',
                'dokter' => $dokter->nama_dokter,
                'kategori' => $dokter->spesialisasi,
                'jadwal' => $dokter->jadwal_praktik,
                'keluhan' => $validated['keluhan_awal'] ?? null,
            ];
        });

        if ($request->expectsJson()) {
            return response()->json([
                'nomor_antrean' => $result['nomor'],
                'tanggal_kunjungan' => today()->translatedFormat('d M Y'),
                'nama_pemilik' => $result['pemilik'],
                'no_hp_pemilik' => $result['no_hp'],
                'nama_hewan' => $result['hewan'],
                'jenis_hewan' => $result['jenis'],
                'dokter_nama' => $result['dokter'],
                'dokter_spesialisasi' => $result['kategori'],
                'dokter_jadwal' => $result['jadwal'],
                'keluhan_awal' => $result['keluhan'],
                'redirect_url' => route('resepsionis.antreans.index'),
            ]);
        }

        return redirect()->route('resepsionis.antreans.index')
            ->with('success', "Pasien {$result['hewan']} masuk Antrean #{$result['nomor']} → otomatis diarahkan ke {$result['dokter']} ({$result['kategori']}).");
    }

    public function updateStatus(Request $request, Antrean $antrean): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'diperiksa', 'selesai'])],
        ]);

        $antrean->update(['status' => $validated['status']]);

        return back()->with('success', "Status antrean #{$antrean->nomor_antrean} diperbarui.");
    }
}
