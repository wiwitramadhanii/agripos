<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalePayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CashierController extends Controller
{
    /**
     * Memastikan pengguna memiliki akses ke kasir.
     */
    private function authorizeCashier()
    {
        $user = auth()->user();

        abort_unless($user, 403);

        abort_unless($user->is_active, 403);

        abort_unless(
            in_array($user->role, ['owner', 'admin', 'kasir']),
            403
        );

        if ($user->role !== 'owner') {
            abort_unless($user->branch_id, 403);
        }

        return $user;
    }

    /**
     * Mengambil ID cabang aktif berdasarkan role.
     */
    private function getActiveBranchId($user)
    {
        return $user->role === 'owner'
            ? session('active_branch')
            : $user->branch_id;
    }

    /**
     * Menampilkan halaman kasir.
     */
    public function index()
    {
        $user = $this->authorizeCashier();

        $branchId = $this->getActiveBranchId($user);

        if (!$branchId) {
            return redirect()
                ->route('owner.dashboard')
                ->with('error', 'Silakan pilih cabang terlebih dahulu.');
        }

        $branch = Branch::where('id', $branchId)
            ->where('status', 'aktif')
            ->firstOrFail();

        return view('cashier.index', compact('branchId', 'branch'));
    }

    /**
     * Mencari produk berdasarkan nama atau SKU.
     */
    public function searchProducts(Request $request)
    {
        $user = $this->authorizeCashier();

        $branchId = $this->getActiveBranchId($user);

        if (!$branchId) {
            return response()->json([]);
        }

        $query = Product::where('branch_id', $branchId)
            ->where('current_stock', '>', 0);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query
            ->orderBy('product_name')
            ->get();

        return response()->json($products);
    }

    /**
     * Memproses transaksi penjualan.
     */
    public function checkout(Request $request)
    {
        $user = $this->authorizeCashier();

        // Tentukan cabang aktif.
        $branchId = $this->getActiveBranchId($user);

        if (!$branchId) {
            return back()
                ->withInput()
                ->withErrors([
                    'checkout' => 'Silakan pilih cabang aktif terlebih dahulu.'
                ]);
        }

        // Pastikan cabang masih aktif.
        $branch = Branch::where('id', $branchId)
            ->where('status', 'aktif')
            ->first();

        if (!$branch) {
            return back()
                ->withInput()
                ->withErrors([
                    'checkout' => 'Cabang tidak ditemukan atau tidak aktif.'
                ]);
        }

        $validated = $request->validate([
            'items' => [
                'required',
                'array',
                'min:1'
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'distinct'
            ],

            'items.*.qty' => [
                'required',
                'integer',
                'min:1'
            ],

            'payment_method' => [
                'required',
                'in:tunai,transfer,qris,kredit'
            ],

            'amount_received' => [
                'required',
                'numeric',
                'min:0'
            ],

            'customer_name' => [
                'nullable',
                'string',
                'max:150'
            ],

            'due_date' => [
                'nullable',
                'date',
                'after_or_equal:today'
            ],
        ]);

        $paymentMethod = $validated['payment_method'];

        $amountReceived = round(
            (float) $validated['amount_received'],
            2
        );

        /*
         * Validasi pembayaran kredit.
         */
        if ($paymentMethod === 'kredit') {
            if (empty($validated['customer_name'])) {
                throw ValidationException::withMessages([
                    'customer_name' =>
                        'Nama pelanggan wajib diisi untuk transaksi kredit.'
                ]);
            }

            if (empty($validated['due_date'])) {
                throw ValidationException::withMessages([
                    'due_date' =>
                        'Tanggal jatuh tempo wajib diisi.'
                ]);
            }
        }

        /*
         * Semua metode selain kredit wajib memiliki pembayaran.
         */
        if ($paymentMethod !== 'kredit' && $amountReceived <= 0) {
            throw ValidationException::withMessages([
                'amount_received' =>
                    'Nominal pembayaran harus lebih dari nol.'
            ]);
        }

        try {
            $sale = DB::transaction(function () use (
                $validated,
                $user,
                $branchId,
                $paymentMethod,
                $amountReceived
            ) {
                $items = [];

                $subtotal = 0;

                /*
                 * 1. AMBIL PRODUK DAN KUNCI STOK.
                 */
                foreach ($validated['items'] as $item) {
                    $product = Product::where('id', $item['product_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Produk harus berasal dari cabang aktif.
                    if ((int) $product->branch_id !== (int) $branchId) {
                        throw new \RuntimeException(
                            'Produk bukan milik cabang yang sedang aktif.'
                        );
                    }

                    // Validasi stok.
                    $qty = (int) $item['qty'];

                    if ((int) $product->current_stock < $qty) {
                        throw new \RuntimeException(
                            "Stok {$product->product_name} tidak mencukupi. " .
                            "Stok tersedia: {$product->current_stock}."
                        );
                    }

                    // Harga jual dan modal diambil dari database.
                    $price = (float) $product->retail_price;

                    $capitalPrice = (float) $product->capital_price;

                    $lineTotal = round($price * $qty, 2);

                    $subtotal += $lineTotal;

                    // Simpan data setiap item untuk proses berikutnya.
                    $items[] = [
                        'product' => $product,
                        'qty' => $qty,
                        'price' => $price,
                        'capital_price' => $capitalPrice,
                        'subtotal' => $lineTotal,
                    ];
                }

                $subtotal = round($subtotal, 2);

                // Belum menerapkan diskon.
                $discount = 0;

                $total = round($subtotal - $discount, 2);

                /*
                 * 2. VALIDASI PEMBAYARAN.
                 */

                // Transfer dan QRIS harus sesuai total transaksi.
                if (
                    in_array($paymentMethod, ['transfer', 'qris']) &&
                    round($amountReceived, 2) !== round($total, 2)
                ) {
                    throw new \RuntimeException(
                        'Pembayaran transfer atau QRIS harus sama dengan total transaksi.'
                    );
                }

                // Uang tunai tidak boleh kurang dari total.
                if (
                    $paymentMethod === 'tunai' &&
                    $amountReceived < $total
                ) {
                    throw new \RuntimeException(
                        'Uang pembayaran belum mencukupi.'
                    );
                }

                // Pembayaran awal kredit tidak boleh melebihi total.
                if (
                    $paymentMethod === 'kredit' &&
                    $amountReceived > $total
                ) {
                    throw new \RuntimeException(
                        'Pembayaran awal kredit tidak boleh melebihi total transaksi.'
                    );
                }

                /*
                 * 3. HITUNG PEMBAYARAN.
                 */
                $paidAmount = $paymentMethod === 'kredit'
                    ? $amountReceived
                    : $total;

                $remaining = round($total - $paidAmount, 2);

                $change = $paymentMethod === 'tunai'
                    ? round($amountReceived - $total, 2)
                    : 0;

                $status = $remaining <= 0
                    ? 'paid'
                    : ($paidAmount > 0 ? 'partial' : 'unpaid');

                /*
                 * 4. SIMPAN TRANSAKSI UTAMA.
                 */
                $sale = Sale::create([
                    'invoice_number' =>
                        'AGR-' . now()->format('YmdHis') . '-' .
                        Str::upper(Str::random(5)),

                    'branch_id' => $branchId,

                    'user_id' => $user->id,

                    'customer_name' =>
                        $validated['customer_name'] ?? null,

                    'subtotal' => $subtotal,

                    'discount' => $discount,

                    'total' => $total,

                    'payment_method' => $paymentMethod,

                    'paid_amount' => $paidAmount,

                    'change_amount' => $change,

                    'remaining_amount' => $remaining,

                    'due_date' => $paymentMethod === 'kredit'
                        ? $validated['due_date']
                        : null,

                    'payment_status' => $status,
                ]);

                /*
                 * 5. SIMPAN DETAIL TRANSAKSI DAN KURANGI STOK.
                 */
                foreach ($items as $item) {
                    $product = $item['product'];

                    SaleItem::create([
                        'sale_id' => $sale->id,

                        'product_id' => $product->id,

                        'sku' => $product->sku,

                        'product_name' => $product->product_name,

                        'unit' => $product->unit,

                        'price' => $item['price'],

                        'capital_price' => $item['capital_price'],

                        'qty' => $item['qty'],

                        'subtotal' => $item['subtotal'],
                    ]);

                    $product->decrement(
                        'current_stock',
                        $item['qty']
                    );
                }

                /*
                 * 6. CATAT PEMBAYARAN PERTAMA.
                 */
                if ($paidAmount > 0) {
                    SalePayment::create([
                        'sale_id' => $sale->id,

                        'amount' => $paidAmount,

                        'payment_method' => $paymentMethod,

                        'paid_at' => now(),
                    ]);
                }

                return $sale;
            }, 3);

            return redirect()
                ->route('cashier.show', $sale->id)
                ->with('success', 'Transaksi berhasil disimpan.');

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'checkout' => $e->getMessage()
                ]);

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'checkout' =>
                        'Transaksi gagal diproses. Silakan periksa kembali data transaksi.'
                ]);
        }
    }

    /**
     * Menampilkan detail transaksi.
     */
    public function show($id)
    {
        $user = $this->authorizeCashier();

        $sale = Sale::with([
            'items',
            'payments',
            'user',
            'branch'
        ])->findOrFail($id);

        // Admin dan kasir hanya dapat melihat transaksi cabangnya.
        if ($user->role !== 'owner') {
            abort_unless(
                (int) $sale->branch_id === (int) $user->branch_id,
                403,
                'Anda tidak memiliki akses ke transaksi ini.'
            );
        }

        return view('cashier.show', compact('sale'));
    }

    /**
     * Buku piutang pelanggan.
     */
    public function receivables()
    {
        $user = $this->authorizeCashier();

        $query = Sale::with(['branch', 'user'])
            ->whereIn('payment_status', ['partial', 'unpaid'])
            ->where('remaining_amount', '>', 0);

        // Owner dapat melihat seluruh cabang.
        if ($user->role !== 'owner') {
            $query->where('branch_id', $user->branch_id);
        }

        $receivables = $query
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date')
            ->orderByDesc('created_at')
            ->paginate(15);

        // Pilihan transaksi pada form pembayaran.
        $unpaidSales = Sale::query()
            ->whereIn('payment_status', ['partial', 'unpaid'])
            ->where('remaining_amount', '>', 0);

        if ($user->role !== 'owner') {
            $unpaidSales->where('branch_id', $user->branch_id);
        }

        $unpaidSales = $unpaidSales
            ->orderByDesc('created_at')
            ->get([
                'id',
                'invoice_number',
                'customer_name',
                'total',
                'remaining_amount'
            ]);

        $selectedSaleId = request('sale_id');

        return view('cashier.receivables', compact(
            'receivables',
            'unpaidSales',
            'selectedSaleId'
        ));
    }

    /**
     * Menyimpan pembayaran piutang atau cicilan.
     */
    public function storeReceivablePayment(Request $request)
    {
        $user = $this->authorizeCashier();

        $validated = $request->validate([
            'sale_id' => [
                'required',
                'integer'
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0'
            ],

            'payment_method' => [
                'required',
                'in:tunai,transfer,qris'
            ],
        ], [
            'sale_id.required' =>
                'Pilih transaksi piutang terlebih dahulu.',

            'amount.required' =>
                'Nominal pembayaran wajib diisi.',

            'amount.gt' =>
                'Nominal pembayaran harus lebih dari nol.',

            'payment_method.required' =>
                'Pilih metode pembayaran.',
        ]);

        try {
            DB::transaction(function () use ($validated, $user) {
                // Kunci transaksi agar pembayaran bersamaan tidak melebihi piutang.
                $sale = Sale::where('id', $validated['sale_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                // Validasi akses cabang.
                if (
                    $user->role !== 'owner' &&
                    (int) $sale->branch_id !== (int) $user->branch_id
                ) {
                    throw new \RuntimeException(
                        'Anda tidak memiliki akses ke piutang cabang ini.'
                    );
                }

                if (
                    !in_array($sale->payment_status, ['partial', 'unpaid']) ||
                    (float) $sale->remaining_amount <= 0
                ) {
                    throw new \RuntimeException(
                        'Transaksi ini sudah lunas atau tidak memiliki sisa piutang.'
                    );
                }

                $amount = round((float) $validated['amount'], 2);

                $remaining = round(
                    (float) $sale->remaining_amount,
                    2
                );

                if ($amount > $remaining) {
                    throw new \RuntimeException(
                        'Nominal pembayaran melebihi sisa piutang sebesar Rp' .
                        number_format($remaining, 0, ',', '.') . '.'
                    );
                }

                // Catat pembayaran cicilan.
                SalePayment::create([
                    'sale_id' => $sale->id,

                    'amount' => $amount,

                    'payment_method' => $validated['payment_method'],

                    'paid_at' => now(),
                ]);

                // Perbarui saldo piutang.
                $newPaidAmount = round(
                    (float) $sale->paid_amount + $amount,
                    2
                );

                $newRemaining = round(
                    (float) $sale->total - $newPaidAmount,
                    2
                );

                $newRemaining = max(0, $newRemaining);

                $sale->update([
                    'paid_amount' => $newPaidAmount,

                    'remaining_amount' => $newRemaining,

                    'payment_status' => $newRemaining <= 0
                        ? 'paid'
                        : 'partial',
                ]);
            }, 3);

            return redirect()
                ->route('cashier.receivables')
                ->with('success', 'Pembayaran piutang berhasil dicatat.');

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'payment' => $e->getMessage()
                ]);

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'payment' =>
                        'Pembayaran gagal dicatat. Silakan coba kembali.'
                ]);
        }
    }

    /**
     * Menampilkan detail piutang.
     */
    public function showReceivable($id)
    {
        $user = $this->authorizeCashier();

        $sale = Sale::with([
            'items',
            'payments' => function ($query) {
                $query->orderBy('paid_at', 'asc')
                    ->orderBy('id', 'asc');
            },
            'user',
            'branch'
        ])->findOrFail($id);

        // Admin dan kasir hanya boleh melihat piutang cabangnya.
        if ($user->role !== 'owner') {
            abort_unless(
                (int) $sale->branch_id === (int) $user->branch_id,
                403,
                'Anda tidak memiliki akses ke piutang ini.'
            );
        }

        return view('cashier.receivable-detail', compact('sale'));
    }

    /**
     * Laporan piutang.
     */
    public function receivablesReport(Request $request)
    {
        $user = $this->authorizeCashier();

        $dateFrom = $request->input(
            'date_from',
            Carbon::now()->startOfMonth()->toDateString()
        );

        $dateTo = $request->input(
            'date_to',
            Carbon::now()->toDateString()
        );

        $validated = validator([
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'branch_id' => $request->input('branch_id'),
        ], [
            'date_from' => [
                'required',
                'date'
            ],

            'date_to' => [
                'required',
                'date',
                'after_or_equal:date_from'
            ],

            'branch_id' => [
                'nullable',
                'integer',
                'exists:branches,id'
            ],
        ])->validate();

        $dateFrom = $validated['date_from'];

        $dateTo = $validated['date_to'];

        $query = Sale::with(['branch', 'user'])
            ->withSum('payments as total_payments', 'amount')
            ->where('payment_method', 'kredit')
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo);

        if ($user->role === 'owner') {
            if (!empty($validated['branch_id'])) {
                $query->where('branch_id', $validated['branch_id']);
            }

            $branches = Branch::orderBy('branch_name')->get();

        } else {
            $query->where('branch_id', $user->branch_id);

            $branches = collect();
        }

        $allSales = (clone $query)->get();

        $summary = [
            'total_receivable' => $allSales->sum('total'),

            'total_paid' => $allSales->sum('paid_amount'),

            'remaining' => $allSales->sum('remaining_amount'),

            'overdue' => $allSales->filter(function ($sale) {
                return $sale->remaining_amount > 0
                    && $sale->due_date
                    && Carbon::parse($sale->due_date)->lt(Carbon::today());
            })->sum('remaining_amount'),
        ];

        $receivables = (clone $query)
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('cashier.receivables-report', compact(
            'receivables',
            'summary',
            'branches',
            'dateFrom',
            'dateTo'
        ));
    }
}
