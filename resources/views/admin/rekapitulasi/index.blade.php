@extends('layouts.app')

@section('title', 'Data Rekapitulasi')
@section('page-title', 'Data Rekapitulasi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Rekapitulasi</li>
@endsection

@section('header-actions')
    <div class="d-flex" style="gap:8px;flex-wrap:wrap">
        <a href="{{ route('admin.rekapitulasi.import.template') }}" class="btn btn-sm btn-success">
            <i class="fas fa-file-excel mr-1"></i> Download Template
        </a>
        <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#importModal">
            <i class="fas fa-file-upload mr-1"></i> Import Excel/CSV
        </button>
        <a href="{{ route('admin.rekapitulasi.create') }}" class="btn btn-sm btn-primary">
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
        <h3 class="card-title"><i class="fas fa-clipboard-list mr-2" style="color:#c8102e"></i>Daftar Rekapitulasi</h3>
        <span class="badge badge-secondary ml-2" style="font-size:.72rem">{{ $rekapitulasi->total() }} total</span>
    </div>
    <div class="card-body">
        {{-- Filter --}}
        <form method="GET" action="{{ route('admin.rekapitulasi.index') }}" class="mb-4">
            <div class="row" style="row-gap:10px">
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-search" style="color:#9ca3af"></i></span>
                        </div>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama pelanggan..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="bulan" class="form-control form-control-sm">
                        <option value="">Semua Bulan</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                            <option value="{{ $i+1 }}" {{ request('bulan') == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-control form-control-sm">
                        <option value="">Semua Tahun</option>
                        @for($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2 d-flex" style="gap:6px">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.rekapitulasi.index') }}" class="btn btn-secondary btn-sm px-3" title="Reset">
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
                        <th>Nama Pelanggan</th>
                        <th>Jml Transaksi</th>
                        <th>Total Nilai</th>
                        <th>Periode</th>
                        <th>Tanggal Rekap</th>
                        <th>Keterangan</th>
                        <th style="width:80px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapitulasi as $i => $r)
                    <tr>
                        <td style="color:#9ca3af;font-weight:600">{{ $rekapitulasi->firstItem() + $i }}</td>
                        <td style="font-weight:600">{{ $r->pelanggan->nama_pelanggan ?? '-' }}</td>
                        <td>
                            <span class="badge badge-info">{{ number_format($r->jumlah_transaksi) }}</span>
                        </td>
                        <td style="font-weight:600">{{ $r->total_nilai ? 'Rp ' . number_format($r->total_nilai, 0, ',', '.') : '-' }}</td>
                        <td>
                            <span class="badge badge-secondary">{{ $r->nama_bulan }} {{ $r->periode_tahun }}</span>
                        </td>
                        <td style="color:#6b7280">{{ $r->tanggal_rekap->format('d M Y') }}</td>
                        <td style="color:#6b7280;font-size:.78rem">{{ Str::limit($r->keterangan, 40) ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.rekapitulasi.edit', $r->id) }}" class="btn btn-warning btn-xs" title="Edit"><i class="fas fa-edit"></i></a>
                            <button class="btn btn-danger btn-xs" onclick="confirmDelete('{{ route('admin.rekapitulasi.destroy', $r->id) }}')" title="Hapus"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color:#9ca3af">
                            <i class="fas fa-inbox fa-2x d-block mb-2" style="opacity:.3"></i>
                            Tidak ada data rekapitulasi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap" style="gap:10px">
            <div style="font-size:.78rem;color:#6b7280">
                Menampilkan {{ $rekapitulasi->firstItem() ?? 0 }}–{{ $rekapitulasi->lastItem() ?? 0 }}
                dari {{ $rekapitulasi->total() }} data
            </div>
            {{ $rekapitulasi->links() }}
        </div>
    </div>
</div>

{{-- Import Modal --}}
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content" style="border:none;border-radius:14px;overflow:hidden">
            <div class="modal-header" style="background:#c8102e;border:none;padding:18px 24px">
                <h5 class="modal-title" style="color:#fff;font-weight:700;font-size:.95rem">
                    <i class="fas fa-file-upload mr-2"></i>Import Data Rekapitulasi
                </h5>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.8;font-size:1.2rem">&times;</button>
            </div>
            <form action="{{ route('admin.rekapitulasi.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding:24px">

                    {{-- Download Template Hint --}}
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px 16px;margin-bottom:20px">
                        <div style="font-size:.8rem;font-weight:600;color:#166534;margin-bottom:6px">
                            <i class="fas fa-lightbulb mr-1" style="color:#22c55e"></i> Sebelum upload:
                        </div>
                        <div style="font-size:.78rem;color:#15803d;line-height:1.7">
                            Template Excel memiliki 2 sheet: <strong>Template Rekapitulasi</strong> (isi di sini) dan
                            <strong>Daftar Pelanggan</strong> (referensi kode pelanggan yang tersedia).
                        </div>
                        <a href="{{ route('admin.rekapitulasi.import.template') }}" class="btn btn-success btn-sm mt-2" style="font-size:.75rem">
                            <i class="fas fa-file-excel mr-1"></i> Download Template Excel
                        </a>
                    </div>

                    {{-- File Upload --}}
                    <div class="form-group mb-3">
                        <label>Pilih File</label>
                        <div id="dropZoneRekap" style="border:2px dashed #e5e7eb;border-radius:10px;padding:30px 20px;text-align:center;cursor:pointer;transition:all .2s;background:#fafafa" onclick="document.getElementById('fileInputRekap').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x mb-2" style="color:#9ca3af"></i>
                            <div style="font-size:.82rem;font-weight:600;color:#374151">Klik untuk pilih file</div>
                            <div style="font-size:.72rem;color:#9ca3af;margin-top:4px">atau drag & drop di sini</div>
                            <div id="fileNameRekap" style="font-size:.78rem;color:#c8102e;margin-top:8px;font-weight:600;display:none"></div>
                        </div>
                        <input type="file" name="file" id="fileInputRekap" accept=".xlsx,.xls,.csv" style="display:none" onchange="showFileNameRekap(this)">
                        <div style="font-size:.72rem;color:#6b7280;margin-top:6px">
                            <i class="fas fa-info-circle mr-1"></i> Format: xlsx, xls, csv | Maksimal 5 MB
                        </div>
                    </div>

                    {{-- Kolom Info --}}
                    <div style="background:#f8fafc;border-radius:10px;padding:14px 16px">
                        <div style="font-size:.75rem;font-weight:600;color:#374151;margin-bottom:8px;text-transform:uppercase;letter-spacing:.5px">Kolom yang diperlukan</div>
                        <div style="display:flex;flex-wrap:wrap;gap:6px">
                            @foreach(['kode_pelanggan *', 'jumlah_transaksi *', 'total_nilai', 'keterangan', 'tanggal_rekap *', 'periode_bulan *', 'periode_tahun *'] as $col)
                            <span style="background:#fff;border:1px solid #e5e7eb;border-radius:6px;padding:3px 10px;font-size:.72rem;font-family:monospace;color:{{ str_contains($col, '*') ? '#c8102e' : '#6b7280' }}">{{ $col }}</span>
                            @endforeach
                        </div>
                        <div style="font-size:.7rem;color:#9ca3af;margin-top:8px">
                            * wajib diisi &nbsp;|&nbsp; tanggal_rekap: YYYY-MM-DD atau DD/MM/YYYY
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f3f4f6;padding:14px 24px">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="importBtnRekap">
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
function confirmDelete(url) {
    if (confirm('Yakin ingin menghapus data rekapitulasi ini?')) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteForm').submit();
    }
}

function showFileNameRekap(input) {
    const el = document.getElementById('fileNameRekap');
    const zone = document.getElementById('dropZoneRekap');
    if (input.files && input.files[0]) {
        el.textContent = '✓ ' + input.files[0].name;
        el.style.display = 'block';
        zone.style.borderColor = '#c8102e';
        zone.style.background = '#fff5f5';
    }
}

const dropZoneRekap = document.getElementById('dropZoneRekap');
dropZoneRekap.addEventListener('dragover', e => { e.preventDefault(); dropZoneRekap.style.borderColor = '#c8102e'; });
dropZoneRekap.addEventListener('dragleave', () => { dropZoneRekap.style.borderColor = '#e5e7eb'; });
dropZoneRekap.addEventListener('drop', e => {
    e.preventDefault();
    const fi = document.getElementById('fileInputRekap');
    fi.files = e.dataTransfer.files;
    showFileNameRekap(fi);
});

document.querySelector('#importModal form').addEventListener('submit', function() {
    const btn = document.getElementById('importBtnRekap');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Mengimpor...';
    btn.disabled = true;
});
</script>
@endpush
