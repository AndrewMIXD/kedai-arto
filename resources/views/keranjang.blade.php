@extends('layouts.pos')

@section('title', 'Keranjang')

@section('content')
<div class="halaman halaman-keranjang">
    <div class="judul-halaman">
        <div>
            <h1>Keranjang kamu</h1>
            <p>
                @if ($items->isEmpty())
                    Pesanan {{ session('meja') ? 'untuk ' . session('meja') : 'kamu' }} akan langsung diteruskan ke kasir.
                @else
                    Periksa daftar pesanan {{ session('meja') }} sebelum lanjut bayar.
                @endif
            </p>
        </div>
        <a href="{{ route('beranda') }}" class="pil">
            <x-ikon nama="arrow-left" />
            {{ $items->isEmpty() ? 'Kembali ke Menu' : 'Tambah Menu Lain' }}
        </a>
    </div>

    @if ($items->isEmpty())
        <div class="keranjang-kosong">
            <img src="{{ asset('images/pos/titik.svg') }}" alt="" width="80" height="80">
            <div>
                <h2>Keranjang kamu masih<br>kosong</h2>
                <p>Belum ada kopi atau camilan yang dipilih. Yuk<br>pilih menu dulu buat nemenin nongkrong.</p>
            </div>
            <a href="{{ route('beranda') }}" class="tombol-utama">
                <x-ikon nama="fork-knife" />
                Lihat Menu
            </a>
        </div>
    @else
        <div class="dua-kolom">
            <section class="panel daftar-pesan">
                <div class="panel-kepala">
                    <div class="judul-baris">
                        <h2>Daftar pesanan</h2>
                        <span class="lencana">{{ $items->sum('jumlah') }} menu</span>
                    </div>
                    <form action="{{ route('keranjang.kosongkan') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="tombol-teks"><x-ikon nama="trash" :ukuran="20" /> Kosongkan</button>
                    </form>
                </div>

                <ul class="daftar-item">
                    @foreach ($items as $item)
                        <li>
                            <div class="item-info">
                                <img src="{{ $item->menu->foto_url }}" alt="" width="96" height="96">
                                <div>
                                    <h3>{{ $item->menu->nama }}</h3>
                                    <p>{{ $item->menu->sub_grup ?: $item->menu->kategori }}</p>
                                    <p class="item-detail">{{ collect([implode(', ', $item->opsi), $item->catatan])->filter()->implode(' · ') }}</p>
                                </div>
                            </div>
                            <div class="item-aksi">
                                @include('partials.stepper-baris')
                                <strong>@rp($item->subtotal)</strong>
                                <form action="{{ route('keranjang.hapus', $item->kunci) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol-hapus" aria-label="Hapus {{ $item->menu->nama }}"><x-ikon nama="trash" /></button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <label class="catatan-pesanan">
                    <span>Catatan untuk barista atau dapur</span>
                    <input type="text" name="catatan" form="form-lanjut" maxlength="255"
                           value="{{ old('catatan', session('pemesan.catatan')) }}"
                           placeholder="Contoh: es dikit aja ya, nasi goreng tanpa seledri...">
                </label>
            </section>

            <aside class="panel ringkasan">
                <div class="panel-kepala">
                    <h2>Checkout</h2>
                    <span class="lencana lencana-ikon"><x-ikon nama="picnic-table" :ukuran="20" /> {{ session('meja', 'Pilih meja') }}</span>
                </div>

                <form action="{{ route('keranjang.lanjut') }}" method="POST" id="form-lanjut"
                      data-checkout data-meja="{{ session('meja') ? '1' : '0' }}">
                    @csrf
                    <label class="bidang">
                        <span>Nama pemesan</span>
                        <input type="text" name="nama_pemesan" maxlength="60" required
                               value="{{ old('nama_pemesan', session('pemesan.nama_pemesan')) }}" placeholder="Nama kamu">
                    </label>

                    <dl class="rincian">
                        <div><dt>Subtotal ({{ $items->sum('jumlah') }} menu)</dt><dd>@rp($total)</dd></div>
                        <div><dt>Biaya layanan</dt><dd>Gratis</dd></div>
                        <div class="rincian-total"><dt>Total bayar</dt><dd>@rp($total)</dd></div>
                    </dl>

                    <button type="submit" class="tombol-utama" @disabled(! session('meja') || blank(old('nama_pemesan', session('pemesan.nama_pemesan'))))>Lanjut ke pembayaran <x-ikon nama="arrow-right-fill" /></button>
                    <p class="catatan-kecil" data-petunjuk>Metode bayar dipilih di langkah berikutnya.</p>
                </form>
            </aside>
        </div>
    @endif
</div>
@endsection
