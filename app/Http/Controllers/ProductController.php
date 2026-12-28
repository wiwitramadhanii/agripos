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
        $products = Product::with('category')->when($request->search, function ($query, $search) 
        {
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                  ->orWhere('product_name', 'like', "%{$search}%");
            });
        })
        ->when($request->category_id, function ($query, $categoryId) 
        {
            $query->where('category_id', $categoryId);
        })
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
        $validated = $request->validate([
            'category_id' => [
                'required',
                'exists:categories,id',
            ],
            'sku' => [
                'required',
                'string',
                'max:50',
                'unique:products,sku',
            ],
            'product_name' => [
                'required',
                'string',
                'max:255',
            ],
            'unit' => [
                'required',
                'string',
                'max:50',
            ],
            'capital_price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'wholesale_price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'retail_price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'initial_stock' => [
                'required',
                'integer',
                'min:0',
            ],
            'minimum_stock' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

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
