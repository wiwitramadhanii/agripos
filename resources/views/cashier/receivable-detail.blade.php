@extends('layouts.app')

@section('title', 'Detail Piutang')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Detail Piutang Pelanggan</h3>
                <p class="text-muted mb-0">
                    Invoice: {{ $sale->invoice_number }}
                </p>
            </div>

            <a href="{{ route('cashier.receivables') }}" class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left me-1"></i>
                Kembali ke Buku Piutang
            </a>
        </div>

        {{-- INFORMASI TRANSAKSI --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Informasi Transaksi</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <small class="text-muted">Pelanggan</small>
                        <div class="fw-semibold">
                            {{ $sale->customer_name ?: 'Pelanggan Umum' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Nomor Invoice</small>
                        <div class="fw-semibold">
                            {{ $sale->invoice_number }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Tanggal Transaksi</small>
                        <div class="fw-semibold">
                            {{ $sale->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    @if (auth()->user()->role === 'owner')
                        <div class="col-md-4">
                            <small class="text-muted">Cabang</small>
                            <div class="fw-semibold">
                                {{ $sale->branch->branch_name ??
                                    ($sale->branch->name ?? ($sale->branch_id ? 'Cabang #' . $sale->branch_id : '-')) }}
                            </div>
                        </div>
                    @endif

                    <div class="col-md-4">
                        <small class="text-muted">Petugas</small>
                        <div class="fw-semibold">
                            {{ $sale->user->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Jatuh Tempo</small>
                        <div class="fw-semibold">
                            {{ $sale->due_date ? \Carbon\Carbon::parse($sale->due_date)->format('d/m/Y') : '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RINGKASAN PIUTANG --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Awal Piutang</small>
                        <h4 class="fw-bold mt-2">
                            Rp{{ number_format($sale->total, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Total Dibayar</small>
                        <h4 class="fw-bold text-success mt-2">
                            Rp{{ number_format($sale->paid_amount, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Sisa Piutang</small>
                        <h4 class="fw-bold text-danger mt-2">
                            Rp{{ number_format($sale->remaining_amount, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATUS --}}

        <div class="card payment-status-card border-0 shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div class="d-flex align-items-center gap-3">
                    <div class="payment-status-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <div>
                        <h6 class="mb-1 fw-bold text-dark">
                            Status Pembayaran
                        </h6>
                        <div class="text-muted small">
                            Status terkini transaksi pelanggan.
                        </div>
                    </div>
                </div>

                @if ($sale->payment_status === 'paid')
                    <span class="payment-badge payment-paid">
                        <i class="fa-solid fa-circle-check"></i>
                        Lunas
                    </span>
                @elseif($sale->payment_status === 'partial')
                    <span class="payment-badge payment-partial">
                        <i class="fa-solid fa-circle-half-stroke"></i>
                        Sebagian
                    </span>
                @else
                    <span class="payment-badge payment-unpaid">
                        <i class="fa-solid fa-clock"></i>
                        Belum Dibayar
                    </span>
                @endif

            </div>
        </div>


        {{-- DETAIL BARANG --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Detail Barang Transaksi</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>SKU</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($sale->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->sku }}</td>
                                    <td class="text-center">
                                        {{ $item->qty }} {{ $item->unit }}
                                    </td>
                                    <td class="text-end">
                                        Rp{{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- RIWAYAT PEMBAYARAN --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="fa fa-history me-2 text-success"></i>
                    Riwayat Pembayaran Piutang
                </h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Tanggal Pembayaran</th>
                                <th>Metode Pembayaran</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($sale->payments as $index => $payment)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        {{ strtoupper($payment->payment_method) }}
                                    </td>
                                    <td class="text-end fw-semibold text-success">
                                        Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada pembayaran tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        @if ($sale->payments->isNotEmpty())
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">
                                        Total Pembayaran
                                    </th>
                                    <th class="text-end text-success">
                                        Rp{{ number_format($sale->payments->sum('amount'), 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                @if ($sale->payment_status !== 'paid' && $sale->remaining_amount > 0)
                    <div class="mt-3">
                        <a href="{{ route('cashier.receivables', ['sale_id' => $sale->id]) }}" class="btn btn-success">
                            <i class="fa fa-money me-1"></i>
                            Catat Pembayaran Berikutnya
                        </a>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <style>
        .payment-status-card {
            border-radius: 14px;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .payment-status-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.07) !important;
        }

        .payment-status-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 19px;
            flex-shrink: 0;
        }

        .payment-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            border: 1px solid transparent;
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
    </style>
@endsection
