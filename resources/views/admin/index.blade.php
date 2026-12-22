@extends('layouts.pos-admin')

@section('title', 'Kelola menu')

@php

    $labelKategori = [
        'kopi' => 'Kopi',
        'non-kopi' => 'Non-Kopi',
        'makanan' => 'Makanan',
        'snack' => 'Snack',
        'bakso' => 'Bakso',
    ];

    $namaKategori = \App\Models\Menu::KATEGORI;
    // Kalau validasi gagal, buka lagi modal yang tadi
    $bukaTambah = $tambah || old('_modal') === 'tambah';
    $bukaEdit = (string) old('_modal') ?: ($edit ? 'edit-' . $edit : '');
    
@endphp

@section('content')
<div class="kelola-menu">
    <div class="judul-admin">
        <div>
            <h1>Kelola menu</h1>
            <p>Atur daftar menu, stok tersedia, dan gambar QRIS kedai.</p>
        </div>
        <button type="button" class="tombol-utama" data-modal-buka="form-tambah">
            <x-ikon nama="plus" :ukuran="20" /> Tambah menu
        </button>
    </div>


    @if (session('status'))
        <div class="mt-5 rounded-xl border border-sand bg-white px-4 py-3 text-sm font-medium text-espresso shadow-xs">
            {{ session('status') }}
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri: Filter, Pencarian, dan Daftar Menu --}}
        <div class="space-y-4 lg:col-span-8">
            <div class="rounded-2xl border border-sand bg-white p-4 shadow-xs sm:p-5">
                {{-- Filter Kategori --}}
                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $paramsSemua = array_filter(['q' => $cari !== '' ? $cari : null]);
                    @endphp
                    <a href="{{ route('admin.menu.index', $paramsSemua) }}"
                       class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $kategoriAktif === 'semua' ? 'bg-burgundy text-cream' : 'bg-sand/60 text-espresso hover:bg-sand' }}">
                        Semua
                    </a>

                    @foreach ($kategoriList as $kat)
                        @php
                            $katFilterKey = strtolower((string) $kat);
                            $paramsKat = array_filter([
                                'kategori' => $kat,
                                'q' => $cari !== '' ? $cari : null,
                            ]);
                            $aktif = $kategoriAktif === $kat;
                        @endphp
                        <a href="{{ route('admin.menu.index', $paramsKat) }}"
                           class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $aktif ? 'bg-burgundy text-cream' : 'bg-sand/60 text-espresso hover:bg-sand' }}">
                            {{ $labelKategori[$katFilterKey] ?? ucfirst((string) $kat) }}
                        </a>
                    @endforeach
                </div>

                {{-- Kolom Pencarian --}}
                <form method="GET" action="{{ route('admin.menu.index') }}" class="mt-3.5">
                    @if ($kategoriAktif !== 'semua')
                        <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                    @endif

                    <div class="relative flex items-center gap-2">
                        <input type="text"
                               name="q"
                               value="{{ $cari }}"
                               placeholder="Cari menu"
                               class="w-full rounded-xl border border-sand bg-cream/50 px-4 py-2.5 text-sm text-espresso placeholder:text-taupe focus:border-burgundy focus:bg-white focus:outline-none">

                        @if ($cari !== '')
                            <a href="{{ route('admin.menu.index', $kategoriAktif !== 'semua' ? ['kategori' => $kategoriAktif] : []) }}"
                               class="rounded-xl border border-sand px-3 py-2.5 text-xs font-semibold text-taupe hover:text-espresso">
                                Reset
                            </a>

    <div class="kelola-kolom">
        <div class="kelola-kiri">
            <nav class="tab-kategori" aria-label="Filter kategori">
                <a href="{{ route('admin.menu.index') }}" @class(['pil', 'aktif' => ! isset($namaKategori[$kategoriAktif])])>Semua</a>
                @foreach ($namaKategori as $kunci => $teks)
                    <a href="{{ route('admin.menu.index', ['kategori' => $kunci]) }}" @class(['pil', 'aktif' => $kategoriAktif === $kunci])>{{ $teks }}</a>
                @endforeach
            </nav>

            <label class="cari-kecil">
                <x-ikon nama="magnifying-glass" :ukuran="20" />
                <input type="search" placeholder="Cari menu" data-saring=".baris-kelola">
            </label>

            <ul class="panel daftar-kelola">
                @forelse ($menus as $menu)
                    <li @class(['baris-kelola', 'habis' => ! $menu->tersedia]) data-nama="{{ strtolower($menu->nama) }}">
                        @if ($menu->foto_url)
                            <img src="{{ $menu->foto_url }}" alt="" width="56" height="56" loading="lazy">
                        @else
                            <span class="foto-kosong"><x-ikon nama="image" /></span>
 
                        @endif


            {{-- Daftar Menu --}}
            <div class="overflow-hidden rounded-2xl border border-sand bg-white shadow-xs">
                <div class="divide-y divide-sand/70">
                    @forelse ($menus as $menu)
                        @php
                            $katKey = strtolower((string) $menu->kategori);
                            $namaMenuLower = strtolower((string) $menu->nama);
                            $subLower = strtolower((string) ($menu->subkategori ?? ''));
                            $namaKategori = $labelKategori[$katKey] ?? ucfirst((string) $menu->kategori);
                            $infoTambahan = $menu->subkategori ?? ($menu->deskripsi ?? null);

                            $ikonTipe = match (true) {
                                str_contains($namaMenuLower, 'roti bakar') || str_contains($subLower, 'roti bakar') => 'roti',
                                in_array($katKey, ['makanan', 'bakso'], true) => 'mangkuk',
                                $katKey === 'kopi' => 'kopi',
                                $katKey === 'non-kopi' => 'minuman',
                                $katKey === 'snack' => 'snack',
                                default => 'mangkuk',
                            };
                        @endphp

                        <div class="flex flex-col justify-between gap-3 px-5 py-4 transition hover:bg-cream/30 sm:flex-row sm:items-center">
                            <div class="flex min-w-0 items-center gap-3.5">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#F7EFE8] text-[#8A4B38]">
                                    @if (!empty($menu->foto_url))
                                        <img src="{{ $menu->foto_url }}"
                                             alt="{{ $menu->nama }}"
                                             class="h-full w-full rounded-full object-cover">
                                    @elseif ($ikonTipe === 'kopi')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 9h12v5a4 4 0 01-4 4H8a4 4 0 01-4-4V9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 10h2a2 2 0 010 4h-2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 19h8" />
                                        </svg>
                                    @elseif ($ikonTipe === 'minuman')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 5h8l-1 13a2 2 0 01-2 2h-2a2 2 0 01-2-2L8 5z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5l2-2h2" />
                                        </svg>
                                    @elseif ($ikonTipe === 'roti')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 10a4 4 0 014-4h2a4 4 0 014 4v8a1 1 0 01-1 1H8a1 1 0 01-1-1v-8z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 10h10" />
                                        </svg>
                                    @elseif ($ikonTipe === 'snack')
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9h12l-1 9a2 2 0 01-2 2H9a2 2 0 01-2-2L6 9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 9l1.5-3h7L17 9" />
                                        </svg>
                                    @else
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16a8 8 0 01-16 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 19h8" />
                                        </svg>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="truncate text-sm font-bold text-espresso sm:text-base">
                                            {{ $menu->nama }}
                                        </h2>

                                        @if (!empty($menu->label))
                                            <span class="rounded-md bg-sand/80 px-2 py-0.5 text-[11px] font-semibold text-burgundy">
                                                {{ $menu->label }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="mt-0.5 text-xs text-taupe">
                                        <span>{{ $namaKategori }}</span>
                                        @if (!empty($infoTambahan))
                                            <span class="mx-1">·</span>
                                            <span class="line-clamp-1 inline">{{ $infoTambahan }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center justify-between gap-4 sm:justify-end">
                                <span class="whitespace-nowrap text-sm font-bold text-espresso">
                                    {{ $menu->harga_rp }}
                                </span>

                                {{-- Toggle Tersedia / Habis --}}
                                <form action="{{ route('admin.menu.toggle-tersedia', $menu->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="inline-flex shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-semibold transition {{ $menu->tersedia ? 'border-burgundy/20 bg-burgundy/10 text-burgundy' : 'border-sand bg-cream text-taupe' }}">
                                        <span class="inline-block h-3.5 w-6 rounded-full p-0.5 transition {{ $menu->tersedia ? 'bg-burgundy' : 'bg-taupe/40' }}">
                                            <span class="block h-2.5 w-2.5 rounded-full bg-white transition {{ $menu->tersedia ? 'translate-x-2.5' : 'translate-x-0' }}"></span>
                                        </span>
                                        <span>{{ $menu->tersedia ? 'Tersedia' : 'Habis' }}</span>
                                    </button>
                                </form>

                                {{-- Aksi Edit (Ikon Pensil) --}}
                                <a href="{{ route('admin.menu.edit', $menu->id) }}"
                                   title="Edit menu"
                                   aria-label="Edit {{ $menu->nama }}"
                                   class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-taupe transition hover:bg-sand/50 hover:text-espresso">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 113.182 3.182L7.5 19.213l-4.5 1.125 1.125-4.5L16.862 3.487z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-taupe">
                            Belum ada data menu yang cocok dengan filter atau pencarian saat ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Pembayaran QRIS --}}
        <aside class="lg:col-span-4">
            <div class="rounded-2xl border border-sand bg-white p-5 shadow-xs">
                <h2 class="text-base font-bold text-espresso">Pembayaran QRIS</h2>

                <div class="mt-4 flex flex-col items-center rounded-xl border border-sand bg-cream/60 p-4 text-center">
                    @php
                        $qrisPath = 'images/qris-kedai-arto.png';
                    @endphp
                    @if (file_exists(public_path($qrisPath)))
                        <img src="{{ asset($qrisPath) }}"
                             alt="QRIS Kedai Arto"
                             class="h-44 w-44 rounded-lg border border-sand bg-white object-contain p-2">
                    @else
                        <div class="flex h-44 w-44 items-center justify-center rounded-lg border border-dashed border-taupe/40 bg-white text-xs font-semibold text-taupe">
                            QRIS Kedai Arto.png
                        </div>
                    @endif

                    <p class="mt-2.5 text-xs font-medium text-espresso">
                        QRIS Kedai Arto.png
                    </p>
                </div>

                <div class="mt-4">
                    <button type="button"
                            disabled
                            title="Pengaturan QRIS dapat dihubungkan ke tabel pengaturan"
                            class="inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl border border-sand bg-cream px-4 py-2.5 text-xs font-semibold text-taupe">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>Ganti gambar QRIS</span>
                    </button>
                    <p class="mt-2 text-center text-[11px] text-taupe">
                        Gambar ini yang dilihat customer saat bayar QRIS
                    </p>
                </div>

                        <div class="nama">
                            <div>
                                <strong>{{ $menu->nama }}</strong>
                                @if ($menu->label_kartu)
                                    <span @class(['tag-label', 'best' => $menu->label_kartu === 'Best'])>{{ $menu->label_kartu }}</span>
                                @endif
                            </div>
                            <span>{{ $namaKategori[$menu->kategori] ?? $menu->kategori }} · {{ $menu->sub_grup ?? 'belum tampil di customer' }}</span>
                        </div>

                        <span class="harga">@rp($menu->harga)</span>

                        <form action="{{ route('admin.menu.toggle-tersedia', $menu->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" @class(['saklar', 'nyala' => $menu->tersedia])>
                                <i></i> {{ $menu->tersedia ? 'Tersedia' : 'Habis' }}
                            </button>
                        </form>

                        <button type="button" class="tombol-bulat" data-modal-buka="form-edit-{{ $menu->id }}" aria-label="Edit {{ $menu->nama }}">
                            <x-ikon nama="pencil-simple" :ukuran="20" />
                        </button>
                    </li>
                @empty
                    <li class="kosong">Belum ada menu di kategori ini.</li>
                @endforelse
            </ul>
        </div>

        <aside class="panel panel-qris">
            <div class="judul-baris">
                <x-ikon nama="qr-code" />
                <h2>Pembayaran QRIS</h2>
            </div>

            <div class="qris-pratinjau">
                <div><img src="{{ asset($qris ?: 'images/pos/qris-contoh.svg') }}" alt="Pratinjau QRIS"></div>
                <span>{{ $qris ? ($qrisNama ?: 'QRIS Kedai Arto.png') : 'Gambar contoh, belum diupload' }}</span>
 main
            </div>

            <form action="{{ route('admin.qris.simpan') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="tombol-lunak">
                    <x-ikon nama="upload-simple" :ukuran="20" /> Ganti gambar QRIS
                    <input type="file" name="qris" accept="image/png,image/jpeg" hidden data-kirim-otomatis>
                </label>
            </form>

            <p class="catatan-kecil">Gambar ini yang dilihat customer saat bayar<br>QRIS</p>
        </aside>
    </div>
</div>

@include('admin._form-menu', ['menu' => new \App\Models\Menu(['kategori' => 'kopi', 'tersedia' => true]), 'idModal' => 'form-tambah', 'buka' => $bukaTambah])

@foreach ($menus as $menu)
    @include('admin._form-menu', ['idModal' => 'form-edit-' . $menu->id, 'buka' => $bukaEdit === 'edit-' . $menu->id])
@endforeach
@endsection
