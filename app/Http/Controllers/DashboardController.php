<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Rekapitulasi;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function adminIndex()
    {
        $totalPelanggan = Pelanggan::count();
        $pelangganAktif = Pelanggan::where('status_pelanggan', 'Aktif')->count();
        $rekapBulanIni = Rekapitulasi::whereMonth('tanggal_rekap', now()->month)
            ->whereYear('tanggal_rekap', now()->year)->count();
        $totalUser = User::count();

        $pelangganTerbaru = Pelanggan::with('creator')
            ->latest()->take(10)->get();

        $trendPelanggan = $this->getTrendPelanggan();
        $rekapPerBulan = $this->getRekapPerBulan();

        return view('admin.dashboard', compact(
            'totalPelanggan', 'pelangganAktif', 'rekapBulanIni',
            'totalUser', 'pelangganTerbaru', 'trendPelanggan', 'rekapPerBulan'
        ));
    }

    public function managerIndex()
    {
        $totalPelanggan = Pelanggan::count();
        $pelangganAktif = Pelanggan::where('status_pelanggan', 'Aktif')->count();
        $rekapBulanIni = Rekapitulasi::whereMonth('tanggal_rekap', now()->month)
            ->whereYear('tanggal_rekap', now()->year)->count();

        $rekapTerbaru = Rekapitulasi::with('pelanggan')
            ->latest()->take(10)->get();

        $trendRekap = $this->getRekapPerBulan();

        return view('manager.dashboard', compact(
            'totalPelanggan', 'pelangganAktif', 'rekapBulanIni',
            'rekapTerbaru', 'trendRekap'
        ));
    }

    private function getTrendPelanggan(): array
    {
        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->translatedFormat('M Y') ?? $date->format('M Y');
            $data[] = Pelanggan::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)->count();
        }

        return ['labels' => $labels, 'data' => $data];
    }

    private function getRekapPerBulan(): array
    {
        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $bulanNama = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            $labels[] = $bulanNama[$date->month - 1] . ' ' . $date->year;
            $data[] = Rekapitulasi::where('periode_bulan', $date->month)
                ->where('periode_tahun', $date->year)->count();
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
