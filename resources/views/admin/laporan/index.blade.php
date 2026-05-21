@extends('layouts.app')

@section('title', 'Laporan Rekapitulasi')
@section('page-title', 'Laporan Rekapitulasi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Laporan</li>
@endsection

@section('content')
<!-- Filter Card -->
<div class="card card-info card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter mr-1"></i> Filter Laporan</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.laporan.index') }}" id="filterForm">
            <div class="row">
                <div class="col-md-3">
                    <label class="small">Dari Tanggal</label>
                    <input type="date" name="dari_tanggal" class="form-control form-control-sm" value="{{ request('dari_tanggal') }}">
                </div>
                <div class="col-md-3">
                    <label class="small">Sampai Tanggal</label>
                    <input type="date" name="sampai_tanggal" class="form-control form-control-sm" value="{{ request('sampai_tanggal') }}">
                </div>
                <div class="col-md-2">
                    <label class="small">Bulan</label>
                    <select name="bulan" class="form-control form-control-sm">
                        <option value="">-- Semua --</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                            <option value="{{ $i+1 }}" {{ request('bulan') == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small">Tahun</label>
                    <select name="tahun" class="form-control form-control-sm">
                        <option value="">-- Semua --</option>
                        @for($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control form-control-sm" placeholder="Cari..." value="{{ request('nama_pelanggan') }}">
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12">
                    <button type="submit" class="btn btn-info btn-sm"><i class="fas fa-search mr-1"></i> Tampilkan</button>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-undo mr-1"></i> Reset</a>
                    <a href="{{ route('admin.laporan.cetak-pdf') }}?{{ request()->getQueryString() }}" class="btn btn-danger btn-sm ml-2" target="_blank">
                        <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                    </a>
                    <a href="{{ route('admin.laporan.export-excel') }}?{{ request()->getQueryString() }}" class="btn btn-success btn-sm ml-1">
                        <i class="fas fa-file-excel mr-1"></i> Export Excel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row">
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Pelanggan Terfilter</span>
                <span class="info-box-number">{{ number_format($totalPelanggan) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-success"><i class="fas fa-exchange-alt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Transaksi</span>
                <span class="info-box-number">{{ number_format($totalTransaksi) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-warning"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Nilai</span>
                <span class="info-box-number">Rp {{ number_format($totalNilai, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-table mr-1"></i> Data Laporan</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered table-hover table-sm">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Kode</th>
                    <th>Jml Transaksi</th>
                    <th>Total Nilai</th>
                    <th>Periode</th>
                    <th>Tanggal Rekap</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapitulasi as $i => $r)
                <tr>
                    <td>{{ $rekapitulasi->firstItem() + $i }}</td>
                    <td>{{ $r->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $r->pelanggan->kode_pelanggan ?? '-' }}</td>
                    <td>{{ number_format($r->jumlah_transaksi) }}</td>
                    <td>{{ $r->total_nilai ? 'Rp ' . number_format($r->total_nilai, 0, ',', '.') : '-' }}</td>
                    <td>{{ $r->nama_bulan }} {{ $r->periode_tahun }}</td>
                    <td>{{ $r->tanggal_rekap->format('d/m/Y') }}</td>
                    <td>{{ Str::limit($r->keterangan, 40) ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">Tidak ada data pada filter yang dipilih</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $rekapitulasi->links() }}
    </div>
</div>
@endsection
