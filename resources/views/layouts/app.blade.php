<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Kedai Arto')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    @php
        $keranjang = session('keranjang', []);
        $jumlahKeranjang = collect($keranjang)->sum();
    @endphp

    <div class="announcement-bar">
        <p>Pesan langsung dari meja kamu. Bayar di kasir atau QRIS.</p>
    </div>

    <header class="navbar">
        <a href="{{ route('beranda') }}" class="brand" aria-label="Beranda Kedai Arto">
            ARTHO
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('menu.index') }}" class="nav-link">
                Menu
            </a>

            <a href="{{ route('keranjang.index') }}" class="cart-button">
                <svg
                    class="cart-button-icon"
                    viewBox="0 0 24 24"
                    width="18"
                    height="18"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="9" cy="20" r="1"></circle>
                    <circle cx="18" cy="20" r="1"></circle>
                    <path d="M3 4h2l2.4 11h10.8l2-7H6"></path>
                </svg>

                <span>Keranjang</span>
                <span class="cart-badge">{{ $jumlahKeranjang }}</span>
            </a>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <p>Kedai Arto Purwokerto</p>
            <p>Pesan langsung di kasir.</p>
        </div>
    </footer>
</body>
</html>