<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { font-size: 14px; font-weight: bold; text-transform: uppercase; }
        .header h3 { font-size: 12px; margin-top: 3px; }
        .header p { font-size: 10px; color: #666; margin-top: 2px; }
        .info-table { width: 100%; margin-bottom: 15px; }
        .info-table td { padding: 2px 5px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table th { background: #2c3e50; color: #fff; padding: 6px 4px; text-align: center; font-size: 10px; }
        table td { padding: 5px 4px; border: 1px solid #ddd; font-size: 10px; }
        table tr:nth-child(even) { background: #f8f9fa; }
        .total-row { background: #e8f4f8 !important; font-weight: bold; }
        .footer { margin-top: 30px; }
        .sign-area { float: right; text-align: center; width: 200px; }
        .sign-area p { margin-bottom: 60px; }
        .clearfix::after { content: ''; display: table; clear: both; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PT. Pilar Indo Utama (Panhead)</h2>
        <h3>Laporan Rekapitulasi Data Pelanggan</h3>
        <p>Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="15%">Jumlah Data</td>
            <td>: {{ $rekapitulasi->count() }} rekapitulasi</td>
            <td width="15%">Total Transaksi</td>
            <td>: {{ number_format($totalTransaksi) }}</td>
            <td width="15%">Total Nilai</td>
            <td>: Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="12%">Kode</th>
                <th width="20%">Nama Pelanggan</th>
                <th width="10%">Jml Transaksi</th>
                <th width="14%">Total Nilai</th>
                <th width="12%">Periode</th>
                <th width="11%">Tgl Rekap</th>
                <th width="18%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapitulasi as $i => $r)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $r->pelanggan->kode_pelanggan ?? '-' }}</td>
                <td>{{ $r->pelanggan->nama_pelanggan ?? '-' }}</td>
                <td class="text-right">{{ number_format($r->jumlah_transaksi) }}</td>
                <td class="text-right">{{ $r->total_nilai ? 'Rp ' . number_format($r->total_nilai, 0, ',', '.') : '-' }}</td>
                <td class="text-center">{{ $r->nama_bulan }} {{ $r->periode_tahun }}</td>
                <td class="text-center">{{ $r->tanggal_rekap->format('d/m/Y') }}</td>
                <td>{{ $r->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-center"><strong>TOTAL</strong></td>
                <td class="text-right"><strong>{{ number_format($totalTransaksi) }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalNilai, 0, ',', '.') }}</strong></td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer clearfix">
        <div class="sign-area">
            <p>Mengetahui,<br>Pimpinan</p>
            <p>( _________________________ )</p>
        </div>
    </div>
</body>
</html>
