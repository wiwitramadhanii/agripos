<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    private function authorizePurchase()
    {
        $user = auth()->user();

        abort_unless(
            $user && in_array($user->role, ['owner', 'admin']),
            403,
            'Anda tidak memiliki akses pembelian.'
        );

        if ($user->isAdmin()) {
            abort_if(
                !$user->branch_id,
                403,
                'Akun Anda belum memiliki cabang.'
            );
        }

        return $user;
    }

    public function index(Request $request)
    {
        $user = $this->authorizePurchase();

        $purchases = Purchase::with(['product', 'branch'])
            ->when($user->isAdmin(), function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            })
            ->when($user->isOwner() && $request->branch_id, function ($query) use ($request) {
                $query->where('branch_id', $request->branch_id);
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('supplier_name', 'like', "%{$search}%")
                        ->orWhereHas('product', function ($product) use ($search) {
                            $product->where('product_name', 'like', "%{$search}%")
                                ->orWhere('sku', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $branches = $user->isOwner()
            ? Branch::orderBy('branch_name')->get()
            : collect();

        return view('owner.purchases.index', compact('purchases', 'branches'));
    }

    public function create()
    {
        $user = $this->authorizePurchase();

        if ($user->isOwner()) {

            // Owner dapat memilih semua cabang aktif
            $branches = Branch::where('status', 'Aktif')
                ->orderBy('branch_name')
                ->get();

            $branch = null;

        } else {

            // Admin otomatis menggunakan cabangnya sendiri
            $branch = Branch::findOrFail($user->branch_id);

            $branches = collect([$branch]);
        }

        return view('owner.purchases.create', compact('branches', 'branch'));
    }

    
    public function store(Request $request)
    {
        $user = $this->authorizePurchase();

        // Validasi berdasarkan role
        if ($user->isOwner()) {
            $request->validate([
                'branch_id' => 'required|exists:branches,id',
            ]);

            $branchId = $request->branch_id;
        } else {
            // Admin otomatis menggunakan cabangnya sendiri
            $branchId = $user->branch_id;

            abort_unless(
                $branchId,
                403,
                'Akun admin belum memiliki cabang.'
            );
        }

        // Validasi data pembelian
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'purchase_price' => 'required|numeric|min:0',
            'supplier_name' => 'required|string|max:150',
        ]);

        DB::transaction(function () use ($validated, $branchId) {

            // Pastikan produk berasal dari cabang yang dipilih
            $product = Product::where('id', $validated['product_id'])
                ->where('branch_id', $branchId)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak tersedia pada cabang tersebut.',
                ]);
            }

            $quantity = $validated['quantity'];
            $purchasePrice = $validated['purchase_price'];

            $stockBefore = $product->current_stock;
            $stockAfter = $stockBefore + $quantity;

            // Simpan pembelian
            $purchase = Purchase::create([
                'branch_id' => $branchId,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'purchase_price' => $purchasePrice,
                'supplier_name' => $validated['supplier_name'],
                'total_price' => $quantity * $purchasePrice,
            ]);

            // Perbarui stok dan harga modal
            $product->update([
                'current_stock' => $stockAfter,
                'capital_price' => $purchasePrice,
            ]);

            // Catat riwayat stok masuk
            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Masuk',
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => 'Pembelian #' . $purchase->id
                    . ' dari supplier ' . $validated['supplier_name'],
                'transaction_date' => now()->toDateString(),
            ]);
        });

        return redirect()
            ->route('owner.purchases.index')
            ->with('success', 'Pembelian berhasil disimpan dan stok diperbarui.');
    }


    public function show(Purchase $purchase)
    {
        $user = $this->authorizePurchase();

        if ($user->isAdmin()) {
            abort_unless(
                $purchase->branch_id == $user->branch_id,
                403
            );
        }

        $purchase->load(['product', 'branch']);

        return view('owner.purchases.show', compact('purchase'));
    }

    public function destroy(Purchase $purchase)
    {
        $user = $this->authorizePurchase();

        if ($user->isAdmin()) {
            abort_unless(
                $purchase->branch_id == $user->branch_id,
                403
            );
        }

        DB::transaction(function () use ($purchase) {

            $product = Product::where('id', $purchase->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($product->current_stock < $purchase->quantity) {
                throw ValidationException::withMessages([
                    'purchase' => 'Pembelian tidak dapat dihapus karena stok saat ini tidak mencukupi untuk dikurangi.',
                ]);
            }

            $stockBefore = $product->current_stock;
            $stockAfter = $stockBefore - $purchase->quantity;

            $product->update([
                'current_stock' => $stockAfter,
            ]);

            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Keluar',
                'quantity' => $purchase->quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => 'Pembatalan pembelian #' . $purchase->id,
                'transaction_date' => now()->toDateString(),
            ]);

            $purchase->delete();
        });

        return redirect()
            ->route('owner.purchases.index')
            ->with('success', 'Pembelian berhasil dihapus dan stok disesuaikan.');
    }

    public function getProducts($branch)
    {
        $user = $this->authorizePurchase();

        // Admin hanya boleh melihat produk cabangnya sendiri
        if ($user->isAdmin()) {
            abort_unless(
                (int) $branch === (int) $user->branch_id,
                403
            );
        }

        // Pastikan cabang tersedia
        $branchExists = Branch::where('id', $branch)->exists();

        abort_unless($branchExists, 404);

        $products = Product::where('branch_id', $branch)
            ->orderBy('product_name')
            ->get([
                'id',
                'sku',
                'product_name',
                'current_stock'
            ]);

        return response()->json($products);
    }

    public function edit(Purchase $purchase)
    {
        $user = $this->authorizePurchase();

        if ($user->isAdmin()) {
            abort_unless(
                $purchase->branch_id == $user->branch_id,
                403
            );
        }

        $purchase->load(['product', 'branch']);

        $products = Product::where('branch_id', $purchase->branch_id)
            ->orderBy('product_name')
            ->get();

        return view('owner.purchases.edit', compact(
            'purchase',
            'products'
        ));
    }


    public function update(Request $request, Purchase $purchase)
    {
        $user = $this->authorizePurchase();

        if ($user->isAdmin()) {
            abort_unless(
                $purchase->branch_id == $user->branch_id,
                    403
        );
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'purchase_price' => 'required|numeric|min:0',
            'supplier_name' => 'required|string|max:150',
        ]);

        DB::transaction(function () use ($validated, $purchase) {

            $oldProductId = $purchase->product_id;
            $newProductId = $validated['product_id'];

            $productIds = array_unique([
                $oldProductId,
                $newProductId
            ]);

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldProduct = $products->get($oldProductId);
            $newProduct = $products->get($newProductId);

            if (!$oldProduct || !$newProduct ||
                $newProduct->branch_id != $purchase->branch_id) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak tersedia pada cabang pembelian.',
                ]);
            }

            $oldQuantity = $purchase->quantity;
            $newQuantity = $validated['quantity'];

            // Kembalikan stok pembelian lama
            if ($oldProductId == $newProductId) {

                $stockBefore = $oldProduct->current_stock;
                $stockAfter = $stockBefore - $oldQuantity + $newQuantity;

                if ($stockAfter < 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok tidak mencukupi untuk mengubah pembelian.',
                    ]);
                }

                $oldProduct->update([
                    'current_stock' => $stockAfter,
                    'capital_price' => $validated['purchase_price'],
                ]);

                Stock::create([
                    'product_id' => $oldProduct->id,
                    'transaction_type' => $stockAfter >= $stockBefore
                        ? 'Masuk' : 'Keluar',
                    'quantity' => abs($newQuantity - $oldQuantity),
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'description' => 'Perubahan pembelian #' . $purchase->id,
                    'transaction_date' => now()->toDateString(),
                ]);

            } else {

                // Jika produk diganti, kembalikan stok produk lama
                $oldStockBefore = $oldProduct->current_stock;
                $oldStockAfter = $oldStockBefore - $oldQuantity;

                if ($oldStockAfter < 0) {
                    throw ValidationException::withMessages([
                        'product_id' => 'Stok produk lama tidak mencukupi untuk membatalkan pembelian.',
                    ]);
                }

                $oldProduct->update([
                    'current_stock' => $oldStockAfter,
                ]);

                Stock::create([
                    'product_id' => $oldProduct->id,
                    'transaction_type' => 'Keluar',
                    'quantity' => $oldQuantity,
                    'stock_before' => $oldStockBefore,
                    'stock_after' => $oldStockAfter,
                    'description' => 'Penggantian produk pembelian #' . $purchase->id,
                    'transaction_date' => now()->toDateString(),
                ]);

                // Tambahkan stok produk baru
                $newStockBefore = $newProduct->current_stock;
                $newStockAfter = $newStockBefore + $newQuantity;

                $newProduct->update([
                    'current_stock' => $newStockAfter,
                    'capital_price' => $validated['purchase_price'],
                ]);

                Stock::create([
                    'product_id' => $newProduct->id,
                    'transaction_type' => 'Masuk',
                    'quantity' => $newQuantity,
                    'stock_before' => $newStockBefore,
                    'stock_after' => $newStockAfter,
                    'description' => 'Perubahan pembelian #' . $purchase->id,
                'transaction_date' => now()->toDateString(),
                ]);
            }

            $purchase->update([
                'product_id' => $newProductId,
                'quantity' => $newQuantity,
                'purchase_price' => $validated['purchase_price'],
                'supplier_name' => $validated['supplier_name'],
                'total_price' => $newQuantity * $validated['purchase_price'],
            ]);
        });

        return redirect()
            ->route('owner.purchases.index')
            ->with('success', 'Pembelian berhasil diperbarui dan stok telah disesuaikan.');
    }      

}
