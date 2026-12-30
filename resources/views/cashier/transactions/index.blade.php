@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Riwayat Transaksi</h4>
                <p class="text-muted mb-0">
                    Daftar seluruh transaksi penjualan
                </p>
            </div>
        </div>

        {{-- Filter --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <form action="{{ route('cashier.transactions.index') }}" method="GET">

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label">Cari Transaksi</label>
                            <input type="text" name="search" class="form-control"
                                placeholder="Nomor invoice / pelanggan" value="{{ request('search') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Tanggal Awal</label>
                            <input type="date" name="start_date" class="form-control"
                                value="{{ request('start_date') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Metode Pembayaran</label>

                            <select name="payment_method" class="form-select">
                                <option value="">Semua Metode</option>

                                <option value="tunai" {{ request('payment_method') == 'tunai' ? 'selected' : '' }}>
                                    Tunai
                                </option>

                                <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>
                                    Transfer
                                </option>

                                <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>
                                    QRIS
                                </option>

                                <option value="kredit" {{ request('payment_method') == 'kredit' ? 'selected' : '' }}>
                                    Kredit
                                </option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Status Pembayaran</label>

                            <select name="payment_status" class="form-select">
                                <option value="">Semua Status</option>

                                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>
                                    Lunas
                                </option>

                                <option value="partial" {{ request('payment_status') == 'partial' ? 'selected' : '' }}>
                                    Sebagian
                                </option>

                                <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>
                                    Belum Lunas
                                </option>
                            </select>
                        </div>


                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>

                    </div>

                    <div class="mt-3">
                        <a href="{{ route('cashier.transactions.index') }}" class="btn btn-sm btn-outline-secondary">
                            Reset Filter
                        </a>
                    </div>

                </form>

            </div>
        </div>

        {{-- Tabel Transaksi --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">Data Transaksi</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($transactions as $index => $transaction)
                                <tr>
                                    <td>
                                        {{ $transactions->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $transaction->invoice_number }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $transaction->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td>
                                        {{ $transaction->customer_name ?: 'Pelanggan Umum' }}
                                    </td>

                                    <td>
                                        {{ $transaction->user->name ?? '-' }}
                                    </td>

                                    <td class="fw-semibold">
                                        Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ strtoupper($transaction->payment_method) }}
                                    </td>


                                    <td>
                                        @if ($transaction->payment_status == 'paid')
                                            <span class="payment-badge payment-paid">
                                                <i class="fa-solid fa-circle-check"></i>
                                                Lunas
                                            </span>
                                        @elseif($transaction->payment_status == 'partial')
                                            <span class="payment-badge payment-partial">
                                                <i class="fa-solid fa-circle-half-stroke"></i>
                                                Sebagian
                                            </span>
                                        @else
                                            <span class="payment-badge payment-unpaid">
                                                <i class="fa-solid fa-clock"></i>
                                                Belum Lunas
                                            </span>
                                        @endif
                                    </td>



                                    <td>
                                        <a href="{{ route('cashier.transactions.show', $transaction->id) }}"
                                            class="btn-detail-transaction">
                                            <i class="fa-solid fa-eye"></i>
                                            {{-- <span>Detail</span> --}}
                                        </a>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fa fa-folder-open fa-2x text-muted mb-2"></i>
                                        <p class="mb-0 text-muted">
                                            Belum ada transaksi.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $transactions->links() }}
                </div>

            </div>
        </div>

    </div>

    <style>
        .payment-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .payment-badge i {
            font-size: 12px;
        }

        .payment-paid {
            background: #e8f8f0;
            color: #15803d;
            border-color: #bbf7d0;
        }

        .payment-partial {
            background: #fff7e6;
            color: #b7791f;
            border-color: #f6d88b;
        }

        .payment-unpaid {
            background: #fff1f2;
            color: #e11d48;
            border-color: #fecdd3;
        }

        .payment-badge:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
        }


        .btn-detail-transaction {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 7px 14px;
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-detail-transaction i {
            font-size: 13px;
        }

        .btn-detail-transaction:hover {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
        }

        .btn-detail-transaction:active {
            transform: scale(0.97);
        }
    </style>
@endsection
