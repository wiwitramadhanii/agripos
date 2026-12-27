<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    // Menampilkan daftar cabang
    public function index()
    {
        $branches = Branch::latest()->get();

        return view('owner.branches.index', compact('branches'));
    }

    // Menyimpan data cabang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_code' => 'required|string|max:20|unique:branches,branch_code',
            'branch_name' => 'required|string|max:100',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Branch::create($validated);

        return redirect()
            ->route('owner.branches.index')
            ->with('success', 'Data cabang berhasil ditambahkan.');
    }

    // Menampilkan detail cabang
    public function show(Branch $branch)
    {
        return view('owner.branches.show', compact('branch'));
    }

    // Memperbarui data cabang
    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'branch_code' => 'required|string|max:20|unique:branches,branch_code,' . $branch->id,
            'branch_name' => 'required|string|max:100',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $branch->update($validated);

        return redirect()
            ->route('owner.branches.index')
            ->with('success', 'Data cabang berhasil diperbarui.');
    }

    // Menghapus data cabang
    public function destroy(Branch $branch)
    {
        $branch->delete();

        return redirect()
            ->route('owner.branches.index')
            ->with('success', 'Data cabang berhasil dihapus.');
    }

    public function create() {
        return view('owner.branches.create');
    }

    public function edit(Branch $branch) {
        return view('owner.branches.edit', compact('branch'));
    }
}
