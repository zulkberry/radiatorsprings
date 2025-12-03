<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        Berita::insert([
            [
                'judul' => 'tes',
                'slug' => Str::slug('tes') . '-5',
                'kategori_id' => 1,
                'isi' => '<p>tes</p>',
                'konten' => 'berita/01K1YTQ2KX4CMF485TWEDPYZM3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'tes',
                'kategori_id' => 2,
                'isi' => '<p>tes</p>',
                'konten' => 'berita/01K1YTPA6F2KNP1G7ZB6N16F4T.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'tes',
                'kategori_id' => 3,
                'isi' => '<p>tes</p>',
                'konten' => 'berita/01K1YTR91JYN1KJ7B0YAMST5C4.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'tes',
                'kategori_id' => 2,
                'isi' => '<p>tes</p>',
                'konten' => 'berita/01K1Z6Z393N7XVNYEMD43RXXX0.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
