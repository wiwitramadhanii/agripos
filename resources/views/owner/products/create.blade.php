
@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Produk</h4>
            <p class="text-muted mb-0">
                Tambahkan data produk baru ke dalam sistem.
            </p>
        </div>

        <a href="{{ route('owner.products.index') }}"
           class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

    {{-- Alert Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                Terdapat kesalahan pada input:
            </div>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('owner.products.store') }}"
          method="POST">

        @csrf

        <div class="row g-4">

            {{-- Informasi Produk --}}
            <div class="col-lg-7">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="fa-solid fa-box text-success me-2"></i>
                            Informasi Produk
                        </h6>
                    </div>

                    <div class="card-body">

                        {{-- SKU --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                SKU / Kode Produk
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="sku"
                                   class="form-control @error('sku') is-invalid @enderror"
                                   placeholder="Contoh: PST-001"
                                   value="{{ old('sku') }}"
                                   required>

                            @error('sku')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Nama Produk --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Produk
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="product_name"
                                   class="form-control @error('product_name') is-invalid @enderror"
                                   placeholder="Masukkan Nama Produk"
                                   value="{{ old('product_name') }}"
                                   required>

                            @error('product_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Kategori Produk
                                <span class="text-danger">*</span>
                            </label>

                            <select name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror"
                                    required>

                                <option value="">Pilih Kategori</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('category_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Satuan --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Satuan Produk
                                <span class="text-danger">*</span>
                            </label>

                            <select name="unit"
                                    class="form-select @error('unit') is-invalid @enderror"
                                    required>

                                <option value="">Pilih Satuan</option>

                                @foreach (['Pcs', 'Botol', 'Dus', 'Karung', 'Sak', 'Kg', 'Liter', 'Gram', 'Meter'] as $unit)
                                    <option value="{{ $unit }}"
                                        {{ old('unit') == $unit ? 'selected' : '' }}>
                                        {{ $unit }}
                                    </option>
                                @endforeach

                            </select>

                            @error('unit')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Informasi Harga --}}
            <div class="col-lg-5">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="fa-solid fa-tags text-success me-2"></i>
                            Informasi Harga
                        </h6>
                    </div>

                    <div class="card-body">

                        {{-- Harga Modal --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Harga Modal
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">Rp</span>

                                <input type="number"
                                       name="capital_price"
                                       class="form-control @error('capital_price') is-invalid @enderror"
                                       placeholder="0"
                                       min="0"
                                       step="1"
                                       value="{{ old('capital_price') }}"
                                       required>
                            </div>

                            @error('capital_price')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Harga Grosir --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Harga Jual Grosir
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">Rp</span>

                                <input type="number"
                                       name="wholesale_price"
                                       class="form-control @error('wholesale_price') is-invalid @enderror"
                                       placeholder="0"
                                       min="0"
                                       step="1"
                                       value="{{ old('wholesale_price') }}"
                                       required>
                            </div>

                            @error('wholesale_price')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Harga untuk pembelian dalam jumlah grosir.
                            </small>
                        </div>

                        {{-- Harga Eceran --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Harga Jual Eceran
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">Rp</span>

                                <input type="number"
                                       name="retail_price"
                                       class="form-control @error('retail_price') is-invalid @enderror"
                                       placeholder="0"
                                       min="0"
                                       step="1"
                                       value="{{ old('retail_price') }}"
                                       required>
                            </div>

                            @error('retail_price')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Harga untuk pembelian satuan atau eceran.
                            </small>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Informasi Stok --}}
            <div class="col-12">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="fa-solid fa-warehouse text-success me-2"></i>
                            Informasi Persediaan
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            {{-- Stok Awal --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Stok Awal
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="initial_stock"
                                       class="form-control @error('initial_stock') is-invalid @enderror"
                                       placeholder="Masukkan jumlah stok awal"
                                       min="0"
                                       value="{{ old('initial_stock', 0) }}"
                                       required>

                                @error('initial_stock')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted">
                                    Jumlah persediaan saat produk pertama kali didaftarkan.
                                </small>
                            </div>

                            {{-- Stok Minimum --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Stok Minimum
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="minimum_stock"
                                       class="form-control @error('minimum_stock') is-invalid @enderror"
                                       placeholder="Masukkan batas minimum stok"
                                       min="0"
                                       value="{{ old('minimum_stock', 0) }}"
                                       required>

                                @error('minimum_stock')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted">
                                    Batas stok untuk memberikan peringatan ketika persediaan menipis.
                                </small>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="col-12">
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('owner.products.index') }}"
                       class="btn btn-light border px-4">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-success px-4">
                        <i class="fa-solid fa-save me-2"></i>
                        Simpan Produk
                    </button>

                </div>
            </div>

        </div>

    </form>

</div>

@endsection
