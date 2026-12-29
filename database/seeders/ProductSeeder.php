<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori berdasarkan nama.
        $pupuk = Category::where('category_name', 'Pupuk')
            ->firstOrFail();

        // Data produk dan harga masing-masing cabang.
        $branchProducts = [

            // CABANG MAKASSAR
            'CBG001' => [
                [
                    'category_id' => $pupuk->id,
                    'sku' => 'PRD001',
                    'product_name' => 'Pupuk Urea',
                    'unit' => 'Sak',
                    'capital_price' => 200000,
                    'wholesale_price' => 220000,
                    'retail_price' => 230000,
                    'initial_stock' => 50,
                    'current_stock' => 50,
                    'minimum_stock' => 5,
                ],
                [
                    'category_id' => $pupuk->id,
                    'sku' => 'PRD002',
                    'product_name' => 'Pupuk NPK',
                    'unit' => 'Sak',
                    'capital_price' => 250000,
                    'wholesale_price' => 270000,
                    'retail_price' => 280000,
                    'initial_stock' => 30,
                    'current_stock' => 30,
                    'minimum_stock' => 5,
                ],
            ],

            // CABANG BULUKUMBA
            'CBG002' => [
                [
                    'category_id' => $pupuk->id,
                    'sku' => 'PRD001',
                    'product_name' => 'Pupuk Urea',
                    'unit' => 'Sak',
                    'capital_price' => 205000,
                    'wholesale_price' => 225000,
                    'retail_price' => 235000,
                    'initial_stock' => 40,
                    'current_stock' => 40,
                    'minimum_stock' => 5,
                ],
                [
                    'category_id' => $pupuk->id,
                    'sku' => 'PRD002',
                    'product_name' => 'Pupuk NPK',
                    'unit' => 'Sak',
                    'capital_price' => 255000,
                    'wholesale_price' => 275000,
                    'retail_price' => 285000,
                    'initial_stock' => 25,
                    'current_stock' => 25,
                    'minimum_stock' => 5,
                ],
            ],

            // CABANG BANTAENG
            'CBG003' => [
                [
                    'category_id' => $pupuk->id,
                    'sku' => 'PRD001',
                    'product_name' => 'Pupuk Urea',
                    'unit' => 'Sak',
                    'capital_price' => 198000,
                    'wholesale_price' => 218000,
                    'retail_price' => 228000,
                    'initial_stock' => 35,
                    'current_stock' => 35,
                    'minimum_stock' => 5,
                ],
                [
                    'category_id' => $pupuk->id,
                    'sku' => 'PRD002',
                    'product_name' => 'Pupuk NPK',
                    'unit' => 'Sak',
                    'capital_price' => 245000,
                    'wholesale_price' => 265000,
                    'retail_price' => 275000,
                    'initial_stock' => 20,
                    'current_stock' => 20,
                    'minimum_stock' => 5,
                ],
            ],

            // CABANG SINJAI
            'CBG004' => [
                [
                    'category_id' => $pupuk->id,
                    'sku' => 'PRD001',
                    'product_name' => 'Pupuk Urea',
                    'unit' => 'Sak',
                    'capital_price' => 202000,
                    'wholesale_price' => 222000,
                    'retail_price' => 232000,
                    'initial_stock' => 45,
                    'current_stock' => 45,
                    'minimum_stock' => 5,
                ],
                [
                    'category_id' => $pupuk->id,
                    'sku' => 'PRD002',
                    'product_name' => 'Pupuk NPK',
                    'unit' => 'Sak',
                    'capital_price' => 248000,
                    'wholesale_price' => 268000,
                    'retail_price' => 278000,
                    'initial_stock' => 28,
                    'current_stock' => 28,
                    'minimum_stock' => 5,
                ],
            ],
        ];

        // Proses seeder setiap cabang.
        foreach ($branchProducts as $branchCode => $products) {

            $branch = Branch::where('branch_code', $branchCode)
                ->first();

            // Lewati jika cabang tidak ditemukan atau nonaktif.
            if (!$branch || $branch->status !== 'aktif') {
                continue;
            }

            foreach ($products as $product) {
                Product::updateOrCreate(
                    [
                        'branch_id' => $branch->id,
                        'sku' => $product['sku'],
                    ],
                    $product
                );
            }
        }
    }
}
