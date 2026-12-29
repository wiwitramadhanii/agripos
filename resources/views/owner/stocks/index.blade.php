
@extends('layouts.app')

@section('title', 'Manajemen Stok')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Stok</h4>
            <p class="text-muted mb-0">
                Kelola dan pantau persediaan stok produk.
            </p>
        </div>

        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="{{ route('owner.stocks.create-in') }}"
               class="btn btn-success">
                <i class="fa-solid fa-circle-plus me-1"></i>
                Stok Masuk
            </a>

            <a href="{{ route('owner.stocks.create-out') }}"
               class="btn btn-danger">
                <i class="fa-solid fa-circle-minus me-1"></i>
                Stok Keluar
            </a>

            <a href="{{ route('owner.stocks.history') }}"
               class="btn btn-outline-primary">
                <i class="fa-solid fa-clock-rotate-left me-1"></i>
                Riwayat
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Produk</p>
                        <h3 class="fw-bold mb-0">
                            {{ number_format($totalProducts, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="fa-solid fa-boxes-stacked text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Stok Minimum</p>
                        <h3 class="fw-bold text-warning mb-0">
                            {{ number_format($lowStock, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                        <i class="fa-solid fa-triangle-exclamation text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Stok Habis</p>
                        <h3 class="fw-bold text-danger mb-0">
                            {{ number_format($outOfStock, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                        <i class="fa-solid fa-box-open text-danger fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Table Card --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Daftar Stok Produk</h5>
        </div>

        <div class="card-body">

            {{-- Search and Filter --}}
            <form action="{{ route('owner.stocks.index') }}"
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fa-solid fa-search text-muted"></i>
                        </span>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari SKU atau nama produk..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="stock_status" class="form-select">
                        <option value="">Semua Kondisi Stok</option>

                        <option value="aman"
                            {{ request('stock_status') == 'aman' ? 'selected' : '' }}>
                            Stok Aman
                        </option>

                        <option value="minimum"
                            {{ request('stock_status') == 'minimum' ? 'selected' : '' }}>
                            Stok Minimum
                        </option>

                        <option value="habis"
                            {{ request('stock_status') == 'habis' ? 'selected' : '' }}>
                            Stok Habis
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-agripos flex-grow-1">
                        <i class="fa-solid fa-filter me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('owner.stocks.index') }}"
                       class="btn btn-outline-secondary"
                       title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>

            </form>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="50">No.</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Minimum</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $index => $product)

                            <tr>
                                <td>
                                    {{ $products->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $product->sku }}
                                    </span>
                                </td>

                                <td>
                                    {{ $product->product_name }}
                                </td>

                                <td>
                                    {{ $product->category->category_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $product->unit }}
                                </td>

                                <td>
                                    <span class="fw-bold">
                                        {{ number_format($product->current_stock, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    {{ number_format($product->minimum_stock, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($product->current_stock == 0)
                                        <span class="badge badge-danger">
                                            Habis
                                        </span>

                                    @elseif($product->current_stock <= $product->minimum_stock)
                                        <span class="badge badge-warning text-dark">
                                            Stok Minimum
                                        </span>

                                    @else
                                        <span class="badge badge-success">
                                            Aman
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fa-solid fa-box-open fs-1 text-muted mb-3"></i>

                                    <p class="text-muted mb-0">
                                        Data stok produk tidak ditemukan.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="row align-items-center mt-4">

                {{-- Informasi data --}}
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-muted small">
                        Menampilkan
                        <strong>{{ $products->firstItem() ?? 0 }}</strong>
                        -
                        <strong>{{ $products->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $products->total() }}</strong>
                        produk
                    </span>
                </div>
            
                {{-- Navigasi --}}
                <div class="col-md-6 d-flex justify-content-center justify-content-md-end">
                    <nav aria-label="Navigasi halaman">
                        <ul class="pagination pagination-sm mb-0">
            
                            {{-- Previous --}}
                            @if ($products->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">‹</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link"
                                       href="{{ $products->previousPageUrl() }}">
                                        ‹
                                    </a>
                                </li>
                            @endif
            
                            {{-- Nomor halaman --}}
                            @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                <li class="page-item {{ $products->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endforeach
            
                            {{-- Next --}}
                            @if ($products->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link"
                                       href="{{ $products->nextPageUrl() }}">
                                        ›
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">›</span>
                                </li>
                            @endif
            
                        </ul>
                    </nav>
                </div>
            
            </div>

        </div>
    </div>

</div>

@endsection
