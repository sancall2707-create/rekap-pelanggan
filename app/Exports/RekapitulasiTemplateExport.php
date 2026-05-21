<?php

namespace App\Exports;

use App\Models\Pelanggan;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class RekapitulasiTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Template'          => new RekapitulasiTemplateSheet(),
            'Daftar Pelanggan'  => new RekapitulasiPelangganSheet(),
        ];
    }
}

class RekapitulasiTemplateSheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function title(): string { return 'Template Rekapitulasi'; }

    public function headings(): array
    {
        return [
            'kode_pelanggan',
            'jumlah_transaksi',
            'total_nilai',
            'keterangan',
            'tanggal_rekap',
            'periode_bulan',
            'periode_tahun',
        ];
    }

    public function array(): array
    {
        return [
            ['PLG-2026-0001', 8,  2400000, 'Transaksi rutin bulanan',   '2026-01-10', 1, 2026],
            ['PLG-2026-0002', 5,  1500000, 'Pembelian paket VIP',        '2026-01-15', 1, 2026],
            ['PLG-2026-0003', 12, 3600000, 'Reservasi private party',    '2026-02-20', 2, 2026],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'C8102E']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(22);

        $lastRow = count($this->array()) + 2;
        $sheet->setCellValue("A$lastRow", '⚠ CATATAN:');
        $sheet->setCellValue("B$lastRow", 'kode_pelanggan: lihat sheet "Daftar Pelanggan" | tanggal_rekap: format YYYY-MM-DD atau DD/MM/YYYY | periode_bulan: 1-12 | total_nilai: angka saja (tanpa titik/koma)');
        $sheet->mergeCells("B{$lastRow}:G{$lastRow}");
        $sheet->getStyle("A$lastRow:G$lastRow")->applyFromArray([
            'font' => ['italic' => true, 'color' => ['rgb' => '6B7280'], 'size' => 9],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF9F0']],
        ]);

        return [];
    }

    public function columnWidths(): array
    {
        return ['A' => 18, 'B' => 18, 'C' => 16, 'D' => 35, 'E' => 16, 'F' => 14, 'G' => 12];
    }
}

class RekapitulasiPelangganSheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function title(): string { return 'Daftar Pelanggan'; }

    public function headings(): array
    {
        return ['kode_pelanggan', 'nama_pelanggan', 'status'];
    }

    public function array(): array
    {
        return Pelanggan::orderBy('kode_pelanggan')
            ->get(['kode_pelanggan', 'nama_pelanggan', 'status_pelanggan'])
            ->map(fn($p) => [$p->kode_pelanggan, $p->nama_pelanggan, $p->status_pelanggan])
            ->toArray();
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:C1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F2937']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(22);
        return [];
    }

    public function columnWidths(): array
    {
        return ['A' => 18, 'B' => 30, 'C' => 14];
    }
}
