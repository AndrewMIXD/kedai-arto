@extends('layouts.app')

@section('title', 'Keranjang | Kedai Arto')

@section('content')
    <div class="cart-page">
        <div class="cart-page-header">
            <div>
                <h1 class="cart-page-title">Keranjang kamu</h1>

                @if (count($items) > 0)
                    @php
                        $jumlahJenisMenu = count($items);
                    @endphp
                    <p class="cart-page-description">
                        Periksa daftar pesanan {{ $jumlahJenisMenu }}
                        {{ $jumlahJenisMenu === 1 ? 'menu' : 'menu' }} sebelum lanjut bayar.
                    </p>
                @else
                    <p class="cart-page-description">
                        Keranjang kamu masih kosong. Pilih menu untuk membuat pesanan.
                    </p>
                @endif
            </div>

            <a href="{{ route('menu.index') }}" class="cart-back-button">
                <svg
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
                    <path d="M19 12H5"></path>
                    <path d="M11 18l-6-6 6-6"></path>
                </svg>
                <span>Tambah Menu Lain</span>
            </a>
        </div>

        @if (count($items) === 0)
            <div class="cart-empty">
                <div class="cart-empty-art" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <h2>Keranjang kamu masih kosong</h2>
                <p>Belum ada kopi atau camilan yang dipilih. Yuk, pilih menu dulu buat nemenin nongkrong.</p>

                <a href="{{ route('menu.index') }}" class="cart-empty-button">
                    <svg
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
                        <path d="M4 5h3l2 10h8l2-7H7"></path>
                        <circle cx="10" cy="19" r="1"></circle>
                        <circle cx="18" cy="19" r="1"></circle>
                    </svg>
                    <span>Lihat Menu</span>
                </a>
            </div>
        @else
            <div class="cart-layout">
                <section class="cart-card cart-list-card" aria-labelledby="cart-list-title">
                    <div class="cart-card-heading">
                        <div class="cart-card-title-group">
                            <h2 id="cart-list-title">Daftar pesanan</h2>
                            <span class="cart-count-chip">
                                {{ count($items) }} menu
                            </span>
                        </div>
                    </div>

                    <div class="cart-items">
                        @foreach ($items as $item)
                            @php
                                $jumlah = $keranjang[$item->id];
                                $subtotal = $item->harga * $jumlah;
                            @endphp

                            <article class="cart-item">
                                <div class="cart-item-photo" aria-hidden="true">
                                    @if ($item->foto)
                                        <img
                                            src="{{ asset('storage/' . $item->foto) }}"
                                            alt="{{ $item->nama }}"
                                        >
                                    @else
                                        <svg
                                            viewBox="0 0 24 24"
                                            width="26"
                                            height="26"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.6"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M5 8h10v7a5 5 0 0 1-5 5H10a5 5 0 0 1-5-5V8z"></path>
                                            <path d="M15 10h2a3 3 0 0 1 0 6h-2"></path>
                                            <path d="M8 5c0-1 1-1 1-2M12 5c0-1 1-1 1-2"></path>
                                        </svg>
                                    @endif
                                </div>

                                <div class="cart-item-info">
                                    <h3>{{ $item->nama }}</h3>
                                    <p>{{ $item->kategori }}</p>
                                </div>

                                <div class="cart-item-quantity" aria-label="Jumlah {{ $item->nama }}">
                                    <form
                                        action="{{ route('keranjang.kurangi') }}"
                                        method="POST"
                                        class="quantity-form"
                                    >
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $item->id }}">
                                        <button
                                            type="submit"
                                            class="quantity-button"
                                            aria-label="Kurangi satu {{ $item->nama }}"
                                        >
                                            −
                                        </button>
                                    </form>

                                    <strong>{{ $jumlah }}</strong>

                                    <form
                                        action="{{ route('keranjang.tambah') }}"
                                        method="POST"
                                        class="quantity-form"
                                    >
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $item->id }}">
                                        <input type="hidden" name="jumlah" value="1">
                                        <button
                                            type="submit"
                                            class="quantity-button"
                                            aria-label="Tambah satu {{ $item->nama }}"
                                        >
                                            +
                                        </button>
                                    </form>
                                </div>

                                <div class="cart-item-subtotal">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </div>

                                <form
                                    action="{{ route('keranjang.hapus', $item->id) }}"
                                    method="POST"
                                    class="cart-delete-form"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="cart-delete-button"
                                        aria-label="Hapus {{ $item->nama }} dari keranjang"
                                        title="Hapus"
                                    >
                                        <svg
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
                                            <path d="M4 7h16"></path>
                                            <path d="M9 7V4h6v3"></path>
                                            <path d="M7 7l1 13h8l1-13"></path>
                                            <path d="M10 11v5M14 11v5"></path>
                                        </svg>
                                    </button>
                                </form>
                            </article>
                        @endforeach
                    </div>
                </section>

                <aside class="cart-card checkout-card" aria-labelledby="checkout-title">
                    <h2 id="checkout-title">Checkout</h2>

                    <div class="checkout-divider"></div>

                    <dl class="checkout-summary">
                        <div>
                            <dt>Subtotal</dt>
                            <dd>Rp {{ number_format($total, 0, ',', '.') }}</dd>
                        </div>

                        <div>
                            <dt>Biaya layanan</dt>
                            <dd>Gratis</dd>
                        </div>
                    </dl>

                    <div class="checkout-total">
                        <span>Total bayar</span>
                        <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>

                    <a href="{{ route('pembayaran.index') }}" class="checkout-button">
                        Lanjut ke pembayaran
                        <svg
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
                            <path d="M5 12h14"></path>
                            <path d="M13 6l6 6-6 6"></path>
                        </svg>
                    </a>

                    <p class="checkout-note">
                        Pilih metode pembayaran pada halaman berikutnya.
                    </p>
                </aside>
            </div>
        @endif
    </div>
@endsection