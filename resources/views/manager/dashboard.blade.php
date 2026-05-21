@extends('layouts.app')

@section('title', 'Dashboard Manager')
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
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="stat-card stat-red">
            <div class="stat-card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-card-body">
                <div class="stat-card-value">{{ number_format($totalPelanggan) }}</div>
                <div class="stat-card-label">Total Pelanggan</div>
                <a href="{{ route('manager.pelanggan.index') }}" class="stat-card-link">
                    Lihat semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <i class="fas fa-users stat-card-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="stat-card stat-green">
            <div class="stat-card-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-card-body">
                <div class="stat-card-value">{{ number_format($pelangganAktif) }}</div>
                <div class="stat-card-label">Pelanggan Aktif</div>
                <a href="{{ route('manager.pelanggan.index') }}" class="stat-card-link">
                    Lihat aktif <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <i class="fas fa-user-check stat-card-bg"></i>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="stat-card stat-amber">
            <div class="stat-card-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="stat-card-body">
                <div class="stat-card-value">{{ number_format($rekapBulanIni) }}</div>
                <div class="stat-card-label">Rekap Bulan Ini</div>
                <a href="{{ route('manager.rekapitulasi.index') }}" class="stat-card-link">
                    Lihat rekap <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <i class="fas fa-clipboard-list stat-card-bg"></i>
        </div>
    </div>
</div>

{{-- Chart + Quick Actions --}}
<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Tren Rekapitulasi</h3>
                    <div style="font-size:.72rem;color:#9ca3af;margin-top:2px">6 bulan terakhir</div>
                </div>
                <div class="d-flex gap-2" style="gap:8px">
                    <a href="{{ route('manager.laporan.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-file-alt mr-1"></i> Laporan
                    </a>
                    <a href="{{ route('manager.laporan.cetak-pdf') }}" class="btn btn-sm btn-danger" target="_blank">
                        <i class="fas fa-file-pdf mr-1"></i> PDF
                    </a>
                </div>
            </div>
            <div class="card-body" style="padding:20px 20px 16px !important">
                <canvas id="lineChart" height="130"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">Akun Saya</h3>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div style="width:52px;height:52px;background:#c8102e;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem;font-weight:700;flex-shrink:0;margin-right:14px">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:.92rem;color:#1f2937">{{ auth()->user()->name }}</div>
                        <div style="font-size:.75rem;color:#6b7280;margin-top:2px">{{ auth()->user()->email }}</div>
                        <span class="badge badge-success mt-1">
                            <i class="fas fa-circle mr-1" style="font-size:.45rem"></i>
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>

                <div style="background:#f9fafb;border-radius:10px;padding:14px;margin-bottom:16px">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
                        <i class="fas fa-clock" style="color:#f59e0b;width:16px"></i>
                        <span style="font-size:.78rem;color:#6b7280">Login sekarang:</span>
                    </div>
                    <div style="font-size:.85rem;font-weight:600;color:#1f2937">
                        {{ now()->format('d M Y, H:i') }} WIB
                    </div>
                </div>

                <a href="{{ route('manager.laporan.index') }}" class="btn btn-primary btn-block mb-2">
                    <i class="fas fa-file-alt mr-1"></i> Lihat Laporan
                </a>
                <a href="{{ route('manager.laporan.cetak-pdf') }}" class="btn btn-danger btn-block" target="_blank">
                    <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Recent Rekap --}}
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Rekapitulasi Terbaru</h3>
                    <div style="font-size:.72rem;color:#9ca3af;margin-top:2px">10 entri terakhir</div>
                </div>
                <a href="{{ route('manager.rekapitulasi.index') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-list mr-1"></i> Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Pelanggan</th>
                                <th>Jml. Transaksi</th>
                                <th>Total Nilai</th>
                                <th>Periode</th>
                                <th>Tanggal Rekap</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rekapTerbaru as $i => $r)
                            <tr>
                                <td style="color:#9ca3af;font-weight:600">{{ $i + 1 }}</td>
                                <td style="font-weight:600">{{ $r->pelanggan->nama_pelanggan ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-info">{{ number_format($r->jumlah_transaksi) }}</span>
                                </td>
                                <td style="font-weight:600;color:#1f2937">
                                    {{ $r->total_nilai ? 'Rp ' . number_format($r->total_nilai, 0, ',', '.') : '-' }}
                                </td>
                                <td>
                                    <span class="badge badge-secondary">{{ $r->nama_bulan }} {{ $r->periode_tahun }}</span>
                                </td>
                                <td style="color:#6b7280">{{ $r->tanggal_rekap->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5" style="color:#9ca3af">
                                    <i class="fas fa-inbox fa-2x d-block mb-2" style="opacity:.3"></i>
                                    Belum ada data rekapitulasi
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
Chart.defaults.font.family = "'Poppins', sans-serif";
Chart.defaults.font.size = 11;
Chart.defaults.color = '#9ca3af';

const lineCtx = document.getElementById('lineChart').getContext('2d');
const grad = lineCtx.createLinearGradient(0, 0, 0, 220);
grad.addColorStop(0, 'rgba(59,130,246,0.18)');
grad.addColorStop(1, 'rgba(59,130,246,0.01)');

new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($trendRekap['labels']) !!},
        datasets: [{
            label: 'Rekapitulasi',
            data: {!! json_encode($trendRekap['data']) !!},
            fill: true,
            backgroundColor: grad,
            borderColor: '#3b82f6',
            borderWidth: 2.5,
            tension: 0.4,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#3b82f6',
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
