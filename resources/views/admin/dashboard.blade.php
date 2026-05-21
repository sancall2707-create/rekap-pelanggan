@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('header-actions')
    <span style="font-size:.75rem;color:#6b7280;font-weight:500">
        <i class="fas fa-clock mr-1" style="color:#c8102e"></i>
        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
    </span>
@endsection

@section('content')

{{-- Stat Cards --}}
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card stat-red">
            <div class="stat-card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-card-body">
                <div class="stat-card-value">{{ number_format($totalPelanggan) }}</div>
                <div class="stat-card-label">Total Pelanggan</div>
                <a href="{{ route('admin.pelanggan.index') }}" class="stat-card-link">
                    Lihat semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <i class="fas fa-users stat-card-bg"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card stat-green">
            <div class="stat-card-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-card-body">
                <div class="stat-card-value">{{ number_format($pelangganAktif) }}</div>
                <div class="stat-card-label">Pelanggan Aktif</div>
                <a href="{{ route('admin.pelanggan.index', ['status' => 'Aktif']) }}" class="stat-card-link">
                    Lihat aktif <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <i class="fas fa-user-check stat-card-bg"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card stat-amber">
            <div class="stat-card-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="stat-card-body">
                <div class="stat-card-value">{{ number_format($rekapBulanIni) }}</div>
                <div class="stat-card-label">Rekap Bulan Ini</div>
                <a href="{{ route('admin.rekapitulasi.index') }}" class="stat-card-link">
                    Lihat rekap <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <i class="fas fa-clipboard-list stat-card-bg"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card stat-blue">
            <div class="stat-card-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-card-body">
                <div class="stat-card-value">{{ number_format($totalUser) }}</div>
                <div class="stat-card-label">Total Pengguna</div>
                <a href="{{ route('admin.users.index') }}" class="stat-card-link">
                    Kelola <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <i class="fas fa-user-shield stat-card-bg"></i>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row">
    <div class="col-md-7 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Tren Pelanggan Baru</h3>
                    <div style="font-size:.72rem;color:#9ca3af;margin-top:2px">6 bulan terakhir</div>
                </div>
                <span class="badge badge-primary">
                    <i class="fas fa-chart-line mr-1"></i> Tren
                </span>
            </div>
            <div class="card-body" style="padding:20px 20px 16px !important">
                <canvas id="lineChart" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-5 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Rekapitulasi per Bulan</h3>
                    <div style="font-size:.72rem;color:#9ca3af;margin-top:2px">6 bulan terakhir</div>
                </div>
                <span class="badge badge-success">
                    <i class="fas fa-chart-bar mr-1"></i> Bar
                </span>
            </div>
            <div class="card-body" style="padding:20px 20px 16px !important">
                <canvas id="barChart" height="150"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Recent Customers --}}
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Pelanggan Terbaru</h3>
                    <div style="font-size:.72rem;color:#9ca3af;margin-top:2px">10 pendaftaran terakhir</div>
                </div>
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-list mr-1"></i> Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Kode</th>
                                <th>Nama Pelanggan</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pelangganTerbaru as $i => $p)
                            <tr>
                                <td style="color:#9ca3af;font-weight:600">{{ $i + 1 }}</td>
                                <td>
                                    <span class="badge badge-secondary" style="font-size:.7rem">{{ $p->kode_pelanggan }}</span>
                                </td>
                                <td style="font-weight:600">{{ $p->nama_pelanggan }}</td>
                                <td>{{ $p->nomor_telepon }}</td>
                                <td style="color:#6b7280">{{ $p->email ?? '-' }}</td>
                                <td>
                                    @if($p->status_pelanggan === 'Aktif')
                                        <span class="badge badge-success">
                                            <i class="fas fa-circle mr-1" style="font-size:.45rem"></i> Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            <i class="fas fa-circle mr-1" style="font-size:.45rem"></i> Tidak Aktif
                                        </span>
                                    @endif
                                </td>
                                <td style="color:#6b7280">{{ $p->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5" style="color:#9ca3af">
                                    <i class="fas fa-inbox fa-2x d-block mb-2" style="opacity:.3"></i>
                                    Belum ada data pelanggan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($pelangganTerbaru->count() > 0)
            <div class="card-footer text-right">
                <a href="{{ route('admin.pelanggan.index') }}" style="font-size:.78rem;font-weight:600;color:#c8102e;text-decoration:none">
                    Lihat seluruh data pelanggan <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
Chart.defaults.font.family = "'Poppins', sans-serif";
Chart.defaults.font.size = 11;
Chart.defaults.color = '#9ca3af';

// Line Chart
const lineCtx = document.getElementById('lineChart').getContext('2d');
const lineGrad = lineCtx.createLinearGradient(0, 0, 0, 220);
lineGrad.addColorStop(0, 'rgba(200,16,46,0.18)');
lineGrad.addColorStop(1, 'rgba(200,16,46,0.01)');

new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($trendPelanggan['labels']) !!},
        datasets: [{
            label: 'Pelanggan Baru',
            data: {!! json_encode($trendPelanggan['data']) !!},
            fill: true,
            backgroundColor: lineGrad,
            borderColor: '#c8102e',
            borderWidth: 2.5,
            tension: 0.4,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#c8102e',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1f2937',
                titleColor: '#f9fafb',
                bodyColor: '#d1d5db',
                padding: 10,
                cornerRadius: 8,
                callbacks: {
                    label: ctx => '  ' + ctx.parsed.y + ' pelanggan'
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                border: { display: false },
                ticks: { padding: 6 }
            },
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, padding: 8 },
                grid: { color: '#f3f4f6', drawBorder: false },
                border: { display: false }
            }
        }
    }
});

// Bar Chart
const barCtx = document.getElementById('barChart').getContext('2d');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($rekapPerBulan['labels']) !!},
        datasets: [{
            label: 'Jumlah Rekap',
            data: {!! json_encode($rekapPerBulan['data']) !!},
            backgroundColor: function(ctx) {
                const idx = ctx.dataIndex;
                const total = ctx.chart.data.datasets[0].data.length;
                const alpha = 0.4 + (idx / total) * 0.6;
                return 'rgba(16,185,129,' + alpha + ')';
            },
            borderColor: '#10b981',
            borderWidth: 0,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1f2937',
                titleColor: '#f9fafb',
                bodyColor: '#d1d5db',
                padding: 10,
                cornerRadius: 8,
                callbacks: {
                    label: ctx => '  ' + ctx.parsed.y + ' rekap'
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                border: { display: false },
                ticks: { padding: 6 }
            },
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, padding: 8 },
                grid: { color: '#f3f4f6', drawBorder: false },
                border: { display: false }
            }
        }
    }
});
</script>
@endpush
