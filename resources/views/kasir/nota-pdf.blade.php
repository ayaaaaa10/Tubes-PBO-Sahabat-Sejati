<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pembayaran #{{ $pembayaran->id_pembayaran }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1E293B; }
        .header { border-bottom: 2px solid #0F766E; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { color: #0F766E; margin: 0; font-size: 18px; }
        .meta { margin-bottom: 16px; }
        .meta td { padding: 3px 6px; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th, table.items td { border: 1px solid #CBD5E1; padding: 8px; text-align: left; }
        table.items th { background: #0F766E; color: #FFFFFF; }
        .total { text-align: right; font-size: 14px; font-weight: bold; margin-top: 14px; color: #0F766E; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Klinik Hewan Sahabat Sejati</h1>
        <div>Nota Pembayaran Resmi #{{ $pembayaran->id_pembayaran }}</div>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Tanggal Bayar:</strong></td>
            <td>{{ $pembayaran->tanggal_bayar }}</td>
            <td><strong>Kasir:</strong></td>
            <td>{{ $detail->nama_kasir ?? '-' }} ({{ $detail->loket ?? '-' }})</td>
        </tr>
        <tr>
            <td><strong>Pemilik:</strong></td>
            <td>{{ $detail->nama_pemilik ?? '-' }}</td>
            <td><strong>Hewan:</strong></td>
            <td>{{ $detail->nama_hewan ?? '-' }} ({{ $detail->jenis_hewan ?? '-' }})</td>
        </tr>
        <tr>
            <td><strong>Dokter:</strong></td>
            <td>{{ $detail->nama_dokter ?? '-' }}</td>
            <td><strong>Metode Bayar:</strong></td>
            <td>{{ $pembayaran->metode_bayar }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Rincian Layanan</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Biaya Jasa Pemeriksaan ({{ $detail->tindakan_medis ?? '-' }})</td>
                <td>Rp {{ number_format((float) $pembayaran->biaya_jasa, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Biaya Obat</td>
                <td>Rp {{ number_format((float) $pembayaran->biaya_obat, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        Total Dibayar ({{ strtoupper($pembayaran->status_bayar) }}): Rp {{ number_format((float) $pembayaran->total_biaya, 0, ',', '.') }}
    </div>
</body>
</html>
