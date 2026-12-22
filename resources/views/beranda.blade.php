@extends('layouts.pos')

@section('title', 'Semua menu')

@php
    $seksi = [
        'kopi' => ['Kopi', 'Racikan espresso dan susu, manis pas buat nugas.'],
        'non-kopi' => ['Non-Kopi', 'Segar dan manis buat nemenin nongkrong.'],
        'makanan' => ['Makanan', 'Menu hangat mengenyangkan buat nemenin nongkrong sampai malam.'],
        'snack' => ['Snack', 'Cemilan buat nemenin ngopi dan ngobrol.'],
    ];
    $pintasan = [
        ['Semua', 'dots-nine', 'semua'],
        ['Kopi', 'coffee', 'kopi'],
        ['Non-Kopi', 'pint-glass', 'non-kopi'],
        ['Makanan', 'bowl-food', 'makanan'],
        ['Snack', 'cookie', 'snack'],
        ['Baru', 'tag', 'baru'],
    ];
@endphp

@section('content')
<div class="beranda" id="semua">
    <section class="beranda-judul">
        <h1>Semua menu</h1>
        <form action="{{ route('cari') }}" method="GET" class="cari-besar">
            <x-ikon nama="magnifying-glass" />
            <input type="search" name="q" placeholder="Cari kopi, nasi goreng, camilan..." aria-label="Cari menu">
        </form>
    </section>

    <nav class="pintasan" aria-label="Kategori cepat">
        @foreach ($pintasan as [$teks, $ikon, $tujuan])
            <a href="#{{ $tujuan }}" @if ($tujuan === 'baru') data-baru @endif>
                <span class="pintasan-kotak"><x-ikon :nama="$ikon" :ukuran="56" /></span>
                <span>{{ $teks }}</span>
            </a>
        @endforeach
    </nav>

    <div @class(['beranda-isi', 'dengan-keranjang' => $items->isNotEmpty()])>
        <div class="daftar-kategori">
            <p class="kosong-baru" hidden>Belum ada menu baru. <a href="#semua" data-semua>Lihat semua</a></p>

            @foreach ($seksi as $kunci => [$judul, $keterangan])
                @continue(! $perKategori->has($kunci))

                <section class="kategori" id="{{ $kunci }}" data-kategori>
                    <header>
                        <h2>{{ $judul }}</h2>
                        <p>{{ $keterangan }}</p>
                    </header>

                    <div class="chips">
                        <button type="button" class="chip aktif" data-sub="">Semua {{ $judul }}</button>
                        @foreach (\App\Models\Menu::SUB_GRUP[$kunci] as $sub)
                            <button type="button" class="chip" data-sub="{{ $sub }}">{{ $sub }}</button>
                        @endforeach
                    </div>

                    <div class="baris-menu">
                        <div class="geser" data-geser>
                            @foreach ($perKategori[$kunci] as $menu)
                                @include('partials.kartu-menu')
                            @endforeach
                        </div>
                        <button type="button" class="geser-kanan" data-geser-kanan aria-label="Geser ke kanan">
                            <x-ikon nama="panah" />
                        </button>
                    </div>
                </section>
            @endforeach
        </div>

        @if ($items->isNotEmpty())
            <aside class="pesanan-kamu">
                <div class="pesanan-kamu-kepala">
                    <h2>Pesanan kamu</h2>
                    <span class="lencana">{{ session('meja', 'Belum pilih meja') }}</span>
                </div>

                <ul>
                    @foreach ($items as $item)
                        <li>
                            <div>
                                <strong>{{ $item->menu->nama }}</strong>
                                <span>@rp($item->harga_satuan)</span>
                            </div>
                            @include('partials.stepper-baris', ['kecil' => true])
                        </li>
                    @endforeach
                </ul>

                <div class="pesanan-kamu-total">
                    <span>Total</span>
                    <strong>@rp($total)</strong>
                </div>

                <a href="{{ route('keranjang.index') }}" class="tombol-utama">
                    <x-ikon nama="shopping-cart" />
                    Lihat Keranjang
                </a>
            </aside>
        @endif
    </div>
</div>

@foreach ($perKategori->flatten(1) as $menu)
    @include('partials.modal-menu')
@endforeach
@endsection
