@extends('layouts.app')

@section('title', 'Scan QRIS | Kedai Arto')

@section('content')
    <div class="qris-page">
        <div class="qris-page-header">
            <div>
                <h1>Scan QRIS</h1>
                <p>Scan QRIS ini, lalu masukkan nominal sesuai total pesanan.</p>
            </div>

            <a href="{{ route('pesanan.status', $pesanan) }}" class="qris-back-button">
                Kembali ke Status
            </a>
        </div>

        <div class="qris-layout">
            <section class="qris-card qris-code-card">
                <div class="qris-card-heading">
                    <div class="payment-method-icon" aria-hidden="true">
                        <svg
                            viewBox="0 0 24 24"
                            width="22"
                            height="22"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                        </svg>
                    </div>
                    <h2>QRIS Kedai Arto</h2>
                </div>

                <div class="qris-placeholder" aria-label="QRIS Kedai Arto">
                    <svg
                        viewBox="0 0 180 180"
                        width="150"
                        height="150"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="10"
                        stroke-linecap="square"
                        aria-hidden="true"
                    >
                        <rect x="12" y="12" width="54" height="54" rx="3"></rect>
                        <rect x="114" y="12" width="54" height="54" rx="3"></rect>
                        <rect x="12" y="114" width="54" height="54" rx="3"></rect>
                        <rect x="40" y="40" width="8" height="8"></rect>
                        <rect x="142" y="40" width="8" height="8"></rect>
                        <rect x="40" y="142" width="8" height="8"></rect>
                        <path d="M82 18h18M82 42h18M82 66h18M82 92h18M82 116h18M82 142h18M82 166h18"></path>
                        <path d="M18 82h18M42 82h18M66 82h18M92 82h18M116 82h18M140 82h18M164 82h18"></path>
                    </svg>
                </div>

                <p>KEDAI ARTO PURWOKERTO</p>
            </section>

            <aside class="qris-card qris-payment-card">
                <div class="qris-status">
                    <svg
                        viewBox="0 0 24 24"
                        width="22"
                        height="22"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        aria-hidden="true"
                    >
                        <circle cx="12" cy="12" r="8"></circle>
                        <path d="M12 8v5M12 17h.01"></path>
                    </svg>
                    <div>
                        <strong>Menunggu pembayaran</strong>
                        <p>Kasir akan mengonfirmasi setelah pembayaran diterima.</p>
                    </div>
                </div>

                <div class="qris-total">
                    <span>Total bayar</span>
                    <strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>
                </div>

                <div class="qris-order-detail">
                    <h2>Pesanan {{ $pesanan->nomor_pesanan }}</h2>

                    @foreach ($pesanan->detail as $detail)
                        <div>
                            <span>
                                {{ $detail->jumlah }}x {{ $detail->nama_menu }}
                            </span>
                            <strong>
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </strong>
                        </div>
                    @endforeach
                </div>

                <form
                    action="{{ route('pembayaran.dibayar', $pesanan) }}"
                    method="POST"
                >
                    @csrf

                    <button type="submit" class="qris-submit-button">
                        Saya Sudah Bayar
                    </button>
                </form>
            </aside>
        </div>
    </div>
@endsection