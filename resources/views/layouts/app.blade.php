<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Kedai Arto')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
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

    <div class="site-top">
    <div class="announcement-bar">
        <p>Pesan langsung dari meja kamu. Bayar di kasir atau QRIS.</p>
    </div>

    <header class="site-header">
        <div class="site-header-inner">
            <a href="{{ route('beranda') }}" class="site-logo" aria-label="Beranda Kedai Arto">
                <img
                    src="{{ asset('images/logo-artho.svg') }}"
                    alt="Kedai Arto"
                    width="158"
                    height="40"
                >
            </a>

            <nav class="site-actions" aria-label="Navigasi utama">
                <a
                    href="{{ route('menu.index') }}#cari-menu"
                    class="icon-button"
                    aria-label="Cari menu"
                >
                    <img
                        src="{{ asset('images/icons/magnifying-glass-btn.svg') }}"
                        alt=""
                        width="24"
                        height="24"
                    >
                </a>

                <a href="{{ route('keranjang.index') }}" class="cart-link">
                    <img
                        src="{{ asset('images/icons/shopping-cart.svg') }}"
                        alt=""
                        width="24"
                        height="24"
                    >
                    <span>Keranjang</span>
                    <span class="cart-badge">{{ $jumlahKeranjang }}</span>
                </a>
            </nav>
        </div>
    </header>
    </div>

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <p>Kedai Arto Purwokerto</p>
            <p>Pesan langsung di kasir.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
