
@extends('layouts.app')

@section('title', 'Pembelian Barang')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pembelian Barang</h4>
            <p class="text-muted mb-0">
                Riwayat pembelian dan barang masuk
            </p>
        </div>

        <a href="{{ route('owner.purchases.create') }}"
           class="btn btn-agripos">
            <i class="fa fa-plus me-1"></i>
            Tambah Pembelian
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('owner.purchases.index') }}"
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari produk atau supplier..."
                           value="{{ request('search') }}">
                </div>

                @if(auth()->user()->isOwner())
                    <div class="col-md-4">
                        <select name="branch_id" class="form-select">
                            <option value="">Semua Cabang</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-md-3">
                    <button class="btn btn-agripos">
                        <i class="fa fa-search"></i> Cari
                    </button>

                    <a href="{{ route('owner.purchases.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            @if(auth()->user()->isOwner())
                                <th>Cabang</th>
                            @endif
                            <th>Produk</th>
                            <th>Supplier</th>
                            <th>Jumlah</th>
                            <th>Harga Modal</th>
                            <th>Total</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($purchases as $purchase)
                            <tr>
                                <td>
                                    {{ $purchases->firstItem() + $loop->index }}
                                </td>

                                @if(auth()->user()->isOwner())
                                    <td>
                                        {{ $purchase->branch->branch_name }}
                                    </td>
                                @endif

                                <td>
                                    <div class="fw-semibold">
                                        {{ $purchase->product->product_name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $purchase->product->sku }}
                                    </small>
                                </td>

                                <td>{{ $purchase->supplier_name }}</td>

                                <td>
                                    {{ number_format($purchase->quantity) }}
                                </td>

                                <td>
                                    Rp{{ number_format($purchase->purchase_price, 0, ',', '.') }}
                                </td>

                                <td class="fw-semibold">
                                    Rp{{ number_format($purchase->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $purchase->created_at->format('d/m/Y') }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('owner.purchases.edit', $purchase->id) }}"
                                            class="btn btn-sm btn-light border"
                                           title="Detail">
                                           <i class="fa-solid fa-pen text-warning"></i>
                                        </a>

                                        <form action="{{ route('owner.purchases.destroy', $purchase->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pembelian ini? Stok akan dikoreksi.')">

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
                                <td colspan="{{ auth()->user()->isOwner() ? 9 : 8 }}"
                                    class="text-center py-4 text-muted">
                                    Belum ada transaksi pembelian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

                <small class="text-muted">
                    Menampilkan {{ $purchases->firstItem() ?? 0 }}
                    sampai {{ $purchases->lastItem() ?? 0 }}
                    dari {{ $purchases->total() }} transaksi
                </small>

                {{ $purchases->links() }}

            </div>

        </div>
    </div>

</div>

@endsection
