@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        {{-- HEADER DASHBOARD --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="font-weight-bold mb-1">Dashboard</h4>
                <p class="text-muted mb-0">
                    Ringkasan aktivitas dan kondisi operasional cabang.
                </p>
            </div>
        </div>


        {{-- INFORMASI DAN PILIHAN CABANG --}}
        @if (auth()->user()->isOwner())
            <div class="card branch-card mb-4">
                <div class="card-body">
                    <form action="{{ route('owner.switchBranch') }}" method="POST">
                        @csrf

                        <label for="branch_id" class="form-label font-weight-bold">
                            <i class="fas fa-map-marker-alt text-success mr-2"></i>
                            Pilih Cabang
                        </label>

                        <div class="branch-dropdown">
                            <select name="branch_id" id="branch_id" class="form-control branch-select"
                                onchange="this.form.submit()" required>
                                <option value="all" {{ (string) session('active_branch') === 'all' ? 'selected' : '' }}>
                                    Semua Cabang
                                </option>

                                @foreach ($branches as $item)
                                    <option value="{{ $item->id }}"
                                        {{ (string) session('active_branch') === (string) $item->id ? 'selected' : '' }}>
                                        {{ $item->branch_name }}
                                    </option>
                                @endforeach
                            </select>

                            <span class="dropdown-arrow">
                                <i class="fa fa-chevron-down"></i>
                            </span>
                        </div>

                        <small class="text-muted d-block mt-2">
                            Pilih Semua Cabang untuk melihat gabungan data seluruh cabang,
                            atau pilih cabang tertentu untuk melihat data operasionalnya.
                        </small>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-light border mb-4">
                <i class="fas fa-map-marker-alt text-success mr-2"></i>
                Menampilkan data cabang:
                <strong>{{ $branchLabel }}</strong>
            </div>
        @endif


        {{-- RINGKASAN DASHBOARD --}}
        <div class="row">

            {{-- OMZET --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card dashboard-card revenue-card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Omzet Hari Ini</small>

                                <h4 class="font-weight-bold mt-2 mb-1">
                                    Rp{{ number_format($todayRevenue, 0, ',', '.') }}
                                </h4>

                                <small class="text-muted">
                                    Total seluruh penjualan
                                </small>
                            </div>

                            <div class="dashboard-icon bg-success-light text-success">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- LABA KOTOR --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card dashboard-card profit-card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Laba Kotor Hari Ini</small>

                                <h4 class="font-weight-bold mt-2 mb-1">
                                    Rp{{ number_format($todayGrossProfit, 0, ',', '.') }}
                                </h4>

                                <small class="text-muted">
                                    Omzet dikurangi HPP
                                </small>
                            </div>

                            <div class="dashboard-icon bg-primary-light text-primary">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- PIUTANG --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card dashboard-card receivable-card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Sisa Piutang</small>

                                <h4 class="font-weight-bold mt-2 mb-1">
                                    Rp{{ number_format($totalReceivables, 0, ',', '.') }}
                                </h4>

                                <small class="text-muted">
                                    Belum diterima
                                </small>
                            </div>

                            <div class="dashboard-icon bg-warning-light text-warning">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- STOK MENIPIS --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card dashboard-card stock-card border-0 shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Produk Stok Menipis</small>

                                <h4 class="font-weight-bold mt-2 mb-1">
                                    {{ number_format($lowStockProducts, 0, ',', '.') }}
                                    Produk
                                </h4>

                                <small class="text-muted">
                                    Perlu diperiksa
                                </small>
                            </div>

                            <div class="dashboard-icon bg-danger-light text-danger">
                                <i class="fas fa-boxes"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>

    <style>
        .dashboard-card {
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .dashboard-card .card-body {
            padding: 20px;
        }

        .dashboard-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .bg-success-light {
            background: rgba(25, 135, 84, 0.12);
        }

        .bg-primary-light {
            background: rgba(13, 110, 253, 0.12);
        }

        .bg-warning-light {
            background: rgba(255, 193, 7, 0.15);
        }

        .bg-danger-light {
            background: rgba(220, 53, 69, 0.12);
        }

        .branch-dropdown {
            position: relative;
        }

        .branch-select {
            height: 45px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
            font-size: 14px;
            cursor: pointer;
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
        }
    </style>

@endsection
