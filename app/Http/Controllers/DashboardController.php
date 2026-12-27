<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Dashboard Utama Owner
    public function index()
    {
        $branches = Branch::where('status', 'aktif')
            ->orderBy('branch_name', 'asc')
            ->get();

        $totalAktif = Branch::where('status', 'aktif')->count();
        $totalNonaktif = Branch::where('status', 'nonaktif')->count();

        return view('owner.dashboard', compact(
            'branches',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    // Dashboard Admin berdasarkan cabang pilihan Owner
    public function admin()
    {
        $user = auth()->user();

        if ($user->role === 'owner') {

            $branchId = session('active_branch');
    
            if (!$branchId) {
                return redirect()->route('owner.dashboard')
                    ->with('error', 'Silakan pilih cabang terlebih dahulu.');
            }
    
        } else {
    
            // Jika Admin, gunakan cabang milik akun Admin
            $branchId = $user->branch_id;
    
        }

        $branch = Branch::where('id', $branchId)->where('status', 'aktif')->first();

        if (!$branch) {

            if ($user->role === 'owner') {
                session()->forget([
                    'active_branch',
                    'active_branch_name'
                ]);
    
                return redirect()->route('owner.dashboard')
                    ->with('error', 'Cabang tidak ditemukan atau tidak aktif.');
            }
    
            abort(403, 'Cabang tidak ditemukan atau tidak aktif.');
        }

        $branches = $user->role === 'owner'
        ? Branch::where('status', 'aktif')
            ->orderBy('branch_name')
            ->get()
        : collect();

        return view('admin.dashboard', compact('branch','branches'));
    }

    // Dashboard Kasir
    public function kasir()
    {
        $branchId = auth()->user()->branch_id;

        $branch = Branch::findOrFail($branchId);

        return view('kasir.dashboard', compact('branch'));
    }

    // Owner memilih atau mengganti cabang
    public function switchBranch(Request $request)
    {
        abort_unless(auth()->user()->role === 'owner', 403);
    
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
        ]);
    
        $branch = Branch::where('id', $request->branch_id)
            ->where('status', 'aktif')
            ->firstOrFail();
    
        session([
            'active_branch' => $branch->id,
            'active_branch_name' => $branch->branch_name,
        ]);
    
        return redirect()->route('admin.dashboard')
            ->with('success', 'Berhasil berpindah ke cabang ' . $branch->branch_name);
    }
}

