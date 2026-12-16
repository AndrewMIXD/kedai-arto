@extends('layouts.app')

@section('title', 'Semua Menu | Kedai Arto')

@section('content')
    @php
        $menuGrouped = $menu->groupBy(function ($item) {
            return Str::lower(trim($item->kategori));
        });

        $kategoriMenu = [
            'kopi' => [
                'judul' => 'Kopi',
                'ikon' => 'coffee',
                'deskripsi' => 'Racikan espresso dan susu, manis pas buat nugas.',
            ],
            'non-kopi' => [
                'judul' => 'Non-Kopi',
                'ikon' => 'pint-glass',
                'deskripsi' => 'Segar dan manis buat nemenin nongkrong.',
            ],
            'makanan' => [
                'judul' => 'Makanan',
                'ikon' => 'bowl-food',
                'deskripsi' => 'Menu hangat mengenyangkan buat nemenin nongkrong sampai malam.',
            ],
            'snack' => [
                'judul' => 'Snack',
                'ikon' => 'cookie',
                'deskripsi' => 'Cemilan buat nemenin ngopi dan ngobrol.',
            ],
        ];
    @endphp

    <div class="catalog-page">
        <section class="catalog-top">
            <h1 class="catalog-title">Semua menu</h1>

            <form action="{{ route('menu.index') }}" method="GET" class="catalog-search" role="search">
                <img
                    src="{{ asset('images/icons/magnifying-glass-search.svg') }}"
                    alt=""
                    width="24"
                    height="24"
                    class="catalog-search-icon"
                >
                <input
                    id="cari-menu"
                    type="search"
                    name="q"
                    value="{{ $cari }}"
                    placeholder="Cari kopi, nasi goreng, camilan..."
                    aria-label="Cari menu"
                    autocomplete="off"
                >
            </form>
        </section>

        <section class="catalog-cats" aria-label="Kategori menu" data-carousel>
            <div class="catalog-cats-track" data-track>
                <a href="{{ route('menu.index') }}" class="catalog-cat">
                    <span class="catalog-cat-box">
                        <img src="{{ asset('images/icons/dots-nine.svg') }}" alt="" width="56" height="56">
                    </span>
                    <span class="catalog-cat-label">Semua</span>
                </a>

                @foreach ($kategoriMenu as $kategori => $detail)
                    <a href="{{ route('menu.index') }}#{{ $kategori }}" class="catalog-cat">
                        <span class="catalog-cat-box">
                            <img
                                src="{{ asset('images/icons/' . $detail['ikon'] . '.svg') }}"
                                alt=""
                                width="56"
                                height="56"
                            >
                        </span>
                        <span class="catalog-cat-label">{{ $detail['judul'] }}</span>
                    </a>
                @endforeach
            </div>

            <button type="button" class="round-next" data-next hidden aria-label="Geser kategori ke kanan">
                <img src="{{ asset('images/icons/arrow-right-category.svg') }}" alt="" width="24" height="24">
            </button>
        </section>

        <div class="catalog-layout">
            <div class="catalog-blocks">
                @foreach ($kategoriMenu as $kategori => $detail)
                    @continue(! $menuGrouped->has($kategori))

                    <section class="catalog-block" id="{{ $kategori }}">
                        <div class="catalog-block-heading">
                            <h2>{{ $detail['judul'] }}</h2>
                            <p>{{ $detail['deskripsi'] }}</p>
                        </div>

                        <div class="catalog-row" data-carousel>
                            <div class="catalog-track" data-track>
                                @foreach ($menuGrouped[$kategori] as $item)
                                    <article class="catalog-card">
                                        <div class="catalog-card-box">
                                            <div class="catalog-card-photo" @if (! $item->foto) aria-hidden="true" @endif>
                                                @if ($item->foto)
                                                    <img
                                                        src="{{ asset('storage/' . $item->foto) }}"
                                                        alt="{{ $item->nama }}"
                                                    >
                                                @endif
                                            </div>

                                            <form action="{{ route('keranjang.tambah') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="menu_id" value="{{ $item->id }}">
                                                <input type="hidden" name="jumlah" value="1">

                                                <button
                                                    type="submit"
                                                    class="catalog-add"
                                                    aria-label="Tambah {{ $item->nama }} ke keranjang"
                                                    title="Tambah ke keranjang"
                                                >
                                                    <img
                                                        src="{{ asset('images/icons/plus-card.svg') }}"
                                                        alt=""
                                                        width="20"
                                                        height="20"
                                                    >
                                                </button>
                                            </form>
                                        </div>

                                        <div class="catalog-card-info">
                                            <h3>{{ $item->nama }}</h3>
                                            <p>Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <button type="button" class="round-next catalog-next" data-next hidden aria-label="Geser menu {{ $detail['judul'] }} ke kanan">
                                <img src="{{ asset('images/icons/arrow-right-card.svg') }}" alt="" width="24" height="24">
                            </button>
                        </div>
                    </section>
                @endforeach

                @if ($menu->isEmpty())
                    <p class="catalog-empty">
                        @if ($cari !== '')
                            Menu "{{ $cari }}" tidak ditemukan.
                        @else
                            Belum ada menu tersedia.
                        @endif
                    </p>
                @endif
            </div>

            <aside class="side-cart" aria-labelledby="side-cart-title">
                <div class="side-cart-header">
                    <h2 id="side-cart-title">Pesanan kamu</h2>
                </div>

                @if ($itemKeranjang->isEmpty())
                    <p class="side-cart-empty">Belum ada menu yang dipilih.</p>
                @else
                    <ul class="side-cart-list">
                        @foreach ($itemKeranjang as $item)
                            <li class="side-cart-item">
                                <div class="side-cart-item-info">
                                    <strong>{{ $item->nama }}</strong>
                                    <span>Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                </div>

                                <div class="side-cart-stepper">
                                    <form action="{{ route('keranjang.kurangi') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $item->id }}">
                                        <button type="submit" aria-label="Kurangi satu {{ $item->nama }}">
                                            <img
                                                src="{{ asset('images/icons/minus-panel.svg') }}"
                                                alt=""
                                                width="16"
                                                height="16"
                                            >
                                        </button>
                                    </form>

                                    <span>{{ $keranjang[$item->id] }}</span>

                                    <form action="{{ route('keranjang.tambah') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $item->id }}">
                                        <input type="hidden" name="jumlah" value="1">
                                        <button type="submit" aria-label="Tambah satu {{ $item->nama }}">
                                            <img
                                                src="{{ asset('images/icons/plus-panel.svg') }}"
                                                alt=""
                                                width="16"
                                                height="16"
                                            >
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="side-cart-divider"></div>

                <div class="side-cart-total">
                    <span>Total</span>
                    <strong>Rp {{ number_format($totalKeranjang, 0, ',', '.') }}</strong>
                </div>

                <a href="{{ route('keranjang.index') }}" class="side-cart-button">
                    <img src="{{ asset('images/icons/cart-light.svg') }}" alt="" width="24" height="24">
                    <span>Lihat Keranjang</span>
                </a>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-carousel]').forEach(function (area) {
            var track = area.querySelector('[data-track]');
            var tombol = area.querySelector('[data-next]');

            function cek() {
                var sisa = track.scrollWidth - track.clientWidth - track.scrollLeft;
                tombol.hidden = sisa <= 1;
            }

            tombol.addEventListener('click', function () {
                track.scrollBy({ left: 240, behavior: 'smooth' });
            });

            track.addEventListener('scroll', cek);
            window.addEventListener('resize', cek);
            cek();
        });

        if (window.location.hash === '#cari-menu') {
            document.getElementById('cari-menu').focus();
        }
    </script>
@endpush
