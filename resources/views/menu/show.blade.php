@extends('layouts.app')

@section('title', $menu->nama)

@section('content')
@php
    $daftarPaketHemat = [
        'beef-bowl-series' => [
            ['nama' => 'In This Economy 1.', 'isi' => '1 Beef Bowl Series (Black Pepper, Teriyaki, Bulgogi) + 1 Special Tea (Lemon, Lychee, Berry).', 'harga' => 'Rp 35.000, dari harga normal Rp 45.000.'],
        ],
        'paket-ayam-artho' => [
            ['nama' => 'In This Economy 2.', 'isi' => '1 Paket Ayam ARTHO + 1 Es Teh Manis.', 'harga' => 'Rp 22.000, dari harga normal Rp 27.000.'],
        ],
        'butterscotch-sea-salt' => [
            ['nama' => 'In This Economy 3.', 'isi' => '2 Butterscotch Sea Salt + 1 Enoki Krispi.', 'harga' => 'Rp 50.000, dari harga normal Rp 61.000.'],
        ],
        'enoki-krispi' => [
            ['nama' => 'In This Economy 3.', 'isi' => '2 Butterscotch Sea Salt + 1 Enoki Krispi.', 'harga' => 'Rp 50.000, dari harga normal Rp 61.000.'],
        ],
        'kopsu-arentho' => [
            ['nama' => 'In This Economy 4.', 'isi' => '3 Kopsu ARENTHO + 1 French Fries.', 'harga' => 'Rp 66.000, dari harga normal Rp 75.000.'],
        ],
        'french-fries' => [
            ['nama' => 'In This Economy 4.', 'isi' => '3 Kopsu ARENTHO + 1 French Fries.', 'harga' => 'Rp 66.000, dari harga normal Rp 75.000.'],
        ],
    ];

    $slugMenuAktif = \Illuminate\Support\Str::slug($menu->nama ?? '');
    $paketMenu = $daftarPaketHemat[$slugMenuAktif][0] ?? null;
@endphp

<section class="mx-auto max-w-5xl px-4 py-10">
    <a href="{{ route('menu.index') }}"
       class="inline-flex items-center gap-1.5 rounded-full border border-espresso/20 bg-cream px-4 py-1.5 text-xs font-semibold text-espresso transition hover:border-burgundy hover:text-burgundy">
        &larr; Kembali ke menu
    </a>

    <div class="mt-6 grid gap-8 md:grid-cols-2 md:items-start">
        <div class="relative aspect-[4/3] overflow-hidden rounded-2xl border border-sand bg-sand">
            @if ($menu->foto_url)
                <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama }}"
                     class="h-full w-full object-cover">
            @else
                <span class="absolute left-4 top-3 text-xs font-medium text-taupe">
                    Photo menu
                </span>
            @endif

            @if ($menu->label)
                <span class="absolute right-3.5 top-3.5 rounded-full bg-burgundy px-3 py-1 text-xs font-semibold text-cream">
                    {{ $menu->label }}
                </span>
            @endif
        </div>

        <div class="rounded-2xl border border-sand bg-white p-6">
            <div class="flex flex-wrap items-center gap-2">
                @if ($menu->label)
                    <span class="rounded-full bg-burgundy px-3 py-1 text-xs font-semibold text-cream">
                        {{ $menu->label }}
                    </span>
                @endif

                <span class="rounded-full bg-sand px-3 py-1 text-xs font-semibold text-espresso">
                    {{ $menu->kategori }}
                </span>
            </div>

            <h1 class="mt-4 text-3xl font-extrabold leading-tight text-espresso">
                {{ $menu->nama }}
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-taupe">
                {{ $menu->deskripsi ?: 'Belum ada deskripsi untuk menu ini.' }}
            </p>

            <div class="mt-6 flex items-center justify-between rounded-2xl bg-burgundy px-5 py-4 text-cream">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-cream/75">Harga</p>
                    <p class="text-xl font-extrabold">{{ $menu->harga_rp }}</p>
                </div>

                <span class="rounded-full bg-cream px-3.5 py-1.5 text-xs font-bold text-burgundy">
                    Pesan di kasir
                </span>
            </div>
        </div>
    </div>

    {{-- Tentang menu & Ada di paket hemat --}}
    <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="rounded-2xl bg-sand/70 p-6">
            <h2 class="text-lg font-extrabold text-espresso">Tentang menu</h2>
            <ol class="mt-4 space-y-3 text-xs leading-relaxed text-espresso/90">
                <li class="flex items-center gap-3">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-burgundy text-[10px] font-bold text-cream">1</span>
                    <span>Kategori {{ $menu->kategori }} di Kedai ARTHO.</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-burgundy text-[10px] font-bold text-cream">2</span>
                    <span>{{ $menu->deskripsi ?: 'Disajikan segar sesuai pesanan.' }}</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-burgundy text-[10px] font-bold text-cream">3</span>
                    <span>Tersedia di Kedai ARTHO Purwokerto.</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-burgundy text-[10px] font-bold text-cream">4</span>
                    <span>Pesan langsung di kasir.</span>
                </li>
            </ol>
        </div>

        @if ($paketMenu)
            <div class="rounded-2xl bg-burgundy p-6 text-cream">
                <h2 class="text-lg font-extrabold text-cream">Ada di paket hemat</h2>
                <ol class="mt-4 space-y-3 text-xs leading-relaxed text-cream/90">
                    <li class="flex items-center gap-3">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-cream text-[10px] font-bold text-burgundy">1</span>
                        <span>{{ $paketMenu['nama'] }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-cream text-[10px] font-bold text-burgundy">2</span>
                        <span>{{ $paketMenu['isi'] }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-cream text-[10px] font-bold text-burgundy">3</span>
                        <span>{{ $paketMenu['harga'] }}</span>
                    </li>
                </ol>
            </div>
        @endif
    </div>

    @if ($serupa->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-xl font-extrabold text-espresso">Menu serupa</h2>
            <p class="mt-0.5 text-xs text-taupe">
                Pilihan lain di kategori {{ $menu->kategori }} yang bisa kamu coba.
            </p>

            <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-3">
                @foreach ($serupa as $item)
                    @include('menu._kartu', ['item' => $item])
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection