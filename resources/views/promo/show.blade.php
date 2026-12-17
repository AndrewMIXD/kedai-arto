<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $promo->nama ?: ($promo->judul ?? 'Detail Promo') }} - Kedai Arto</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/promo-detail.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('promo.index') }}" class="brand">
                <span class="brand-top">KEDAI</span><span class="brand-main">ARTHO</span>
            </a>
            <ul class="nav-links">
                <li><a href="{{ route('promo.index') }}">Tentang</a></li>
                <li><a href="#">Masukan</a></li>
                <li><a href="{{ route('promo.index') }}" class="active">Info Promo</a></li>
                <li><a href="#">Lokasi</a></li>
            </ul>
            <div class="nav-actions">
                <a href="#" class="btn-pesan">Pesan</a>
                <button type="button" id="btnHamburger" class="btn-hamburger">&#9776;</button>
            </div>
        </div>
        <nav id="mobileMenu" class="mobile-menu">
            <a href="{{ route('promo.index') }}">Tentang</a>
            <a href="#">Masukan</a>
            <a href="{{ route('promo.index') }}">Info Promo</a>
            <a href="#">Lokasi</a>
        </nav>
    </header>

    <main>
        @php
            $judulPromo = $promo->nama ?: ($promo->judul ?? 'Promo Spesial');
            $kodePromo = $promo->kode ?? 'ARTOHEMAT';
            $labelPotongan = $promo->potongan ?: (($promo->nilai ?? 10) . '%');
            $menus = [
                ['img' => 'kopsu-artho.jpg', 'nama' => 'Kopsu ARTHO', 'harga' => 'Rp 20.000'],
                ['img' => 'nasgor-artho.jpg', 'nama' => 'Nasgor ARTHO', 'harga' => 'Rp 18.000'],
                ['img' => 'french-fries.jpg', 'nama' => 'French Fries', 'harga' => 'Rp 15.000'],
            ];
        @endphp
        <div class="container">
            <a href="{{ route('promo.index') }}" class="back-link">&lsaquo; Kembali ke promo</a>

            <div class="hero-grid">
                <div class="promo-visual">
                    <div class="promo-discount-box">
                        <div class="promo-discount-number">{{ $labelPotongan }}</div>
                        <p class="promo-discount-sub">potongan promo Kedai Arto</p>
                    </div>
                </div>

                <div class="promo-details">
                    <div class="badge-row">
                        <span class="badge-dark">Aktif</span>
                        <span class="badge-light">{{ $promo->hari_berlaku ?? 'Senin–Jumat' }}</span>
                    </div>
                    <h1 class="promo-title">{{ $judulPromo }}</h1>
                    <p class="promo-tagline">{{ $promo->deskripsi ?? 'Promo spesial untuk pelanggan Kedai Arto.' }}</p>

                    <div class="meta-grid">
                        <div class="meta-card"><small>Berlaku</small><strong>{{ $promo->hari_berlaku ?? 'Senin–Jumat' }}</strong></div>
                        <div class="meta-card"><small>Jam</small><strong>{{ $promo->jam_berlaku ?? '12.30–17.00' }}</strong></div>
                        <div class="meta-card"><small>Potongan</small><strong>{{ $labelPotongan }}</strong></div>
                    </div>

                    <div class="kode-banner">
                        <div>
                            <small>Kode promo</small>
                            <span id="kodePromoText" class="kode-value">{{ $kodePromo }}</span>
                        </div>
                        <button type="button" id="btnSalinKode" class="btn-salin">Salin kode</button>
                    </div>
                </div>
            </div>

            <div class="rules-grid">
                <section class="rules-card-light">
                    <h2 class="rules-title">Syarat dan ketentuan</h2>
                    <ul class="rules-list">
                        <li class="rules-item"><span class="step-num">1</span><span>Berlaku sesuai ketentuan promo yang aktif di Kedai Arto.</span></li>
                        <li class="rules-item"><span class="step-num">2</span><span>Tidak dapat digabung dengan promo lainnya.</span></li>
                        <li class="rules-item"><span class="step-num">3</span><span>Satu transaksi per penggunaan kode promo.</span></li>
                    </ul>
                </section>
                <section class="rules-card-dark">
                    <h2 class="rules-title">Cara klaim</h2>
                    <ul class="rules-list">
                        <li class="rules-item"><span class="step-num">1</span><span>Salin atau sebutkan kode {{ $kodePromo }} saat pemesanan.</span></li>
                        <li class="rules-item"><span class="step-num">2</span><span>Pastikan promo masih dalam periode aktif.</span></li>
                        <li class="rules-item"><span class="step-num">3</span><span>Potongan diterapkan sesuai ketentuan promo.</span></li>
                    </ul>
                </section>
            </div>

            <section class="section-block">
                <h2 class="section-heading">Menu yang berlaku</h2>
                <p class="section-subtitle">Klik menu untuk lihat detailnya.</p>
                <div class="menu-grid">
                    @foreach ($menus as $m)
                        <article class="menu-card">
                            <div>
                                <img src="{{ asset('images/' . $m['img']) }}" alt="{{ $m['nama'] }}" class="menu-img">
                                <h3 class="menu-name">{{ $m['nama'] }}</h3>
                                <p class="menu-price">{{ $m['harga'] }}</p>
                            </div>
                            <a href="#" class="btn-outline-pill">Lihat menu</a>
                        </article>
                    @endforeach
                </div>
            </section>

            @if (!empty($promoLainnya) && $promoLainnya->count())
                <section class="section-block" style="margin-bottom: 0;">
                    <h2 class="section-heading">Promo lainnya</h2>
                    <p class="section-subtitle">Promo lain yang bisa kamu cek juga.</p>
                    <div class="related-grid">
                        @foreach ($promoLainnya as $item)
                            <article class="related-card">
                                <div>
                                    <div class="badge-row">
                                        <span class="badge-light">Aktif</span>
                                        <span class="badge-light">{{ $item->hari_berlaku ?? 'Setiap hari' }}</span>
                                    </div>
                                    <h3 class="related-title">{{ $item->nama ?: ($item->judul ?? 'Promo') }}</h3>
                                    <p class="related-desc">{{ $item->deskripsi ?? '' }}</p>
                                </div>
                                <a href="{{ route('promo.show', $item) }}" class="btn-detail-pill">Lihat detail</a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            <div class="footer-top">
                <a href="{{ route('promo.index') }}" class="brand">
                    <span class="brand-top">KEDAI</span><span class="brand-main">ARTHO</span>
                </a>
                <ul class="footer-links">
                    <li><a href="{{ route('promo.index') }}">Tentang</a></li>
                    <li><a href="#">Masukan</a></li>
                    <li><a href="#">Lokasi</a></li>
                </ul>
                <a href="#" class="btn-pesan">Pesan</a>
            </div>
            <div class="footer-bottom">
                <span>Kedai Arto Purwokerto</span>
                <span>Pesan langsung di kasir.</span>
            </div>
        </div>
    </footer>

    <script>
        const btnSalin = document.getElementById('btnSalinKode');
        const kodeEl = document.getElementById('kodePromoText');
        btnSalin?.addEventListener('click', () => {
            navigator.clipboard.writeText(kodeEl.textContent.trim()).then(() => {
                const asli = btnSalin.textContent;
                btnSalin.textContent = 'Tersalin';
                setTimeout(() => { btnSalin.textContent = asli; }, 1600);
            });
        });
        document.getElementById('btnHamburger')?.addEventListener('click', () => {
            document.getElementById('mobileMenu')?.classList.toggle('open');
        });
    </script>
</body>
</html>