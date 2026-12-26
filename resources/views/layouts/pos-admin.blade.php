<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.kepala')
</head>
<body class="admin @yield('body_class')">

<header class="header-admin">
    <a href="{{ route('admin.pesanan') }}" class="logo">
        <img src="{{ asset('images/pos/logo.svg') }}" alt="Kedai Arto" width="158" height="40">
    </a>

    <nav aria-label="Navigasi admin">
        <a href="{{ route('admin.pesanan') }}" @class(['pil', 'aktif' => request()->routeIs('admin.pesanan')])>
            <x-ikon nama="receipt" :ukuran="20" /> Antrean
        </a>
        <a href="{{ route('admin.menu.index') }}" @class(['pil', 'aktif' => request()->routeIs('admin.menu.*')])>
            <x-ikon nama="fork-knife" :ukuran="20" /> Kelola menu
        </a>
        <a href="{{ route('admin.promo.index') }}" @class(['pil', 'aktif' => request()->routeIs('admin.promo.*')])>
            <x-ikon nama="ticket" :ukuran="20" /> Promo
        </a>
        <a href="{{ route('admin.masukan.index') }}" @class(['pil', 'aktif' => request()->routeIs('admin.masukan.*')])>
            <x-ikon nama="ticket" :ukuran="20" /> Masukan
        </a>
    </nav>

    <form action="{{ route('kasir.keluar') }}" method="POST" onsubmit="return confirm('Keluar dari kasir?')">
        @csrf
        <button type="submit" class="pil pil-akun" title="Keluar">
            <x-ikon nama="cash-register" :ukuran="16" /> Admin
        </button>
    </form>
</header>

<main class="halaman-admin">
    @yield('content')
</main>

@include('partials.toast')
</body>
</html>
