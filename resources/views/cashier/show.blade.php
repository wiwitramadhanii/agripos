
@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Transaksi</h3>
            <p class="text-muted mb-0">Informasi transaksi penjualan Agripos</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('cashier.index') }}" class="btn btn-outline-secondary">
                Kembali ke Kasir
            </a>
            <button onclick="window.print()" class="btn btn-success">
                <i class="fa fa-print me-1"></i> Cetak Struk
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm" id="receipt">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h3 class="fw-bold">AGRIPOS</h3>
                <p class="text-muted mb-0">Struk Penjualan</p>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-sm-6">
                    <p class="mb-1">
                        <strong>No. Invoice:</strong>
                        {{ $sale->invoice_number }}
                    </p>
                    <p class="mb-1">
                        <strong>Tanggal:</strong>
                        {{ $sale->created_at->format('d/m/Y H:i') }}
                    </p>
                    <p class="mb-1">
                        <strong>Kasir:</strong>
                        {{ $sale->user->name ?? '-' }}
                    </p>
                </div>

                <div class="col-sm-6">
                    <p class="mb-1">
                        <strong>Pelanggan:</strong>
                        {{ $sale->customer_name ?: 'Umum' }}
                    </p>
                    <p class="mb-1">
                        <strong>Metode:</strong>
                        {{ strtoupper($sale->payment_method) }}
                    </p>
                    <p class="mb-1">
                        <strong>Status:</strong>
                        {{ strtoupper($sale->payment_status) }}
                    </p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sale->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->product_name }}</strong>
                                    <div class="small text-muted">
                                        {{ $item->sku }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    {{ $item->qty }} {{ $item->unit }}
                                </td>
                                <td class="text-end">
                                    Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <strong>
                            Rp{{ number_format((float) $sale->subtotal, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Diskon</span>
                        <strong>
                            Rp{{ number_format((float) $sale->discount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <strong>Total</strong>
                        <strong class="text-success fs-5">
                            Rp{{ number_format((float) $sale->total, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Sudah Dibayar</span>
                        <strong>
                            Rp{{ number_format((float) $sale->paid_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Sisa Pembayaran</span>
                        <strong class="text-danger">
                            Rp{{ number_format((float) $sale->remaining_amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    @if ($sale->payment_method === 'tunai')
                        <div class="d-flex justify-content-between mb-2">
                            <span>Kembalian</span>
                            <strong>
                                Rp{{ number_format((float) $sale->change_amount, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endif

                    @if ($sale->due_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Jatuh Tempo</span>
                            <strong>
                                {{ \Carbon\Carbon::parse($sale->due_date)->format('d/m/Y') }}
                            </strong>
                        </div>
                    @endif
                </div>
            </div>

            @if ($sale->payments->isNotEmpty())
                <hr>
                <h6 class="fw-bold">Riwayat Pembayaran</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->payments as $payment)
                                <tr>
                                    <td>{{ $payment->paid_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ strtoupper($payment->payment_method) }}</td>
                                    <td class="text-end">
                                        Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <hr>

            <div class="text-center mt-4">
                <p class="mb-1 fw-bold">Terima kasih telah berbelanja</p>
                <small class="text-muted">Simpan struk ini sebagai bukti transaksi.</small>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }

    #receipt, #receipt * {
        visibility: visible;
    }

    #receipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none !important;
    }

    .btn, nav, aside, header {
        display: none !important;
    }
}
</style>
@endsection
