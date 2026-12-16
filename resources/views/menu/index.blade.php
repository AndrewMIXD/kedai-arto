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
                'deskripsi' => 'Racikan espresso dan susu, manis pas buat nuges.',
            ],
            'non-kopi' => [
                'judul' => 'Non-Kopi',
                'deskripsi' => 'Segar dan manis buat nemenin nongkrong.',
            ],
            'makanan' => [
                'judul' => 'Makanan',
                'deskripsi' => 'Menu hangat mengenyangkan buat nemenin nongkrong sampai malam.',
            ],
            'snack' => [
                'judul' => 'Snack',
                'deskripsi' => 'Cemilan buat nemenin ngopi dan ngobrol.',
            ],
        ];
    @endphp

    <div class="menu-page">
        <h1 class="menu-page-title">Semua menu</h1>

        @foreach ($kategoriMenu as $kategori => $detail)
            @continue(!$menuGrouped->has($kategori))

            <section class="menu-section" id="{{ $kategori }}">
                <div class="menu-section-heading">
                    <h2>{{ $detail['judul'] }}</h2>
                    <p>{{ $detail['deskripsi'] }}</p>
                </div>

                <div class="menu-grid">
                    @foreach ($menuGrouped[$kategori] as $item)
                        <article class="menu-card">
                            <div class="menu-card-photo" @if (! $item->foto) aria-hidden="true" @endif>
                                @if ($item->foto)
                                    <img
                                        src="{{ asset('storage/' . $item->foto) }}"
                                        alt="{{ $item->nama }}"
                                    >
                                @endif
                            </div>

                            <div class="menu-card-content">
                                <div>
                                    <h3>{{ $item->nama }}</h3>
                                    <p class="menu-card-price">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </p>
                                </div>

                                <form
                                    action="{{ route('keranjang.tambah') }}"
                                    method="POST"
                                    class="menu-card-form"
                                >
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $item->id }}">
                                    <input type="hidden" name="jumlah" value="1">

                                    <button
                                        type="submit"
                                        class="menu-add-button"
                                        aria-label="Tambah {{ $item->nama }} ke keranjang"
                                        title="Tambah ke keranjang"
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            width="18"
                                            height="18"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M12 5v14M5 12h14"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection