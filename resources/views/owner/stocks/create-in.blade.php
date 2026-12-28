
@extends('layouts.app')

@section('title', 'Tambah Stok Masuk')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Stok Masuk</h4>
            <p class="text-muted mb-0">
                Catat penambahan persediaan produk.
            </p>
        </div>

        <a href="{{ route('owner.stocks.index') }}"
           class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Alert Error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-1">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                Terjadi kesalahan!
            </div>

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fa-solid fa-circle-plus text-success me-2"></i>
                        Form Stok Masuk
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('owner.stocks.store-in') }}"
                          method="POST">

                        @csrf

                        {{-- Pilih Produk --}}
                        <div class="mb-3">
                            <label for="product_id" class="form-label fw-semibold">
                                Produk <span class="text-danger">*</span>
                            </label>

                            <select name="product_id"
                                    id="product_id"
                                    class="form-select @error('product_id') is-invalid @enderror"
                                    required>

                                <option value="">-- Pilih Produk --</option>

                                @foreach($products as $product)
                                    <option
                                        value="{{ $product->id }}"
                                        data-sku="{{ $product->sku }}"
                                        data-category="{{ $product->category->category_name ?? '-' }}"
                                        data-unit="{{ $product->unit }}"
                                        data-stock="{{ $product->current_stock }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>

                                        {{ $product->sku }} - {{ $product->product_name }}

                                    </option>
                                @endforeach

                            </select>

                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Informasi Produk --}}
                        <div id="productInfo"
                             class="bg-light rounded p-3 mb-4"
                             style="display: none;">

                            <h6 class="fw-bold mb-3">
                                Informasi Produk
                            </h6>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <small class="text-muted">SKU</small>
                                    <div class="fw-semibold" id="infoSku">-</div>
                                </div>

                                <div class="col-md-6">
                                    <small class="text-muted">Kategori</small>
                                    <div class="fw-semibold" id="infoCategory">-</div>
                                </div>

                                <div class="col-md-6">
                                    <small class="text-muted">Satuan</small>
                                    <div class="fw-semibold" id="infoUnit">-</div>
                                </div>

                                <div class="col-md-6">
                                    <small class="text-muted">Stok Saat Ini</small>
                                    <div class="fw-bold text-primary fs-5">
                                        <span id="infoStock">0</span>
                                        <span id="infoStockUnit"></span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- Jumlah Stok --}}
                        <div class="mb-3">
                            <label for="quantity" class="form-label fw-semibold">
                                Jumlah Stok Masuk <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <input type="number"
                                       name="quantity"
                                       id="quantity"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       value="{{ old('quantity') }}"
                                       min="1"
                                       placeholder="Masukkan jumlah stok"
                                       required>

                                <span class="input-group-text" id="quantityUnit">
                                    Unit
                                </span>

                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <small class="text-muted">
                                Masukkan jumlah produk yang akan ditambahkan.
                            </small>
                        </div>

                        {{-- Tanggal Transaksi --}}
                        <div class="mb-3">
                            <label for="transaction_date"
                                   class="form-label fw-semibold">
                                Tanggal Transaksi <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="transaction_date"
                                   id="transaction_date"
                                   class="form-control @error('transaction_date') is-invalid @enderror"
                                   value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                                   required>

                            @error('transaction_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Keterangan --}}
                        <div class="mb-4">
                            <label for="description"
                                   class="form-label fw-semibold">
                                Keterangan
                            </label>

                            <textarea name="description"
                                      id="description"
                                      class="form-control @error('description') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Contoh: Pembelian barang dari supplier...">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Preview Stok --}}
                        <div id="stockPreview"
                             class="alert alert-success d-none">

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        Perkiraan stok setelah transaksi
                                    </small>

                                    <h4 class="fw-bold mb-0 text-success"
                                        id="previewStock">
                                        0
                                    </h4>
                                </div>

                                <i class="fa-solid fa-boxes-stacked fs-2"></i>
                            </div>

                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('owner.stocks.index') }}"
                               class="btn btn-light border">
                                Batal
                            </a>

                            <button type="submit"
                                    class="btn btn-success">
                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                Simpan Stok Masuk
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

        {{-- Informasi --}}
        <div class="col-lg-4 mt-3 mt-lg-0">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h6 class="fw-bold mb-3">
                        <i class="fa-solid fa-circle-info text-primary me-2"></i>
                        Informasi
                    </h6>

                    <p class="text-muted small">
                        Form ini digunakan untuk mencatat penambahan
                        persediaan produk.
                    </p>

                    <hr>

                    <div class="d-flex gap-2 mb-3">
                        <i class="fa-solid fa-check-circle text-success mt-1"></i>
                        <small>
                            Stok produk akan bertambah sesuai jumlah yang dimasukkan.
                        </small>
                    </div>

                    <div class="d-flex gap-2 mb-3">
                        <i class="fa-solid fa-check-circle text-success mt-1"></i>
                        <small>
                            Riwayat transaksi akan tersimpan secara otomatis.
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <i class="fa-solid fa-check-circle text-success mt-1"></i>
                        <small>
                            Stok terbaru dapat dilihat pada halaman Manajemen Stok.
                        </small>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

{{-- JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');

    const productInfo = document.getElementById('productInfo');
    const stockPreview = document.getElementById('stockPreview');

    const infoSku = document.getElementById('infoSku');
    const infoCategory = document.getElementById('infoCategory');
    const infoUnit = document.getElementById('infoUnit');
    const infoStock = document.getElementById('infoStock');
    const infoStockUnit = document.getElementById('infoStockUnit');
    const quantityUnit = document.getElementById('quantityUnit');
    const previewStock = document.getElementById('previewStock');

    let currentStock = 0;
    let unit = '';

    function formatNumber(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

    function updatePreview() {
        const quantity = parseInt(quantityInput.value) || 0;

        if (!productSelect.value) {
            stockPreview.classList.add('d-none');
            return;
        }

        if (quantity > 0) {
            const total = currentStock + quantity;

            previewStock.textContent =
                formatNumber(total) + ' ' + unit;

            stockPreview.classList.remove('d-none');
        } else {
            stockPreview.classList.add('d-none');
        }
    }

    function updateProductInfo() {
        const selectedOption =
            productSelect.options[productSelect.selectedIndex];

        if (!productSelect.value) {
            productInfo.style.display = 'none';
            stockPreview.classList.add('d-none');
            currentStock = 0;
            return;
        }

        currentStock = parseInt(selectedOption.dataset.stock) || 0;
        unit = selectedOption.dataset.unit || '';

        infoSku.textContent = selectedOption.dataset.sku;
        infoCategory.textContent = selectedOption.dataset.category;
        infoUnit.textContent = unit;
        infoStock.textContent = formatNumber(currentStock);
        infoStockUnit.textContent = unit;

        quantityUnit.textContent = unit;

        productInfo.style.display = 'block';

        updatePreview();
    }

    productSelect.addEventListener('change', updateProductInfo);
    quantityInput.addEventListener('input', updatePreview);

    // Menampilkan informasi produk jika ada old input
    updateProductInfo();

});
</script>

@endsection
