@extends('layouts.pos-admin')

@section('title', 'Antrean pesanan')

@section('content')
{{-- Antrean dimuat ulang berkala supaya pesanan baru muncul sendiri --}}
<div class="antrean" data-segarkan="15">
    <div class="judul-admin">
        <div>
            <h1 class="besar">Antrean pesanan</h1>
            <p>Konfirmasi pembayaran QRIS dari customer.</p>
        </div>

        <div class="filter-metode">
            @foreach ([null => ['Semua', 'semua'], 'qris' => ['QRIS', 'qris'], 'kasir' => ['Bayar di kasir', 'kasir']] as $nilai => [$teks, $kunci])
                <a href="{{ route('admin.pesanan', $nilai ? ['metode' => $nilai] : []) }}" @class(['pil', 'aktif' => (string) $metode === (string) $nilai])>
                    {{ $teks }} <span class="angka">{{ $jumlah[$kunci] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="baris-papan" data-papan>
        <div class="geser kanban" data-geser>
        @foreach ($kolom as $kunci => $k)
            <section class="kolom kolom-{{ $kunci }}">
                <header>
                    <x-ikon :nama="$k['ikon']" />
                    <h2>{{ $k['judul'] }}</h2>
                    <span @class(['angka', 'tegas' => $kunci === 'menunggu'])>{{ $k['pesanan']->count() }}</span>
                </header>

                @foreach ($k['pesanan'] as $p)
                    @php
                        $qris = $p->metode_bayar === 'qris';
                        [$teksStatus, $ikonStatus] = match ($p->status) {
                            'menunggu_pembayaran' => [$qris ? 'Menunggu pembayaran' : 'Menunggu bayar di kasir', null],
                            'menunggu_konfirmasi' => ['Menunggu konfirmasi', null],
                            'belum_diterima' => ['Belum diterima', 'warning-circle'],
                            'dibayar' => ['Dibayar', 'check-circle-garis'],
                            'diproses' => ['Diproses', 'cooking-pot'],
                            default => ['Siap diambil', 'check-circle-garis'],
                        };
                        $menit = (int) $p->created_at->diffInMinutes(now());
                        $catatanItem = $p->detail->filter->catatan->map(fn ($d) => "{$d->nama_menu}: {$d->catatan}")->implode(', ');
                        $catatan = collect([$p->catatan, $catatanItem])->filter()->implode(' · ');
                    @endphp

                    <article class="kartu-pesanan">
                        <div class="baris-atas">
                            <strong class="nomor">{{ $p->nomor_pendek }}</strong>
                            <span class="lencana">{{ $p->nomor_meja }}</span>
                            <time>{{ $menit < 60 ? $menit . ' mnt' : intdiv($menit, 60) . ' jam' }}</time>
                        </div>

                        <strong>{{ $p->nama_pemesan }}</strong>

                        <div class="tanda">
                            <span class="lencana lencana-ikon pucat"><x-ikon :nama="$qris ? 'qr-code' : 'cash-register'" :ukuran="16" /> {{ $qris ? 'QRIS' : 'Bayar di kasir' }}</span>
                            <span class="lencana lencana-ikon status-{{ $p->status }}">
                                @if ($ikonStatus) <x-ikon :nama="$ikonStatus" :ukuran="16" /> @endif
                                {{ $teksStatus }}
                            </span>
                        </div>

                        <p class="isi-pesanan">{{ $p->ringkasan }}</p>

                        @if ($catatan)
                            <p class="kotak-catatan">Catatan: {{ $catatan }}</p>
                        @endif

                        <div class="baris-total"><span>Total</span><b>@rp($p->total)</b></div>

                        <div class="tombol-kartu">
                            @php
                                $aksi = match (true) {
                                    $p->status === 'menunggu_konfirmasi' => [['konfirmasi', 'Konfirmasi pembayaran', 'tombol-utama'], ['tolak', 'Belum diterima', 'tombol-pucat']],
                                    $p->status === 'belum_diterima' => [['konfirmasi', 'Konfirmasi pembayaran', 'tombol-utama']],
                                    $p->status === 'menunggu_pembayaran' => [['konfirmasi', 'Tandai sudah bayar', 'tombol-utama']],
                                    $p->status === 'dibayar' => [['diproses', 'Proses pesanan', 'tombol-utama']],
                                    $p->status === 'diproses' => [['siap', 'Tandai siap', 'tombol-utama']],
                                    default => [['selesai', 'Sudah diambil', 'tombol-utama']],
                                };
                            @endphp
                            @foreach ($aksi as [$rute, $teks, $gaya])
                                <form action="{{ route('admin.pesanan.' . $rute, $p) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="{{ $gaya }}">{{ $teks }}</button>
                                </form>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </section>
        @endforeach
        </div>
        <button type="button" class="geser-kanan" data-geser-kanan aria-label="Geser ke kanan" hidden>
            <x-ikon nama="panah" />
        </button>
    </div>
</div>
@endsection
