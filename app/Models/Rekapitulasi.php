<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rekapitulasi extends Model
{
    use HasFactory;

    protected $table = 'rekapitulasi';

    protected $fillable = [
        'id_pelanggan',
        'jumlah_transaksi',
        'total_nilai',
        'keterangan',
        'tanggal_rekap',
        'periode_bulan',
        'periode_tahun',
        'created_by',
    ];

    protected $casts = [
        'tanggal_rekap' => 'date',
        'total_nilai' => 'decimal:2',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getNamaBulanAttribute(): string
    {
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $bulan[$this->periode_bulan] ?? '-';
    }
}
