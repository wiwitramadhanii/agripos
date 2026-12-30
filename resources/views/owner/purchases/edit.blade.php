@extends('layouts.app')

@section('title', 'Edit Pembelian')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Edit Pembelian</h4>
                <p class="text-muted mb-0">
                    Perbarui informasi transaksi pembelian barang.
                </p>
            </div>

            <a href="{{ route('owner.purchases.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="fa fa-shopping-cart me-2"></i>
                    Form Edit Pembelian
                </h6>
            </div>

            <div class="card-body">

                <form action="{{ route('owner.purchases.update', $purchase->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- Nomor Pembelian --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Nomor Pembelian
                            </label>

                            <input type="text" class="form-control"
                                value="PUR-{{ str_pad($purchase->id, 5, '0', STR_PAD_LEFT) }}" readonly>
                        </div>

                        {{-- Cabang --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Cabang
                            </label>

                            <input type="text" class="form-control" value="{{ $purchase->branch->branch_name }}"
                                readonly>
                        </div>

                        {{-- Produk --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Produk <span class="text-danger">*</span>
                            </label>

                            <select name="product_id" id="product_id" class="form-select" required>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-stock="{{ $product->current_stock }}"
                                        {{ old('product_id', $purchase->product_id) == $product->id ? 'selected' : '' }}>
                                        {{ $product->sku }} -
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- Supplier --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Nama Supplier <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="supplier_name" class="form-control"
                                value="{{ old('supplier_name', $purchase->supplier_name) }}"
                                placeholder="Masukkan nama supplier" maxlength="150" required>
                        </div>

                        {{-- Jumlah --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Jumlah Pembelian <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="quantity" id="quantity" class="form-control" min="1"
                                value="{{ old('quantity', $purchase->quantity) }}" required>
                        </div>

                        {{-- Harga Beli --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Harga Beli Satuan <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">Rp</span>

                                <input type="number" name="purchase_price" id="purchase_price" class="form-control"
                                    min="0" step="0.01"
                                    value="{{ old('purchase_price', $purchase->purchase_price) }}" required>
                            </div>
                        </div>

                        {{-- Stok Saat Ini --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Stok Saat Ini
                            </label>

                            <input type="text" id="current_stock" class="form-control"
                                value="{{ $purchase->product->current_stock }}" readonly>
                        </div>

                        {{-- Total Harga --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Total Pembelian
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">Rp</span>

                                <input type="text" id="total_price" class="form-control fw-bold" readonly>
                            </div>
                        </div>

                    </div>

                    <hr class="my-4">

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('owner.purchases.index') }}" class="btn btn-light border">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-agripos">
                            <i class="fa fa-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const quantity = document.getElementById('quantity');
            const purchasePrice = document.getElementById('purchase_price');
            const totalPrice = document.getElementById('total_price');
            const productSelect = document.getElementById('product_id');
            const currentStock = document.getElementById('current_stock');

            function formatRupiah(value) {
                return 'Rp' + new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 0
                }).format(value || 0);
            }

            function calculateTotal() {
                const qty = Number(quantity.value) || 0;
                const price = Number(purchasePrice.value) || 0;

                totalPrice.value = formatRupiah(qty * price);
            }

            function updateStock() {
                const selected = productSelect.options[
                    productSelect.selectedIndex
                ];

                currentStock.value = selected && selected.dataset.stock !== undefined ?
                    selected.dataset.stock :
                    0;
            }

            quantity.addEventListener('input', calculateTotal);
            purchasePrice.addEventListener('input', calculateTotal);

            productSelect.addEventListener('change', updateStock);

            calculateTotal();
            updateStock();

        });
    </script>
@endsection
