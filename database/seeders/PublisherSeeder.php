<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publisher;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        $publishers = [
            [
                'nama_penerbit' => 'Kepustakaan Populer Gramedia',
                'email' => 'kpg@example.com',
                'telepon' => '0215551001',
            ],
            [
                'nama_penerbit' => 'Gramedia Pustaka Utama',
                'email' => 'gpu@example.com',
                'telepon' => '0215551002',
            ],
            [
                'nama_penerbit' => 'HarperCollins',
                'email' => 'harpercollins@example.com',
                'telepon' => '0215551003',
            ],
            [
                'nama_penerbit' => 'Pastel Books',
                'email' => 'pastelbooks@example.com',
                'telepon' => '0215551004',
            ],
            [
                'nama_penerbit' => 'Bukune',
                'email' => 'bukune@example.com',
                'telepon' => '0215551005',
            ],
            [
                'nama_penerbit' => 'Hasta Mitra',
                'email' => 'hastamitra@example.com',
                'telepon' => '0215551006',
            ],
            [
                'nama_penerbit' => 'Kompas',
                'email' => 'kompas@example.com',
                'telepon' => '0215551007',
            ],
        ];

        foreach ($publishers as $data) {
            Publisher::updateOrCreate(
                ['nama_penerbit' => $data['nama_penerbit']],
                [
                    'email' => $data['email'],
                    'telepon' => $data['telepon'],
                ]
            );
        }
    }
}
