<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Wijaya Inti Packindo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <link href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- CSS Tambahan: Tipografi Global ala WIP & Hover Submenu -->
    <style>
        :root {
            --bs-body-font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", Arial, sans-serif;
            --wip-font-sans: "Plus Jakarta Sans", "Inter", "Segoe UI", Arial, sans-serif;
        }

        body {
            font-family: var(--wip-font-sans) !important;
            color: #2b2623;
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, h6,
        .fw-bold, .fw-semibold, .navbar, .btn {
            font-family: var(--wip-font-sans) !important;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #2b2623;
            letter-spacing: -0.015em;
        }

        p, .text-muted {
            line-height: 1.65;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
            margin-top: 0;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Header / Navbar -->
    @include('partials.header')

    <!-- Konten Utama -->
    <main class="flex-fill">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Panggil JS Bootstrap secara lokal -->
    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>