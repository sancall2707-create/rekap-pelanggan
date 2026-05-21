@extends('layouts.app')

@section('title', 'Edit Rekapitulasi')
@section('page-title', 'Edit Rekapitulasi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.rekapitulasi.index') }}">Rekapitulasi</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit mr-1"></i> Edit Rekapitulasi</h3>
            </div>
            <form action="{{ route('admin.rekapitulasi.update', $rekap->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Pelanggan</label>
                        <input type="text" class="form-control" value="{{ $rekap->pelanggan->nama_pelanggan ?? '-' }}" readonly>
                        <small class="text-muted">Pelanggan tidak dapat diganti saat edit</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jumlah Transaksi <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah_transaksi" min="1"
                                    class="form-control @error('jumlah_transaksi') is-invalid @enderror"
                                    value="{{ old('jumlah_transaksi', $rekap->jumlah_transaksi) }}" required>
                                @error('jumlah_transaksi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Nilai Transaksi</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                    <input type="number" name="total_nilai" min="0" step="0.01"
                                        class="form-control" value="{{ old('total_nilai', $rekap->total_nilai) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Rekap <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_rekap" max="{{ date('Y-m-d') }}"
                            class="form-control @error('tanggal_rekap') is-invalid @enderror"
                            value="{{ old('tanggal_rekap', $rekap->tanggal_rekap->format('Y-m-d')) }}" required>
                        @error('tanggal_rekap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Periode Bulan <span class="text-danger">*</span></label>
                                <select name="periode_bulan" class="form-control" required>
                                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                                        <option value="{{ $i+1 }}" {{ old('periode_bulan', $rekap->periode_bulan) == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Periode Tahun <span class="text-danger">*</span></label>
                                <select name="periode_tahun" class="form-control" required>
                                    @foreach($tahunList as $y)
                                        <option value="{{ $y }}" {{ old('periode_tahun', $rekap->periode_tahun) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" maxlength="500">{{ old('keterangan', $rekap->keterangan) }}</textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save mr-1"></i> Perbarui</button>
                    <a href="{{ route('admin.rekapitulasi.index') }}" class="btn btn-secondary ml-2"><i class="fas fa-times mr-1"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
