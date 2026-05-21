@extends('layouts.app')

@section('title', 'Data Rekapitulasi')
@section('page-title', 'Data Rekapitulasi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Rekapitulasi</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-clipboard-list mr-1"></i> Daftar Rekapitulasi</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('manager.rekapitulasi.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama pelanggan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="bulan" class="form-control form-control-sm">
                        <option value="">-- Semua Bulan --</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                            <option value="{{ $i+1 }}" {{ request('bulan') == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-control form-control-sm">
                        <option value="">-- Semua Tahun --</option>
                        @for($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-info btn-sm"><i class="fas fa-search mr-1"></i> Filter</button>
                    <a href="{{ route('manager.rekapitulasi.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-undo"></i></a>
                </div>
            </div>
        </form>

        <table class="table table-bordered table-hover table-sm">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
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
                    <td>{{ number_format($r->jumlah_transaksi) }}</td>
                    <td>{{ $r->total_nilai ? 'Rp ' . number_format($r->total_nilai, 0, ',', '.') : '-' }}</td>
                    <td>{{ $r->nama_bulan }} {{ $r->periode_tahun }}</td>
                    <td>{{ $r->tanggal_rekap->format('d/m/Y') }}</td>
                    <td>{{ Str::limit($r->keterangan, 40) ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data rekapitulasi</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="d-flex justify-content-between align-items-center mt-2">
            <div class="text-muted small">Menampilkan {{ $rekapitulasi->firstItem() ?? 0 }}-{{ $rekapitulasi->lastItem() ?? 0 }} dari {{ $rekapitulasi->total() }} data</div>
            {{ $rekapitulasi->links() }}
        </div>
    </div>
</div>
@endsection
