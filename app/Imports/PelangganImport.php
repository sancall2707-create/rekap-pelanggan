<?php

namespace App\Imports;

use App\Models\Pelanggan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class PelangganImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, WithBatchInserts, WithChunkReading
{
    use Importable, SkipsFailures;

    private int $createdBy;
    private int $rowCount = 0;

    public function __construct(int $createdBy)
    {
        $this->createdBy = $createdBy;
    }

    public function model(array $row): ?Pelanggan
    {
        $this->rowCount++;

        return new Pelanggan([
            'kode_pelanggan'   => Pelanggan::generateKode(),
            'nama_pelanggan'   => trim($row['nama_pelanggan']),
            'jenis_kelamin'    => trim($row['jenis_kelamin']),
            'alamat'           => trim($row['alamat']),
            'nomor_telepon'    => preg_replace('/\D/', '', (string) $row['nomor_telepon']),
            'email'            => strtolower(trim($row['email'])),
            'status_pelanggan' => isset($row['status_pelanggan']) && in_array(trim($row['status_pelanggan']), ['Aktif', 'Tidak Aktif'])
                                    ? trim($row['status_pelanggan'])
                                    : 'Aktif',
            'created_by'       => $this->createdBy,
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_pelanggan' => 'required|string|max:100',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'alamat'         => 'required|string',
            'nomor_telepon'  => 'required',
            'email'          => 'required|email|unique:pelanggan,email',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nama_pelanggan.required' => 'Kolom nama_pelanggan wajib diisi.',
            'jenis_kelamin.in'        => 'Kolom jenis_kelamin harus "Laki-laki" atau "Perempuan".',
            'email.unique'            => 'Email sudah terdaftar di sistem.',
            'email.email'             => 'Format email tidak valid.',
        ];
    }

    public function batchSize(): int { return 100; }
    public function chunkSize(): int { return 200; }
    public function getRowCount(): int { return $this->rowCount; }
}
