@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="container-fluid dashboard-page">

        {{-- HEADER DASHBOARD --}}
        <div class="dashboard-header mb-4">
            <div>
                <h4 class="font-weight-bold mb-1">
                    Dashboard
                </h4>

                <p class="text-muted mb-0">
                    Ringkasan aktivitas dan kondisi operasional cabang.
                </p>
            </div>

            @if (isset($branch))
                <div class="active-branch-label">
                    <i class="fas fa-store mr-2"></i>
                    {{ $branch->branch_name }}
                </div>
            @endif
        </div>

        {{-- PILIH CABANG OWNER --}}
        @if (auth()->user()->role === 'owner')

            <div class="card branch-card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <form action="{{ route('owner.switchBranch') }}" method="POST">
                        @csrf

                        <label for="branch_id" class="form-label fw-semibold">
                            Pilih Cabang
                        </label>

                        <div class="branch-dropdown">
                            <select name="branch_id" id="branch_id" class="form-control branch-select"
                                onchange="this.form.submit()" required>
                                <option value="all" {{ (string) session('active_branch') === 'all' ? 'selected' : '' }}>
                                    Semua Cabang
                                </option>

                                @foreach ($branches->where('status', 'aktif') as $item)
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
                    </form>

                </div>
            </div>

        @endif

        {{-- PESAN NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}

                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- RINGKASAN DASHBOARD --}}
        <div class="row">

            {{-- OMZET --}}
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="summary-card revenue-card">

                    <div class="summary-content">
                        <div>
                            <span class="summary-label">
                                Omzet Hari Ini
                            </span>

                            <h4 class="summary-value">
                                Rp{{ number_format($todayRevenue ?? 0, 0, ',', '.') }}
                            </h4>
                        </div>

                        <div class="summary-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>

                    <div class="summary-footer">
                        Total penjualan hari ini
                    </div>

                </div>
            </div>

            {{-- LABA KOTOR --}}
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="summary-card profit-card">

                    <div class="summary-content">
                        <div>
                            <span class="summary-label">
                                Laba Kotor Hari Ini
                            </span>

                            <h4 class="summary-value">
                                Rp{{ number_format($todayGrossProfit ?? 0, 0, ',', '.') }}
                            </h4>
                        </div>

                        <div class="summary-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>

                    <div class="summary-footer">
                        Omzet dikurangi HPP
                    </div>

                </div>
            </div>

            {{-- PIUTANG --}}
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="summary-card receivable-card">

                    <div class="summary-content">
                        <div>
                            <span class="summary-label">
                                Sisa Piutang
                            </span>

                            <h4 class="summary-value">
                                Rp{{ number_format($totalReceivables ?? 0, 0, ',', '.') }}
                            </h4>
                        </div>

                        <div class="summary-icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                    </div>

                    <div class="summary-footer">
                        Total piutang belum lunas
                    </div>

                </div>
            </div>


            {{-- STOK MENIPIS --}}
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="summary-card stock-card">

                    <div class="summary-content">
                        <div>
                            <span class="summary-label">
                                Produk Stok Menipis
                            </span>

                            <h4 class="summary-value">
                                {{ number_format($lowStockProducts->count(), 0, ',', '.') }}
                                <small>Produk</small>
                            </h4>
                        </div>

                        <div class="summary-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>

                    <div class="summary-footer">
                        Stok mencapai batas minimum
                    </div>

                </div>
            </div>


        </div>


        {{-- ========================================= --}}
        {{-- RINGKASAN PENJUALAN SELURUH CABANG --}}
        {{-- ========================================= --}}

        <div class="card border-0 shadow-sm mb-4 owner-summary-card">

            <div class="card-header bg-white py-3">
                <h5 class="font-weight-bold mb-1">
                    <i class="fas fa-chart-bar text-success mr-2"></i>
                    Ringkasan Penjualan Per Cabang
                </h5>

                <small class="text-muted">
                    Akumulasi seluruh transaksi dari masing-masing cabang.
                </small>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Cabang</th>
                                <th class="text-right">Omzet Keseluruhan</th>
                                <th class="text-center">Jumlah Transaksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($salesSummary as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="owner-table-icon mr-2">
                                                <i class="fas fa-store"></i>
                                            </div>

                                            <strong>
                                                {{ $item->branch_name }}
                                            </strong>
                                        </div>
                                    </td>

                                    <td class="text-right font-weight-bold text-success">
                                        Rp{{ number_format($item->total_omzet, 0, ',', '.') }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge badge-primary px-3 py-2">
                                            {{ number_format($item->total_transaksi, 0, ',', '.') }}
                                            Transaksi
                                        </span>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        Belum ada data cabang.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                        @if ($salesSummary->isNotEmpty())
                            <tfoot>
                                <tr class="font-weight-bold">
                                    <td>Total Keseluruhan</td>

                                    <td class="text-right text-success">
                                        Rp{{ number_format($salesSummary->sum('total_omzet'), 0, ',', '.') }}
                                    </td>

                                    <td class="text-center">
                                        {{ number_format($salesSummary->sum('total_transaksi'), 0, ',', '.') }}
                                        Transaksi
                                    </td>
                                </tr>
                            </tfoot>
                        @endif

                    </table>

                </div>

            </div>

        </div>


        {{-- ========================================= --}}
        {{-- DAFTAR STOK MENIPIS PER CABANG --}}
        {{-- ========================================= --}}

        <div class="card border-0 shadow-sm mb-4 owner-summary-card">

            <div class="card-header bg-white py-3">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <div>
                        <h5 class="font-weight-bold mb-1">
                            <i class="fas fa-exclamation-triangle text-danger mr-2"></i>
                            Stok Menipis Per Cabang
                        </h5>

                        <small class="text-muted">
                            Daftar produk yang stoknya mencapai atau di bawah batas minimum.
                        </small>
                    </div>

                    <span class="badge badge-danger px-3 py-2 mt-2">
                        {{ $lowStockProducts->count() }} Produk
                    </span>

                </div>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Cabang</th>
                                <th>Produk</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Minimum</th>
                                <th class="text-center">Kondisi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($lowStockProducts as $product)
                                <tr>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="owner-table-icon mr-2">
                                                <i class="fas fa-store"></i>
                                            </div>

                                            <strong>
                                                {{ $product->branch->branch_name ?? 'Cabang tidak ditemukan' }}
                                            </strong>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $product->product_name }}
                                    </td>

                                    <td class="text-center">
                                        <span class="font-weight-bold text-danger">
                                            {{ number_format($product->current_stock, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        {{ number_format($product->minimum_stock, 0, ',', '.') }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge badge-danger px-3 py-2">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            Stok Menipis
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center py-4">

                                        <i class="fas fa-check-circle text-success fa-2x mb-2"></i>

                                        <p class="text-muted mb-0">
                                            Semua produk memiliki stok di atas batas minimum.
                                        </p>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- INFORMASI HPP --}}
        <div class="card border-0 shadow-sm cost-card mb-4">

            <div class="card-body">

                <div class="d-flex align-items-center">

                    <div class="cost-icon mr-3">
                        <i class="fas fa-box-open"></i>
                    </div>

                    <div>
                        <span class="text-muted small">
                            Total Harga Pokok Penjualan (HPP) Hari Ini
                        </span>

                        <h5 class="font-weight-bold mb-0">
                            Rp{{ number_format($todayCost ?? 0, 0, ',', '.') }}
                        </h5>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <style>
        /* =========================================
               DASHBOARD AGRI POS
            ========================================= */

        .dashboard-page {
            padding: 10px 5px 35px;
            color: #263238;
        }

        /* =========================================
               HEADER
            ========================================= */

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .dashboard-header h4 {
            font-size: 23px;
            font-weight: 700;
            color: #263238;
            letter-spacing: -0.4px;
        }

        .dashboard-header p {
            font-size: 13px;
            color: #87919a !important;
        }

        .active-branch-label {
            display: inline-flex;
            align-items: center;
            background: #eaf7ef;
            color: #198754;
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #d4edda;
        }

        /* =========================================
               PILIH CABANG
            ========================================= */

        .branch-card {
            border-radius: 13px;
            border: 1px solid #edf0f2 !important;
            box-shadow: 0 3px 14px rgba(0, 0, 0, 0.035) !important;
        }

        .branch-card .card-body {
            padding: 22px;
        }

        .branch-card label {
            color: #344054;
            font-size: 14px;
        }

        .branch-dropdown {
            position: relative;
            max-width: 480px;
        }

        .branch-select {
            height: 46px;
            border-radius: 9px;
            border: 1px solid #e0e5e9;
            background-color: #fff;
            font-size: 13px;
            color: #344054;
            padding: 0 42px 0 14px;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            transition: all 0.2s ease;
        }

        .branch-select:hover {
            border-color: #198754;
        }

        .branch-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.10);
            outline: none;
        }

        .dropdown-arrow {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #198754;
            font-size: 12px;
            pointer-events: none;
        }

        /* =========================================
               NOTIFIKASI
            ========================================= */

        .dashboard-page .alert {
            border: none;
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 13px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.035);
        }

        .dashboard-page .alert-success {
            background: #eaf7ef;
            color: #198754;
        }

        .dashboard-page .alert-danger {
            background: #fff0f0;
            color: #dc3545;
        }

        /* =========================================
               SUMMARY CARDS
            ========================================= */

        .summary-card {
            position: relative;
            height: 100%;
            min-height: 155px;
            padding: 21px;
            border-radius: 13px;
            background: #ffffff;
            border: 1px solid #edf0f2;
            box-shadow: 0 3px 13px rgba(0, 0, 0, 0.035);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            overflow: hidden;
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(0, 0, 0, 0.075);
        }

        .summary-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .summary-label {
            display: block;
            color: #818b95;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 12px;
        }

        .summary-value {
            color: #263238;
            font-size: 22px;
            font-weight: 750;
            margin-bottom: 0;
            line-height: 1.3;
            word-break: break-word;
        }

        .summary-value small {
            color: #87919a;
            font-size: 12px;
            font-weight: 500;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .summary-footer {
            border-top: 1px solid #f0f2f4;
            margin-top: 17px;
            padding-top: 11px;
            color: #929ba4;
            font-size: 11px;
        }

        /* Omzet */

        .revenue-card {
            border-left: 4px solid #198754;
        }

        .revenue-card .summary-icon {
            background: #e8f5ed;
            color: #198754;
        }

        /* Laba */

        .profit-card {
            border-left: 4px solid #0d6efd;
        }

        .profit-card .summary-icon {
            background: #eaf2ff;
            color: #0d6efd;
        }

        /* Piutang */

        .receivable-card {
            border-left: 4px solid #e6a23c;
        }

        .receivable-card .summary-icon {
            background: #fff5e5;
            color: #e6a23c;
        }

        /* Stok */

        .stock-card {
            border-left: 4px solid #dc3545;
        }

        .stock-card .summary-icon {
            background: #fff0f1;
            color: #dc3545;
        }

        /* =========================================
               OWNER SUMMARY TABLE
            ========================================= */

        .owner-summary-card {
            background: #ffffff;
            border-radius: 13px;
            border: 1px solid #edf0f2 !important;
            box-shadow: 0 3px 14px rgba(0, 0, 0, 0.04) !important;
            overflow: hidden;
        }

        .owner-summary-card .card-header {
            background: #ffffff;
            border-bottom: 1px solid #edf0f2;
            padding: 20px 22px !important;
        }

        .owner-summary-card .card-header h5 {
            color: #263238;
            font-size: 15px;
            font-weight: 700;
        }

        .owner-summary-card .card-header small {
            color: #929ba4;
            font-size: 12px;
        }

        .owner-summary-card .card-body {
            padding: 20px 22px;
        }

        .owner-summary-card .table {
            margin-bottom: 0;
            color: #475467;
            font-size: 13px;
        }

        .owner-summary-card .table thead th {
            background: #f7f9fa;
            color: #687581;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            white-space: nowrap;
            border-top: none;
            border-bottom: 1px solid #e9edf0;
            padding: 14px 13px;
        }

        .owner-summary-card .table tbody td {
            vertical-align: middle;
            padding: 14px 13px;
            border-top: 1px solid #f0f2f4;
        }

        .owner-summary-card .table tbody tr {
            transition: background 0.2s ease;
        }

        .owner-summary-card .table tbody tr:hover {
            background: #f8fbf9;
        }

        .owner-summary-card .table tfoot {
            background: #f4f8f5;
            border-top: 2px solid #dce9df;
        }

        .owner-summary-card .table tfoot td {
            padding: 15px 13px;
            vertical-align: middle;
            color: #263238;
        }

        .owner-table-icon {
            width: 35px;
            height: 35px;
            min-width: 35px;
            border-radius: 9px;
            background: #eaf7ef;
            color: #198754;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 13px;
        }

        /* =========================================
               BADGES
            ========================================= */

        .owner-summary-card .badge {
            display: inline-block;
            padding: 7px 11px !important;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        .owner-summary-card .badge-primary {
            background: #eaf2ff;
            color: #0d6efd;
        }

        .owner-summary-card .badge-danger {
            background: #fff0f1;
            color: #dc3545;
        }

        /* =========================================
               HPP CARD
            ========================================= */

        .cost-card {
            border-radius: 13px;
            border: 1px solid #edf0f2 !important;
            box-shadow: 0 3px 14px rgba(0, 0, 0, 0.04) !important;
        }

        .cost-card .card-body {
            padding: 22px;
        }

        .cost-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 12px;
            background: #f0f3f5;
            color: #59636e;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
        }

        .cost-card h5 {
            color: #263238;
            font-size: 20px;
            margin-top: 5px;
        }

        .cost-card .text-muted {
            font-size: 12px;
        }

        /* =========================================
               RESPONSIVE TABLET
            ========================================= */

        @media (max-width: 991px) {
            .summary-card {
                min-height: 145px;
                padding: 18px;
            }

            .summary-value {
                font-size: 19px;
            }

            .owner-summary-card .card-header,
            .owner-summary-card .card-body {
                padding: 17px !important;
            }
        }

        /* =========================================
               RESPONSIVE MOBILE
            ========================================= */

        @media (max-width: 576px) {

            .dashboard-page {
                padding: 5px 0 25px;
            }

            .dashboard-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }

            .dashboard-header h4 {
                font-size: 20px;
            }

            .dashboard-header p {
                font-size: 12px;
            }

            .active-branch-label {
                font-size: 12px;
                padding: 8px 12px;
            }

            .branch-card .card-body {
                padding: 17px;
            }

            .branch-dropdown {
                max-width: 100%;
            }

            .summary-card {
                min-height: 135px;
                padding: 17px;
            }

            .summary-value {
                font-size: 18px;
            }

            .summary-icon {
                width: 42px;
                height: 42px;
                min-width: 42px;
                font-size: 17px;
            }

            .summary-footer {
                font-size: 10px;
            }

            .owner-summary-card .card-header {
                padding: 16px !important;
            }

            .owner-summary-card .card-body {
                padding: 12px !important;
            }

            .owner-summary-card .card-header h5 {
                font-size: 13px;
            }

            .owner-summary-card .card-header small {
                font-size: 11px;
            }

            .owner-summary-card .table {
                font-size: 12px;
            }

            .owner-summary-card .table thead th {
                font-size: 10px;
                padding: 11px 10px;
            }

            .owner-summary-card .table tbody td,
            .owner-summary-card .table tfoot td {
                padding: 12px 10px;
            }

            .owner-table-icon {
                width: 30px;
                height: 30px;
                min-width: 30px;
            }

            .cost-card .card-body {
                padding: 17px;
            }

            .cost-card h5 {
                font-size: 17px;
            }
        }
    </style>

@endsection
