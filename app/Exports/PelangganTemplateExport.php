<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PelangganTemplateExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function title(): string
    {
        return 'Data Pelanggan';
    }

    public function headings(): array
    {
        return [
            'nama_pelanggan',
            'jenis_kelamin',
            'alamat',
            'nomor_telepon',
            'email',
            'status_pelanggan',
        ];
    }

    public function array(): array
    {
        return [
            ['Ahmad Fauzi',        'Laki-laki', 'Jl. Sudirman No. 12, Palembang', '081234567890', 'ahmad.fauzi@email.com',  'Aktif'],
            ['Siti Rahayu',        'Perempuan', 'Jl. A. Yani No. 5, Palembang',   '082345678901', 'siti.rahayu@email.com',  'Aktif'],
            ['Budi Santoso',       'Laki-laki', 'Jl. Veteran No. 33, Palembang',  '083456789012', 'budi.santoso@email.com', 'Tidak Aktif'],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        // Header row styling
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'C8102E'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(22);

        // Note row
        $lastRow = count($this->array()) + 2;
        $sheet->setCellValue("A$lastRow", '⚠ CATATAN:');
        $sheet->setCellValue("B$lastRow", 'jenis_kelamin: "Laki-laki" atau "Perempuan" | status_pelanggan: "Aktif" atau "Tidak Aktif" | nomor_telepon: 10-15 digit angka saja');
        $sheet->mergeCells("B{$lastRow}:F{$lastRow}");
        $sheet->getStyle("A$lastRow:F$lastRow")->applyFromArray([
            'font' => ['italic' => true, 'color' => ['rgb' => '6B7280'], 'size' => 9],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFF9F0']],
        ]);

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 15,
            'C' => 40,
            'D' => 18,
            'E' => 30,
            'F' => 16,
        ];
    }
}
