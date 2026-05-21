<?php

namespace App\Http\Controllers;

use App\Exports\RekapitulasiExport;
use App\Models\Rekapitulasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Rekapitulasi::with('pelanggan');
        $this->applyFilters($query, $request);

        $rekapitulasi = $query->latest()->paginate(25)->withQueryString();

        $totalTransaksi = $query->sum('jumlah_transaksi');
        $totalNilai = $query->sum('total_nilai');
        $totalPelanggan = $query->distinct('id_pelanggan')->count('id_pelanggan');

        $role = Auth::user()->role;
        return view("$role.laporan.index", compact(
            'rekapitulasi', 'totalTransaksi', 'totalNilai', 'totalPelanggan'
        ));
    }

    public function cetakPdf(Request $request)
    {
        $query = Rekapitulasi::with('pelanggan');
        $this->applyFilters($query, $request);
        $rekapitulasi = $query->latest()->get();

        $totalTransaksi = $rekapitulasi->sum('jumlah_transaksi');
        $totalNilai = $rekapitulasi->sum('total_nilai');

        $pdf = Pdf::loadView('laporan.pdf', compact('rekapitulasi', 'totalTransaksi', 'totalNilai'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-rekapitulasi-' . now()->format('Ymd') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['dari_tanggal', 'sampai_tanggal', 'bulan', 'tahun', 'nama_pelanggan', 'status']);
        return Excel::download(
            new RekapitulasiExport($filters),
            'laporan-rekapitulasi-' . now()->format('Ymd') . '.xlsx'
        );
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('dari_tanggal')) {
            $query->where('tanggal_rekap', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->where('tanggal_rekap', '<=', $request->sampai_tanggal);
        }
        if ($request->filled('bulan')) {
            $query->where('periode_bulan', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->where('periode_tahun', $request->tahun);
        }
        if ($request->filled('nama_pelanggan')) {
            $query->whereHas('pelanggan', fn($q) => $q->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%'));
        }
        if ($request->filled('status')) {
            $query->whereHas('pelanggan', fn($q) => $q->where('status_pelanggan', $request->status));
        }
    }
}
