```blade
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Stok</h4>
            <p class="text-muted mb-0">Daftar seluruh aktivitas stok masuk dan stok keluar.</p>
        </div>

        <a href="{{ route('owner.stocks.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('owner.stocks.history') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Cari Produk</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari SKU atau nama produk..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Jenis Transaksi</label>
                        <select name="transaction_type" class="form-select">
                            <option value="">Semua Transaksi</option>
                            <option value="Masuk" {{ request('transaction_type') == 'Masuk' ? 'selected' : '' }}>
                                Stok Masuk
                            </option>
                            <option value="Keluar" {{ request('transaction_type') == 'Keluar' ? 'selected' : '' }}>
                                Stok Keluar
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Dari Tanggal</label>
                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ request('start_date') }}"
                        >
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Sampai Tanggal</label>
                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ request('end_date') }}"
                        >
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-agripos flex-grow-1">
                            <i class="fas fa-search me-1"></i> Cari
                        </button>
                        <a href="{{ route('owner.stocks.history') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Riwayat --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Data Riwayat Transaksi Stok</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Jenis Transaksi</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Stok Sebelum</th>
                            <th class="text-center">Stok Sesudah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($stocks as $index => $stock)
                            <tr>
                                <td>
                                    {{ $stocks->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $stock->transaction_date
                                        ? \Carbon\Carbon::parse($stock->transaction_date)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $stock->product->product_name ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        SKU: {{ $stock->product->sku ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    @if($stock->transaction_type == 'Masuk')
                                        <span class="badge bg-success">
                                            <i class="fas fa-arrow-down me-1"></i> Masuk
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-arrow-up me-1"></i> Keluar
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center fw-semibold">
                                    {{ number_format($stock->quantity, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($stock->stock_before, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($stock->stock_after, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $stock->description ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">
                                        Belum ada riwayat transaksi stok.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Menampilkan
                    {{ $stocks->firstItem() ?? 0 }} -
                    {{ $stocks->lastItem() ?? 0 }}
                    dari {{ $stocks->total() }} data
                </small>

                {{ $stocks->withQueryString()->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
```