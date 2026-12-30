<?php

namespace App\Http\Controllers;

use App\Models\AppUser;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    /**
     * Memastikan hanya owner dan admin yang dapat mengelola pembelian.
     */
    private function authorizePurchase(): AppUser
    {
        $user = auth()->user();

        abort_unless(
            $user && in_array($user->role, ['owner', 'admin']),
            403,
            'Anda tidak memiliki akses untuk mengelola pembelian.'
        );

        if ($user->role === 'admin') {
            abort_if(
                !$user->branch_id,
                403,
                'Akun admin belum memiliki cabang.'
            );
        }

        return $user;
    }

    /**
     * Memastikan admin hanya mengakses pembelian cabangnya sendiri.
     */
    private function authorizePurchaseBranch(
        AppUser $user,
        Purchase $purchase
    ): void {
        if (
            $user->role === 'admin' &&
            (int) $purchase->branch_id !== (int) $user->branch_id
        ) {
            abort(403, 'Anda tidak memiliki akses ke pembelian cabang lain.');
        }
    }

    /**
     * Memastikan cabang tersedia dan berstatus aktif.
     */
    private function getActiveBranch(int $branchId): Branch
    {
        return Branch::where('id', $branchId)
            ->where('status', 'aktif')
            ->firstOrFail();
    }

    /**
     * Menentukan cabang untuk transaksi pembelian baru.
     */
    private function resolveStoreBranchId(Request $request, AppUser $user): int
    {
        if ($user->role === 'owner') {
            $validated = $request->validate([
                'branch_id' => [
                    'required',
                    'integer',
                    Rule::exists('branches', 'id')
                        ->where('status', 'aktif'),
                ],
            ]);

            return (int) $validated['branch_id'];
        }

        $branch = $this->getActiveBranch((int) $user->branch_id);

        return (int) $branch->id;
    }

    /**
     * Menampilkan daftar pembelian.
     */
    public function index(Request $request)
    {
        $user = $this->authorizePurchase();

        $query = Purchase::with(['product', 'branch']);

        if ($user->role === 'admin') {
            $query->where('branch_id', $user->branch_id);
        }

        if ($user->role === 'owner' && $request->filled('branch_id')) {
            $request->validate([
                'branch_id' => [
                    'integer',
                    Rule::exists('branches', 'id'),
                ],
            ]);

            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('supplier_name', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery
                            ->where('product_name', 'like', "%{$search}%")
                            ->orWhere('sku', 'like', "%{$search}%");
                    });
            });
        }

        $purchases = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $branches = $user->role === 'owner'
            ? Branch::orderBy('branch_name')->get()
            : collect();

        return view('owner.purchases.index', compact(
            'purchases',
            'branches'
        ));
    }

    /**
     * Menampilkan form tambah pembelian.
     */
    public function create()
    {
        $user = $this->authorizePurchase();

        if ($user->role === 'owner') {
            $branches = Branch::where('status', 'aktif')
                ->orderBy('branch_name')
                ->get();

            $branch = null;
        } else {
            $branch = $this->getActiveBranch((int) $user->branch_id);

            $branches = collect([$branch]);
        }

        return view('owner.purchases.create', compact(
            'branches',
            'branch'
        ));
    }

    /**
     * Menyimpan pembelian baru dan menambah stok produk.
     */
    public function store(Request $request)
    {
        $user = $this->authorizePurchase();

        $branchId = $this->resolveStoreBranchId($request, $user);

        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id')
                    ->where('branch_id', $branchId),
            ],
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'supplier_name' => ['required', 'string', 'max:150'],
        ]);

        DB::transaction(function () use ($validated, $branchId) {
            $product = Product::where('id', $validated['product_id'])
                ->where('branch_id', $branchId)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak ditemukan pada cabang yang dipilih.',
                ]);
            }

            $quantity = (int) $validated['quantity'];
            $purchasePrice = (float) $validated['purchase_price'];

            $stockBefore = (int) $product->current_stock;
            $stockAfter = $stockBefore + $quantity;

            $purchase = Purchase::create([
                'branch_id' => $branchId,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'purchase_price' => $purchasePrice,
                'supplier_name' => $validated['supplier_name'],
                'total_price' => round($quantity * $purchasePrice, 2),
            ]);

            $product->update([
                'current_stock' => $stockAfter,
                'capital_price' => $purchasePrice,
            ]);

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
            ->with('success', 'Pembelian berhasil ditambahkan dan stok telah diperbarui.');
    }

    /**
     * Menampilkan detail pembelian.
     */
    public function show(Purchase $purchase)
    {
        $user = $this->authorizePurchase();

        $this->authorizePurchaseBranch($user, $purchase);

        $purchase->load(['product', 'branch']);

        return view('owner.purchases.show', compact('purchase'));
    }

    /**
     * Menampilkan form edit pembelian.
     */
    public function edit(Purchase $purchase)
    {
        $user = $this->authorizePurchase();

        $this->authorizePurchaseBranch($user, $purchase);

        $purchase->load(['product', 'branch']);

        $branch = Branch::findOrFail($purchase->branch_id);

        $products = Product::where('branch_id', $purchase->branch_id)
            ->orderBy('product_name')
            ->get([
                'id',
                'sku',
                'product_name',
                'current_stock',
            ]);

        return view('owner.purchases.edit', compact(
            'purchase',
            'branch',
            'products'
        ));
    }

    /**
     * Memperbarui pembelian dan menyesuaikan stok.
     */
    public function update(Request $request, Purchase $purchase)
    {
        $user = $this->authorizePurchase();

        $this->authorizePurchaseBranch($user, $purchase);

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'supplier_name' => ['required', 'string', 'max:150'],
        ]);

        DB::transaction(function () use ($validated, $purchase) {
            $lockedPurchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            $branchId = (int) $lockedPurchase->branch_id;
            $oldProductId = (int) $lockedPurchase->product_id;
            $newProductId = (int) $validated['product_id'];

            $productIds = array_unique([
                $oldProductId,
                $newProductId,
            ]);

            sort($productIds);

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldProduct = $products->get($oldProductId);
            $newProduct = $products->get($newProductId);

            if (
                !$oldProduct ||
                (int) $oldProduct->branch_id !== $branchId
            ) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk pembelian sebelumnya tidak sesuai dengan cabang.',
                ]);
            }

            if (
                !$newProduct ||
                (int) $newProduct->branch_id !== $branchId
            ) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk yang dipilih tidak berasal dari cabang pembelian.',
                ]);
            }

            $oldQuantity = (int) $lockedPurchase->quantity;
            $newQuantity = (int) $validated['quantity'];
            $purchasePrice = (float) $validated['purchase_price'];

            if ($oldProductId === $newProductId) {
                $stockBefore = (int) $oldProduct->current_stock;

                $stockAfter = $stockBefore
                    - $oldQuantity
                    + $newQuantity;

                if ($stockAfter < 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok tidak mencukupi untuk memperbarui pembelian ini.',
                    ]);
                }

                $oldProduct->update([
                    'current_stock' => $stockAfter,
                    'capital_price' => $purchasePrice,
                ]);

                $difference = $newQuantity - $oldQuantity;

                if ($difference > 0) {
                    Stock::create([
                        'product_id' => $oldProduct->id,
                        'transaction_type' => 'Masuk',
                        'quantity' => $difference,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'description' => 'Penyesuaian pembelian #'
                            . $lockedPurchase->id,
                        'transaction_date' => now()->toDateString(),
                    ]);
                } elseif ($difference < 0) {
                    Stock::create([
                        'product_id' => $oldProduct->id,
                        'transaction_type' => 'Keluar',
                        'quantity' => abs($difference),
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'description' => 'Penyesuaian pembelian #'
                            . $lockedPurchase->id,
                        'transaction_date' => now()->toDateString(),
                    ]);
                }
            } else {
                $oldStockBefore = (int) $oldProduct->current_stock;
                $oldStockAfter = $oldStockBefore - $oldQuantity;

                if ($oldStockAfter < 0) {
                    throw ValidationException::withMessages([
                        'product_id' => 'Stok produk sebelumnya tidak mencukupi untuk membatalkan pembelian.',
                    ]);
                }

                $newStockBefore = (int) $newProduct->current_stock;
                $newStockAfter = $newStockBefore + $newQuantity;

                $oldProduct->update([
                    'current_stock' => $oldStockAfter,
                ]);

                $newProduct->update([
                    'current_stock' => $newStockAfter,
                    'capital_price' => $purchasePrice,
                ]);

                Stock::create([
                    'product_id' => $oldProduct->id,
                    'transaction_type' => 'Keluar',
                    'quantity' => $oldQuantity,
                    'stock_before' => $oldStockBefore,
                    'stock_after' => $oldStockAfter,
                    'description' => 'Penggantian produk pembelian #'
                        . $lockedPurchase->id,
                    'transaction_date' => now()->toDateString(),
                ]);

                Stock::create([
                    'product_id' => $newProduct->id,
                    'transaction_type' => 'Masuk',
                    'quantity' => $newQuantity,
                    'stock_before' => $newStockBefore,
                    'stock_after' => $newStockAfter,
                    'description' => 'Penggantian produk pembelian #'
                        . $lockedPurchase->id,
                    'transaction_date' => now()->toDateString(),
                ]);
            }

            $lockedPurchase->update([
                'product_id' => $newProductId,
                'quantity' => $newQuantity,
                'purchase_price' => $purchasePrice,
                'supplier_name' => $validated['supplier_name'],
                'total_price' => round(
                    $newQuantity * $purchasePrice,
                    2
                ),
            ]);
        });

        return redirect()
            ->route('owner.purchases.index')
            ->with('success', 'Data pembelian berhasil diperbarui dan stok telah disesuaikan.');
    }

    /**
     * Menghapus pembelian dan mengurangi stok yang pernah ditambahkan.
     */
    public function destroy(Purchase $purchase)
    {
        $user = $this->authorizePurchase();

        $this->authorizePurchaseBranch($user, $purchase);

        DB::transaction(function () use ($purchase) {
            $lockedPurchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            $product = Product::where('id', $lockedPurchase->product_id)
                ->where('branch_id', $lockedPurchase->branch_id)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'purchase' => 'Produk pembelian tidak ditemukan pada cabang terkait.',
                ]);
            }

            $quantity = (int) $lockedPurchase->quantity;
            $stockBefore = (int) $product->current_stock;
            $stockAfter = $stockBefore - $quantity;

            if ($stockAfter < 0) {
                throw ValidationException::withMessages([
                    'purchase' => 'Pembelian tidak dapat dihapus karena stok produk sudah digunakan.',
                ]);
            }

            $product->update([
                'current_stock' => $stockAfter,
            ]);

            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Keluar',
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => 'Pembatalan pembelian #'
                    . $lockedPurchase->id,
                'transaction_date' => now()->toDateString(),
            ]);

            $lockedPurchase->delete();
        });

        return redirect()
            ->route('owner.purchases.index')
            ->with('success', 'Pembelian berhasil dihapus dan stok telah disesuaikan.');
    }

    /**
     * Mengambil daftar produk berdasarkan cabang yang dipilih.
     * Digunakan untuk kebutuhan AJAX pada form pembelian.
     */
    public function getProducts(Branch $branch)
    {
        $user = $this->authorizePurchase();

        if ($user->role === 'admin') {
            abort_if(
                (int) $branch->id !== (int) $user->branch_id,
                403,
                'Anda tidak memiliki akses ke cabang lain.'
            );
        }

        $this->getActiveBranch((int) $branch->id);

        $products = Product::where('branch_id', $branch->id)
            ->orderBy('product_name')
            ->get([
                'id',
                'sku',
                'product_name',
                'current_stock',
            ]);

        return response()->json($products);
    }
}
