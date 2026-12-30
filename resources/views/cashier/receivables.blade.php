@extends('layouts.app')

@section('title', 'Buku Piutang Pelanggan')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Buku Piutang Pelanggan</h3>
                <p class="text-muted mb-0">
                    Kelola pembayaran dan sisa piutang pelanggan.
                </p>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('cashier.receivables.report') }}" class="btn btn-outline-success">
                    <i class="fa fa-bar-chart me-1"></i>
                    Laporan Piutang
                </a>

                {{-- <span class="badge bg-warning text-dark">
                {{ auth()->user()->role }}
            </span> --}}
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Pembayaran gagal:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM PEMBAYARAN PIUTANG --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="fa fa-money me-2 text-success"></i>
                    Catat Pembayaran Piutang
                </h5>
            </div>

            <div class="card-body">
                <form action="{{ route('cashier.receivables.payment') }}" method="POST" id="paymentForm">
                    @csrf

                    <div class="row g-3">
                        <div class="col-lg-5">
                            <label class="form-label fw-semibold">
                                Transaksi Piutang
                            </label>

                            <select name="sale_id" id="saleId" class="form-select" required>
                                <option value="">Pilih transaksi piutang</option>

                                @foreach ($unpaidSales as $sale)
                                    <option value="{{ $sale->id }}" data-remaining="{{ $sale->remaining_amount }}"
                                        {{ old('sale_id', $selectedSaleId ?? '') == $sale->id ? 'selected' : '' }}>
                                        {{ $sale->invoice_number }}
                                        - {{ $sale->customer_name ?: 'Pelanggan Umum' }}
                                        (Sisa: Rp{{ number_format($sale->remaining_amount, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>

                            @if ($unpaidSales->isEmpty())
                                <small class="text-muted">
                                    Tidak ada transaksi piutang yang belum lunas.
                                </small>
                            @endif
                        </div>

                        <div class="col-lg-3">
                            <label class="form-label fw-semibold">
                                Sisa Piutang
                            </label>

                            <input type="text" id="remainingDisplay" class="form-control bg-light"
                                placeholder="Pilih transaksi" readonly>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold">
                                Nominal Pembayaran
                            </label>

                            <input type="number" name="amount" id="paymentAmount" class="form-control" min="0.01"
                                step="0.01" value="{{ old('amount') }}" placeholder="Masukkan nominal pembayaran"
                                required>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold">
                                Metode Pembayaran
                            </label>

                            <select name="payment_method" class="form-select" required>
                                <option value="tunai" {{ old('payment_method') === 'tunai' ? 'selected' : '' }}>
                                    Tunai
                                </option>
                                <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>
                                    Transfer
                                </option>
                                <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>
                                    QRIS
                                </option>
                            </select>
                        </div>

                        <div class="col-lg-8 d-flex align-items-end">
                            <button type="submit" class="btn btn-success" id="submitPayment"
                                {{ $unpaidSales->isEmpty() ? 'disabled' : '' }}>
                                <i class="fa fa-save me-1"></i>
                                Simpan Pembayaran
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABEL BUKU PIUTANG --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="fa fa-book me-2 text-success"></i>
                    Daftar Piutang Pelanggan
                </h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Pelanggan / Invoice</th>

                                @if (auth()->user()->role === 'owner')
                                    <th>Cabang</th>
                                @endif

                                <th class="text-end">Awal</th>
                                <th class="text-end">Dibayar</th>
                                <th class="text-end">Sisa</th>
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
                                            class="small text-success text-decoration-none fw-semibold">
                                            {{ $sale->invoice_number }}
                                            <i class="fa fa-external-link ms-1"></i>
                                        </a>
                                    </td>

                                    @if (auth()->user()->role === 'owner')
                                        <td>
                                            {{ $sale->branch->branch_name ??
                                                ($sale->branch->name ?? ($sale->branch_id ? 'Cabang #' . $sale->branch_id : '-')) }}
                                        </td>
                                    @endif

                                    <td class="text-end">
                                        Rp{{ number_format($sale->total, 0, ',', '.') }}
                                    </td>

                                    <td class="text-end text-success">
                                        Rp{{ number_format($sale->paid_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="text-end fw-bold text-danger">
                                        Rp{{ number_format($sale->remaining_amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        @if ($sale->due_date)
                                            {{ \Carbon\Carbon::parse($sale->due_date)->format('d/m/Y') }}

                                            @if (\Carbon\Carbon::parse($sale->due_date)->isPast() && !\Carbon\Carbon::parse($sale->due_date)->isToday())
                                                <span class="badge bg-danger">Terlambat</span>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @if ($sale->payment_status === 'partial')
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
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'owner' ? 7 : 6 }}"
                                        class="text-center text-muted py-4">
                                        Belum ada data piutang pelanggan.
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const saleSelect = document.getElementById('saleId');
            const remainingDisplay = document.getElementById('remainingDisplay');
            const paymentAmount = document.getElementById('paymentAmount');

            const rupiah = value => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(value);

            function updateRemaining() {
                const option = saleSelect.options[saleSelect.selectedIndex];

                if (!option || !option.value) {
                    remainingDisplay.value = '';
                    paymentAmount.removeAttribute('max');
                    return;
                }

                const remaining = Number(option.dataset.remaining);

                remainingDisplay.value = rupiah(remaining);
                paymentAmount.max = remaining;
            }

            saleSelect.addEventListener('change', updateRemaining);

            updateRemaining();

            document.getElementById('paymentForm').addEventListener('submit', function(event) {
                const option = saleSelect.options[saleSelect.selectedIndex];

                if (!option || !option.value) {
                    event.preventDefault();
                    alert('Pilih transaksi piutang terlebih dahulu.');
                    return;
                }

                const remaining = Number(option.dataset.remaining);
                const amount = Number(paymentAmount.value);

                if (!Number.isFinite(amount) || amount <= 0 || amount > remaining) {
                    event.preventDefault();
                    alert('Nominal pembayaran tidak valid atau melebihi sisa piutang.');
                    return;
                }

                if (!confirm('Simpan pembayaran piutang ini?')) {
                    event.preventDefault();
                }
            });
        });
    </script>

    <style>
        .payment-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.2px;
            white-space: nowrap;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .payment-badge i {
            font-size: 12px;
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
    </style>
@endsection
