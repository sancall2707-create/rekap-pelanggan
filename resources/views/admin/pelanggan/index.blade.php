@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('page-title', 'Data Pelanggan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pelanggan</li>
@endsection

@section('header-actions')
    <div class="d-flex" style="gap:8px;flex-wrap:wrap">
        <a href="{{ route('admin.pelanggan.import.template') }}" class="btn btn-sm btn-success">
            <i class="fas fa-file-excel mr-1"></i> Download Template
        </a>
        <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#importModal">
            <i class="fas fa-file-upload mr-1"></i> Import Excel/CSV
        </button>
        <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Manual
        </a>
    </div>
@endsection

@section('content')

{{-- Import Error List --}}
@if(session('import_errors'))
<div class="card" style="border-left:4px solid #f59e0b !important">
    <div class="card-header" style="cursor:pointer" data-toggle="collapse" data-target="#importErrors">
        <h3 class="card-title" style="color:#92400e">
            <i class="fas fa-exclamation-triangle mr-2" style="color:#f59e0b"></i>
            {{ count(session('import_errors')) }} baris gagal diimpor
            <small style="font-size:.72rem;color:#9ca3af;margin-left:8px">(klik untuk lihat detail)</small>
        </h3>
        <i class="fas fa-chevron-down ml-auto" style="color:#9ca3af"></i>
    </div>
    <div class="collapse" id="importErrors">
        <div class="card-body pt-0">
            <ul style="margin:0;padding-left:18px;font-size:.82rem;color:#92400e">
                @foreach(session('import_errors') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users mr-2" style="color:#c8102e"></i>Daftar Pelanggan</h3>
        <span class="badge badge-secondary ml-2" style="font-size:.72rem">{{ $pelanggan->total() }} total</span>
    </div>
    <div class="card-body">
        {{-- Filter --}}
        <form method="GET" action="{{ route('admin.pelanggan.index') }}" class="mb-4">
            <div class="row" style="gap:0;row-gap:10px">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-search" style="color:#9ca3af"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama, kode, email, telepon..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-control form-control-sm">
                        <option value="">Semua Status</option>
                        <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ request('status') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="per_page" class="form-control form-control-sm">
                        <option value="10"  {{ request('per_page', 10) == 10  ? 'selected' : '' }}>10 / hal</option>
                        <option value="25"  {{ request('per_page') == 25      ? 'selected' : '' }}>25 / hal</option>
                        <option value="50"  {{ request('per_page') == 50      ? 'selected' : '' }}>50 / hal</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex" style="gap:6px">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                        <i class="fas fa-search mr-1"></i> Cari
                    </button>
                    <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary btn-sm px-3" title="Reset">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th>Kode</th>
                        <th>Nama Pelanggan</th>
                        <th>Jenis Kelamin</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th style="width:110px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggan as $i => $p)
                    <tr>
                        <td style="color:#9ca3af;font-weight:600">{{ $pelanggan->firstItem() + $i }}</td>
                        <td><span class="badge badge-secondary">{{ $p->kode_pelanggan }}</span></td>
                        <td style="font-weight:600">{{ $p->nama_pelanggan }}</td>
                        <td>
                            <i class="fas fa-{{ $p->jenis_kelamin === 'Laki-laki' ? 'mars' : 'venus' }} mr-1"
                               style="color:{{ $p->jenis_kelamin === 'Laki-laki' ? '#3b82f6' : '#ec4899' }}"></i>
                            {{ $p->jenis_kelamin }}
                        </td>
                        <td>{{ $p->nomor_telepon }}</td>
                        <td style="color:#6b7280">{{ $p->email }}</td>
                        <td>
                            @if($p->status_pelanggan === 'Aktif')
                                <span class="badge badge-success"><i class="fas fa-circle mr-1" style="font-size:.45rem"></i>Aktif</span>
                            @else
                                <span class="badge badge-danger"><i class="fas fa-circle mr-1" style="font-size:.45rem"></i>Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pelanggan.show', $p->id) }}" class="btn btn-info btn-xs" title="Detail"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.pelanggan.edit', $p->id) }}" class="btn btn-warning btn-xs" title="Edit"><i class="fas fa-edit"></i></a>
                            <button class="btn btn-danger btn-xs" onclick="confirmDelete('{{ route('admin.pelanggan.destroy', $p->id) }}', '{{ $p->nama_pelanggan }}')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:#9ca3af">
                            <i class="fas fa-inbox fa-2x d-block mb-2" style="opacity:.3"></i>
                            Tidak ada data pelanggan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap" style="gap:10px">
            <div style="font-size:.78rem;color:#6b7280">
                Menampilkan {{ $pelanggan->firstItem() ?? 0 }}–{{ $pelanggan->lastItem() ?? 0 }}
                dari {{ $pelanggan->total() }} data
            </div>
            {{ $pelanggan->links() }}
        </div>
    </div>
</div>

{{-- Import Modal --}}
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content" style="border:none;border-radius:14px;overflow:hidden">
            <div class="modal-header" style="background:#c8102e;border:none;padding:18px 24px">
                <h5 class="modal-title" style="color:#fff;font-weight:700;font-size:.95rem">
                    <i class="fas fa-file-upload mr-2"></i>Import Data Pelanggan
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.8;font-size:1.2rem">&times;</button>
            </div>
            <form action="{{ route('admin.pelanggan.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding:24px">

                    {{-- Download Template Hint --}}
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px 16px;margin-bottom:20px">
                        <div style="font-size:.8rem;font-weight:600;color:#166534;margin-bottom:6px">
                            <i class="fas fa-lightbulb mr-1" style="color:#22c55e"></i> Sebelum upload:
                        </div>
                        <div style="font-size:.78rem;color:#15803d;line-height:1.7">
                            Download template Excel terlebih dahulu agar format kolom sesuai.<br>
                            Isi data di bawah baris contoh, lalu hapus baris contoh sebelum upload.
                        </div>
                        <a href="{{ route('admin.pelanggan.import.template') }}" class="btn btn-success btn-sm mt-2" style="font-size:.75rem">
                            <i class="fas fa-file-excel mr-1"></i> Download Template Excel
                        </a>
                    </div>

                    {{-- File Upload --}}
                    <div class="form-group mb-3">
                        <label>Pilih File</label>
                        <div id="dropZone" style="border:2px dashed #e5e7eb;border-radius:10px;padding:30px 20px;text-align:center;cursor:pointer;transition:all .2s;background:#fafafa" onclick="document.getElementById('fileInput').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x mb-2" style="color:#9ca3af"></i>
                            <div style="font-size:.82rem;font-weight:600;color:#374151">Klik untuk pilih file</div>
                            <div style="font-size:.72rem;color:#9ca3af;margin-top:4px">atau drag & drop di sini</div>
                            <div id="fileName" style="font-size:.78rem;color:#c8102e;margin-top:8px;font-weight:600;display:none"></div>
                        </div>
                        <input type="file" name="file" id="fileInput" accept=".xlsx,.xls,.csv" style="display:none" onchange="showFileName(this)">
                        <div style="font-size:.72rem;color:#6b7280;margin-top:6px">
                            <i class="fas fa-info-circle mr-1"></i> Format: xlsx, xls, csv | Maksimal 5 MB
                        </div>
                    </div>

                    {{-- Kolom Info --}}
                    <div style="background:#f8fafc;border-radius:10px;padding:14px 16px">
                        <div style="font-size:.75rem;font-weight:600;color:#374151;margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px">Kolom yang diperlukan</div>
                        <div style="display:flex;flex-wrap:wrap;gap:6px">
                            @foreach(['nama_pelanggan *', 'jenis_kelamin *', 'alamat *', 'nomor_telepon *', 'email *', 'status_pelanggan'] as $col)
                            <span style="background:#fff;border:1px solid #e5e7eb;border-radius:6px;padding:3px 10px;font-size:.72rem;font-family:monospace;color:{{ str_contains($col, '*') ? '#c8102e' : '#6b7280' }}">{{ $col }}</span>
                            @endforeach
                        </div>
                        <div style="font-size:.7rem;color:#9ca3af;margin-top:8px">* wajib diisi</div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f3f4f6;padding:14px 24px">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="importBtn">
                        <i class="fas fa-upload mr-1"></i> Upload & Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display:none">@csrf @method('DELETE')</form>
@endsection

@push('scripts')
<script>
function confirmDelete(url, name) {
    if (confirm('Yakin ingin menghapus pelanggan "' + name + '"?')) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteForm').submit();
    }
}

function showFileName(input) {
    const el = document.getElementById('fileName');
    const zone = document.getElementById('dropZone');
    if (input.files && input.files[0]) {
        el.textContent = '✓ ' + input.files[0].name;
        el.style.display = 'block';
        zone.style.borderColor = '#c8102e';
        zone.style.background = '#fff5f5';
    }
}

// Drag & drop
const dropZone = document.getElementById('dropZone');
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.style.borderColor = '#c8102e'; });
dropZone.addEventListener('dragleave', () => { dropZone.style.borderColor = '#e5e7eb'; });
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    const fi = document.getElementById('fileInput');
    fi.files = e.dataTransfer.files;
    showFileName(fi);
});

// Show loading on submit
document.querySelector('#importModal form').addEventListener('submit', function() {
    const btn = document.getElementById('importBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Mengimpor...';
    btn.disabled = true;
});
</script>
@endpush
