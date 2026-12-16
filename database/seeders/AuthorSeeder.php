<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'nama_penulis' => 'Leila S. Chudori',
                'email' => 'leila.chudori@example.com',
            ],
            [
                'nama_penulis' => 'J.K. Rowling',
                'email' => 'jk.rowling@example.com',
            ],
            [
                'nama_penulis' => 'Akiyoshi Rikako',
                'email' => 'akiyoshi.rikako@example.com',
            ],
            [
                'nama_penulis' => 'James Clear',
                'email' => 'james.clear@example.com',
            ],
            [
                'nama_penulis' => 'Pidi Baiq',
                'email' => 'pidi.baiq@example.com',
            ],
            [
                'nama_penulis' => 'Risa Saraswati',
                'email' => 'risa.saraswati@example.com',
            ],
            [
                'nama_penulis' => 'Pramoedya Ananta Toer',
                'email' => 'pramoedya@example.com',
            ],
            [
                'nama_penulis' => 'Henry Manampiring',
                'email' => 'henry.manampiring@example.com',
            ],
        ];

        foreach ($authors as $data) {
            Author::updateOrCreate(
                ['nama_penulis' => $data['nama_penulis']],
                ['email' => $data['email']]
            );
        }
    }
}
