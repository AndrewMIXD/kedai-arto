@extends('layouts.pos')

@section('title', 'Scan QRIS')

@section('content')
<div class="halaman halaman-qris">
    <div class="judul-halaman tanpa-garis">
        <div>
            <h1>Scan QRIS</h1>
            <p>Scan QRIS ini, lalu masukkan nominal sesuai total.</p>
        </div>
        <form action="{{ route('pembayaran.ganti', $pesanan) }}" method="POST">
            @csrf
            <button type="submit" class="pil"><x-ikon nama="arrow-left" /> Ganti Metode</button>
        </form>
    </div>

    <div class="dua-kolom rata">
        <section class="panel">
            <div class="judul-baris">
                <span class="bulatan"><x-ikon nama="qr-code" /></span>
                <h2>QRIS Kedai Arto</h2>
            </div>

            <div class="qris-kotak">
                <div class="qris-gambar">
                    <img src="{{ asset($gambarQris ?: 'images/pos/qris-contoh.svg') }}" alt="Kode QRIS Kedai Arto">
                </div>
                <p>{{ $namaMerchant }}</p>
                @unless ($gambarQris)
                    <p class="catatan-kecil">Ini gambar contoh. Admin belum upload QRIS asli.</p>
                @endunless
            </div>
        </section>

        <section class="panel">
            <div class="banner-tunggu">
                <span class="bulatan putih"><x-ikon nama="hourglass" /></span>
                <div>
                    <h2>Menunggu pembayaran</h2>
                    <p>Kasir akan konfirmasi setelah kamu bayar.</p>
                </div>
            </div>

            <div class="total-besar">
                <span>Total bayar</span>
                <strong>@rp($pesanan->total)</strong>
            </div>
            <p class="nominal">
                Pastikan nominal sama persis dengan total pesanan.
            </p>

            <hr>

            <div class="detail-qris">
                <h3>Detail pesanan · {{ $pesanan->nomor_meja }}</h3>
                <ul>
                    @foreach ($pesanan->detail as $item)
                        <li><span>{{ $item->jumlah }}x {{ $item->nama_menu }}</span><strong>@rp($item->subtotal)</strong></li>
                    @endforeach
                </ul>
            </div>

            <hr>

            <form action="{{ route('pembayaran.dibayar', $pesanan) }}" method="POST">
                @csrf
                <button type="submit" class="tombol-utama lebar"><span class="titik-tombol"></span> Saya Sudah Bayar</button>
            </form>
        </section>
    </div>
</div>
@endsection
