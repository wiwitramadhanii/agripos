<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionHistoryController extends Controller
{
    
public function index(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'search' => 'nullable|string|max:100',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'payment_method' => 'nullable|in:tunai,transfer,qris,kredit',
        'payment_status' => 'nullable|in:paid,partial,unpaid',
    ]);

    $query = Sale::with(['user', 'items', 'payments']);

    // Pembatasan berdasarkan cabang
    if ($user->role !== 'owner') {
        $query->where('branch_id', $user->branch_id);
    }

    // Pencarian invoice dan nama pelanggan
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('invoice_number', 'like', "%{$search}%")
              ->orWhere('customer_name', 'like', "%{$search}%");
        });
    }

    // Filter tanggal awal
    if ($request->filled('start_date')) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }

    // Filter tanggal akhir
    if ($request->filled('end_date')) {
        $query->whereDate('created_at', '<=', $request->end_date);
    }

    // Filter metode pembayaran
    if ($request->filled('payment_method')) {
        $query->where('payment_method', $request->payment_method);
    }

    // Filter status pembayaran
    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    // Urutkan transaksi terbaru
    $transactions = $query
        ->orderByDesc('created_at')
        ->paginate(15)
        ->withQueryString();

    return view('cashier.transactions.index', compact(
        'transactions'
    ));
}

    public function show($id)
    {
        $user = Auth::user();

        $query = Sale::with([
            'user',
            'items',
            'payments'
        ]);

        if ($user->role !== 'owner') {
            $query->where('branch_id', $user->branch_id);
        }

        $transaction = $query->findOrFail($id);

        return view('cashier.transactions.show', compact(
            'transaction'
        ));
    }

    public function receipt($id)
    {
        $user = Auth::user();

        $query = Sale::with([
            'user',
            'items',
            'payments'
        ]);

        if ($user->role !== 'owner') {
            $query->where('branch_id', $user->branch_id);
        }

        $transaction = $query->findOrFail($id);

        return view('cashier.transactions.receipt', compact(
            'transaction'
        ));
    }
}
