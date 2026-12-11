<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3 sticky-top" style="border-bottom: 2px solid #4CAF50;">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('bootstrap-5.3.8-dist/images/logo-wipack.png') }}" alt="Logo Wipack" style="height: 35px; width: auto; object-fit: contain;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav gap-2">
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-medium" href="{{ url('/products') }}" id="readyStockDropdown" role="button" data-bs-toggle="dropdown">
                        Ready Stock
                    </a>
                    <ul class="dropdown-menu shadow-sm" aria-labelledby="readyStockDropdown">
                        <li><a class="dropdown-item" href="{{ url('/products') }}">Semua Produk</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ url('/products?category=Pilin') }}">Tali Pilin &amp; Pipih</a></li>
                        <li><a class="dropdown-item" href="{{ url('/products?category=Box') }}">Tanpa Tali / Box</a></li>
                    </ul>
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ url('/about') }}">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ route('admin.dashboard') }}">Admin</a>
                </li>
                <li class="nav-item">
                    <a href="https://api.whatsapp.com/send/?phone=6281519298078&text&type=phone_number&app_absent=0"
                        target="_blank"
                        rel="noopener"
                        title="Custom Order via WhatsApp"
                        class="d-inline-flex align-items-center justify-content-center rounded-circle text-white text-decoration-none ms-2"
                        style="width: 48px; height: 48px; background-color: #5cb85c; flex-shrink: 0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                            <path d="M9.5 8.5c.2-.4.5-.4.8-.4h.6c.2 0 .4 0 .5.3l.7 1.6c.1.2.1.4 0 .6l-.4.5c-.1.2-.2.3 0 .5.3.5.7 1 1.2 1.4.5.4 1 .7 1.5.9.2.1.4 0 .5-.1l.4-.5c.1-.2.3-.2.5-.1l1.5.7c.2.1.3.3.3.5 0 .4-.1.9-.4 1.2-.3.3-.7.4-1.2.4-1.1 0-2.3-.5-3.4-1.4-1.1-.9-2-2-2.5-3.2-.3-.7-.3-1.4-.1-1.9z" fill="currentColor" stroke="none"></path>
                        </svg>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>