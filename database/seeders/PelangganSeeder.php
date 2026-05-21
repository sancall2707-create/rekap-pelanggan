<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('role', 'admin')->value('id') ?? 1;

        $data = [
            [
                'nama_pelanggan'   => 'Ahmad Fauzi',
                'jenis_kelamin'    => 'Laki-laki',
                'alamat'           => 'Jl. Sudirman No. 12, Palembang',
                'nomor_telepon'    => '081234567890',
                'email'            => 'ahmad.fauzi@gmail.com',
                'status_pelanggan' => 'Aktif',
            ],
            [
                'nama_pelanggan'   => 'Siti Rahayu',
                'jenis_kelamin'    => 'Perempuan',
                'alamat'           => 'Jl. A. Yani No. 45, Palembang',
                'nomor_telepon'    => '082345678901',
                'email'            => 'siti.rahayu@yahoo.com',
                'status_pelanggan' => 'Aktif',
            ],
            [
                'nama_pelanggan'   => 'Budi Santoso',
                'jenis_kelamin'    => 'Laki-laki',
                'alamat'           => 'Jl. Demang Lebar Daun No. 7, Palembang',
                'nomor_telepon'    => '083456789012',
                'email'            => 'budi.santoso@gmail.com',
                'status_pelanggan' => 'Aktif',
            ],
            [
                'nama_pelanggan'   => 'Dewi Kartika',
                'jenis_kelamin'    => 'Perempuan',
                'alamat'           => 'Jl. Veteran No. 33, Palembang',
                'nomor_telepon'    => '085678901234',
                'email'            => 'dewi.kartika@gmail.com',
                'status_pelanggan' => 'Tidak Aktif',
            ],
            [
                'nama_pelanggan'   => 'Riko Pratama',
                'jenis_kelamin'    => 'Laki-laki',
                'alamat'           => 'Jl. Rajawali No. 88, Palembang',
                'nomor_telepon'    => '087890123456',
                'email'            => 'riko.pratama@hotmail.com',
                'status_pelanggan' => 'Aktif',
            ],
            [
                'nama_pelanggan'   => 'Nia Kusuma',
                'jenis_kelamin'    => 'Perempuan',
                'alamat'           => 'Jl. Kapten A. Rivai No. 21, Palembang',
                'nomor_telepon'    => '088901234567',
                'email'            => 'nia.kusuma@gmail.com',
                'status_pelanggan' => 'Aktif',
            ],
            [
                'nama_pelanggan'   => 'Hendra Wijaya',
                'jenis_kelamin'    => 'Laki-laki',
                'alamat'           => 'Jl. KH Ahmad Dahlan No. 5, Palembang',
                'nomor_telepon'    => '089012345678',
                'email'            => 'hendra.wijaya@gmail.com',
                'status_pelanggan' => 'Aktif',
            ],
            [
                'nama_pelanggan'   => 'Fitri Handayani',
                'jenis_kelamin'    => 'Perempuan',
                'alamat'           => 'Jl. Srijaya No. 60, Palembang',
                'nomor_telepon'    => '081298765432',
                'email'            => 'fitri.handa@gmail.com',
                'status_pelanggan' => 'Tidak Aktif',
            ],
            [
                'nama_pelanggan'   => 'Doni Ardiansyah',
                'jenis_kelamin'    => 'Laki-laki',
                'alamat'           => 'Jl. Basuki Rahmat No. 17, Palembang',
                'nomor_telepon'    => '082187654321',
                'email'            => 'doni.ardi@outlook.com',
                'status_pelanggan' => 'Aktif',
            ],
            [
                'nama_pelanggan'   => 'Lestari Wulandari',
                'jenis_kelamin'    => 'Perempuan',
                'alamat'           => 'Jl. R. Sukamto No. 99, Palembang',
                'nomor_telepon'    => '085312345678',
                'email'            => 'lestari.wulan@gmail.com',
                'status_pelanggan' => 'Aktif',
            ],
        ];

        foreach ($data as $item) {
            Pelanggan::create(array_merge($item, [
                'kode_pelanggan' => Pelanggan::generateKode(),
                'created_by'     => $adminId,
            ]));
        }
    }
}
