
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AGRI POS - Bintang Timur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            background: #f4f7f5;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #174b32;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 15px;
            color: white;
        }

        .sidebar h4 {
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: #dce9df;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 7px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #24734a;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <h4><i class="fa-solid fa-leaf"></i> AGRI POS</h4>

        <small class="text-white-50">MENU UTAMA</small>

        <a href="{{ route('dashboard') }}" class="active">
            <i class="fa-solid fa-house me-2"></i> Dashboard
        </a>

        <a href="#">
            <i class="fa-solid fa-cash-register me-2"></i> Kasir
        </a>

        <a href="#">
            <i class="fa-solid fa-box me-2"></i> Produk & Stok
        </a>

        <a href="#">
            <i class="fa-solid fa-cart-shopping me-2"></i> Pembelian
        </a>

        <a href="#">
            <i class="fa-solid fa-wallet me-2"></i> Piutang
        </a>

        <a href="#">
            <i class="fa-solid fa-store me-2"></i> Cabang
        </a>

        <a href="#">
            <i class="fa-solid fa-database me-2"></i> Data & Backup
        </a>
    </aside>

    <main class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">AGRI POS - Bintang Timur</h5>
                <small class="text-muted">Sistem Informasi Penjualan dan Persediaan</small>
            </div>

            <div>
                <span class="badge bg-success">Mode Pengembangan</span>
            </div>
        </div>

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
