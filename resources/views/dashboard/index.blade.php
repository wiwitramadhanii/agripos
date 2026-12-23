@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h4 class="mb-4">Dashboard</h4>

    <div class="row mb-4">
        <div class="col-md-4">
    
            <label class="font-weight-bold">
                <i class="fas fa-store mr-1"></i>
                Pilih Cabang Aktif
            </label>
    
            <form action="{{ route('branches.select') }}" method="POST">
                @csrf
    
                <div class="branch-dropdown">
                    <select name="branch_id"
                            class="form-control branch-select"
                            onchange="this.form.submit()">
    
                        <option value="">-- Pilih Cabang --</option>
    
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                {{ session('active_branch') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
    
                    </select>
    
                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                </div>
    
            </form>
    
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Omzet Hari Ini</small>
                <h4>Rp0</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Laba Kotor Hari Ini</small>
                <h4>Rp0</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Sisa Piutang</small>
                <h4>Rp0</h4>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Produk Stok Menipis</small>
                <h4>0 Produk</h4>
            </div>
        </div>

    </div>

    {{-- <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-1 font-weight-bold">
                Ringkasan penjualan per cabang
            </h5>
        </div>
    </div> --}}

</div>

<style>
.branch-dropdown {
    position: relative;
}

.branch-select {
    height: 45px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
    font-size: 14px;
    cursor: pointer;

    /* Hilangkan panah bawaan browser */
    appearance: none;
    -webkit-appearance: none;

    padding-right: 40px;
    background-color: #fff;
}

.branch-select:focus {
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.15);
}

.dropdown-arrow {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #198754;
    font-size: 13px;
    pointer-events: none;
    transition: transform 0.3s ease;
}
</style>
@endsection