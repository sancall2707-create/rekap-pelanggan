@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile text-center">
                <div class="mb-3">
                    <i class="fas fa-user-circle fa-5x text-primary"></i>
                </div>
                <h3 class="profile-username">{{ $pelanggan->nama_pelanggan }}</h3>
                <p class="text-muted">{{ $pelanggan->kode_pelanggan }}</p>
                <span class="badge badge-{{ $pelanggan->status_pelanggan === 'Aktif' ? 'success' : 'danger' }} badge-lg mb-2">
                    {{ $pelanggan->status_pelanggan }}
                </span>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-6 text-center border-right">
                        <h4>{{ $pelanggan->rekapitulasi->count() }}</h4>
                        <span class="text-muted">Rekap</span>
                    </div>
                    <div class="col-6 text-center">
                        <h4>{{ $pelanggan->rekapitulasi->sum('jumlah_transaksi') }}</h4>
                        <span class="text-muted">Transaksi</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">Informasi Pelanggan</h3></div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><td class="text-muted"><i class="fas fa-venus-mars mr-1"></i> Jenis Kelamin</td><td>{{ $pelanggan->jenis_kelamin }}</td></tr>
                    <tr><td class="text-muted"><i class="fas fa-phone mr-1"></i> Telepon</td><td>{{ $pelanggan->nomor_telepon }}</td></tr>
                    <tr><td class="text-muted"><i class="fas fa-envelope mr-1"></i> Email</td><td>{{ $pelanggan->email }}</td></tr>
                    <tr><td class="text-muted"><i class="fas fa-map-marker-alt mr-1"></i> Alamat</td><td>{{ $pelanggan->alamat }}</td></tr>
                    <tr><td class="text-muted"><i class="fas fa-calendar mr-1"></i> Terdaftar</td><td>{{ $pelanggan->created_at->format('d M Y') }}</td></tr>
                    <tr><td class="text-muted"><i class="fas fa-user mr-1"></i> Diinput oleh</td><td>{{ $pelanggan->creator->name ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ route('admin.pelanggan.edit', $pelanggan->id) }}" class="btn btn-warning btn-block">
                <i class="fas fa-edit mr-1"></i> Edit
            </a>
            <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary btn-block mt-2">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-history mr-1"></i> Riwayat Rekapitulasi</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.rekapitulasi.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus mr-1"></i> Tambah Rekap
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-sm">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Periode</th>
                            <th>Tanggal Rekap</th>
                            <th>Jml Transaksi</th>
                            <th>Total Nilai</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggan->rekapitulasi as $i => $r)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $r->nama_bulan }} {{ $r->periode_tahun }}</td>
                            <td>{{ $r->tanggal_rekap->format('d/m/Y') }}</td>
                            <td>{{ number_format($r->jumlah_transaksi) }}</td>
                            <td>{{ $r->total_nilai ? 'Rp ' . number_format($r->total_nilai, 0, ',', '.') : '-' }}</td>
                            <td>{{ $r->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data rekapitulasi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
