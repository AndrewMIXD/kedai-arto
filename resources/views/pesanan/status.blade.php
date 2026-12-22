@extends('layouts.pos')

@section('title', 'Status pesanan')

@section('body_class', 'latar-terang')

@php
    $nomor = $pesanan->nomor_pendek;
    $status = $pesanan->status;
    $qris = $pesanan->metode_bayar === 'qris';

    // Tahap yang sedang berjalan (1 sampai 5), 6 berarti semua selesai
    $tahapAktif = [
        'menunggu_pembayaran' => 1,
        'menunggu_konfirmasi' => 2,
        'belum_diterima' => 2,
        'dibayar' => 3,
        'diproses' => 4,
        'siap_diambil' => 5,
        'selesai' => 6,
    ][$status] ?? 1;

    // ikon pil, teks pil, penjelasan
    [$ikonPil, $teksPil, $penjelasan] = match ($status) {
        'menunggu_konfirmasi' => ['hourglass', 'Menunggu konfirmasi', 'Kasir lagi cek pembayaran kamu. Tunggu sebentar ya.'],
        'belum_diterima' => ['warning-circle', 'Belum diterima', null],
        'dibayar' => ['check-circle-garis', 'Pembayaran diterima', 'Pembayaran diterima. Pesananmu masuk antrean.'],
        'diproses' => ['cooking-pot', 'Diproses', 'Pesananmu lagi disiapkan barista dan dapur.'],
        'siap_diambil' => ['check-circle-garis', 'Siap diambil', 'Pesananmu sudah siap. Ambil di kasir ya.'],
        'selesai' => ['check', 'Selesai', 'Pesanan sudah diambil. Makasih ya!'],
        default => $qris
            ? ['clock', 'Menunggu pembayaran', 'Selesaikan pembayaran lewat QRIS, lalu tekan Saya Sudah Bayar.']
            : ['clock', 'Menunggu bayar di kasir', 'Bayar di kasir ya. Sebutkan nomor pesananmu, nanti kasir yang konfirmasi.'],
    };

    // judul, keterangan, ikon saat aktif
    $tahap = [
        1 => ['Menunggu pembayaran', $tahapAktif === 1 ? ($qris ? 'Scan QRIS, lalu konfirmasi' : "Bayar di kasir, sebut nomor {$nomor}") : 'QRIS sudah di-scan', 'clock'],
        2 => ['Menunggu konfirmasi', match ($status) {
            'menunggu_konfirmasi' => 'Kasir sedang memverifikasi dana masuk',
            'belum_diterima' => 'Pembayaran belum masuk di kasir',
            default => 'Kasir mengecek pembayaranmu',
        }, $status === 'belum_diterima' ? 'warning' : 'hourglass'],
        3 => ['Dibayar', 'Sudah dikonfirmasi kasir', 'check'],
        4 => ['Diproses', 'Barista dan dapur menyiapkan pesananmu', 'check'],
        5 => ['Siap diambil', in_array($status, ['menunggu_konfirmasi', 'belum_diterima', 'dibayar']) ? 'Pesananmu siap, ambil di kasir' : "Ambil di kasir, sebut nomor {$nomor}", 'check'],
    ];
@endphp

@section('content')
{{-- Halaman dimuat ulang berkala supaya status ikut berubah --}}
<div class="halaman-status" @if (! in_array($status, ['selesai', 'belum_diterima'])) data-segarkan="10" @endif>
    <section class="panel panel-status">
        <header class="status-kepala">
            <div>
                <span class="lencana">Pesanan {{ $nomor }} · {{ $pesanan->nomor_meja }}</span>
                <span class="lencana lencana-ikon status-{{ $status }}"><x-ikon :nama="$ikonPil" :ukuran="16" /> {{ $teksPil }}</span>
            </div>
            <h1>Status pesanan</h1>
            @if ($penjelasan)
                <p>{{ $penjelasan }}</p>
            @endif
        </header>

        @if ($status === 'belum_diterima')
            <div class="peringatan">
                <x-ikon nama="warning-circle" />
                <div>
                    <strong>Kasir belum menerima pembayaranmu.</strong>
                    <p>Pastikan transaksi di aplikasi e-wallet atau m-banking kamu<br>sudah berhasil, lalu cek lagi.</p>
                </div>
            </div>
        @endif

        <ol class="tahapan">
            @foreach ($tahap as $no => [$judul, $keterangan, $ikon])
                @php $kelas = $no < $tahapAktif ? 'lewat' : ($no === $tahapAktif ? 'aktif' : 'nanti'); @endphp
                <li class="{{ $kelas }}">
                    <span class="titik">
                        @if ($kelas === 'lewat')
                            <x-ikon nama="check" :ukuran="20" />
                        @elseif ($kelas === 'aktif')
                            <x-ikon :nama="$ikon" :ukuran="20" />
                        @else
                            {{ $no }}
                        @endif
                    </span>
                    <div>
                        <strong>{{ $judul }}</strong>
                        @if ($kelas !== 'lewat' || ($no === 1 && $status === 'menunggu_konfirmasi'))
                            <span>{{ $keterangan }}</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>

        <div class="ringkas-status">
            <strong>Ringkasan pesanan</strong>
            <p>{{ $pesanan->ringkasan }}</p>
            <div><span>Total</span><b>@rp($pesanan->total)</b></div>
        </div>

        <div class="status-aksi">
            @if ($status === 'belum_diterima')
                <a href="{{ route('pesanan.status', $pesanan) }}" class="tombol-utama">Cek lagi</a>
                <div class="status-aksi-dua">
                    <a href="{{ route('pembayaran.qris', $pesanan) }}" class="tombol-lunak">Lihat QRIS lagi</a>
                    <a href="{{ route('beranda') }}" class="tombol-pucat">Pesan lagi</a>
                </div>
            @else
                @if ($status === 'menunggu_pembayaran' && $qris)
                    <a href="{{ route('pembayaran.qris', $pesanan) }}" class="tombol-utama">Lihat QRIS lagi</a>
                @endif
                <a href="{{ route('beranda') }}" class="tombol-lunak">Pesan lagi</a>
            @endif
        </div>
    </section>
</div>
@endsection
