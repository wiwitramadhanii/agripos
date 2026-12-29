
@extends('layouts.app')

@section('title', 'Tambah Pembelian')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Pembelian</h4>
            <p class="text-muted mb-0">
                Catat pembelian barang dari supplier
            </p>
        </div>

        <a href="{{ route('owner.purchases.index') }}"
           class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Error Validation --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('owner.purchases.store') }}" method="POST">
        @csrf

        <div class="row g-4">

            {{-- Form Pembelian --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="fa fa-shopping-cart me-2 text-primary"></i>
                            Informasi Pembelian
                        </h6>
                    </div>

                    <div class="card-body">

                        {{-- Cabang --}}
                        <div class="mb-3">
                            <label for="branch_id" class="form-label">
                                Cabang <span class="text-danger">*</span>
                            </label>
                        
                            @if(auth()->user()->isOwner())
                        
                                {{-- Owner memilih cabang --}}
                                <select name="branch_id"
                                        id="branch_id"
                                        class="form-select"
                                        required>
                        
                                    <option value="">-- Pilih Cabang --</option>
                        
                                    @foreach($branches as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('branch_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->branch_name }}
                                        </option>
                                    @endforeach
                        
                                </select>
                        
                            @else
                        
                                {{-- Admin otomatis menggunakan cabangnya --}}
                                <input type="hidden"
                                       name="branch_id"
                                       id="branch_id"
                                       value="{{ auth()->user()->branch_id }}">
                        
                                <input type="text"
                                       class="form-control"
                                       value="{{ $branch->branch_name }}"
                                       readonly>
                        
                            @endif
                        </div>

                        {{-- Produk --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Produk <span class="text-danger">*</span>
                            </label>

                            <select name="product_id"
                                    id="product_id"
                                    class="form-select"
                                    required
                                    disabled>

                                <option value="">
                                    -- Pilih cabang terlebih dahulu --
                                </option>

                            </select>

                            <small class="text-muted">
                                Produk ditampilkan berdasarkan cabang yang dipilih.
                            </small>
                        </div>

                        {{-- Stok Saat Ini --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Stok Saat Ini
                            </label>

                            <input type="text"
                                   id="current_stock"
                                   class="form-control bg-light"
                                   value="0"
                                   readonly>
                        </div>

                        <hr>

                        <div class="row g-3">

                            {{-- Jumlah --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Jumlah Barang Masuk
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="quantity"
                                       id="quantity"
                                       class="form-control"
                                       min="1"
                                       value="{{ old('quantity', 1) }}"
                                       placeholder="Masukkan jumlah"
                                       required>
                            </div>

                            {{-- Harga Modal --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Harga Modal per Unit
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>

                                    <input type="number"
                                           name="purchase_price"
                                           id="purchase_price"
                                           class="form-control"
                                           min="0"
                                           step="0.01"
                                           value="{{ old('purchase_price') }}"
                                           placeholder="Masukkan harga modal"
                                           required>
                                </div>
                            </div>

                        </div>

                        <hr>

                        {{-- Supplier --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Supplier
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="supplier_name"
                                   class="form-control"
                                   value="{{ old('supplier_name') }}"
                                   placeholder="Contoh: CV Tani Jaya"
                                   maxlength="150"
                                   required>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Ringkasan Pembelian --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="fa fa-calculator me-2 text-primary"></i>
                            Ringkasan Pembelian
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Jumlah Barang</span>
                            <strong id="summary_quantity">1</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Harga per Unit</span>
                            <strong id="summary_price">Rp0</strong>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <small class="text-muted">
                                Total Pembelian
                            </small>

                            <h3 class="fw-bold text-primary mt-2"
                                id="total_price">
                                Rp0
                            </h3>
                        </div>

                        <div class="alert alert-info small">
                            <i class="fa fa-info-circle me-1"></i>
                            Stok produk akan bertambah otomatis setelah
                            transaksi berhasil disimpan.
                        </div>

                        <button type="submit"
                                class="btn btn-agripos w-100 py-2">
                            <i class="fa fa-save me-1"></i>
                            Simpan Pembelian
                        </button>

                        <a href="{{ route('owner.purchases.index') }}"
                           class="btn btn-light border w-100 mt-2">
                            Batal
                        </a>

                    </div>
                </div>

            </div>

        </div>

    </form>

</div>

@endsection


@push('scripts')


<script>
    document.addEventListener('DOMContentLoaded', function () {
    
        const branchSelect = document.getElementById('branch_id');
        const productSelect = document.getElementById('product_id');
    
        const currentStock = document.getElementById('current_stock');
        const quantity = document.getElementById('quantity');
        const purchasePrice = document.getElementById('purchase_price');
    
        const summaryQuantity = document.getElementById('summary_quantity');
        const summaryPrice = document.getElementById('summary_price');
        const totalPrice = document.getElementById('total_price');
    
        const oldProductId = @json(old('product_id'));
    
        // URL route produk berdasarkan cabang
        const productUrl = @json(
            route('owner.purchases.products', ['branch' => '__BRANCH__'])
        );
    
        // Format Rupiah
        function formatRupiah(value) {
            return 'Rp' + new Intl.NumberFormat('id-ID', {
                maximumFractionDigits: 0
            }).format(value || 0);
        }
    
        // Hitung total pembelian
        function calculateTotal() {
    
            const qty = Number(quantity.value) || 0;
            const price = Number(purchasePrice.value) || 0;
    
            const total = qty * price;
    
            summaryQuantity.textContent = qty;
            summaryPrice.textContent = formatRupiah(price);
            totalPrice.textContent = formatRupiah(total);
        }
    
        quantity.addEventListener('input', calculateTotal);
        purchasePrice.addEventListener('input', calculateTotal);
    
        // Ambil produk berdasarkan cabang
        async function loadProducts(branchId, selectedProduct = '') {
    
            productSelect.innerHTML =
                '<option value="">Memuat produk...</option>';
    
            productSelect.disabled = true;
            currentStock.value = 0;
    
            if (!branchId) {
                productSelect.innerHTML =
                    '<option value="">-- Pilih cabang terlebih dahulu --</option>';
                return;
            }
    
            try {
    
                // Gunakan route Laravel agar sesuai prefix owner
                const url = productUrl.replace('__BRANCH__', encodeURIComponent(branchId));
    
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
    
                if (!response.ok) {
    
                    const errorText = await response.text();
    
                    console.error('HTTP Status:', response.status);
                    console.error('Response:', errorText);
    
                    throw new Error(
                        'Gagal mengambil data produk. Status: ' + response.status
                    );
                }
    
                const products = await response.json();
    
                productSelect.innerHTML =
                    '<option value="">-- Pilih Produk --</option>';
    
                if (products.length === 0) {
    
                    productSelect.innerHTML =
                        '<option value="">Tidak ada produk pada cabang ini</option>';
    
                    productSelect.disabled = true;
                    return;
                }
    
                products.forEach(function (product) {
    
                    const option = document.createElement('option');
    
                    option.value = product.id;
    
                    option.textContent =
                        product.sku + ' - ' +
                        product.product_name +
                        ' (Stok: ' + product.current_stock + ')';
    
                    option.dataset.stock = product.current_stock;
    
                    if (String(product.id) === String(selectedProduct)) {
                        option.selected = true;
                    }
    
                    productSelect.appendChild(option);
    
                });
    
                productSelect.disabled = false;
    
                // Tampilkan stok produk yang dipilih
                updateStock();
    
            } catch (error) {
    
                productSelect.innerHTML =
                    '<option value="">Gagal memuat produk</option>';
    
                productSelect.disabled = true;
    
                currentStock.value = 0;
    
                console.error('Error load produk:', error);
    
            }
        }
    
        // Tampilkan stok produk
        function updateStock() {
    
            const selectedOption =
                productSelect.options[productSelect.selectedIndex];
    
            if (selectedOption && selectedOption.dataset.stock !== undefined) {
                currentStock.value = selectedOption.dataset.stock;
            } else {
                currentStock.value = 0;
            }
        }
    
        // Perubahan cabang
        branchSelect.addEventListener('change', function () {
    
            // Reset pilihan produk ketika cabang berubah
            currentStock.value = 0;
    
            loadProducts(this.value);
    
        });
    
        // Perubahan produk
        productSelect.addEventListener('change', updateStock);
    
        // Inisialisasi cabang saat halaman dibuka
        if (branchSelect.value) {
            loadProducts(branchSelect.value, oldProductId);
        }
    
        // Hitung total awal
        calculateTotal();
    
    });
</script>
    

@endpush
