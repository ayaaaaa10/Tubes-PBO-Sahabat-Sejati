<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Klinik ({{ $tanggalAwal }} s.d. {{ $tanggalAkhir }})</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0F172A; }
        .header { border-bottom: 2px solid #1D4ED8; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { color: #1D4ED8; margin: 0; font-size: 18px; }
        .summary { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #CBD5E1; padding: 7px 8px; text-align: left; }
        th { background: #F8FAFC; color: #475569; font-size: 11px; text-transform: uppercase; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Kunjungan & Pendapatan — Klinik Hewan Sahabat Sejati</h1>
        <div>Periode: {{ $tanggalAwal }} s.d. {{ $tanggalAkhir }}</div>
    </div>

    <div class="summary">
        <strong>Total Kunjungan:</strong> {{ $totalKunjungan }} pasien &nbsp;|&nbsp;
        <strong>Total Pendapatan Lunas:</strong> Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No. Antrean</th>
                <th>Nama Hewan</th>
                <th>Dokter</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungan as $k)
                <tr>
                    <td>{{ $k->tanggal_kunjungan }}</td>
                    <td>#{{ $k->nomor_antrean }}</td>
                    <td>{{ $k->nama_hewan }}</td>
                    <td>{{ $k->nama_dokter }}</td>
                    <td>{{ ucfirst($k->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada data kunjungan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
