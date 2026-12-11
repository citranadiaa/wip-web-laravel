<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin WIPACK')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    @stack('styles')
</head>

<style>
    body {
        background-color: #f8f9fa;
    }

    .wip-navbar {
        background-color: #ffffff;
        border-bottom: 3px solid #4CAF50;
    }

    .sidebar {
        width: 220px;
        min-height: 100vh;
        background-color: #343a40;
        position: fixed;
        top: 62px;
        left: 0;
    }

    .sidebar a {
        display: block;
        color: #fff;
        padding: 10px 15px;
        text-decoration: none;
        border-left: 3px solid transparent;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background-color: #495057;
        border-left-color: #4CAF50;
    }

    .content {
        margin-top: 75px;
        margin-left: 220px;
        padding: 20px;
        min-height: calc(100vh - 135px);
    }

    .card {
        border: 0;
        border-radius: 10px;
    }

    .btn-wip {
        background-color: #4CAF50;
        border-color: #4CAF50;
        color: #fff;
    }

    .btn-wip:hover {
        background-color: #43a047;
        border-color: #388e3c;
        color: #fff;
    }

    @media (max-width: 991.98px) {
        .sidebar {
            position: static;
            width: 100%;
            min-height: auto;
            top: 0;
        }

        .content {
            margin-top: 15px;
            margin-left: 0;
        }
    }
</style>

<body>

    <!-- Navbar -->
<nav class="navbar navbar-light wip-navbar fixed-top shadow-sm px-3">
    <div class="container-fluid d-flex justify-content-between align-items-center px-0">
        <a class="navbar-brand d-flex align-items-center gap-2 text-dark fw-bold m-0" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('bootstrap-5.3.8-dist/images/logo-wipack.png') }}" alt="Logo Wipack" height="35">
        </a>

        <div class="dropdown">
            <a class="nav-link dropdown-toggle text-dark fw-semibold" href="#" id="adminDropdown" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                {{ session('admin_name', 'Administrator') }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="adminDropdown">
                <li class="dropdown-item-text text-muted">
                    <small>{{ session('admin_email', 'admin@wipack.com') }}</small>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <!-- Sidebar -->
    <div class="sidebar shadow-sm">
        <h6 class="text-center text-white py-3 mb-0 border-bottom border-secondary">Admin Menu</h6>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>
        @if (\Illuminate\Support\Facades\Route::has('products.index'))
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                Data Produk
            </a>
        @endif
        @if (\Illuminate\Support\Facades\Route::has('admin.about.index'))
            <a href="{{ route('admin.about.index') }}" class="{{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
                Tentang Kami
            </a>
        @endif
        @if (\Illuminate\Support\Facades\Route::has('home'))
            <a href="{{ route('home') }}" target="_blank">
                Lihat Website
            </a>
        @endif
    </div>

    <!-- Content -->
    <div class="content d-flex flex-column">
        <div class="flex-grow-1">

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white text-dark text-center border-top py-3">
        <p class="mb-0">&copy; {{ date('Y') }} WIPACK — PT Wijaya Inti Packindo. All rights reserved.</p>
    </footer>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
    @yield('scripts')
</body>

</html>