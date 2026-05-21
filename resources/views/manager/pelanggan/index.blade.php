@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('page-title', 'Data Pelanggan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('manager.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pelanggan</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users mr-1"></i> Daftar Pelanggan</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('manager.pelanggan.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama, kode, email, telepon..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-control form-control-sm">
                        <option value="">-- Semua Status --</option>
                        <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ request('status') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-info btn-sm"><i class="fas fa-search mr-1"></i> Cari</button>
                    <a href="{{ route('manager.pelanggan.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-undo"></i></a>
                </div>
            </div>
        </form>

        <table class="table table-bordered table-hover table-sm">
            <thead class="thead-dark">
                <tr>
                    <th width="4%">No</th>
                    <th>Kode</th>
                    <th>Nama Pelanggan</th>
                    <th>Jenis Kelamin</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th width="8%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggan as $i => $p)
                <tr>
                    <td>{{ $pelanggan->firstItem() + $i }}</td>
                    <td><span class="badge badge-secondary">{{ $p->kode_pelanggan }}</span></td>
                    <td>{{ $p->nama_pelanggan }}</td>
                    <td>{{ $p->jenis_kelamin }}</td>
                    <td>{{ $p->nomor_telepon }}</td>
                    <td>{{ $p->email }}</td>
                    <td><span class="badge badge-{{ $p->status_pelanggan === 'Aktif' ? 'success' : 'danger' }}">{{ $p->status_pelanggan }}</span></td>
                    <td>
                        <a href="{{ route('manager.pelanggan.show', $p->id) }}" class="btn btn-info btn-xs"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">Tidak ada data pelanggan</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="d-flex justify-content-between align-items-center mt-2">
            <div class="text-muted small">Menampilkan {{ $pelanggan->firstItem() ?? 0 }}-{{ $pelanggan->lastItem() ?? 0 }} dari {{ $pelanggan->total() }} data</div>
            {{ $pelanggan->links() }}
        </div>
    </div>
</div>
@endsection
