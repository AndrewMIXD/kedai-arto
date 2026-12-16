<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Promo - Kedai Arto</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/promo-index.css') }}">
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
        <div class="container">
            <h1 class="page-title">Promo &amp; Penawaran</h1>
            <p class="page-sub">Pilih promo yang berlaku di Kedai Arto dan salin kodenya.</p>

            <div class="promo-grid">
                @forelse ($promos as $promo)
                    @php $kode = $promo->kode ?? 'ARTOHEMAT'; @endphp
                    <article class="promo-card">
                        <div>
                            <div class="badge-row">
                                <span class="badge-dark">{{ $promo->potongan ?? 'Promo' }}</span>
                                <span class="badge-light">{{ $promo->hari_berlaku ?? 'Setiap hari' }}</span>
                            </div>
                            <h2 class="promo-name">{{ $promo->nama ?: ($promo->judul ?? 'Promo Spesial') }}</h2>
                            <p class="promo-desc">{{ $promo->deskripsi ?? 'Nikmati potongan spesial untuk menu pilihan.' }}</p>
                        </div>

                        <div class="card-foot">
                            <span class="kode-chip">{{ $kode }}</span>
                            <div style="display:flex; gap:8px; align-items:center;">
                                <button type="button" class="btn-copy" data-kode="{{ $kode }}">Salin</button>
                                <a href="{{ route('promo.show', $promo) }}" class="btn-detail">Lihat detail</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <article class="promo-card">
                        <p class="promo-desc">Belum ada promo aktif saat ini.</p>
                    </article>
                @endforelse
            </div>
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
        document.querySelectorAll('.btn-copy').forEach((btn) => {
            btn.addEventListener('click', () => {
                navigator.clipboard.writeText(btn.dataset.kode).then(() => {
                    const asli = btn.textContent;
                    btn.textContent = 'Tersalin';
                    setTimeout(() => { btn.textContent = asli; }, 1500);
                });
            });
        });
        document.getElementById('btnHamburger')?.addEventListener('click', () => {
            document.getElementById('mobileMenu')?.classList.toggle('open');
        });
    </script>
</body>
</html>