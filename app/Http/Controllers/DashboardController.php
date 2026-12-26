<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Dashboard Owner
    public function owner()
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

    // Dashboard Admin
    public function admin()
    {
        $branches = Branch::where('status', 'aktif')
            ->orderBy('branch_name', 'asc')
            ->get();
        
        $totalAktif = Branch::where('status', 'aktif')->count();

        $totalNonaktif = Branch::where('status', 'nonaktif')->count();

        return view('admin.dashboard', compact(
            'branches',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    // Dashboard Kasir
    public function kasir()
    {
        $branches = Branch::where('status', 'aktif')
            ->orderBy('branch_name', 'asc')
            ->get();

        $totalAktif = Branch::where('status', 'aktif')->count();

        $totalNonaktif = Branch::where('status', 'nonaktif')->count();

        return view('kasir.dashboard', compact(
            'branches',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    // Dashboard utama / daftar cabang
    public function index()
    {
        $branches = Branch::where('status', 'aktif')
            ->orderBy('branch_name', 'asc')
            ->get();

        $totalAktif = Branch::where('status', 'aktif')->count();

        $totalNonaktif = Branch::where('status', 'nonaktif')->count();

        return view('dashboard.index', compact(
            'branches',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    // Memilih cabang
    public function selectBranch(Request $request)
{
    $request->validate([
        'branch_id' => 'required|exists:branches,id'
    ]);

    $branch = Branch::where('id', $request->branch_id)
        ->where('status', 'aktif')
        ->firstOrFail();

    session([
        'active_branch' => $branch->id
    ]);

    return redirect()->route('dashboard')
        ->with('success', 'Cabang berhasil dipilih.');
}
}

