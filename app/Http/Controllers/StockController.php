<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    /**
     * Mengambil ID cabang aktif berdasarkan role pengguna.
     */
    private function activeBranchId()
    {
        $user = auth()->user();

        if ($user->role === 'owner') {
            return session('active_branch');
        }

        return $user->branch_id;
    }

    /**
     * Query produk berdasarkan cabang aktif.
     */
    private function productsForActiveBranch()
    {
        $branchId = $this->activeBranchId();

        $query = Product::query();

        // Jika belum ada cabang aktif, jangan tampilkan data.
        if (!$branchId) {
            $query->whereRaw('1 = 0');
        } else {
            $query->where('branch_id', $branchId);
        }

        return $query;
    }

    /**
     * Menampilkan daftar stok produk.
     */
    public function index(Request $request)
    {
        $productQuery = $this->productsForActiveBranch();

        // Data produk
        $query = (clone $productQuery)->with('category');

        // Pencarian produk
        $query->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%");
            });
        });

        // Filter kategori
        $query->when($request->category_id, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        });

        // Filter status stok
        $query->when($request->stock_status, function ($query, $status) {

            if ($status === 'habis') {
                $query->where('current_stock', 0);

            } elseif ($status === 'minimum') {
                $query->whereColumn(
                    'current_stock',
                    '<=',
                    'minimum_stock'
                )->where('current_stock', '>', 0);

            } elseif ($status === 'aman') {
                $query->whereColumn(
                    'current_stock',
                    '>',
                    'minimum_stock'
                );
            }
        });

        // Pagination
        $products = $query
            ->orderBy('product_name')
            ->paginate(10)
            ->withQueryString();

        // Total produk pada cabang aktif
        $totalProducts = (clone $productQuery)->count();

        // Total produk dengan stok menipis
        $lowStock = (clone $productQuery)
            ->whereColumn(
                'current_stock',
                '<=',
                'minimum_stock'
            )
            ->where('current_stock', '>', 0)
            ->count();

        // Total produk yang stoknya habis
        $outOfStock = (clone $productQuery)
            ->where('current_stock', 0)
            ->count();

        // Kategori
        $categories = Category::orderBy('category_name')->get();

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
        $products = $this->productsForActiveBranch()
            ->with('category')
            ->orderBy('product_name')
            ->get();

        return view('owner.stocks.create-in', compact('products'));
    }

    /**
     * Menyimpan transaksi stok masuk.
     */
    public function storeIn(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {

            // Produk hanya boleh berasal dari cabang aktif
            $product = $this->productsForActiveBranch()
                ->whereKey($validated['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak ditemukan pada cabang aktif.',
                ]);
            }

            $stockBefore = $product->current_stock;
            $stockAfter = $stockBefore + $validated['quantity'];

            // Catat transaksi stok masuk
            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Masuk',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => $validated['description'] ?? null,
                'transaction_date' => $validated['transaction_date'],
            ]);

            // Perbarui stok produk
            $product->update([
                'current_stock' => $stockAfter,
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
        $products = $this->productsForActiveBranch()
            ->with('category')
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
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {

            // Pastikan produk berasal dari cabang aktif
            $product = $this->productsForActiveBranch()
                ->whereKey($validated['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak ditemukan pada cabang aktif.',
                ]);
            }

            $stockBefore = $product->current_stock;

            // Validasi stok tersedia
            if ($validated['quantity'] > $stockBefore) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah stok keluar melebihi stok yang tersedia.',
                ]);
            }

            $stockAfter = $stockBefore - $validated['quantity'];

            // Catat transaksi stok keluar
            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Keluar',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => $validated['description'] ?? null,
                'transaction_date' => $validated['transaction_date'],
            ]);

            // Perbarui stok produk
            $product->update([
                'current_stock' => $stockAfter,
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

        $query = Stock::with('product.category');

        // Filter berdasarkan cabang aktif
        $query->whereHas('product', function ($q) use ($branchId) {

            if (!$branchId) {
                $q->whereRaw('1 = 0');
            } else {
                $q->where('branch_id', $branchId);
            }
        });

        // Pencarian produk
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('product', function ($q) use ($search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('sku', 'like', "%{$search}%")
                        ->orWhere('product_name', 'like', "%{$search}%");
                });
            });
        }

        // Filter jenis transaksi
        if ($request->filled('transaction_type')) {
            $query->where(
                'transaction_type',
                $request->transaction_type
            );
        }

        // Filter tanggal awal
        if ($request->filled('start_date')) {
            $query->whereDate(
                'transaction_date',
                '>=',
                $request->start_date
            );
        }

        // Filter tanggal akhir
        if ($request->filled('end_date')) {
            $query->whereDate(
                'transaction_date',
                '<=',
                $request->end_date
            );
        }

        // Pagination
        $stocks = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('owner.stocks.history', compact('stocks'));
    }
}
