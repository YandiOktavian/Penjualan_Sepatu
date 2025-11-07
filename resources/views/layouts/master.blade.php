<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Penjualan Sepatu')</title>

    {{-- ===== Favicon ===== --}}
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">

    {{-- ===== Core CSS dari Monster ===== --}}
    <link href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">

    {{-- ===== Tambahan CSS ===== --}}
    @stack('styles')

    <style>
        /* ==== STRUKTUR DASAR ==== */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* ==== HEADER ==== */
        header {
            background: linear-gradient(90deg, #26c6da, #1e88e5);
            color: #fff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 1000;
        }

        header .search-bar input {
            border: none;
            border-radius: 20px;
            padding: 5px 15px;
            width: 200px;
            outline: none;
        }

        /* ==== SIDEBAR ==== */
        .sidebar {
            width: 250px;
            background-color: #ffffff;
            color: #333;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            border-right: 1px solid #dee2e6;
            z-index: 999;
        }

        .sidebar .sidebar-header {
            background-color: #f1f3f4;
            text-align: center;
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
        }

        .sidebar .nav-link {
            color: #333;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #e3f2fd;
            color: #1e88e5;
        }

        /* ==== MAIN CONTENT ==== */
        .main-content {
            margin-left: 250px;
            margin-top: 60px;
            padding: 25px;
            overflow-y: auto;
            background-color: #f8f9fa;
            min-height: calc(100vh - 60px);
        }

        /* ==== FOOTER ==== */
        footer {
            text-align: center;
            padding: 10px;
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>

<body>
    {{-- ===== SIDEBAR ===== --}}
    @include('layouts.sidebar')

    {{-- ===== HEADER ===== --}}
    <header>
        <div class="fw-semibold"></div>
        <div class="d-flex align-items-center">
            <div class="search-bar me-3">
                <input type="text" placeholder="Search...">
            </div>
            <div class="d-flex align-items-center">
                <img src="{{ asset('assets/images/users/5.jpg') }}"
                     alt="User" class="rounded-circle me-2" width="35" height="35">
                <span class="fw-semibold">Markarn Doe</span>
            </div>
        </div>
    </header>

    {{-- ===== KONTEN UTAMA ===== --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer>
        © {{ date('Y') }} Penjualan Sepatu — Template Monster
    </footer>

    {{-- ===== SCRIPT ===== --}}
    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
