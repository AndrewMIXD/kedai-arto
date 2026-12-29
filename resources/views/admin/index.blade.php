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

    $cari = (string) ($cari ?? request('q', ''));
    $kategoriAktif = (string) ($kategoriAktif ?? request('kategori', 'semua'));
    $kategoriList = $kategoriList ?? array_keys($labelKategori);

    $bukaTambah = ($tambah ?? false) || old('_modal') === 'tambah';
    $bukaEdit = (string) old('_modal') ?: (($edit ?? null) ? 'edit-' . $edit : '');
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
        <div class="status-banner">
            {{ session('status') }}
        </div>
    @endif

    <div class="kelola-grid">
        <div class="kelola-kiri">
            <div class="kelola-filter-kartu">
                <div class="kelola-kategori">
                    @php
                        $paramsSemua = array_filter(['q' => $cari !== '' ? $cari : null]);
                    @endphp
                    <a href="{{ route('admin.menu.index', $paramsSemua) }}"
                       @class(['pil', 'aktif' => $kategoriAktif === 'semua'])>
                        Semua
                    </a>

                    @foreach ($kategoriList as $kat)
                        @php
                            $katFilterKey = strtolower((string) $kat);
                            $paramsKat = array_filter([
                                'kategori' => $kat,
                                'q' => $cari !== '' ? $cari : null,
                            ]);
                        @endphp
                        <a href="{{ route('admin.menu.index', $paramsKat) }}"
                           @class(['pil', 'aktif' => $kategoriAktif === $kat])>
                            {{ $labelKategori[$katFilterKey] ?? ucfirst((string) $kat) }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('admin.menu.index') }}" class="kelola-cari-form">
                    @if ($kategoriAktif !== 'semua')
                        <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                    @endif

                    <input type="text"
                           name="q"
                           value="{{ $cari }}"
                           placeholder="Cari menu"
                           class="kelola-cari-input">

                    @if ($cari !== '')
                        <a href="{{ route('admin.menu.index', $kategoriAktif !== 'semua' ? ['kategori' => $kategoriAktif] : []) }}"
                           class="kelola-reset">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="kelola-daftar">
                @forelse ($menus as $menu)
                    @php
                        $katKey = strtolower((string) $menu->kategori);
                        $namaMenuLower = strtolower((string) $menu->nama);
                        $subLower = strtolower((string) ($menu->subkategori ?? ''));
                        $teksKategori = $labelKategori[$katKey] ?? ucfirst((string) $menu->kategori);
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

                    <div class="kelola-item">
                        <div class="kelola-item-kiri">
                            <div class="kelola-thumb">
                                @if (!empty($menu->foto_url))
                                    <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama }}">
                                @else
                                    <x-ikon nama="image" :ukuran="20" />
                                @endif
                            </div>

                            <div class="kelola-info">
                                <div class="kelola-nama-baris">
                                    <h2>{{ $menu->nama }}</h2>

                                    @if (!empty($menu->label))
                                        <span @class(['tag-label', 'best' => strtolower((string) $menu->label) === 'best'])>
                                            {{ $menu->label }}
                                        </span>
                                    @endif
                                </div>

                                <p class="kelola-sub">
                                    <span>{{ $teksKategori }}</span>
                                    @if (!empty($infoTambahan))
                                        <span> · {{ $infoTambahan }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="kelola-item-kanan">
                            <span class="kelola-harga">{{ $menu->harga_rp }}</span>

                            <form action="{{ route('admin.menu.toggle-tersedia', $menu->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" @class(['kelola-toggle', 'aktif' => $menu->tersedia])>
                                    <span class="kelola-toggle-track">
                                        <span class="kelola-toggle-knob"></span>
                                    </span>
                                    <span>{{ $menu->tersedia ? 'Tersedia' : 'Habis' }}</span>
                                </button>
                            </form>

                            <a href="{{ route('admin.menu.edit', $menu->id) }}"
                               title="Edit menu"
                               aria-label="Edit {{ $menu->nama }}"
                               class="kelola-edit-btn">
                                <x-ikon nama="pencil-simple" :ukuran="18" />
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="kelola-kosong">
                        Belum ada data menu yang cocok dengan filter atau pencarian saat ini.
                    </div>
                @endforelse
            </div>
        </div>

        <aside class="kelola-qris">
            <h2>Pembayaran QRIS</h2>

            <div class="kelola-qris-kotak">
                @php
                    $qrisPath = 'images/qris-kedai-arto.png';
                @endphp
                @if (file_exists(public_path($qrisPath)))
                    <img id="qris-preview-img" src="{{ asset($qrisPath) }}" alt="QRIS Kedai Arto">
                @else
                    <div id="qris-preview-placeholder" class="kelola-qris-placeholder">QRIS Kedai Arto.png</div>
                    <img id="qris-preview-img" src="" alt="Pratinjau QRIS" style="display: none;">
                @endif

                <p id="qris-nama-file" class="kelola-qris-nama">QRIS Kedai Arto.png</p>
            </div>

            <input type="file"
                   id="input-gambar-qris"
                   accept="image/png,image/jpeg,image/webp"
                   style="display: none;">

            <button type="button"
                    id="tombol-ganti-qris"
                    class="tombol-lunak kelola-qris-tombol"
                    style="cursor: pointer;">
                <x-ikon nama="upload-simple" :ukuran="18" />
                <span>Ganti gambar QRIS</span>
            </button>

            <p class="catatan-kecil">Gambar ini yang dilihat customer saat bayar QRIS</p>
        </aside>
    </div>
</div>

@include('admin._form-menu', [
    'menu' => new \App\Models\Menu(['kategori' => 'kopi', 'tersedia' => true]),
    'idModal' => 'form-tambah',
    'buka' => $bukaTambah,
])

@foreach ($menus as $menu)
    @include('admin._form-menu', [
        'menu' => $menu,
        'idModal' => 'form-edit-' . $menu->id,
        'buka' => $bukaEdit === 'edit-' . $menu->id,
    ])
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tombolQris = document.getElementById('tombol-ganti-qris');
    const inputQris = document.getElementById('input-gambar-qris');
    const namaFileEl = document.getElementById('qris-nama-file');
    const previewImg = document.getElementById('qris-preview-img');
    const placeholderEl = document.getElementById('qris-preview-placeholder');

    if (!tombolQris || !inputQris) return;

    tombolQris.addEventListener('click', function () {
        inputQris.click();
    });

    inputQris.addEventListener('change', function () {
        const file = inputQris.files && inputQris.files[0];
        if (!file) return;

        const objectUrl = URL.createObjectURL(file);

        if (namaFileEl) {
            namaFileEl.textContent = file.name;
        }

        if (placeholderEl) {
            placeholderEl.style.display = 'none';
        }

        if (previewImg) {
            previewImg.src = objectUrl;
            previewImg.style.display = 'block';
        }
    });
});
</script>
@endsection