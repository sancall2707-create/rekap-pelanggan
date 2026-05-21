<?php

namespace App\Imports;

use App\Models\Pelanggan;
use App\Models\Rekapitulasi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Validators\Failure;

class RekapitulasiImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, WithBatchInserts, WithChunkReading
{
    use Importable, SkipsFailures;

    private int $createdBy;
    private array $pelangganCache = [];

    public function __construct(int $createdBy)
    {
        $this->createdBy = $createdBy;
        // Pre-load all pelanggan kode → id mapping
        $this->pelangganCache = Pelanggan::pluck('id', 'kode_pelanggan')->toArray();
    }

    public function model(array $row): ?Rekapitulasi
    {
        $kodePelanggan = trim((string) $row['kode_pelanggan']);
        $idPelanggan   = $this->pelangganCache[$kodePelanggan] ?? null;

        if (!$idPelanggan) {
            return null;
        }

        // Parse tanggal: support YYYY-MM-DD and DD/MM/YYYY
        $tgl = trim((string) $row['tanggal_rekap']);
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $tgl)) {
            [$d, $m, $y] = explode('/', $tgl);
            $tgl = "$y-$m-$d";
        }

        return new Rekapitulasi([
            'id_pelanggan'     => $idPelanggan,
            'jumlah_transaksi' => (int) $row['jumlah_transaksi'],
            'total_nilai'      => isset($row['total_nilai']) && $row['total_nilai'] !== ''
                                    ? (float) str_replace(['.', ','], ['', '.'], (string) $row['total_nilai'])
                                    : null,
            'keterangan'       => isset($row['keterangan']) ? trim($row['keterangan']) : null,
            'tanggal_rekap'    => $tgl,
            'periode_bulan'    => (int) $row['periode_bulan'],
            'periode_tahun'    => (int) $row['periode_tahun'],
            'created_by'       => $this->createdBy,
        ]);
    }

    public function rules(): array
    {
        return [
            'kode_pelanggan'   => 'required|string',
            'jumlah_transaksi' => 'required|integer|min:1',
            'tanggal_rekap'    => 'required',
            'periode_bulan'    => 'required|integer|between:1,12',
            'periode_tahun'    => 'required|integer|min:2000',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'kode_pelanggan.required'   => 'Kolom kode_pelanggan wajib diisi.',
            'jumlah_transaksi.required' => 'Kolom jumlah_transaksi wajib diisi.',
            'jumlah_transaksi.min'      => 'Jumlah transaksi minimal 1.',
            'periode_bulan.between'     => 'Periode bulan harus antara 1-12.',
            'tanggal_rekap.required'    => 'Kolom tanggal_rekap wajib diisi.',
        ];
    }

    public function batchSize(): int { return 100; }
    public function chunkSize(): int { return 200; }
}
