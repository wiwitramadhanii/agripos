
@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Produk</h4>
            <p class="text-muted mb-0">
                Kelola data produk, harga, dan persediaan barang.
            </p>
        </div>

        <a href="{{ route('owner.products.create') }}"
           class="btn btn-success">
            <i class="fas fa-plus me-1"></i>
            Tambah Produk
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Produk</p>
                        <h4 class="fw-bold mb-0">
                            {{ $products->total() }}
                        </h4>
                    </div>
                    <div class="text-primary fs-2">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Stok Menipis</p>
                        <h4 class="fw-bold text-warning mb-0">
                            {{ \App\Models\Product::whereColumn('current_stock', '<=', 'minimum_stock')
                                ->where('current_stock', '>', 0)->count() }}
                        </h4>
                    </div>
                    <div class="text-warning fs-2">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Stok Habis</p>
                        <h4 class="fw-bold text-danger mb-0">
                            {{ \App\Models\Product::where('current_stock', 0)->count() }}
                        </h4>
                    </div>
                    <div class="text-danger fs-2">
                        <i class="fas fa-box-open"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Produk --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-boxes me-2 text-success"></i>
                Daftar Produk
            </h6>
        </div>

        <div class="card-body">

            {{-- Pencarian dan Filter --}}
            <form action="{{ route('owner.products.index') }}"
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari SKU atau nama produk..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Models\Category::orderBy('category_name')->get() as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-filter me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('owner.products.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>SKU / Nama Produk</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Harga Modal</th>
                            <th>Harga Grosir</th>
                            <th>Harga Eceran</th>
                            <th>Stok</th>
                            <th>Status Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $index => $product)

                            <tr>
                                <td>
                                    {{ $products->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $product->product_name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $product->sku }}
                                    </small>
                                </td>

                                <td>
                                    {{ $product->category->category_name ?? '-' }}
                                </td>

                                <td>{{ $product->unit }}</td>

                                <td>
                                    Rp{{ number_format($product->capital_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp{{ number_format($product->wholesale_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp{{ number_format($product->retail_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ number_format($product->current_stock, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    @if($product->current_stock <= 0)
                                        <span class="badge badge-danger">
                                            Habis
                                        </span>
                                    @elseif($product->current_stock <= $product->minimum_stock)
                                        <span class="badge badge-warning text-dark">
                                            Stok Menipis
                                        </span>
                                    @else
                                        <span class="badge badge-success">
                                            Tersedia
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('owner.products.edit', $product->id) }}"
                                            class="btn btn-sm btn-light border"
                                           title="Edit">
                                           <i class="fa-solid fa-pen text-warning"></i>
                                        </a>

                                        <form action="{{ route('owner.products.destroy', $product->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-light border"
                                                    title="Hapus">
                                                    <i class="fa-solid fa-trash text-danger"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="fas fa-box-open text-muted fs-1 mb-3"></i>
                                    <p class="text-muted mb-0">
                                        Belum ada data produk.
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
