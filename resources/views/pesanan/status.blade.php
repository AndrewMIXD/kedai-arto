@extends('layouts.app')

@section('title', 'Status Pesanan | Kedai Arto')

@section('content')
    @php
        $statuses = [
            'menunggu_pembayaran' => 1,
            'menunggu_konfirmasi' => 2,
            'dibayar' => 3,
            'diproses' => 4,
            'siap_diambil' => 5,
        ];

        $steps = [
            [
                'label' => 'Menunggu pembayaran',
                'keterangan' => $pesanan->metode_bayar === 'qris'
                    ? 'QRIS belum dikonfirmasi'
                    : 'Bayar langsung di kasir',
            ],
            ['label' => 'Menunggu konfirmasi', 'keterangan' => 'Kasir sedang memeriksa pembayaran'],
            ['label' => 'Dibayar', 'keterangan' => 'Pembayaran telah dikonfirmasi kasir'],
            ['label' => 'Diproses', 'keterangan' => 'Pesanan sedang dibuat'],
            ['label' => 'Siap diambil', 'keterangan' => 'Pesanan sudah siap di kasir'],
        ];

        $currentStep = $statuses[$pesanan->status] ?? 1;
    @endphp

    <div class="order-status-page">
        <section class="order-status-card">
            <div class="order-status-heading">
                <span class="order-status-chip">
                    Pesanan {{ $pesanan->nomor_pesanan }}
                </span>

                <span class="order-status-chip">
                    {{ $pesanan->nomor_meja }}
                </span>
            </div>

            <h1>Status pesanan</h1>

            @if ($pesanan->status === 'menunggu_pembayaran')
                <p class="order-status-description">
                    Pembayaran belum diterima. Silakan bayar di kasir atau melalui QRIS.
                </p>
            @elseif ($pesanan->status === 'menunggu_konfirmasi')
                <p class="order-status-description">
                    Bukti pembayaran sudah dikirim. Pesanan menunggu konfirmasi kasir.
                </p>
            @elseif ($pesanan->status === 'dibayar')
                <p class="order-status-description">
                    Pembayaran diterima. Pesanan masuk antrean.
                </p>
            @elseif ($pesanan->status === 'diproses')
                <p class="order-status-description">
                    Pesanan sedang dibuat oleh barista atau dapur.
                </p>
            @else
                <p class="order-status-description">
                    Pesanan sudah siap. Silakan ambil di kasir.
                </p>
            @endif

            <ol class="order-timeline">
                @foreach ($steps as $index => $step)
                    @php
                        $nomor = $index + 1;
                        $selesai = $nomor < $currentStep || ($nomor === 5 && $currentStep === 5);
                        $aktif = $nomor === $currentStep;
                    @endphp

                    <li class="{{ $selesai ? 'is-done' : '' }} {{ $aktif ? 'is-active' : '' }}"
                        @if ($aktif) aria-current="step" @endif>
                        <span class="timeline-marker">{{ $selesai ? '✓' : $nomor }}</span>

                        <div>
                            <strong>{{ $step['label'] }}</strong>
                            <small>{{ $step['keterangan'] }}</small>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="order-summary">
                <h2>Ringkasan pesanan</h2>

                @foreach ($pesanan->detail as $detail)
                    <p>
                        {{ $detail->jumlah }}x {{ $detail->nama_menu }}
                    </p>
                @endforeach

                <div class="order-summary-total">
                    <span>Total</span>
                    <strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>
                </div>
            </div>

            <a href="{{ route('menu.index') }}" class="order-back-button">
                Pesan Lagi
            </a>
        </section>
    </div>

    @if ($pesanan->status !== 'siap_diambil')
        <script>
            // Muat ulang halaman status tiap 10 detik (hanya membaca, tidak mengubah data).
            setTimeout(function () {
                window.location.reload();
            }, 10000);
        </script>
    @endif
@endsection
