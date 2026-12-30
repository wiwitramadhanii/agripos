<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Mendapatkan branch_id berdasarkan pengguna yang login.
     */
    private function getBranchId(): int
    {
        $user = auth()->user();

        // Hanya owner dan admin yang dapat mengelola kategori.
        if (!$user->isOwner() && !$user->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses mengelola kategori.');
        }

        // Owner menggunakan cabang yang dipilih.
        if ($user->isOwner()) {
            $branchId = session('active_branch');

            if (!$branchId) {
                abort(403, 'Silakan pilih cabang terlebih dahulu.');
            }
        } else {
            // Admin hanya menggunakan cabangnya sendiri.
            $branchId = $user->branch_id;

            if (!$branchId) {
                abort(403, 'Akun admin belum memiliki cabang.');
            }
        }

        // Pastikan cabang tersedia dan aktif.
        $branch = Branch::where('id', $branchId)
            ->where('status', 'aktif')
            ->first();

        if (!$branch) {
            abort(403, 'Cabang tidak ditemukan atau tidak aktif.');
        }

        return (int) $branchId;
    }

    /**
     * Memastikan kategori berasal dari cabang pengguna.
     */
    private function getAuthorizedCategory(
        Category $category,
        int $branchId
    ): Category {
        return Category::where('id', $category->id)
            ->where('branch_id', $branchId)
            ->firstOrFail();
    }

    // Menampilkan daftar kategori.
    public function index()
    {
        $branchId = $this->getBranchId();

        $categories = Category::where('branch_id', $branchId)
            ->latest()
            ->get();

        return view('owner.categories.index', compact('categories'));
    }

    // Menampilkan form tambah kategori.
    public function create()
    {
        $this->getBranchId();

        return view('owner.categories.create');
    }

    // Menyimpan kategori baru.
    public function store(Request $request)
    {
        $branchId = $this->getBranchId();

        $validated = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'category_name')
                    ->where('branch_id', $branchId),
            ],
            'description' => 'nullable|string',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        // Membuat kode kategori berdasarkan cabang.
        $lastCategory = Category::where('branch_id', $branchId)
            ->orderByDesc('id')
            ->first();

        $number = $lastCategory
            ? ((int) substr($lastCategory->category_code, 4)) + 1
            : 1;

        $categoryCode = 'KTG-' . str_pad($number, 3, '0', STR_PAD_LEFT);

        Category::create([
            'category_code' => $categoryCode,
            'branch_id' => $branchId,
            'category_name' => $validated['category_name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('owner.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Menampilkan form edit kategori.
    public function edit(Category $category)
    {
        $branchId = $this->getBranchId();

        $category = $this->getAuthorizedCategory($category, $branchId);

        return view('owner.categories.edit', compact('category'));
    }

    // Memperbarui kategori.
    public function update(Request $request, Category $category)
    {
        $branchId = $this->getBranchId();

        $category = $this->getAuthorizedCategory($category, $branchId);

        $validated = $request->validate([
            'category_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'category_name')
                    ->where('branch_id', $branchId)
                    ->ignore($category->id),
            ],
            'description' => 'nullable|string',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $category->update([
            'category_name' => $validated['category_name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('owner.categories.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    // Menghapus kategori.
    public function destroy(Category $category)
    {
        $branchId = $this->getBranchId();

        $category = $this->getAuthorizedCategory($category, $branchId);

        $category->delete();

        return redirect()
            ->route('owner.categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
