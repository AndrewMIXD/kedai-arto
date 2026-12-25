<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.kepala')
</head>
<body class="customer @yield('body_class')">

<header class="header-customer">
    <div class="pengumuman">Pesan langsung dari meja kamu. Bayar di kasir atau QRIS.</div>
    <div class="header-bar">
        <a href="{{ route('beranda') }}" class="logo">
            <img src="{{ asset('images/pos/logo.svg') }}" alt="Kedai Arto" width="158" height="40">
        </a>

        <div class="header-aksi">
            @if ($pesananAktif && ! request()->routeIs('pesanan.status', 'pembayaran.*', 'keranjang.*'))
                <a href="{{ route('pesanan.status', $pesananAktif) }}" class="pil pil-pesanan">
                    <span>Pesanan {{ $pesananAktif->nomor_pendek }}</span>
                    <span class="lencana">{{ \App\Models\Pesanan::LABEL_STATUS[$pesananAktif->status] ?? $pesananAktif->status }}</span>
                </a>
            @endif

            <div class="meja" data-dropdown>
                <button type="button" class="pil meja-tombol" data-dropdown-buka aria-expanded="false">
                    <x-ikon nama="picnic-table" />
                    <span>{{ $mejaDipilih ?? 'Pilih meja' }}</span>
                    <x-ikon nama="caret-down" class="meja-caret" />
                </button>

                <div class="meja-panel" data-dropdown-isi hidden>
                    <label class="meja-cari">
                        <x-ikon nama="magnifying-glass" :ukuran="20" />
                        <input type="text" placeholder="Cari nomor meja" data-cari-meja>
                    </label>
                    <form action="{{ route('meja.pilih') }}" method="POST" class="meja-daftar">
                        @csrf
                        @foreach ($daftarMeja as $meja)
                            <button type="submit" name="meja" value="{{ $meja }}" @class(['meja-item', 'aktif' => $meja === $mejaDipilih])>{{ $meja }}</button>
                        @endforeach
                    </form>
                    <p class="meja-catatan">Nomor meja ada di stiker pada mejamu.</p>
                </div>
            </div>
<a href="{{ route('masukan.create') }}" class="pil">Masukan</a>
            <a href="{{ route('cari') }}" class="tombol-bulat" aria-label="Cari menu">
                <x-ikon nama="magnifying-glass" />
            </a>
                       @guest
                <a href="/login" class="pil">Masuk</a>
                <a href="/register" class="pil">Daftar</a>
            @endguest

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="pil">Keluar</button>
                </form>
            @endauth

            <a href="{{ route('keranjang.index') }}" @class(['pil', 'pil-keranjang', 'aktif' => request()->routeIs('keranjang.*') && $jumlahKeranjang])>
                <x-ikon nama="shopping-cart" />
                <span>Keranjang</span>
                @if ($jumlahKeranjang)
                    <span class="angka">{{ $jumlahKeranjang }}</span>
                @endif
            </a>
        </div>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="footer-customer">
    <span>Kedai Arto Purwokerto</span>
    <span>Pesan langsung di kasir.</span>
</footer>

@include('partials.toast')
</body>
</html>
