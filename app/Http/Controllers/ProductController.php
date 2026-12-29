<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Product::with('category', 'branch');

        // Filter berdasarkan cabang aktif
        if ($user->role === 'owner') {

            $activeBranch = session('active_branch');

            if ($activeBranch) {
                $query->where('branch_id', $activeBranch);
            } else {
                // Jika belum memilih cabang, jangan tampilkan produk
                $query->whereRaw('1 = 0');
            }

        } else {
            // Admin hanya melihat produk cabangnya sendiri
            $query->where('branch_id', $user->branch_id);
        }

        // Pencarian
        $query->when($request->search, function ($q, $search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('sku', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%");
            });
        });

        // Filter kategori
        $query->when($request->category_id, function ($q, $categoryId) {
            $q->where('category_id', $categoryId);
        });

        $products = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('owner.products.index', compact('products'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $categories = Category::where('status', 'Aktif')
            ->orderBy('category_name')
            ->get();

        return view('owner.products.create', compact('categories'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:50|unique:products,sku',
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'capital_price' => 'required|numeric|min:0',
            'wholesale_price' => 'required|numeric|min:0',
            'retail_price' => 'required|numeric|min:0',
            'initial_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        // Menentukan cabang berdasarkan pengguna login
        if ($user->role === 'owner') {
            $validated['branch_id'] = $request->validate([
                'branch_id' => 'required|exists:branches,id',
            ])['branch_id'];
        } else {
            $validated['branch_id'] = $user->branch_id;
        }

        // Stok awal menjadi stok saat ini
        $validated['current_stock'] = $validated['initial_stock'];

        Product::create($validated);

        return redirect()
            ->route('owner.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan form edit produk
    public function edit(Product $product)
    {
        $categories = Category::orderBy('category_name')->get();

        return view('owner.products.edit', compact(
            'product',
            'categories'
        ));
    }

    // Memperbarui produk
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => ['required','string','max:50',Rule::unique('products', 'sku')->ignore($product->id),],
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'capital_price' => 'required|numeric|min:0',
            'wholesale_price' => 'required|numeric|min:0',
            'retail_price' => 'required|numeric|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);
        $product->update($validated);
        
        return redirect()->route('owner.products.index')->with('success', 'Produk berhasil diperbarui!');
    }


    // Menghapus produk
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('owner.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
