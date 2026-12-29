
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Karyawan</h4>
            <p class="text-muted mb-0">
                Kelola data admin dan kasir AGRI POS.
            </p>
        </div>

        <a href="{{ route('owner.employee.create') }}"
           class="btn btn-success">
            <i class="fa-solid fa-plus me-2"></i>
            Tambah Karyawan
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Karyawan</p>
                        <h3 class="fw-bold mb-0">
                            {{ $totalKaryawan }}
                        </h3>
                    </div>
                    <div class="rounded-3 bg-success bg-opacity-10
                                text-success p-3">
                        <i class="fa-solid fa-users fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Admin</p>
                        <h3 class="fw-bold mb-0">
                            {{ $totalAdmin }}
                        </h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10
                                text-primary p-3">
                        <i class="fa-solid fa-user-shield fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Kasir</p>
                        <h3 class="fw-bold mb-0">
                            {{ $totalKasir }}
                        </h3>
                    </div>
                    <div class="rounded-3 bg-warning bg-opacity-10
                                text-warning p-3">
                        <i class="fa-solid fa-cash-register fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Karyawan --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">Daftar Karyawan</h5>
            <small class="text-muted">
                Informasi seluruh admin dan kasir.
            </small>
        </div>

        <div class="card-body px-4">

            {{-- Filter --}}
            <form action="{{ route('owner.employee.index') }}"
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fa-solid fa-search"></i>
                        </span>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari ID, nama, username..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="admin"
                            {{ request('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                        <option value="kasir"
                            {{ request('role') == 'kasir' ? 'selected' : '' }}>
                            Kasir
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="1"
                            {{ request('status') === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0"
                            {{ request('status') === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-fill">
                        Filter
                    </button>

                    <a href="{{ route('owner.employee.index') }}"
                       class="btn btn-light border">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>

            </form>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table align-middle table-hover">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>ID Karyawan</th>
                            <th>Nama Karyawan</th>
                            <th>Role</th>
                            <th>Cabang</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($karyawans as $index => $karyawan)

                            <tr>
                                <td>
                                    {{ $karyawans->firstItem() + $index }}
                                </td>
                                
                                <td>
                                    <span class="fw-semibold">
                                        {{ $karyawan->employee_id ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-success
                                                    bg-opacity-10 text-success
                                                    d-flex align-items-center
                                                    justify-content-center me-2"
                                             style="width:38px;height:38px;">
                                            <i class="fa-solid fa-user"></i>
                                        </div>

                                        <span class="fw-semibold">
                                            {{ $karyawan->name ?? '-' }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    @if($karyawan->role == 'admin')
                                        <span class="badge bg-primary bg-opacity-10
                                                     text-primary">
                                            Admin
                                        </span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10
                                                     text-dark">
                                            Kasir
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $karyawan->branch?->branch_name ?? '-' }}
                                </td>

                                <td>
                                    @if($karyawan->is_active)
                                        <span class="badge badge-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('owner.employee.edit', $karyawan->id) }}"
                                           class="btn btn-sm btn-light border"
                                           title="Edit">
                                            <i class="fa-solid fa-pen text-warning"></i>
                                        </a>

                                        <form action="{{ route('owner.employee.toggleStatus', $karyawan->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-light border"
                                                    title="Ubah Status">
                                                <i class="fa-solid fa-power-off text-success"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('owner.employee.destroy', $karyawan->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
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
                                <td colspan="8" class="text-center py-5">
                                    <i class="fa-solid fa-users fa-3x
                                              text-muted mb-3"></i>
                                    <p class="text-muted mb-0">
                                        Data karyawan belum tersedia.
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
                    Menampilkan {{ $karyawans->firstItem() ?? 0 }}
                    sampai {{ $karyawans->lastItem() ?? 0 }}
                    dari {{ $karyawans->total() }} karyawan
                </small>

                {{ $karyawans->links() }}

            </div>

        </div>
    </div>

</div>
@endsection
