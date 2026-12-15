@extends('layouts.app')

@section('title', 'Antrean Pesanan | Kedai Arto')

@section('content')
    <div class="admin-order-page">
        <div class="admin-order-header">
            <div>
                <h1>Antrean pesanan</h1>
                <p>Konfirmasi dan proses pesanan pelanggan.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-logout-button">
                    Keluar
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="admin-success">
                {{ session('success') }}
            </div>
        @endif

        @php
            $statusGroups = [
                'menunggu_pembayaran' => 'Menunggu pembayaran',
                'menunggu_konfirmasi' => 'Menunggu konfirmasi',
                'dibayar' => 'Dibayar',
                'diproses' => 'Diproses',
                'siap_diambil' => 'Siap diambil',
            ];
        @endphp

        <div class="admin-order-board">
            @foreach ($statusGroups as $status => $label)
                @php
                    $filtered = $pesanan->where('status', $status);
                @endphp

                <section class="admin-order-column">
                    <div class="admin-order-column-heading">
                        <h2>{{ $label }}</h2>
                        <span>{{ $filtered->count() }}</span>
                    </div>

                    @forelse ($filtered as $item)
                        <article class="admin-order-card">
                            <div class="admin-order-card-heading">
                                <strong>{{ $item->nomor_pesanan }}</strong>
                                <span>{{ $item->nomor_meja }}</span>
                            </div>

                            <div class="admin-order-method">
                                {{ strtoupper($item->metode_bayar) }}
                            </div>

                            <div class="admin-order-items">
                                @foreach ($item->detail as $detail)
                                    <p>
                                        {{ $detail->jumlah }}x {{ $detail->nama_menu }}
                                    </p>
                                @endforeach
                            </div>

                            <div class="admin-order-total">
                                <span>Total</span>
                                <strong>Rp {{ number_format($item->total, 0, ',', '.') }}</strong>
                            </div>

                            @if (in_array($item->status, ['menunggu_pembayaran', 'menunggu_konfirmasi']))
                                <form
                                    action="{{ route('admin.pesanan.konfirmasi', $item) }}"
                                    method="POST"
                                >
                                    @csrf
                                    <button type="submit" class="admin-action-button">
                                        Konfirmasi Pembayaran
                                    </button>
                                </form>
                            @elseif ($item->status === 'dibayar')
                                <form
                                    action="{{ route('admin.pesanan.diproses', $item) }}"
                                    method="POST"
                                >
                                    @csrf
                                    <button type="submit" class="admin-action-button">
                                        Proses Pesanan
                                    </button>
                                </form>
                            @elseif ($item->status === 'diproses')
                                <form
                                    action="{{ route('admin.pesanan.siap', $item) }}"
                                    method="POST"
                                >
                                    @csrf
                                    <button type="submit" class="admin-action-button">
                                        Tandai Siap Diambil
                                    </button>
                                </form>
                            @endif
                        </article>
                    @empty
                        <p class="admin-order-empty">Belum ada pesanan.</p>
                    @endforelse
                </section>
            @endforeach
        </div>
    </div>
@endsection