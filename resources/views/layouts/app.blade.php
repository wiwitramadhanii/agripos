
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

</body>


</html>
