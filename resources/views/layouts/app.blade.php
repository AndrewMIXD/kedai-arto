<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kedai Arto')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <header class="navbar">
        <a href="{{ route('beranda') }}" class="brand" aria-label="Kedai Artho">
            <span class="brand-kedai"><span class="brand-rule"></span><span>KEDAI</span><span class="brand-rule"></span></span>
            <span class="brand-artho">
                <span>ARTH</span>
                <svg class="brand-bean-o" viewBox="0 0 32 38" aria-hidden="true" focusable="false">
                    <ellipse cx="16" cy="19" rx="12.5" ry="17" fill="none" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M19.8 10.5c-4.1-.4-7.9 2.4-8.5 6.7-.5 3.4 1.3 7 4.7 9.5 3.3-2.2 5.7-5.4 6.4-8.9.7-3.1-.4-5.6-2.6-7.3Z" fill="none" stroke="currentColor" stroke-width="1.4"/>
                    <path d="M20.9 11.6c-3.5 4-5.6 8.6-6.1 13.7" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                </svg>
            </span>
        </a>
        <nav class="nav-links">
            <a href="{{ route('beranda') }}">Beranda</a>
            <a href="{{ route('menu.index') }}">Menu</a>
            <a href="{{ route('keranjang.index') }}">Keranjang</a>
            <a href="{{ route('masukan.create') }}">Masukan</a>

            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.masukan.index') }}">Kelola Masukan</a>
                @endif

                <span>{{ auth()->user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Kedai Arto, Purwokerto</p>
    </footer>
</body>
</html>