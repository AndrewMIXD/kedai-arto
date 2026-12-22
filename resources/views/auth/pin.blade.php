<!DOCTYPE html>
<html lang="id">
<head>
    @section('title', 'Masuk kasir')
    @include('partials.kepala')
</head>
<body class="halaman-pin">

<section class="pin-kiri">
    <img src="{{ asset('images/pos/login-ring.svg') }}" alt="" class="pin-ring">
    <img src="{{ asset('images/pos/login-wave.svg') }}" alt="" class="pin-wave">

    <img src="{{ asset('images/pos/logo-light.svg') }}" alt="Kedai Arto" width="158" height="40" class="pin-logo">

    <div class="pin-judul">
        <h1>Kedai Arto</h1>
        <p class="sub">Sistem Kasir Kedai Arto</p>
        <p>Catat pesanan, pantau antrean dapur, dan layani<br>pelanggan lebih cepat di kasir.</p>
    </div>

    <p class="pin-kaki"><x-ikon nama="storefront" /> Purwokerto Barat · Buka setiap hari 12.30 - 05.30</p>
</section>

<section class="pin-kanan">
    <form action="{{ route('kasir.proses') }}" method="POST" class="pin-kartu">
        @csrf
        <h2>Masuk</h2>
        <p>Masukkan 6 digit PIN admin untuk buka<br>kasir.</p>

        <p class="pin-pesan" role="alert" data-pin-pesan @if (! $errors->any()) hidden @endif>
            <x-ikon nama="warning-circle" :ukuran="20" /> <span>{{ $errors->first() }}</span>
        </p>

        <div @class(['pin-kotak', 'salah' => $errors->any()]) data-pin>
            @for ($i = 1; $i <= 6; $i++)
                <input type="password" inputmode="numeric" pattern="[0-9]" maxlength="1"
                       placeholder=" " aria-label="Digit PIN {{ $i }}" autocomplete="off" @if ($i === 1) autofocus @endif>
            @endfor
            <input type="hidden" name="pin">
        </div>

        <button type="submit" class="tombol-utama" data-pin-kirim disabled><x-ikon nama="sign-in" /> Masuk</button>
    </form>
</section>
</body>
</html>
