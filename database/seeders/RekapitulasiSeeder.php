<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\Rekapitulasi;
use App\Models\User;
use Illuminate\Database\Seeder;

class RekapitulasiSeeder extends Seeder
{
    public function run(): void
    {
        $adminId    = User::where('role', 'admin')->value('id') ?? 1;
        $pelanggan  = Pelanggan::pluck('id')->toArray();

        if (empty($pelanggan)) {
            $this->command->warn('Tidak ada data pelanggan. Jalankan PelangganSeeder terlebih dahulu.');
            return;
        }

        $keterangan = [
            'Transaksi rutin bulanan pelanggan',
            'Pembelian produk minuman di bar',
            'Reservasi VIP table malam minggu',
            'Pembelian paket bottle service',
            'Transaksi event ulang tahun',
            'Pembelian tiket masuk weekend',
            'Reservasi private party',
            'Transaksi reguler pelanggan member',
            'Pembelian paket group gathering',
            'Transaksi akhir tahun pelanggan setia',
            'Pembelian merchandise eksklusif',
            'Reservasi meja untuk acara kantor',
        ];

        $data = [
            // Januari 2026
            ['pelanggan_idx' => 0, 'trx' => 8,  'nilai' => 2400000,  'bulan' => 1, 'tahun' => 2026, 'tgl' => '2026-01-10'],
            ['pelanggan_idx' => 1, 'trx' => 5,  'nilai' => 1750000,  'bulan' => 1, 'tahun' => 2026, 'tgl' => '2026-01-15'],
            ['pelanggan_idx' => 2, 'trx' => 12, 'nilai' => 3600000,  'bulan' => 1, 'tahun' => 2026, 'tgl' => '2026-01-22'],

            // Februari 2026
            ['pelanggan_idx' => 3, 'trx' => 4,  'nilai' => 1200000,  'bulan' => 2, 'tahun' => 2026, 'tgl' => '2026-02-08'],
            ['pelanggan_idx' => 4, 'trx' => 9,  'nilai' => 2700000,  'bulan' => 2, 'tahun' => 2026, 'tgl' => '2026-02-14'],
            ['pelanggan_idx' => 5, 'trx' => 6,  'nilai' => 1980000,  'bulan' => 2, 'tahun' => 2026, 'tgl' => '2026-02-20'],

            // Maret 2026
            ['pelanggan_idx' => 6, 'trx' => 15, 'nilai' => 4500000,  'bulan' => 3, 'tahun' => 2026, 'tgl' => '2026-03-05'],
            ['pelanggan_idx' => 7, 'trx' => 3,  'nilai' => 900000,   'bulan' => 3, 'tahun' => 2026, 'tgl' => '2026-03-18'],
            ['pelanggan_idx' => 0, 'trx' => 10, 'nilai' => 3200000,  'bulan' => 3, 'tahun' => 2026, 'tgl' => '2026-03-25'],

            // April 2026
            ['pelanggan_idx' => 8, 'trx' => 7,  'nilai' => 2100000,  'bulan' => 4, 'tahun' => 2026, 'tgl' => '2026-04-03'],
            ['pelanggan_idx' => 9, 'trx' => 11, 'nilai' => 3850000,  'bulan' => 4, 'tahun' => 2026, 'tgl' => '2026-04-12'],
            ['pelanggan_idx' => 1, 'trx' => 6,  'nilai' => 2250000,  'bulan' => 4, 'tahun' => 2026, 'tgl' => '2026-04-20'],

            // Mei 2026
            ['pelanggan_idx' => 2, 'trx' => 13, 'nilai' => 4200000,  'bulan' => 5, 'tahun' => 2026, 'tgl' => '2026-05-02'],
            ['pelanggan_idx' => 3, 'trx' => 5,  'nilai' => 1500000,  'bulan' => 5, 'tahun' => 2026, 'tgl' => '2026-05-09'],
            ['pelanggan_idx' => 4, 'trx' => 8,  'nilai' => 2800000,  'bulan' => 5, 'tahun' => 2026, 'tgl' => '2026-05-16'],
            ['pelanggan_idx' => 5, 'trx' => 4,  'nilai' => 1600000,  'bulan' => 5, 'tahun' => 2026, 'tgl' => '2026-05-18'],
            ['pelanggan_idx' => 6, 'trx' => 20, 'nilai' => 7500000,  'bulan' => 5, 'tahun' => 2026, 'tgl' => '2026-05-19'],
        ];

        foreach ($data as $i => $item) {
            $idPelanggan = $pelanggan[$item['pelanggan_idx']] ?? $pelanggan[0];

            Rekapitulasi::create([
                'id_pelanggan'     => $idPelanggan,
                'jumlah_transaksi' => $item['trx'],
                'total_nilai'      => $item['nilai'],
                'keterangan'       => $keterangan[$i % count($keterangan)],
                'tanggal_rekap'    => $item['tgl'],
                'periode_bulan'    => $item['bulan'],
                'periode_tahun'    => $item['tahun'],
                'created_by'       => $adminId,
            ]);
        }
    }
}
