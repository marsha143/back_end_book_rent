<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use App\Models\Publisher;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'kategori' => 'Fiksi',
                'judul' => 'Laut Bercerita',
                'penulis' => 'Leila S. Chudori',
                'penerbit' => 'Kepustakaan Populer Gramedia',
                'tahun_terbit' => 2017,
                'stok' => 10,
            ],
            [
                'kategori' => 'Fantasi',
                'judul' => 'Harry Potter dan Batu Bertuah',
                'penulis' => 'J.K. Rowling',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2000,
                'stok' => 8,
            ],
            [
                'kategori' => 'Misteri',
                'judul' => 'Holly Mother',
                'penulis' => 'Akiyoshi Rikako',
                'penerbit' => 'HarperCollins',
                'tahun_terbit' => 2015,
                'stok' => 5,
            ],
            [
                'kategori' => 'Non-Fiksi',
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2019,
                'stok' => 7,
            ],
            [
                'kategori' => 'Romansa',
                'judul' => 'Dilan 1990',
                'penulis' => 'Pidi Baiq',
                'penerbit' => 'Pastel Books',
                'tahun_terbit' => 2014,
                'stok' => 6,
            ],
            [
                'kategori' => 'Horor',
                'judul' => 'Danur',
                'penulis' => 'Risa Saraswati',
                'penerbit' => 'Bukune',
                'tahun_terbit' => 2011,
                'stok' => 4,
            ],
            [
                'kategori' => 'Sejarah',
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun_terbit' => 1980,
                'stok' => 5,
            ],
            [
                'kategori' => 'Pendidikan',
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => 2018,
                'stok' => 9,
            ],
        ];

        foreach ($books as $data) {
            $category = Category::where(
                'nama_kategori',
                $data['kategori']
            )->firstOrFail();

            $author = Author::where(
                'nama_penulis',
                $data['penulis']
            )->firstOrFail();

            $publisher = Publisher::where(
                'nama_penerbit',
                $data['penerbit']
            )->firstOrFail();

            Book::firstOrCreate(
                ['judul' => $data['judul']],
                [
                    'category_id' => $category->id,
                    'author_id' => $author->id,
                    'publisher_id' => $publisher->id,
                    'tahun_terbit' => $data['tahun_terbit'],
                    'stok' => $data['stok'],
                    'gambar' => null,
                ]
            );
        }
    }
}
