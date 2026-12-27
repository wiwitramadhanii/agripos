<?php

namespace App\Http\Controllers;

use App\Models\AppUser;
use App\Models\Branch;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    /**
     * Menampilkan daftar karyawan (admin dan kasir).
     */
    public function index(Request $request)
    {
        $baseQuery = AppUser::whereIn('role', ['admin', 'kasir']);

        $totalKaryawan = (clone $baseQuery)->count();
        $totalAdmin = (clone $baseQuery)->where('role', 'admin')->count();
        $totalKasir = (clone $baseQuery)->where('role', 'kasir')->count();

        $query = AppUser::with('branch')
            ->whereIn('role', ['admin', 'kasir']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('employee_id', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        $karyawans = $query
            ->latest()
            ->paginate()
            ->withQueryString();

        return view('owner.employee.index', compact('karyawans', 'totalKaryawan', 'totalAdmin', 'totalKasir'));
    }

    /**
     * Menampilkan form tambah karyawan.
     */
    public function create()
    {
        $branches = Branch::orderBy('branch_name')->get();

        return view('owner.employee.create', compact('branches'));
    }

    /**
     * Menyimpan karyawan baru.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'employee_id' => 'required|string|max:50|unique:users,employee_id',
        'role' => 'required|in:admin,kasir',
        'branch_id' => 'required|exists:branches,id',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $validated['password'] = Hash::make($validated['password']);

    AppUser::create($validated);

    return redirect()
        ->route('owner.employee.index')
        ->with('success', 'Karyawan berhasil ditambahkan.');
}

    /**
     * Menampilkan detail karyawan.
     */
    // public function show(string $id)
    // {
    //     $karyawan = AppUser::whereIn('role', ['admin', 'kasir'])
    //         ->with('branch')
    //         ->findOrFail($id);

    //     return view('owner.employee.show', compact('karyawan'));
    // }

    /**
     * Menampilkan form edit karyawan.
     */
    public function edit(string $id)
    {
        $karyawan = AppUser::whereIn('role', ['admin', 'kasir'])
            ->findOrFail($id);

        $branches = \App\Models\Branch::all();

        return view('owner.employee.edit', compact('karyawan', 'branches'));
    }

    /**
     * Memperbarui data karyawan.
     */
    public function update(Request $request, string $id)
{
    $karyawan = AppUser::whereIn('role', ['admin', 'kasir'])
        ->findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:150',
        'employee_id' => 'required|string|max:30|unique:app_users,employee_id,' . $id,
        'branch_id' => 'required|exists:branches,id',
        'role' => 'required|in:admin,kasir',
        'is_active' => 'required|boolean',
        'password' => 'nullable|string|min:8|confirmed',
    ]);

    if (empty($validated['password'])) {
        unset($validated['password']);
    } else {
        $validated['password'] = Hash::make($validated['password']);
    }

    $karyawan->update($validated);

    return redirect()
        ->route('owner.employee.index')
        ->with('success', 'Data karyawan berhasil diperbarui.');
}

    /**
     * Menghapus karyawan.
     */
    public function destroy(string $id)
    {
        $karyawan = AppUser::whereIn('role', ['admin', 'kasir'])
            ->findOrFail($id);

        $karyawan->delete();

        return redirect()
            ->route('owner.employee.index')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }

    /**
     * Mengubah status aktif/nonaktif karyawan.
     */
    public function toggleStatus(string $id)
    {
        $karyawan = AppUser::whereIn('role', ['admin', 'kasir'])
            ->findOrFail($id);

        $karyawan->update([
            'is_active' => !$karyawan->is_active,
        ]);

        return back()->with(
            'success',
            'Status karyawan berhasil diperbarui.'
        );
    }
}
