<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Menentukan cabang berdasarkan pengguna login.
     *
     * Owner : menggunakan cabang yang dipilih melalui session.
     * Admin : menggunakan branch_id miliknya sendiri.
     */
    private function getBranchId(): int
    {
        $user = auth()->user();

        abort_unless(
            $user->isOwner() || $user->isAdmin(),
            403,
            'Anda tidak memiliki akses untuk mengelola produk.'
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
     * Memastikan produk merupakan milik cabang pengguna.
     */
    private function getAuthorizedProduct(
        Product $product,
        int $branchId
    ): Product {
        return Product::where('branch_id', $branchId)
            ->where('id', $product->id)
            ->firstOrFail();
    }

    /**
     * Menentukan kategori yang boleh digunakan cabang.
     */
    private function getCategories(int $branchId)
    {
        return Category::where('branch_id', $branchId)
            ->where('status', 'Aktif')
            ->orderBy('category_name')
            ->get();
    }

    /**
     * Menampilkan daftar produk.
     */
    public function index(Request $request)
    {
        $branchId = $this->getBranchId();

        $query = Product::with(['category', 'branch'])
            ->where('branch_id', $branchId);

        // Pencarian produk.
        $query->when($request->search, function ($q, $search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('sku', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%");
            });
        });

        // Filter kategori.
        if ($request->filled('category_id')) {
            $query->whereHas('category', function ($categoryQuery) use (
                $request,
                $branchId
            ) {
                $categoryQuery
                    ->where('id', $request->category_id)
                    ->where('branch_id', $branchId);
            });
        }

        $products = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('owner.products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk.
     */
    public function create()
    {
        $branchId = $this->getBranchId();

        $categories = $this->getCategories($branchId);

        return view('owner.products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        $branchId = $this->getBranchId();

        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('branch_id', $branchId)
                    ->where('status', 'Aktif'),
            ],

            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')
                    ->where('branch_id', $branchId),
            ],

            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'capital_price' => 'required|numeric|min:0',
            'wholesale_price' => 'required|numeric|min:0',
            'retail_price' => 'required|numeric|min:0',
            'initial_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        // Cabang ditentukan dari akun/session.
        $validated['branch_id'] = $branchId;

        // Stok awal menjadi stok saat ini.
        $validated['current_stock'] = $validated['initial_stock'];

        Product::create($validated);

        return redirect()
            ->route('owner.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit(Product $product)
    {
        $branchId = $this->getBranchId();

        $product = $this->getAuthorizedProduct($product, $branchId);

        $categories = $this->getCategories($branchId);

        return view('owner.products.edit', compact(
            'product',
            'categories'
        ));
    }

    /**
     * Memperbarui produk.
     */
    public function update(Request $request, Product $product)
    {
        $branchId = $this->getBranchId();

        $product = $this->getAuthorizedProduct($product, $branchId);

        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('branch_id', $branchId)
                    ->where('status', 'Aktif'),
            ],

            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')
                    ->where('branch_id', $branchId)
                    ->ignore($product->id),
            ],

            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'capital_price' => 'required|numeric|min:0',
            'wholesale_price' => 'required|numeric|min:0',
            'retail_price' => 'required|numeric|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        // branch_id dan current_stock tidak diubah dari request.
        $product->update($validated);

        return redirect()
            ->route('owner.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(Product $product)
    {
        $branchId = $this->getBranchId();

        $product = $this->getAuthorizedProduct($product, $branchId);

        $product->delete();

        return redirect()
            ->route('owner.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
