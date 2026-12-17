@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h4 class="mb-4">Dashboard</h4>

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

</div>

@endsection