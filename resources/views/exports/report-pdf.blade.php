<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan Kasku — {{ $user->nama_usaha }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #162420; font-size: 12px; line-height: 1.5; margin: 24px; }
        .header { border-bottom: 2px solid #0F7E62; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { font-size: 18px; font-weight: bold; color: #0F7E62; }
        .subtitle { font-size: 11px; color: #667772; }
        h2 { font-size: 13px; color: #0F7E62; margin: 18px 0 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { padding: 7px 8px; border-bottom: 1px solid #E7ECEA; text-align: left; }
        th { background-color: #F6F8F7; font-size: 11px; color: #4A5954; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .box { background: #EBF7F3; border: 1px solid #D1ECE3; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; }
        .green { color: #0F7E62; }
        .red { color: #C94A38; }
        .footer { margin-top: 24px; font-size: 10px; color: #7D8C87; border-top: 1px solid #E7ECEA; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">kasku / Laporan Keuangan UMKM</div>
        <div class="subtitle">{{ $user->nama_usaha }} · Pemilik: {{ $user->nama_pemilik }} · Periode {{ $ringkasan->periode }}</div>
    </div>

    <h2>1. Laporan Laba Rugi Sederhana</h2>
    <table>
        <tr><td>Total Pendapatan (Pemasukan)</td><td class="right bold green">Rp{{ number_format($ringkasan->totalMasuk, 0, ',', '.') }}</td></tr>
        <tr><td>Total Beban Usaha (Pengeluaran)</td><td class="right bold red">Rp{{ number_format($ringkasan->totalKeluar, 0, ',', '.') }}</td></tr>
        <tr><td class="bold">Laba / Rugi Bersih ({{ $ringkasan->getStatusLaba() }})</td><td class="right bold green">Rp{{ number_format($ringkasan->labaBersih, 0, ',', '.') }}</td></tr>
    </table>

    <h2>2. Neraca Sederhana</h2>
    <div class="box">
        <strong>Aset = Kewajiban + Ekuitas:</strong>
        Rp{{ number_format($ringkasan->neraca['total_aset'] ?? 0, 0, ',', '.') }}
        = Rp{{ number_format($ringkasan->neraca['total_kewajiban'] ?? 0, 0, ',', '.') }}
        + Rp{{ number_format($ringkasan->neraca['total_ekuitas'] ?? 0, 0, ',', '.') }}
        (Neraca Seimbang)
    </div>

    <h2>3. Ringkasan Riwayat Transaksi ({{ count($transactions) }} Catatan)</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Kategori</th>
                <th>Tipe</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions->take(50) as $tx)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($tx->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $tx->deskripsi }}</td>
                    <td>{{ $tx->category?->nama_kategori ?? '-' }}</td>
                    <td>{{ $tx->jenis === 'MASUK' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                    <td class="right {{ $tx->jenis === 'MASUK' ? 'green' : 'red' }}">
                        {{ $tx->jenis === 'MASUK' ? '+' : '-' }}Rp{{ number_format($tx->nominal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem Kasku pada {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB.
    </div>
</body>
</html>
