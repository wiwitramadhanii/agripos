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

        .navbar {
            width: 100%;
            height: 70px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar .dropdown-item {
            font-size: 14px;
        }

        .navbar .dropdown-item:hover {
            background-color: #f1f5f9;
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
            min-height: 100vh;
            background-color: #f8f9fa;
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

        .btn-agripos {
            background-color: #198754;
            border-color: #198754;
            color: #fff;
        }

        .btn-agripos:hover {
            background-color: #157347;
            border-color: #146c43;
            color: #fff;
        }

        .btn-agripos:focus {
            box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 0;
        }

        .pagination .page-link {
            min-width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 10px;
            border: 1px solid #dee2e6;
            border-radius: 6px !important;
            color: #495057;
            font-size: 13px;
            text-decoration: none;
        }

        .pagination .page-item.active .page-link {
            background-color: #157347;
            border-color: #146c43;
            color: #fff;
        }

        .pagination .page-item.disabled .page-link {
            color: #adb5bd;
            background-color: #f8f9fa;
        }

        .btn-tambah-cabang {
            background-color: #24734a;
            color: white;
            border: 1px solid #24734a;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.2s;
        }

        .btn-tambah-cabang:hover {
            background-color: #195c39;
            border-color: #195c39;
            color: white;
        }

        .badge-success {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            background: #E5F6EC !important;
            color: #16834E !important;

            border: 1px solid #B7E4C7;
            border-radius: 50px;

            padding: 7px 14px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.3px;

            box-shadow: 0 2px 5px rgba(25, 135, 84, 0.06);
        }

        .badge-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            background: #F1F3F5 !important;
            color: #68737D !important;

            border: 1px solid #DCE1E5;
            border-radius: 50px;

            padding: 7px 14px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.3px;

            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
        }

        /* Ikon badge */
        .badge-success i {
            color: #198754 !important;
            font-size: 8px;
        }

        .badge-secondary i {
            color: #89939C !important;
            font-size: 8px;
        }

        /* Hover Effect */
        .badge-success,
        .badge-secondary {
            transition: all 0.2s ease;
        }

        .badge-success:hover {
            background: #D1F0DD !important;
            border-color: #8DD3A9;
            transform: translateY(-1px);
        }

        .badge-secondary:hover {
            background: #E5E9ED !important;
            transform: translateY(-1px);
        }

        /* LOGOUT BUTTON */
        .logout-form {
            margin: 0;
            width: 100%;
        }

        .logout-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 11px 16px;
            border: 1px solid #ffe0e0;
            border-radius: 10px;
            background: #fff5f5;
            color: #dc3545;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .logout-button i {
            font-size: 15px;
        }

        .logout-button:hover {
            background: #dc3545;
            color: #ffffff;
            border-color: #dc3545;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.2);
            transform: translateY(-2px);
        }

        .logout-button:active {
            transform: scale(0.97);
        }

        .logout-button:focus-visible {
            outline: 3px solid rgba(220, 53, 69, 0.25);
            outline-offset: 3px;
        }
    </style>
</head>

<body>

    @include('dashboard.sidebar')

    <div class="wrapper">
        <div class="main-content">
            @include('dashboard.navbar')

            <main class="p-4">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- <main class="main-content">

        @include('dashboard.navbar')

        @yield('content')

    </main> --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>


</html>
