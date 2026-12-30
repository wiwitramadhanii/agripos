<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    /**
     * Mengambil ID cabang aktif berdasarkan role pengguna.
     *
     * Owner : menggunakan cabang yang dipilih melalui session.
     * Admin : menggunakan branch_id miliknya sendiri.
     */
    private function activeBranchId(): int
    {
        $user = auth()->user();

        abort_unless(
            $user && ($user->isOwner() || $user->isAdmin()),
            403,
            'Anda tidak memiliki akses untuk mengelola stok.'
        );

        if ($user->isOwner()) {
            $branchId = session('active_branch');

            if (!$branchId) {
                abort(403, 'Silakan pilih cabang terlebih dahulu.');
            }
        } else {
            $branchId = $user->branch_id;

            if (!$branchId) {
                abort(403, 'Akun admin belum terhubung dengan cabang.');
            }
        }

        $branchExists = Branch::where('id', $branchId)
            ->where('status', 'aktif')
            ->exists();

        if (!$branchExists) {
            abort(403, 'Cabang tidak ditemukan atau tidak aktif.');
        }

        return (int) $branchId;
    }

    /**
     * Query produk berdasarkan cabang aktif.
     */
    private function productsForActiveBranch()
    {
        return Product::where(
            'branch_id',
            $this->activeBranchId()
        );
    }

    /**
     * Query kategori berdasarkan cabang aktif.
     */
    private function categoriesForActiveBranch()
    {
        return Category::where(
            'branch_id',
            $this->activeBranchId()
        );
    }

    /**
     * Menampilkan daftar stok produk.
     */
    public function index(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('branch_id', $branchId),
            ],
            'stock_status' => [
                'nullable',
                Rule::in(['habis', 'minimum', 'aman']),
            ],
        ]);

        $productQuery = $this->productsForActiveBranch();

        $query = (clone $productQuery)->with([
            'category' => function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            },
        ]);

        // Pencarian produk.
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%");
            });
        }

        // Filter kategori.
        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        // Filter status stok.
        if (!empty($validated['stock_status'])) {
            if ($validated['stock_status'] === 'habis') {
                $query->where('current_stock', 0);

            } elseif ($validated['stock_status'] === 'minimum') {
                $query->whereColumn(
                    'current_stock',
                    '<=',
                    'minimum_stock'
                )->where('current_stock', '>', 0);

            } elseif ($validated['stock_status'] === 'aman') {
                $query->whereColumn(
                    'current_stock',
                    '>',
                    'minimum_stock'
                );
            }
        }

        $products = $query
            ->orderBy('product_name')
            ->paginate(10)
            ->withQueryString();

        // Statistik stok cabang aktif.
        $totalProducts = (clone $productQuery)->count();

        $lowStock = (clone $productQuery)
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->where('current_stock', '>', 0)
            ->count();

        $outOfStock = (clone $productQuery)
            ->where('current_stock', 0)
            ->count();

        $categories = $this->categoriesForActiveBranch()
            ->orderBy('category_name')
            ->get();

        return view('owner.stocks.index', compact(
            'products',
            'totalProducts',
            'lowStock',
            'outOfStock',
            'categories'
        ));
    }

    /**
     * Menampilkan form stok masuk.
     */
    public function createIn()
    {
        $branchId = $this->activeBranchId();

        $products = Product::where('branch_id', $branchId)
            ->with([
                'category' => function ($q) use ($branchId) {
                    $q->where('branch_id', $branchId);
                },
            ])
            ->orderBy('product_name')
            ->get();

        return view('owner.stocks.create-in', compact('products'));
    }

    /**
     * Menyimpan transaksi stok masuk.
     */
    public function storeIn(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
            'transaction_date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated, $branchId) {

            $product = Product::where('branch_id', $branchId)
                ->whereKey($validated['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak ditemukan pada cabang aktif.',
                ]);
            }

            $stockBefore = (int) $product->current_stock;
            $quantity = (int) $validated['quantity'];
            $stockAfter = $stockBefore + $quantity;

            $product->update([
                'current_stock' => $stockAfter,
            ]);

            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Masuk',
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => $validated['description'] ?? null,
                'transaction_date' => $validated['transaction_date'],
            ]);
        });

        return redirect()
            ->route('owner.stocks.index')
            ->with('success', 'Stok masuk berhasil dicatat!');
    }

    /**
     * Menampilkan form stok keluar.
     */
    public function createOut()
    {
        $branchId = $this->activeBranchId();

        $products = Product::where('branch_id', $branchId)
            ->with([
                'category' => function ($q) use ($branchId) {
                    $q->where('branch_id', $branchId);
                },
            ])
            ->where('current_stock', '>', 0)
            ->orderBy('product_name')
            ->get();

        return view('owner.stocks.create-out', compact('products'));
    }

    /**
     * Menyimpan transaksi stok keluar.
     */
    public function storeOut(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
            'transaction_date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated, $branchId) {

            $product = Product::where('branch_id', $branchId)
                ->whereKey($validated['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak ditemukan pada cabang aktif.',
                ]);
            }

            $stockBefore = (int) $product->current_stock;
            $quantity = (int) $validated['quantity'];

            if ($quantity > $stockBefore) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah stok keluar melebihi stok yang tersedia.',
                ]);
            }

            $stockAfter = $stockBefore - $quantity;

            $product->update([
                'current_stock' => $stockAfter,
            ]);

            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Keluar',
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => $validated['description'] ?? null,
                'transaction_date' => $validated['transaction_date'],
            ]);
        });

        return redirect()
            ->route('owner.stocks.index')
            ->with('success', 'Stok keluar berhasil dicatat!');
    }

    /**
     * Menampilkan riwayat transaksi stok.
     */
    public function history(Request $request)
    {
        $branchId = $this->activeBranchId();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'transaction_type' => [
                'nullable',
                Rule::in(['Masuk', 'Keluar']),
            ],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ]);

        $query = Stock::with([
            'product' => function ($q) use ($branchId) {
                $q->where('branch_id', $branchId)
                    ->with([
                        'category' => function ($categoryQuery) use ($branchId) {
                            $categoryQuery->where('branch_id', $branchId);
                        },
                    ]);
            },
        ])->whereHas('product', function ($q) use ($branchId) {
            $q->where('branch_id', $branchId);
        });

        // Pencarian produk.
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->whereHas('product', function ($q) use ($search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('sku', 'like', "%{$search}%")
                        ->orWhere('product_name', 'like', "%{$search}%");
                });
            });
        }

        // Filter jenis transaksi.
        if (!empty($validated['transaction_type'])) {
            $query->where(
                'transaction_type',
                $validated['transaction_type']
            );
        }

        // Filter tanggal awal.
        if (!empty($validated['start_date'])) {
            $query->whereDate(
                'transaction_date',
                '>=',
                $validated['start_date']
            );
        }

        // Filter tanggal akhir.
        if (!empty($validated['end_date'])) {
            $query->whereDate(
                'transaction_date',
                '<=',
                $validated['end_date']
            );
        }

        $stocks = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('owner.stocks.history', compact('stocks'));
    }
}
