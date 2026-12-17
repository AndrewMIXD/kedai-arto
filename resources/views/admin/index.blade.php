@extends('layouts.app')

@section('title', 'Kelola menu - Kedai ARTHO')

@section('content')
@php
    $labelKategori = [
        'kopi' => 'Kopi',
        'non-kopi' => 'Non-Kopi',
        'makanan' => 'Makanan',
        'snack' => 'Snack',
    ];
@endphp

<section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-espresso">Kelola menu</h1>
            <p class="mt-1 text-sm text-taupe">
                Atur daftar menu, stok tersedia, dan gambar QRIS kedai.
            </p>
        </div>

        <a href="{{ route('admin.menu.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-burgundy px-4 py-2.5 text-sm font-semibold text-cream shadow-sm transition hover:opacity-95">
            <span>+ Tambah menu</span>
        </a>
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
                            $paramsKat = array_filter([
                                'kategori' => $kat,
                                'q' => $cari !== '' ? $cari : null,
                            ]);
                            $aktif = $kategoriAktif === $kat;
                        @endphp
                        <a href="{{ route('admin.menu.index', $paramsKat) }}"
                           class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $aktif ? 'bg-burgundy text-cream' : 'bg-sand/60 text-espresso hover:bg-sand' }}">
                            {{ $labelKategori[$kat] ?? ucfirst($kat) }}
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
                        @endif
                    </div>
                </form>
            </div>

            {{-- Daftar Menu --}}
            <div class="space-y-3">
                @forelse ($menus as $menu)
                    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-sand bg-white p-4 shadow-xs sm:flex-row sm:items-center">
                        <div class="flex min-w-0 items-center gap-3.5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-sand bg-cream">
                                @if ($menu->foto_url)
                                    <img src="{{ $menu->foto_url }}"
                                         alt="{{ $menu->nama }}"
                                         class="h-full w-full object-cover">
                                @else
                                    <span class="text-xs font-semibold text-taupe">IMG</span>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="truncate text-sm font-bold text-espresso sm:text-base">
                                        {{ $menu->nama }}
                                    </h2>

                                    @if (!empty($menu->label))
                                        <span class="rounded-full bg-sand px-2 py-0.5 text-[11px] font-semibold text-burgundy">
                                            {{ $menu->label }}
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-0.5 text-xs text-taupe">
                                    {{ $labelKategori[strtolower($menu->kategori)] ?? ucfirst($menu->kategori) }}
                                    @if (!empty($menu->deskripsi))
                                        <span class="mx-1">•</span>
                                        <span class="line-clamp-1 inline">{{ $menu->deskripsi }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 sm:justify-end">
                            <span class="text-sm font-bold text-espresso">
                                {{ $menu->harga_rp }}
                            </span>

                            {{-- Toggle Tersedia / Habis --}}
                            <form action="{{ route('admin.menu.toggle-tersedia', $menu->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-semibold transition {{ $menu->tersedia ? 'border-burgundy/30 bg-burgundy/10 text-burgundy' : 'border-sand bg-cream text-taupe' }}">
                                    <span class="inline-block h-3.5 w-6 rounded-full p-0.5 transition {{ $menu->tersedia ? 'bg-burgundy' : 'bg-taupe/40' }}">
                                        <span class="block h-2.5 w-2.5 rounded-full bg-white transition {{ $menu->tersedia ? 'translate-x-2.5' : 'translate-x-0' }}"></span>
                                    </span>
                                    <span>{{ $menu->tersedia ? 'Tersedia' : 'Habis' }}</span>
                                </button>
                            </form>

                            {{-- Aksi Edit & Hapus --}}
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('admin.menu.edit', $menu->id) }}"
                                   title="Edit menu"
                                   class="rounded-lg border border-sand px-2.5 py-1.5 text-xs font-semibold text-espresso transition hover:bg-sand/50">
                                    Edit
                                </a>

                                <form action="{{ route('admin.menu.destroy', $menu->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus menu {{ addslashes($menu->nama) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            title="Hapus menu"
                                            class="rounded-lg border border-red-200 px-2.5 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-sand bg-white p-8 text-center text-sm text-taupe">
                        Belum ada data menu yang cocok dengan filter atau pencarian saat ini.
                    </div>
                @endforelse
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
                            class="w-full cursor-not-allowed rounded-xl border border-sand bg-cream px-4 py-2.5 text-xs font-semibold text-taupe">
                        Ganti gambar QRIS
                    </button>
                    <p class="mt-2 text-center text-[11px] text-taupe">
                        Gambar ini yang dilihat customer saat bayar QRIS
                    </p>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection