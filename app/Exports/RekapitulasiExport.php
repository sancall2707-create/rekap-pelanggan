<?php

namespace App\Exports;

use App\Models\Rekapitulasi;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapitulasiExport implements FromView, ShouldAutoSize, WithTitle
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function view(): View
    {
        $query = Rekapitulasi::with('pelanggan');

        if (!empty($this->filters['dari_tanggal'])) {
            $query->where('tanggal_rekap', '>=', $this->filters['dari_tanggal']);
        }
        if (!empty($this->filters['sampai_tanggal'])) {
            $query->where('tanggal_rekap', '<=', $this->filters['sampai_tanggal']);
        }
        if (!empty($this->filters['bulan'])) {
            $query->where('periode_bulan', $this->filters['bulan']);
        }
        if (!empty($this->filters['tahun'])) {
            $query->where('periode_tahun', $this->filters['tahun']);
        }
        if (!empty($this->filters['nama_pelanggan'])) {
            $query->whereHas('pelanggan', fn($q) => $q->where('nama_pelanggan', 'like', '%' . $this->filters['nama_pelanggan'] . '%'));
        }

        $rekapitulasi = $query->latest()->get();

        return view('laporan.export-excel', compact('rekapitulasi'));
    }

    public function title(): string
    {
        return 'Rekapitulasi';
    }
}
