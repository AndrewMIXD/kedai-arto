@extends('layouts.app')

@section('title', 'Pembayaran | Kedai Arto')

@section('content')
    <div class="payment-page">
        <div class="payment-page-header">
            <div>
                <h1>Pembayaran</h1>
                <p>Cek lagi pesanan dan pilih meja sebelum melanjutkan.</p>
            </div>

            <a href="{{ route('keranjang.index') }}" class="payment-back-button">
                <svg
                    viewBox="0 0 24 24"
                    width="18"
                    height="18"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M19 12H5"></path>
                    <path d="M11 18l-6-6 6-6"></path>
                </svg>
                Ubah Pesanan
            </a>
        </div>

        <form
            action="{{ route('pembayaran.proses') }}"
            method="POST"
            class="payment-layout"
        >
            @csrf

            <section class="payment-card payment-summary-card">
                <div class="payment-card-heading">
                    <h2>Ringkasan pesanan</h2>
                    <span class="payment-count-chip">{{ count($items) }} item</span>
                </div>

                <div class="payment-items">
                    @foreach ($items as $item)
                        <article class="payment-item">
                            <div class="payment-item-icon" aria-hidden="true">
                                <svg
                                    viewBox="0 0 24 24"
                                    width="22"
                                    height="22"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M4 7h12v7a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V7z"></path>
                                    <path d="M16 9h2a3 3 0 0 1 0 6h-2"></path>
                                </svg>
                            </div>

                            <div class="payment-item-info">
                                <h3>{{ $item->nama }}</h3>
                                <p>
                                    {{ $keranjang[$item->id] }}x
                                    · Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <strong>
                                Rp {{ number_format($item->harga * $keranjang[$item->id], 0, ',', '.') }}
                            </strong>
                        </article>
                    @endforeach
                </div>

                <div class="payment-summary-total">
                    <span>Total</span>
                    <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                </div>
            </section>

            <section class="payment-card payment-method-card">
                <h2>Nomor meja</h2>

                <select
                    name="nomor_meja"
                    class="payment-table-select"
                    required
                >
                    <option value="">Pilih meja</option>
                    @foreach ($meja as $nomorMeja)
                        <option
                            value="{{ $nomorMeja }}"
                            @selected(old('nomor_meja') === $nomorMeja)
                        >
                            {{ $nomorMeja }}
                        </option>
                    @endforeach
                </select>

                @error('nomor_meja')
                    <p class="payment-error">{{ $message }}</p>
                @enderror

                <h2 class="payment-method-title">Metode pembayaran</h2>

                <label class="payment-method-option">
                    <input
                        type="radio"
                        name="metode_bayar"
                        value="qris"
                        checked
                    >

                    <span class="payment-method-icon" aria-hidden="true">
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
                    </span>

                    <span>
                        <strong>QRIS</strong>
                        <small>Scan pakai e-wallet atau m-banking</small>
                    </span>
                </label>

                <label class="payment-method-option">
                    <input
                        type="radio"
                        name="metode_bayar"
                        value="kasir"
                    >

                    <span class="payment-method-icon" aria-hidden="true">
                        <svg
                            viewBox="0 0 24 24"
                            width="22"
                            height="22"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <rect x="3" y="6" width="18" height="12" rx="2"></rect>
                            <path d="M3 10h18M7 14h3"></path>
                        </svg>
                    </span>

                    <span>
                        <strong>Bayar di kasir</strong>
                        <small>Bayar tunai atau QRIS langsung di kasir</small>
                    </span>
                </label>

                @error('metode_bayar')
                    <p class="payment-error">{{ $message }}</p>
                @enderror

                <button type="submit" class="payment-submit-button">
                    Lanjut
                </button>
            </section>
        </form>
    </div>
@endsection