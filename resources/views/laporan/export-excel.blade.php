<table>
    <thead>
        <tr>
            <th colspan="8" style="font-weight:bold;font-size:14px;">PT. Pilar Indo Utama (Panhead)</th>
        </tr>
        <tr>
            <th colspan="8">Laporan Rekapitulasi Data Pelanggan</th>
        </tr>
        <tr>
            <th colspan="8">Dicetak: {{ now()->format('d M Y H:i') }}</th>
        </tr>
        <tr></tr>
        <tr>
            <th>No</th>
            <th>Kode Pelanggan</th>
            <th>Nama Pelanggan</th>
            <th>Jumlah Transaksi</th>
            <th>Total Nilai (Rp)</th>
            <th>Periode Bulan</th>
            <th>Periode Tahun</th>
            <th>Tanggal Rekap</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rekapitulasi as $i => $r)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $r->pelanggan->kode_pelanggan ?? '-' }}</td>
            <td>{{ $r->pelanggan->nama_pelanggan ?? '-' }}</td>
            <td>{{ $r->jumlah_transaksi }}</td>
            <td>{{ $r->total_nilai ?? 0 }}</td>
            <td>{{ $r->nama_bulan }}</td>
            <td>{{ $r->periode_tahun }}</td>
            <td>{{ $r->tanggal_rekap->format('d/m/Y') }}</td>
            <td>{{ $r->keterangan ?? '' }}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="3"><strong>TOTAL</strong></td>
            <td><strong>{{ $rekapitulasi->sum('jumlah_transaksi') }}</strong></td>
            <td><strong>{{ $rekapitulasi->sum('total_nilai') }}</strong></td>
            <td colspan="4"></td>
        </tr>
    </tbody>
</table>
