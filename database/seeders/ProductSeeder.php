<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'sku' => 'AGR-HER-001',
                'product_name' => 'Roundup 1 Liter',
                'category' => 'Herbisida',
                'unit' => 'Botol',
                'capital_price' => 85000,
                'wholesale_price' => 95000,
                'retail_price' => 105000,
                'initial_stock' => 50,
                'minimum_stock' => 10,
            ],
            [
                'sku' => 'AGR-HER-002',
                'product_name' => 'Gramoxone 1 Liter',
                'category' => 'Herbisida',
                'unit' => 'Botol',
                'capital_price' => 75000,
                'wholesale_price' => 85000,
                'retail_price' => 95000,
                'initial_stock' => 30,
                'minimum_stock' => 5,
            ],
            [
                'sku' => 'AGR-INS-001',
                'product_name' => 'Decis 100 ml',
                'category' => 'Insektisida',
                'unit' => 'Botol',
                'capital_price' => 35000,
                'wholesale_price' => 40000,
                'retail_price' => 45000,
                'initial_stock' => 40,
                'minimum_stock' => 10,
            ],
            [
                'sku' => 'AGR-INS-002',
                'product_name' => 'Curacron 500 ml',
                'category' => 'Insektisida',
                'unit' => 'Botol',
                'capital_price' => 65000,
                'wholesale_price' => 75000,
                'retail_price' => 85000,
                'initial_stock' => 25,
                'minimum_stock' => 5,
            ],
            [
                'sku' => 'AGR-FUN-001',
                'product_name' => 'Antracol 1 Kg',
                'category' => 'Fungisida',
                'unit' => 'Dus',
                'capital_price' => 55000,
                'wholesale_price' => 65000,
                'retail_price' => 75000,
                'initial_stock' => 35,
                'minimum_stock' => 8,
            ],
            [
                'sku' => 'AGR-FUN-002',
                'product_name' => 'Dithane M-45 1 Kg',
                'category' => 'Fungisida',
                'unit' => 'Dus',
                'capital_price' => 60000,
                'wholesale_price' => 70000,
                'retail_price' => 80000,
                'initial_stock' => 20,
                'minimum_stock' => 5,
            ],
            [
                'sku' => 'AGR-PUP-001',
                'product_name' => 'Pupuk NPK Mutiara 50 Kg',
                'category' => 'Pupuk',
                'unit' => 'Karung',
                'capital_price' => 650000,
                'wholesale_price' => 700000,
                'retail_price' => 750000,
                'initial_stock' => 40,
                'minimum_stock' => 10,
            ],
            [
                'sku' => 'AGR-PUP-002',
                'product_name' => 'Pupuk Urea 50 Kg',
                'category' => 'Pupuk',
                'unit' => 'Karung',
                'capital_price' => 300000,
                'wholesale_price' => 330000,
                'retail_price' => 350000,
                'initial_stock' => 60,
                'minimum_stock' => 15,
            ],
        ];

        foreach ($products as $data) {

            $category = Category::where(
                'category_name',
                $data['category']
            )->first();

            if (!$category) {
                throw new RuntimeException(
                    "Kategori {$data['category']} belum tersedia. Periksa CategorySeeder."
                );
            }

            unset($data['category']);

            Product::firstOrCreate(
                ['sku' => $data['sku']],
                [
                    'category_id' => $category->id,
                    'product_name' => $data['product_name'],
                    'unit' => $data['unit'],
                    'capital_price' => $data['capital_price'],
                    'wholesale_price' => $data['wholesale_price'],
                    'retail_price' => $data['retail_price'],
                    'initial_stock' => $data['initial_stock'],
                    'current_stock' => $data['initial_stock'],
                    'minimum_stock' => $data['minimum_stock'],
                ]
            );
        }
    }
}
