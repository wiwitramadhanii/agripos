@extends('layouts.app')

@section('title', 'Laporan Piutang')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Laporan Piutang</h4>
                <p class="text-muted mb-0">Ringkasan transaksi penjualan kredit.</p>
            </div>

            <a href="{{ route('cashier.receivables') }}" class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left me-1"></i> Kembali ke Buku Piutang
            </a>
        </div>

        {{-- Filter laporan --}}
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('cashier.receivables.report') }}">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-3">
                            <label class="form-label">Dari tanggal</label>
                            <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Sampai tanggal</label>
                            <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
                        </div>

                        @if (auth()->user()->role === 'owner')
                            <div class="col-md-3">
                                <label class="form-label">Cabang</label>
                                <select name="branch_id" class="form-select">
                                    <option value="">Semua Cabang</option>

                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->branch_name ?? ($branch->branch_name ?? 'Cabang #' . $branch->id) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa fa-filter me-1"></i> Terapkan Filter
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Total Piutang Awal</div>
                        <h5 class="fw-bold mb-0">
                            Rp {{ number_format($summary['total_receivable'], 0, ',', '.') }}
                        </h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Total Sudah Dibayar</div>
                        <h5 class="fw-bold text-success mb-0">
                            Rp {{ number_format($summary['total_paid'], 0, ',', '.') }}
                        </h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Sisa Piutang</div>
                        <h5 class="fw-bold text-warning mb-0">
                            Rp {{ number_format($summary['remaining'], 0, ',', '.') }}
                        </h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Piutang Jatuh Tempo</div>
                        <h5 class="fw-bold text-danger mb-0">
                            Rp {{ number_format($summary['overdue'], 0, ',', '.') }}
                        </h5>
                    </div>
                </div>
            </div>

        </div>

        {{-- Tabel laporan --}}
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Detail Transaksi Piutang</h5>
                <small class="text-muted">
                    Periode {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
                    sampai {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                </small>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Pelanggan / Invoice</th>

                                @if (auth()->user()->role === 'owner')
                                    <th>Cabang</th>
                                @endif

                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Dibayar</th>
                                <th>Sisa</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($receivables as $sale)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $sale->customer_name ?: 'Pelanggan Umum' }}
                                        </div>

                                        <a href="{{ route('cashier.receivables.show', $sale->id) }}"
                                            class="small text-success text-decoration-none">
                                            {{ $sale->invoice_number }}
                                        </a>
                                    </td>

                                    @if (auth()->user()->role === 'owner')
                                        <td>
                                            {{ $sale->branch->branch_name ?? ($sale->branch->name ?? 'Cabang #' . $sale->branch_id) }}
                                        </td>
                                    @endif

                                    <td>{{ $sale->created_at->format('d/m/Y') }}</td>

                                    <td>
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>

                                    <td class="text-success">
                                        Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="fw-semibold">
                                        Rp {{ number_format($sale->remaining_amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ $sale->due_date ? \Carbon\Carbon::parse($sale->due_date)->format('d/m/Y') : '-' }}
                                    </td>


                                    <td>
                                        <div class="d-flex flex-wrap gap-2 align-items-center">

                                            @if ($sale->remaining_amount <= 0)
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

                                            @if (
                                                $sale->remaining_amount > 0 &&
                                                    $sale->due_date &&
                                                    \Carbon\Carbon::parse($sale->due_date)->startOfDay()->lt(\Carbon\Carbon::today()))
                                                <span class="payment-badge payment-overdue">
                                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                                    Terlambat
                                                </span>
                                            @endif

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'owner' ? 8 : 7 }}"
                                        class="text-center text-muted py-4">
                                        Tidak ada transaksi piutang pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $receivables->links() }}
                </div>
            </div>
        </div>

    </div>

    <style>
        .payment-badge {
            display: inline-flex;
            align-items: center;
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

        /* Lunas */
        .payment-paid {
            background: #e8f8f0;
            color: #15803d;
            border-color: #bbf7d0;
        }

        /* Pembayaran sebagian */
        .payment-partial {
            background: #fff7e6;
            color: #b7791f;
            border-color: #f6d88b;
        }

        /* Belum dibayar */
        .payment-unpaid {
            background: #fff1f2;
            color: #e11d48;
            border-color: #fecdd3;
        }

        /* Terlambat */
        .payment-overdue {
            background: #fee2e2;
            color: #b91c1c;
            border-color: #fca5a5;
            animation: overduePulse 2s infinite;
        }

        .payment-badge:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
        }

        @keyframes overduePulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(220, 38, 38, 0);
            }

            50% {
                box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.10);
            }
        }
    </style>
@endsection
