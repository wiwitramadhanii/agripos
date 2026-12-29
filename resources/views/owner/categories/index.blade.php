
@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')
<div class="container-fluid">

    {{-- Header Halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kategori Produk</h4>
            <p class="text-muted mb-0">
                Kelola kategori produk AGRI POS.
            </p>
        </div>

        <a href="{{ route('owner.categories.create') }}"
           class="btn btn-success mt-2 mt-md-0">
            <i class="fa fa-plus me-1"></i> Tambah Kategori
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa fa-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fa fa-exclamation-circle me-1"></i>
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Ringkasan Kategori --}}
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded p-3 bg-success bg-opacity-10 me-3">
                        <i class="fa fa-tags fa-2x text-success"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Kategori</p>
                        <h4 class="fw-bold mb-0">
                            {{ $categories->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded p-3 bg-primary bg-opacity-10 me-3">
                        <i class="fa fa-check-circle fa-2x text-primary"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Kategori Aktif</p>
                        <h4 class="fw-bold mb-0">
                            {{ $categories->where('status', 'Aktif')->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded p-3 bg-danger bg-opacity-10 me-3">
                        <i class="fa fa-ban fa-2x text-danger"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Kategori Nonaktif</p>
                        <h4 class="fw-bold mb-0">
                            {{ $categories->where('status', 'Nonaktif')->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Kategori --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="fa fa-list me-2 text-success"></i>
                Daftar Kategori Produk
            </h5>
        </div>

        <div class="card-body">

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle"
                       id="categoryTable">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            {{-- <th>Kode Kategori</th> --}}
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>

                            <th>Status</th>
                            <th width="130" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $category->category_name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $category->description ?: '-' }}
                                </td>

                                <td>
                                    @if($category->status === 'Aktif')
                                        <span class="badge badge-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('owner.categories.edit', $category->id) }}"
                                            class="btn btn-sm btn-light border"
                                           title="Edit">
                                           <i class="fa-solid fa-pen text-warning"></i>
                                        </a>

                                        <form action="{{ route('owner.categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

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
                                <td colspan="{{ auth()->user()->role === 'owner' ? 7 : 6 }}"
                                    class="text-center py-5">

                                    <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>

                                    <p class="text-muted mb-2">
                                        Belum ada kategori produk.
                                    </p>

                                    <a href="{{ route('owner.categories.create') }}"
                                       class="btn btn-success btn-sm">
                                        <i class="fa fa-plus"></i>
                                        Tambah Kategori
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div id="emptySearch" class="text-center text-muted py-3"
                 style="display:none;">
                Kategori tidak ditemukan.
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchCategory');
    const statusFilter = document.getElementById('filterStatus');
    const branchFilter = document.getElementById('filterBranch');
    const tableRows = document.querySelectorAll('#categoryTable tbody tr');
    const emptySearch = document.getElementById('emptySearch');

    function filterCategories() {

        const keyword = searchInput.value.toLowerCase();
        const status = statusFilter.value.toLowerCase();
        const branch = branchFilter
            ? branchFilter.value.toLowerCase()
            : '';

        let visibleCount = 0;

        tableRows.forEach(function (row) {

            const text = row.innerText.toLowerCase();

            const statusCell = row.querySelector('td:nth-last-child(2)');
            const branchCell = branchFilter
                ? row.querySelector('td:nth-last-child(3)')
                : null;

            const rowStatus = statusCell
                ? statusCell.innerText.toLowerCase().trim()
                : '';

            const rowBranch = branchCell
                ? branchCell.innerText.toLowerCase().trim()
                : '';

            const matchKeyword = text.includes(keyword);
            const matchStatus = !status || rowStatus === status;
            const matchBranch = !branch || rowBranch === branch;

            const show = matchKeyword && matchStatus && matchBranch;

            row.style.display = show ? '' : 'none';

            if (show) visibleCount++;
        });

        emptySearch.style.display =
            visibleCount === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterCategories);
    statusFilter.addEventListener('change', filterCategories);

    if (branchFilter) {
        branchFilter.addEventListener('change', filterCategories);
    }

});
</script>
@endpush
