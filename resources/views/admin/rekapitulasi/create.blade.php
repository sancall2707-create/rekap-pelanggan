@extends('layouts.app')

@section('title', 'Tambah Rekapitulasi')
@section('page-title', 'Tambah Rekapitulasi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.rekapitulasi.index') }}">Rekapitulasi</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-plus-circle mr-1"></i> Form Tambah Rekapitulasi</h3>
            </div>
            <form action="{{ route('admin.rekapitulasi.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Pilih Pelanggan <span class="text-danger">*</span></label>
                        <select name="id_pelanggan" class="form-control select2 @error('id_pelanggan') is-invalid @enderror" required>
                            <option value="">-- Pilih Pelanggan Aktif --</option>
                            @foreach($pelanggan as $p)
                                <option value="{{ $p->id }}" {{ old('id_pelanggan') == $p->id ? 'selected' : '' }}>
                                    {{ $p->kode_pelanggan }} - {{ $p->nama_pelanggan }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jumlah Transaksi <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah_transaksi" min="1"
                                    class="form-control @error('jumlah_transaksi') is-invalid @enderror"
                                    value="{{ old('jumlah_transaksi') }}" required>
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
                                        class="form-control @error('total_nilai') is-invalid @enderror"
                                        value="{{ old('total_nilai') }}" placeholder="0">
                                </div>
                                @error('total_nilai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Rekap <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_rekap" max="{{ date('Y-m-d') }}"
                            class="form-control @error('tanggal_rekap') is-invalid @enderror"
                            value="{{ old('tanggal_rekap', date('Y-m-d')) }}" required>
                        @error('tanggal_rekap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Periode Bulan <span class="text-danger">*</span></label>
                                <select name="periode_bulan" class="form-control @error('periode_bulan') is-invalid @enderror" required>
                                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                                        <option value="{{ $i+1 }}" {{ old('periode_bulan', now()->month) == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
                                    @endforeach
                                </select>
                                @error('periode_bulan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Periode Tahun <span class="text-danger">*</span></label>
                                <select name="periode_tahun" class="form-control @error('periode_tahun') is-invalid @enderror" required>
                                    @foreach($tahunList as $y)
                                        <option value="{{ $y }}" {{ old('periode_tahun', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                            rows="3" maxlength="500" placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                    <a href="{{ route('admin.rekapitulasi.index') }}" class="btn btn-secondary ml-2"><i class="fas fa-times mr-1"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('.select2').select2({ theme: 'bootstrap4', placeholder: '-- Pilih Pelanggan Aktif --', allowClear: true });
</script>
@endpush
