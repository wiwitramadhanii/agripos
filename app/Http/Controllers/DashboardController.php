<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard utama Owner.
     * Menampilkan ringkasan seluruh cabang.
     */
    public function index()
    {
        $user = auth()->user();

        abort_unless($user && $user->isOwner(), 403, 'Akses hanya untuk Owner.');

        $branches = Branch::with([
            'admins' => function ($query) {
                $query->select('id', 'branch_id', 'employee_id', 'name', 'username', 'role', 'is_active')->orderBy('name');
            },
        ])
            ->orderBy('branch_name')
            ->get();

        $totalAktif = Branch::where('status', 'aktif')->count();

        $totalNonaktif = Branch::where('status', 'nonaktif')->count();

        // Ringkasan penjualan seluruh cabang.
        $salesSummary = Branch::query()->leftJoin('sales', 'sales.branch_id', '=', 'branches.id')->select('branches.id', 'branches.branch_name', DB::raw('COALESCE(SUM(sales.total), 0) AS total_omzet'), DB::raw('COUNT(sales.id) AS total_transaksi'))->groupBy('branches.id', 'branches.branch_name')->orderBy('branches.branch_name')->get();

        // Stok menipis seluruh cabang.
        $lowStockProducts = Product::with(['branch:id,branch_name'])
            ->whereNotNull('branch_id')
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->orderBy('branch_id')
            ->orderBy('product_name')
            ->get();

        return view('owner.dashboard', compact('branches', 'totalAktif', 'totalNonaktif', 'salesSummary', 'lowStockProducts'));
    }

    /**
     * Dashboard operasional Admin.
     *
     * Owner:
     * - Bisa memilih semua cabang.
     * - Bisa memilih satu cabang.
     *
     * Admin:
     * - Hanya bisa melihat cabangnya sendiri.
     */
    public function admin()
    {
        $user = auth()->user();

        abort_unless($user && ($user->isOwner() || $user->isAdmin()), 403, 'Anda tidak memiliki akses ke dashboard admin.');

        $isOwner = $user->isOwner();
        $isAllBranches = false;

        if ($isOwner) {
            $branchId = session('active_branch');

            if (!$branchId) {
                return redirect()->route('owner.dashboard')->with('error', 'Silakan pilih cabang terlebih dahulu.');
            }

            // Periksa apakah Owner memilih Semua Cabang.
            if ($branchId === 'all') {
                $isAllBranches = true;
                $branch = null;
                $branchLabel = 'Semua Cabang';
            } else {
                $branch = Branch::where('id', $branchId)->where('status', 'aktif')->first();

                if (!$branch) {
                    session()->forget(['active_branch', 'active_branch_name']);

                    return redirect()->route('owner.dashboard')->with('error', 'Cabang tidak ditemukan atau tidak aktif.');
                }

                $branchLabel = $branch->branch_name;
            }
        } else {
            // Admin hanya menggunakan cabangnya sendiri.
            $branchId = $user->branch_id;

            if (!$branchId) {
                abort(403, 'Akun admin belum terhubung dengan cabang.');
            }

            $branch = Branch::where('id', $branchId)->where('status', 'aktif')->first();

            if (!$branch) {
                abort(403, 'Cabang tidak ditemukan atau tidak aktif.');
            }

            $branchLabel = $branch->branch_name;
        }

        // Daftar cabang aktif untuk dropdown Owner.
        $branches = $isOwner ? Branch::where('status', 'aktif')->orderBy('branch_name')->get() : collect();

        // ID cabang yang boleh dihitung.
        if ($isAllBranches) {
            $branchIds = $branches->pluck('id')->toArray();
        } else {
            $branchIds = [$branchId];
        }

        $today = Carbon::today();

        /*
         * 1. OMZET HARI INI
         *
         * Menggunakan sales.total.
         * Semua status pembayaran dihitung:
         * paid, partial, dan unpaid.
         */
        $revenueQuery = Sale::whereDate('created_at', $today);

        $todayRevenue = $revenueQuery->whereIn('branch_id', $branchIds)->sum('total');

        /*
         * 2. HPP HARI INI
         *
         * Menggunakan capital_price pada sale_items.
         * Jika 0, gunakan capital_price produk.
         */
        $costQuery = SaleItem::query()->join('sales', 'sales.id', '=', 'sale_items.sale_id')->leftJoin('products', 'products.id', '=', 'sale_items.product_id')->whereDate('sales.created_at', $today)->whereIn('sales.branch_id', $branchIds);

        $todayCost = $costQuery->sum(
            DB::raw(
                'sale_items.qty * CASE
                    WHEN sale_items.capital_price > 0
                    THEN sale_items.capital_price
                    ELSE COALESCE(products.capital_price, 0)
                END',
            ),
        );

        /*
         * 3. LABA KOTOR HARI INI
         */
        $todayGrossProfit = $todayRevenue - $todayCost;

        /*
         * 4. TOTAL SISA PIUTANG
         *
         * Menghitung transaksi partial dan unpaid.
         */
        $totalReceivables = Sale::whereIn('branch_id', $branchIds)
            ->whereIn('payment_status', ['partial', 'unpaid'])
            ->sum('remaining_amount');

        /*
         * 5. PRODUK STOK MENIPIS
         */
        $lowStockProducts = Product::whereIn('branch_id', $branchIds)->whereColumn('current_stock', '<=', 'minimum_stock')->count();

        return view('admin.dashboard', compact('branch', 'branchLabel', 'branches', 'todayRevenue', 'todayCost', 'todayGrossProfit', 'totalReceivables', 'lowStockProducts'));
    }

    /**
     * Owner memilih atau mengganti cabang.
     *
     * Jika memilih Semua Cabang:
     * kembali ke Dashboard Owner.
     *
     * Jika memilih satu cabang:
     * masuk ke Dashboard Admin.
     */
    public function switchBranch(Request $request)
    {
        $user = auth()->user();

        abort_unless($user && $user->isOwner(), 403, 'Akses hanya untuk Owner.');

        $selectedBranch = $request->input('branch_id');

        // PILIH SEMUA CABANG
        if ($selectedBranch === 'all') {
            session()->put('active_branch', 'all');
            session()->put('active_branch_name', 'Semua Cabang');

            return redirect()->route('owner.dashboard')->with('success', 'Menampilkan ringkasan seluruh cabang.');
        }

        // PILIH SATU CABANG
        $validated = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
        ]);

        $branch = Branch::where('id', $validated['branch_id'])->where('status', 'aktif')->first();

        if (!$branch) {
            return back()->with('error', 'Cabang tidak ditemukan atau tidak aktif.');
        }

        session()->put('active_branch', $branch->id);
        session()->put('active_branch_name', $branch->branch_name);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Berhasil berpindah ke cabang ' . $branch->branch_name);
    }
}
