@extends('layouts.pos')

@section('title', 'Pembayaran')

@php
    $ikonKategori = ['kopi' => 'coffee', 'non-kopi' => 'pint-glass', 'makanan' => 'bowl-food', 'snack' => 'popcorn'];
    $kodeDiketik = session('promo_ketik');
    $pesanGagal = session('promo_gagal', $pesanPromo);
@endphp

@section('content')
<div class="halaman halaman-bayar">
    <div class="judul-halaman">
        <div>
            <h1>Pembayaran</h1>
            <p>Cek lagi pesanan {{ session('meja') }} sebelum kamu lanjut bayar.</p>
        </div>
        <a href="{{ route('keranjang.index') }}" class="pil">
            <x-ikon nama="arrow-left" />
            Ubah Pesanan
        </a>
    </div>

    <div class="dua-kolom rata">
        <section class="panel">
            <div class="panel-kepala">
                <div class="judul-baris">
                    <span class="bulatan"><x-ikon nama="receipt" /></span>
                    <h2>Ringkasan pesanan</h2>
                </div>
                <span class="lencana">{{ $items->sum('jumlah') }} item</span>
            </div>

            <ul class="daftar-ringkas">
                @foreach ($items as $item)
                    <li>
                        <span class="bulatan putih"><x-ikon :nama="$ikonKategori[$item->menu->kategori] ?? 'fork-knife'" /></span>
                        <div>
                            <strong>{{ $item->menu->nama }}</strong>
                            <span>{{ collect([$item->jumlah . 'x', implode(', ', $item->opsi), $item->catatan])->filter()->implode(' · ') }}</span>
                        </div>
                        <b>@rp($item->subtotal)</b>
                    </li>
                @endforeach
            </ul>

            <hr>

            @if ($diskon)
                <div class="baris-diskon"><span>Diskon ({{ $promo->kode }})</span><span>-@rp($diskon)</span></div>
            @endif

            <div class="total-besar">
                <span>Total</span>
                <strong>@rp($total)</strong>
            </div>
        </section>

        <section class="panel">
            <h2>Metode pembayaran</h2>

            <form action="{{ route('pembayaran.proses') }}" method="POST" id="form-bayar" class="pilih-metode">
                @csrf
                <label class="metode">
                    <input type="radio" name="metode_bayar" value="qris" checked>
                    <span class="bulatan"><x-ikon nama="qr-code" /></span>
                    <span class="metode-teks"><strong>QRIS</strong><span>Scan pakai e-wallet atau m-banking</span></span>
                    <span class="metode-cek"><x-ikon nama="check-circle" /></span>
                </label>
                <label class="metode">
                    <input type="radio" name="metode_bayar" value="kasir">
                    <span class="bulatan"><x-ikon nama="cash-register" /></span>
                    <span class="metode-teks"><strong>Bayar di kasir</strong><span>Bayar tunai atau QRIS langsung di kasir</span></span>
                    <span class="metode-cek"><x-ikon nama="check-circle" /></span>
                </label>
            </form>

            <div class="promo">
                <span class="promo-label">Kode promo</span>
                @if ($promo)
                    <form action="{{ route('pembayaran.promo.hapus') }}" method="POST" class="promo-baris">
                        @csrf
                        @method('DELETE')
                        <input type="text" value="{{ $promo->kode }}" readonly aria-label="Kode promo">
                        <button type="submit" class="tombol-lunak">Hapus</button>
                    </form>
                    <p class="promo-pesan berhasil"><x-ikon nama="check-circle-garis" :ukuran="16" /> Kode {{ $promo->kode }} dipakai, hemat @rp($diskon)</p>
                @else
                    <form action="{{ route('pembayaran.promo') }}" method="POST" @class(['promo-baris', 'gagal' => $pesanGagal])>
                        @csrf
                        <input type="text" name="kode" maxlength="40" required value="{{ $kodeDiketik }}" placeholder="Masukkan kode promo" aria-label="Kode promo">
                        <button type="submit" class="tombol-utama">Pakai</button>
                    </form>
                    @if ($pesanGagal)
                        <p class="promo-pesan gagal"><x-ikon nama="warning-circle" :ukuran="16" /> {{ $pesanGagal }}</p>
                    @endif
                @endif
            </div>

            <button type="submit" form="form-bayar" class="tombol-utama lebar">Lanjut</button>
        </section>
    </div>
</div>
@endsection
