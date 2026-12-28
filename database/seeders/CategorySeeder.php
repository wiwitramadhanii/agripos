<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Herbisida',
                'description' => 'Produk untuk mengendalikan gulma atau tanaman pengganggu.',
                'status' => 'Aktif',
            ],
            [
                'category_name' => 'Insektisida',
                'description' => 'Produk untuk mengendalikan hama serangga.',
                'status' => 'Aktif',
            ],
            [
                'category_name' => 'Fungisida',
                'description' => 'Produk untuk mengendalikan penyakit akibat jamur.',
                'status' => 'Aktif',
            ],
            [
                'category_name' => 'Rodentisida',
                'description' => 'Produk untuk mengendalikan hama tikus.',
                'status' => 'Aktif',
            ],
            [
                'category_name' => 'Pupuk',
                'description' => 'Produk pupuk untuk membantu pertumbuhan tanaman.',
                'status' => 'Aktif',
            ],
            [
                'category_name' => 'Benih',
                'description' => 'Produk benih atau bibit tanaman pertanian.',
                'status' => 'Aktif',
            ],
            [
                'category_name' => 'Alat Pertanian',
                'description' => 'Peralatan dan perlengkapan untuk kegiatan pertanian.',
                'status' => 'Aktif',
            ],
            [
                'category_name' => 'Lainnya',
                'description' => 'Kategori untuk produk pertanian lainnya.',
                'status' => 'Aktif',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['category_name' => $category['category_name']],
                $category
            );
        }
    }
}
