<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        // Mencegah transaksi pembelian dibuat berulang
        if (Purchase::exists()) {
            $this->command->info('Data pembelian sudah tersedia. Seeder dilewati.');
            return;
        }

        $branches = Branch::where('status', 'Aktif')
            ->with('products')
            ->get();

        foreach ($branches as $branch) {

            // Ambil produk milik masing-masing cabang
            $products = Product::where('branch_id', $branch->id)
                ->orderBy('id')
                ->take(3)
                ->get();

            if ($products->isEmpty()) {
                $this->command->warn(
                    "Cabang {$branch->branch_name} belum memiliki produk."
                );
                continue;
            }

            foreach ($products as $index => $product) {

                DB::transaction(function () use ($branch, $product, $index) {

                    $product = Product::where('id', $product->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Jumlah pembelian
                    $quantity = 10 + ($index * 5);

                    // Harga beli menggunakan harga modal produk
                    $purchasePrice = $product->capital_price;

                    // Hitung stok
                    $stockBefore = $product->current_stock;
                    $stockAfter = $stockBefore + $quantity;

                    // Buat transaksi pembelian
                    $purchase = Purchase::create([
                        'branch_id' => $branch->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'purchase_price' => $purchasePrice,
                        'supplier_name' => 'Supplier ' . $branch->branch_name,
                        'total_price' => $quantity * $purchasePrice,
                    ]);

                    // Perbarui stok produk
                    $product->update([
                        'current_stock' => $stockAfter,
                    ]);

                    // Catat riwayat stok masuk
                    Stock::create([
                        'product_id' => $product->id,
                        'transaction_type' => 'Masuk',
                        'quantity' => $quantity,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'description' => 'Pembelian #' . $purchase->id
                            . ' dari supplier '
                            . $purchase->supplier_name,
                        'transaction_date' => now()->toDateString(),
                    ]);
                });
            }

            $this->command->info(
                "Data pembelian cabang {$branch->branch_name} berhasil dibuat."
            );
        }
    }
}
