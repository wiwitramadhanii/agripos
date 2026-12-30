
@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Transaksi</h4>
            <p class="text-muted mb-0">
                Invoice: {{ $transaction->invoice_number }}
            </p>
        </div>

        <div>
            <a href="{{ route('cashier.transactions.index') }}"
               class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>

            <a href="{{ route('cashier.transactions.receipt', $transaction->id) }}"
               target="_blank"
               class="btn btn-success">
                <i class="fa fa-print"></i> Cetak Struk
            </a>
        </div>
    </div>

    {{-- Informasi transaksi --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Informasi Transaksi</h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <small class="text-muted">Nomor Invoice</small>
                    <div class="fw-bold">
                        {{ $transaction->invoice_number }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Tanggal Transaksi</small>
                    <div class="fw-bold">
                        {{ $transaction->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Nama Kasir</small>
                    <div class="fw-bold">
                        {{ $transaction->user->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Pelanggan</small>
                    <div class="fw-bold">
                        {{ $transaction->customer_name ?: 'Pelanggan Umum' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Metode Pembayaran</small>
                    <div class="fw-bold">
                        {{ strtoupper($transaction->payment_method) }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Status Pembayaran</small>
                    <div class="fw-bold">
                        {{ strtoupper($transaction->payment_status) }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Detail produk --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Produk yang Dibeli</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($transaction->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->sku }}</td>
                            <td>{{ $item->product_name }}</td>
                            <td>
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $item->qty }} {{ $item->unit }}
                            </td>
                            <td>
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

    {{-- Ringkasan pembayaran --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Ringkasan Pembayaran</h5>
        </div>

        <div class="card-body">

            <div class="row mb-2">
                <div class="col-6">Subtotal</div>
                <div class="col-6 text-end">
                    Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-6">Diskon</div>
                <div class="col-6 text-end">
                    Rp {{ number_format($transaction->discount, 0, ',', '.') }}
                </div>
            </div>

            <hr>

            <div class="row mb-2 fw-bold">
                <div class="col-6">Total Transaksi</div>
                <div class="col-6 text-end">
                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-6">Total Dibayar</div>
                <div class="col-6 text-end text-success">
                    Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-6">Sisa Pembayaran</div>
                <div class="col-6 text-end text-danger">
                    Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}
                </div>
            </div>

            <div class="row">
                <div class="col-6">Uang Kembalian</div>
                <div class="col-6 text-end">
                    Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                </div>
            </div>

        </div>
    </div>

    {{-- Riwayat pembayaran --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Riwayat Pembayaran</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaction->payments as $index => $payment)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ $payment->paid_at
                                    ? \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y H:i')
                                    : '-' }}
                            </td>
                            <td>{{ strtoupper($payment->payment_method) }}</td>
                            <td>
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
