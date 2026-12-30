
@extends('layouts.app')

@section('title', 'Kasir')

@section('content')

<div class="container-fluid">

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Transaksi gagal:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kasir</h3>
            <p class="text-muted mb-0">Kelola transaksi penjualan Agripos</p>
        </div>
    </div>

    <div class="row g-3">
        {{-- DAFTAR PRODUK --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="mb-3">
                        <input type="text"
                               id="searchProduct"
                               class="form-control"
                               placeholder="Cari nama produk atau SKU...">
                    </div>

                    <div class="row g-3" id="productList">
                        <div class="col-12 text-center text-muted py-5">
                            Memuat produk...
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KERANJANG --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Keranjang Belanja</h5>
                </div>

                <div class="card-body">
                    <div id="cartList">
                        <p class="text-center text-muted py-4">
                            Belum ada produk dipilih.
                        </p>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Item</span>
                        <strong id="totalItems">0</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold">Total Pembayaran</span>
                        <h4 class="fw-bold text-success" id="grandTotal">
                            Rp0
                        </h4>
                    </div>

                    <form action="{{ route('cashier.checkout') }}"
                          method="POST"
                          id="checkoutForm">
                        @csrf

                        <div id="cartInputs"></div>

                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="payment_method"
                                    id="paymentMethod"
                                    class="form-select"
                                    required>
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                                <option value="qris">QRIS</option>
                                <option value="kredit">Kredit</option>
                            </select>
                        </div>

                        <div class="mb-3" id="customerField" style="display:none">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text"
                                   name="customer_name"
                                   id="customerName"
                                   class="form-control">
                        </div>

                        <div class="mb-3" id="dueDateField" style="display:none">
                            <label class="form-label">Tanggal Jatuh Tempo</label>
                            <input type="date"
                                   name="due_date"
                                   id="dueDate"
                                   min="{{ date('Y-m-d') }}"
                                   class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Dibayar</label>
                            <input type="number"
                                   name="amount_received"
                                   id="amountReceived"
                                   class="form-control"
                                   min="0"
                                   step="0.01"
                                   value="0"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-success w-100"
                                id="checkoutButton"
                                disabled>
                            <i class="fa fa-shopping-cart me-1"></i>
                            Proses Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .product-card {
        cursor: pointer;
        transition: .2s;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        height: 100%;
    }

    .product-card:hover {
        border-color: #198754;
        transform: translateY(-3px);
    }

    .product-card:focus-visible {
        outline: 2px solid #198754;
        outline-offset: 2px;
    }

    .cart-item {
        border-bottom: 1px solid #eee;
        padding: 12px 0;
    }

    .qty-control {
        width: 75px;
    }


    .btn-remove-item {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 50%;
        background: #fff1f2;
        color: #e11d48;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-remove-item:hover {
        background: #e11d48;
        color: #ffffff;
        transform: scale(1.1);
        box-shadow: 0 3px 8px rgba(225, 29, 72, 0.2);
    }

    .btn-remove-item:active {
        transform: scale(0.95);
    }

</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchProduct');
    const productList = document.getElementById('productList');
    const cartList = document.getElementById('cartList');
    const cartInputs = document.getElementById('cartInputs');

    const paymentMethod = document.getElementById('paymentMethod');
    const amountReceived = document.getElementById('amountReceived');

    let products = [];
    let cart = [];

    const rupiah = value => new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(value);

    async function loadProducts(search = '') {
        productList.innerHTML = `
            <div class="col-12 text-center py-4">
                Memuat produk...
            </div>`;

        try {
            const url = new URL(
                @json(route('cashier.search')),
                window.location.origin
            );

            url.searchParams.set('search', search);

            const branchId = @json($branchId);

            if (branchId) {
                url.searchParams.set('branch_id', branchId);
            }

            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil produk.');
            }

            const result = await response.json();

            products = result;
            renderProducts();

        } catch (error) {
            productList.innerHTML = `
                <div class="col-12 text-danger text-center">
                    ${error.message}
                </div>`;
        }
    }

    function renderProducts() {
        if (!products.length) {
            productList.innerHTML = `
                <div class="col-12 text-center text-muted py-5">
                    Produk tidak ditemukan.
                </div>`;
            return;
        }

        productList.innerHTML = products.map(product => `
            <div class="col-md-4 col-sm-6">
                <div class="card product-card"
                     role="button"
                     tabindex="0"
                     data-product-id="${product.id}">
                    <div class="card-body">
                        <small class="text-muted">${escapeHtml(product.sku)}</small>
                        <h6 class="fw-bold mt-2">
                            ${escapeHtml(product.product_name)}
                        </h6>
                        <div class="text-success fw-bold">
                            ${rupiah(Number(product.retail_price))}
                        </div>
                        <small class="text-muted">
                            Stok: ${product.current_stock} ${escapeHtml(product.unit)}
                        </small>
                    </div>
                </div>
            </div>
        `).join('');

        productList.querySelectorAll('.product-card').forEach(card => {
            const add = () => addToCart(Number(card.dataset.productId));

            card.addEventListener('click', add);
            card.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    add();
                }
            });
        });
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function addToCart(id) {
        const product = products.find(item => Number(item.id) === id);

        if (!product) return;

        const existing = cart.find(item => item.id === id);

        if (existing) {
            if (existing.qty >= Number(product.current_stock)) {
                alert('Jumlah melebihi stok tersedia.');
                return;
            }
            existing.qty++;
        } else {
            cart.push({
                id: Number(product.id),
                name: product.product_name,
                sku: product.sku,
                unit: product.unit,
                price: Number(product.retail_price),
                stock: Number(product.current_stock),
                qty: 1
            });
        }

        renderCart();
    }

    function updateQty(id, qty) {
        const item = cart.find(item => item.id === id);
        if (!item) return;

        qty = Math.floor(Number(qty));

        if (!Number.isFinite(qty) || qty < 1) {
            cart = cart.filter(item => item.id !== id);
        } else if (qty > item.stock) {
            alert('Jumlah melebihi stok tersedia.');
            item.qty = item.stock;
        } else {
            item.qty = qty;
        }

        renderCart();
    }

    function removeItem(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function renderCart() {
        if (!cart.length) {
            cartList.innerHTML = `
                <p class="text-center text-muted py-4">
                    Belum ada produk dipilih.
                </p>`;
        } else {
            cartList.innerHTML = cart.map(item => `
                <div class="cart-item">
                    <div class="d-flex justify-content-between gap-2">
                        <div>
                            <strong>${escapeHtml(item.name)}</strong>
                            <div class="small text-muted">
                                ${rupiah(item.price)} / ${escapeHtml(item.unit)}
                            </div>
                        </div>
                        <button type="button"
                                class="btn-remove-item remove-item"
                                data-id="${item.id}"
                                title="Hapus produk">
                                <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <input type="number"
                               min="1"
                               max="${item.stock}"
                               value="${item.qty}"
                               class="form-control form-control-sm qty-control qty-input"
                               data-id="${item.id}">

                        <strong>${rupiah(item.price * item.qty)}</strong>
                    </div>
                </div>
            `).join('');
        }

        const total = cart.reduce(
            (sum, item) => sum + item.price * item.qty, 0
        );

        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);

        document.getElementById('totalItems').textContent = totalItems;
        document.getElementById('grandTotal').textContent = rupiah(total);

        document.getElementById('checkoutButton').disabled = !cart.length;

        cartInputs.innerHTML = cart.map((item, index) => `
            <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
            <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
        `).join('');

        updatePaymentFields();
    }

    function updatePaymentFields() {
        const method = paymentMethod.value;
        const isCredit = method === 'kredit';

        document.getElementById('customerField').style.display =
            isCredit ? 'block' : 'none';

        document.getElementById('dueDateField').style.display =
            isCredit ? 'block' : 'none';

        document.getElementById('customerName').required = isCredit;
        document.getElementById('dueDate').required = isCredit;

        amountReceived.required = true;

        if (method !== 'kredit' && method !== 'tunai') {
            amountReceived.value = cart.reduce(
                (sum, item) => sum + item.price * item.qty, 0
            );
        }
    }

    let searchTimer;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(
            () => loadProducts(searchInput.value.trim()), 300
        );
    });

    cartList.addEventListener('change', function (event) {
        if (event.target.classList.contains('qty-input')) {
            updateQty(
                Number(event.target.dataset.id),
                event.target.value
            );
        }
    });

    cartList.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-item');

        if (button) {
            removeItem(Number(button.dataset.id));
        }
    });

    paymentMethod.addEventListener('change', updatePaymentFields);

    document.getElementById('checkoutForm').addEventListener('submit', function (event) {
        if (!cart.length) {
            event.preventDefault();
            alert('Keranjang masih kosong.');
            return;
        }

        const method = paymentMethod.value;
        const total = cart.reduce(
            (sum, item) => sum + item.price * item.qty, 0
        );
        const paid = Number(amountReceived.value);

        if (!Number.isFinite(paid) || paid < 0) {
            event.preventDefault();
            alert('Jumlah pembayaran tidak valid.');
            return;
        }

        if (method === 'kredit' && paid > total) {
            event.preventDefault();
            alert('Pembayaran awal kredit tidak boleh melebihi total.');
            return;
        }

        if (method === 'tunai' && paid < total) {
            event.preventDefault();
            alert('Uang pembayaran belum mencukupi.');
            return;
        }

        if (method !== 'tunai' && method !== 'kredit' && paid !== total) {
            event.preventDefault();
            alert('Jumlah transfer/QRIS harus sama dengan total transaksi.');
            return;
        }

        if (!confirm('Lanjutkan transaksi ini?')) {
            event.preventDefault();
        }
    });

    loadProducts();
});
</script>
@endsection
