@extends('layouts.app')

@section('title', 'Menu Kedai Artho')

@section('content')
@php
    $groupedMenus = $menusByKategori ?? ($menus ?? collect())->groupBy('kategori');
    $labelKategoriFigma = [
        'makanan'     => 'Makanan',
        'bakso'       => 'Bakso',
        'snack'       => 'Camilan',
        'camilan'     => 'Camilan',
        'kopi'        => 'Kopi & Susu',
        'non-kopi'    => 'Minuman Signature',
        'minuman'     => 'Minuman Lain',
        'paket-hemat' => 'Paket Hemat',
    ];
    $subjudulKategoriFigma = [
        'camilan' => 'Teman ngobrol, enak dibagi rame-rame.',
        'snack'   => 'Teman ngobrol, enak dibagi rame-rame.',
    ];
    $pillFigma = [
        ['label' => 'Makanan',           'href' => '#kat-makanan'],
        ['label' => 'Bakso',             'href' => '#kat-bakso'],
        ['label' => 'Camilan',           'href' => '#kat-snack'],
        ['label' => 'Kopi & Susu',       'href' => '#kat-kopi'],
        ['label' => 'Minuman Signature', 'href' => '#kat-non-kopi'],
        ['label' => 'Minuman Lain',      'href' => '#section-lainnya'],
        ['label' => 'Paket Hemat',       'href' => '#section-economy'],
    ];
@endphp

<section class="mx-auto max-w-6xl px-4 py-10">
    {{-- Header Judul & Subjudul --}}
    <div class="max-w-3xl">
        <h1 class="text-4xl font-black tracking-tight text-espresso md:text-5xl">
            Menu Kedai Artho
        </h1>
        <p class="mt-2.5 text-sm text-taupe md:text-base">
            Semua menu lengkap dengan harga. Pilih favoritmu, lalu pesan langsung di kasir.
        </p>
    </div>

    {{-- Pill Kategori --}}
    <div class="mt-5 flex flex-wrap items-center gap-2">
        <a href="{{ \Illuminate\Support\Facades\Route::has('menu.index') ? route('menu.index') : url('/menu') }}"
           class="rounded-full bg-burgundy px-3.5 py-1 text-xs font-medium text-cream transition hover:bg-espresso">
            Semua
        </a>

        @foreach ($pillFigma as $pill)
            <a href="{{ $pill['href'] }}"
               class="rounded-full border border-burgundy/30 bg-transparent px-3.5 py-1 text-xs font-medium text-espresso transition hover:border-burgundy hover:bg-burgundy hover:text-cream">
                {{ $pill['label'] }}
            </a>
        @endforeach
    </div>

    {{-- Daftar Menu per Kategori --}}
    <div class="mt-10 space-y-12">
        @forelse ($groupedMenus as $kategori => $items)
            @php
                $keyKategoriLower = strtolower(trim($kategori));
                $judulKategori = $labelKategoriFigma[$keyKategoriLower] ?? $kategori;
                $subjudulKategori = $subjudulKategoriFigma[$keyKategoriLower] ?? null;
            @endphp

            <div id="kat-{{ \Illuminate\Support\Str::slug($kategori) }}">
                <div class="border-b border-sand pb-2">
                    <h2 class="text-2xl font-extrabold text-espresso">
                        {{ $judulKategori }}
                    </h2>
                    @if ($subjudulKategori)
                        <p class="mt-0.5 text-xs text-taupe">
                            {{ $subjudulKategori }}
                        </p>
                    @endif
                </div>

                <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                    @foreach ($items as $item)
                        @include('menu._kartu', ['item' => $item])
                    @endforeach
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-sand bg-white px-6 py-10 text-center text-sm text-taupe">
                Belum ada menu yang ditampilkan.
            </div>
        @endforelse
    </div>

    {{-- Section 1: Americano, V60, dan lainnya --}}
    <div id="section-lainnya" class="mt-14">
        <h2 class="text-2xl font-extrabold text-espresso">
            Americano, V60, dan lainnya
        </h2>
        <p class="mt-1 text-xs text-taupe">
            Daftar harga lengkap untuk minuman kopi manual, minuman segar, dan tambahan.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Kolom 1: Americano & V60 --}}
            <div class="rounded-2xl bg-sand/55 p-5">
                <h3 class="text-sm font-extrabold text-espresso">Americano &amp; V60</h3>

                <p class="mt-3 text-[10px] font-bold uppercase tracking-wider text-taupe">AMERICANO</p>
                <div class="mt-2 space-y-2.5 text-xs">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-bold text-espresso">Americano Special</p>
                            <p class="text-[11px] leading-snug text-taupe">Berry, lemon, lychee, mango</p>
                        </div>
                        <span class="shrink-0 font-bold text-espresso">Rp 22.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Americano 2 Shot</span>
                        <span class="font-bold text-espresso">Rp 20.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Americano 1 Shot</span>
                        <span class="font-bold text-espresso">Rp 18.000</span>
                    </div>
                </div>

                <div class="mt-3.5 flex items-center gap-1.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-taupe">V60 SERIES</span>
                    <span class="rounded-full bg-burgundy px-2 py-0.5 text-[9px] font-semibold text-cream">Baru</span>
                </div>
                <div class="mt-2 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Taneh Kayo</span>
                        <span class="font-bold text-espresso">Rp 24.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Kintamani Bali</span>
                        <span class="font-bold text-espresso">Rp 24.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Manggarai Flores</span>
                        <span class="font-bold text-espresso">Rp 22.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Gayo Honey</span>
                        <span class="font-bold text-espresso">Rp 22.000</span>
                    </div>
                </div>
            </div>

            {{-- Kolom 2: Minuman Lain --}}
            <div class="rounded-2xl bg-sand/55 p-5">
                <h3 class="text-sm font-extrabold text-espresso">Minuman Lain</h3>
                <div class="mt-3.5 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">ARTHO Soda</span>
                        <span class="font-bold text-espresso">Rp 18.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Lemon Tea</span>
                        <span class="font-bold text-espresso">Rp 15.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Lychee Tea</span>
                        <span class="font-bold text-espresso">Rp 15.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Berry Tea</span>
                        <span class="font-bold text-espresso">Rp 15.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Jeruk</span>
                        <span class="font-bold text-espresso">Rp 12.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Teh Manis</span>
                        <span class="font-bold text-espresso">Rp 8.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Air Mineral</span>
                        <span class="font-bold text-espresso">Rp 5.000</span>
                    </div>
                </div>
            </div>

            {{-- Kolom 3: ARTHO GO!! --}}
            <div class="rounded-2xl bg-sand/55 p-5">
                <h3 class="text-sm font-extrabold text-espresso">ARTHO GO!!</h3>
                <p class="mt-0.5 text-[10px] font-bold uppercase tracking-wider text-taupe">UKURAN 250 ML</p>
                <div class="mt-3 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Cokelat</span>
                        <span class="font-bold text-espresso">Rp 18.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Matcha</span>
                        <span class="font-bold text-espresso">Rp 18.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Taro</span>
                        <span class="font-bold text-espresso">Rp 18.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Milo Lava</span>
                        <span class="font-bold text-espresso">Rp 18.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Vanilla Latte</span>
                        <span class="font-bold text-espresso">Rp 20.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">BTC Latte</span>
                        <span class="font-bold text-espresso">Rp 20.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Caramel Latte</span>
                        <span class="font-bold text-espresso">Rp 20.000</span>
                    </div>
                </div>
            </div>

            {{-- Kolom 4: Add On --}}
            <div class="rounded-2xl bg-sand/55 p-5">
                <h3 class="text-sm font-extrabold text-espresso">Add On</h3>

                <p class="mt-3 text-[10px] font-bold uppercase tracking-wider text-taupe">UNTUK MAKANAN</p>
                <div class="mt-2 space-y-2 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Nasi Putih</span>
                        <span class="font-bold text-espresso">Rp 5.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Telur</span>
                        <span class="font-bold text-espresso">Rp 5.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Disuapin Owner</span>
                        <span class="font-bold text-espresso">Rp 50.000</span>
                    </div>
                </div>

                <p class="mt-4 text-[10px] font-bold uppercase tracking-wider text-taupe">UNTUK DIMSUM</p>
                <div class="mt-2 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-espresso">Mental</span>
                        <span class="font-bold text-espresso">Rp 2.000</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2: In This Economy --}}
    <div id="section-economy" class="mt-14">
        <h2 class="text-2xl font-extrabold text-espresso">
            In This Economy
        </h2>
        <p class="mt-1 text-xs text-taupe">
            Paket hemat #KEARTHOAJA, lebih murah dari beli satuan.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="flex flex-col justify-between rounded-2xl bg-burgundy p-5 text-cream">
                <div>
                    <span class="inline-block rounded-full bg-cream px-3 py-1 text-[10px] font-bold text-burgundy">
                        In This Economy 1
                    </span>
                    <p class="mt-3.5 text-xs leading-relaxed text-cream/90">
                        1 Beef Bowl Series (Black Pepper, Teriyaki, Bulgogi) + 1 Special Tea (Lemon, Lychee, Berry)
                    </p>
                </div>
                <div class="mt-6">
                    <p class="text-xs text-cream/65 line-through">Rp 45.000</p>
                    <p class="text-xl font-extrabold text-cream">Rp 35.000</p>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-2xl bg-burgundy p-5 text-cream">
                <div>
                    <span class="inline-block rounded-full bg-cream px-3 py-1 text-[10px] font-bold text-burgundy">
                        In This Economy 2
                    </span>
                    <p class="mt-3.5 text-xs leading-relaxed text-cream/90">
                        1 Paket Ayam ARTHO + 1 Es Teh Manis
                    </p>
                </div>
                <div class="mt-6">
                    <p class="text-xs text-cream/65 line-through">Rp 27.000</p>
                    <p class="text-xl font-extrabold text-cream">Rp 22.000</p>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-2xl bg-burgundy p-5 text-cream">
                <div>
                    <span class="inline-block rounded-full bg-cream px-3 py-1 text-[10px] font-bold text-burgundy">
                        In This Economy 3
                    </span>
                    <p class="mt-3.5 text-xs leading-relaxed text-cream/90">
                        2 Butterscotch Sea Salt + 1 Enoki Krispi
                    </p>
                </div>
                <div class="mt-6">
                    <p class="text-xs text-cream/65 line-through">Rp 61.000</p>
                    <p class="text-xl font-extrabold text-cream">Rp 50.000</p>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-2xl bg-burgundy p-5 text-cream">
                <div>
                    <span class="inline-block rounded-full bg-cream px-3 py-1 text-[10px] font-bold text-burgundy">
                        In This Economy 4
                    </span>
                    <p class="mt-3.5 text-xs leading-relaxed text-cream/90">
                        3 Kopsu ARENTHO + 1 French Fries
                    </p>
                </div>
                <div class="mt-6">
                    <p class="text-xs text-cream/65 line-through">Rp 75.000</p>
                    <p class="text-xl font-extrabold text-cream">Rp 66.000</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection