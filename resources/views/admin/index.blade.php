@extends('layouts.pos-admin')

@section('title', 'Kelola menu')

@php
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
