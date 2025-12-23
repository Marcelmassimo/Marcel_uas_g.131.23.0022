<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Motor;

class MotorSeeder extends Seeder
{
    public function run()
    {
        $motors = [
            [
                'nama' => 'Honda Vario 160',
                'merk' => 'Honda',
                'tipe' => 'Matic',
                'tahun' => 2024,
                'harga' => 28500000,
                'stok' => 15,
                'deskripsi' => 'Motor matic terbaru dari Honda dengan mesin 160cc, dilengkapi fitur Smart Key System dan desain sporty yang elegan.',
                'warna' => 'Hitam Metalik',
                'cc' => 160,
                'transmisi' => 'matic'
            ],
            [
                'nama' => 'Yamaha NMAX 155',
                'merk' => 'Yamaha',
                'tipe' => 'Matic Premium',
                'tahun' => 2024,
                'harga' => 32500000,
                'stok' => 20,
                'deskripsi' => 'Skutik premium dengan performa tinggi, dilengkapi ABS dan Smart Key System untuk keamanan maksimal.',
                'warna' => 'Biru Metalik',
                'cc' => 155,
                'transmisi' => 'matic'
            ],
            [
                'nama' => 'Suzuki GSX-R150',
                'merk' => 'Suzuki',
                'tipe' => 'Sport',
                'tahun' => 2024,
                'harga' => 34500000,
                'stok' => 10,
                'deskripsi' => 'Motor sport 150cc dengan desain agresif racing style, cocok untuk pecinta kecepatan dan performa tinggi.',
                'warna' => 'Merah Putih',
                'cc' => 150,
                'transmisi' => 'manual'
            ],
            [
                'nama' => 'Kawasaki Ninja 250',
                'merk' => 'Kawasaki',
                'tipe' => 'Sport',
                'tahun' => 2024,
                'harga' => 68500000,
                'stok' => 8,
                'deskripsi' => 'Motor sport 250cc twin cylinder dengan performa powerful dan handling sempurna untuk touring dan racing.',
                'warna' => 'Hijau KRT Edition',
                'cc' => 250,
                'transmisi' => 'manual'
            ],
            [
                'nama' => 'Honda Beat Street',
                'merk' => 'Honda',
                'tipe' => 'Matic',
                'tahun' => 2024,
                'harga' => 18500000,
                'stok' => 25,
                'deskripsi' => 'Motor matic ekonomis dengan desain sporty, cocok untuk penggunaan harian di perkotaan.',
                'warna' => 'Putih',
                'cc' => 110,
                'transmisi' => 'matic'
            ],
            [
                'nama' => 'Yamaha Aerox 155',
                'merk' => 'Yamaha',
                'tipe' => 'Matic Sport',
                'tahun' => 2024,
                'harga' => 29500000,
                'stok' => 18,
                'deskripsi' => 'Skutik sport dengan desain agresif dan performa mesin VVA yang bertenaga untuk akselerasi maksimal.',
                'warna' => 'Hitam Doff',
                'cc' => 155,
                'transmisi' => 'matic'
            ],
            [
                'nama' => 'Honda PCX 160',
                'merk' => 'Honda',
                'tipe' => 'Matic Premium',
                'tahun' => 2024,
                'harga' => 33000000,
                'stok' => 12,
                'deskripsi' => 'Skutik premium dengan teknologi eSP+ dan fitur lengkap seperti Idle Stop System untuk efisiensi BBM.',
                'warna' => 'Abu-abu Metalik',
                'cc' => 160,
                'transmisi' => 'matic'
            ],
            [
                'nama' => 'Suzuki Satria F150',
                'merk' => 'Suzuki',
                'tipe' => 'Sport',
                'tahun' => 2024,
                'harga' => 25500000,
                'stok' => 14,
                'deskripsi' => 'Motor sport underbone dengan mesin FU injection 150cc, ringan dan gesit untuk bermanuver.',
                'warna' => 'Kuning Hitam',
                'cc' => 150,
                'transmisi' => 'manual'
            ]
        ];

        foreach ($motors as $motor) {
            Motor::create($motor);
        }
    }
}
