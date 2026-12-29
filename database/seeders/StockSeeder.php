<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Stock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::whereNotNull('branch_id')->get();

        foreach ($products as $product) {
            // Cegah pencatatan stok awal berulang
            $alreadyExists = Stock::where('product_id', $product->id)
                ->where('transaction_type', 'Masuk')
                ->where('description', 'Stok awal produk')
                ->exists();

            if ($alreadyExists) {
                continue;
            }

            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Masuk',
                'quantity' => $product->current_stock,
                'stock_before' => 0,
                'stock_after' => $product->current_stock,
                'description' => 'Stok awal produk',
                'transaction_date' => now()->toDateString(),
            ]);
        }

        $this->command->info('Riwayat stok awal setiap cabang berhasil dibuat.');
    }
}
