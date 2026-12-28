<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Stock;

class StockController extends Controller
{
    /**
     * Menampilkan daftar stok produk.
     */
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('sku', 'like', "%{$search}%")
                      ->orWhere('product_name', 'like', "%{$search}%");
                });
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->stock_status, function ($query, $status) {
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
            })
            ->orderBy('product_name')
            ->paginate(10)
            ->withQueryString();

        $totalProducts = Product::count();

        $lowStock = Product::whereColumn(
            'current_stock',
            '<=',
            'minimum_stock'
        )->where('current_stock', '>', 0)->count();

        $outOfStock = Product::where('current_stock', 0)->count();

        $categories = \App\Models\Category::orderBy('category_name')->get();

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
        $products = Product::with('category')->orderBy('product_name')->get();
        
        return view('owner.stocks.create-in', compact('products'));
    }

    /**
     * Menyimpan transaksi stok masuk.
     */
    public function storeIn(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $stockBefore = $product->current_stock;
            $stockAfter = $stockBefore + $validated['quantity'];

            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Masuk',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => $validated['description'] ?? null,
                'transaction_date' => $validated['transaction_date'],
            ]);

            $product->update([
                'current_stock' => $stockAfter,
            ]);
        });

        return redirect()->route('owner.stocks.index')
            ->with('success', 'Stok masuk berhasil dicatat!');
    }

    /**
     * Menampilkan form stok keluar.
     */
    public function createOut()
    {
        $products = Product::where('current_stock', '>', 0)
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
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
        ]);

        $error = false;

        DB::transaction(function () use ($validated, &$error) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $stockBefore = $product->current_stock;

            if ($validated['quantity'] > $stockBefore) {
                $error = true;
                return;
            }

            $stockAfter = $stockBefore - $validated['quantity'];

            Stock::create([
                'product_id' => $product->id,
                'transaction_type' => 'Keluar',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => $validated['description'] ?? null,
                'transaction_date' => $validated['transaction_date'],
            ]);

            $product->update([
                'current_stock' => $stockAfter,
            ]);
        });

        if ($error) {
            return back()
                ->withInput()
                ->withErrors([
                    'quantity' => 'Jumlah stok keluar melebihi stok yang tersedia.',
                ]);
        }

        return redirect()->route('owner.stocks.index')
            ->with('success', 'Stok keluar berhasil dicatat!');
    }

    /**
     * Menampilkan riwayat transaksi stok.
     */
    public function history(Request $request)
    {
        $query = Stock::with('product');
        
        // Pencarian produk
        if ($request->filled('search')) {
            $search = $request->search;
            
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")->orWhere('product_name', 'like', "%{$search}%");
            });
        }

        // Filter jenis transaksi
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        // Filter tanggal awal
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        // Filter tanggal akhir
        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        $stocks = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('owner.stocks.history', compact('stocks'));
    }
}
