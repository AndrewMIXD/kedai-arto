<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo di Kedai Arto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-burgundy: #4A1C1C;
            --color-espresso: #2A1614;
            --color-sand: #F5EFEA;
            --color-sand-card: #EFE5DC;
            --color-taupe: #8B7366;
            --color-white: #FFFFFF;
            --color-border: #DFD1C5;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--color-sand);
            color: var(--color-espresso);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            background-color: var(--color-burgundy);
            color: var(--color-white);
            padding: 16px 24px;
        }

        .navbar-inner, .container, .footer-inner {
            max-width: 1120px;
            margin: 0 auto;
            width: 100%;
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: 0.04em;
            color: var(--color-white);
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 24px;
            list-style: none;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .nav-links a.active,
        .nav-links a:hover {
            color: var(--color-white);
            font-weight: 700;
        }

        .btn-pesan {
            background-color: var(--color-white);
            color: var(--color-burgundy);
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 700;
            text-decoration: none;
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 48px 24px 64px;
        }

        .hero-header {
            margin-bottom: 24px;
        }

        .hero-header h1 {
            font-size: clamp(1.85rem, 3vw, 2.5rem);
            font-weight: 800;
            color: var(--color-espresso);
            margin-bottom: 8px;
        }

        .hero-header p {
            color: var(--color-taupe);
            font-size: 0.98rem;
            max-width: 620px;
        }

        /* Filter Pills */
        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 32px;
        }

        .filter-pill {
            padding: 7px 16px;
            border-radius: 999px;
            border: 1px solid var(--color-border);
            background-color: transparent;
            color: var(--color-espresso);
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
        }

        .filter-pill.active {
            background-color: var(--color-burgundy);
            border-color: var(--color-burgundy);
            color: var(--color-white);
        }

        /* Grid Promo */
        .promo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 64px;
        }

        .promo-card {
            background-color: var(--color-sand-card);
            border-radius: 20px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(139, 115, 102, 0.15);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .promo-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(42, 22, 20, 0.08);
        }

        .promo-decor {
            height: 88px;
            border-radius: 14px;
            background: radial-gradient(circle at 85% 30%, rgba(139, 115, 102, 0.22) 0%, rgba(139, 115, 102, 0.06) 55%, transparent 70%),
                        linear-gradient(135deg, rgba(255, 255, 255, 0.45), rgba(239, 229, 220, 0.2));
            margin-bottom: 18px;
        }

        .promo-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .badge-aktif {
            background-color: var(--color-burgundy);
            color: var(--color-white);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
        }

        .promo-period {
            font-size: 0.78rem;
            color: var(--color-taupe);
            font-weight: 600;
        }

        .promo-card h3 {
            font-size: 1.25rem;
            font-weight: 800;
            margin-bottom: 8px;
            color: var(--color-espresso);
        }

        .promo-card p {
            font-size: 0.9rem;
            color: var(--color-taupe);
            margin-bottom: 20px;
        }

        .btn-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: fit-content;
            padding: 8px 18px;
            border-radius: 999px;
            border: 1px solid var(--color-espresso);
            color: var(--color-espresso);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .btn-detail:hover {
            background-color: var(--color-espresso);
            color: var(--color-white);
        }

        /* Cara Pakai Promo */
        .steps-section h2 {
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .steps-subtitle {
            color: var(--color-taupe);
            font-size: 0.9rem;
            margin-bottom: 24px;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .step-card {
            background-color: var(--color-sand-card);
            border-radius: 18px;
            padding: 22px;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--color-burgundy);
            color: var(--color-white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            margin-bottom: 12px;
        }

        .step-card h4 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .step-card p {
            font-size: 0.86rem;
            color: var(--color-taupe);
        }

        /* Footer */
        footer {
            background-color: var(--color-burgundy);
            color: var(--color-white);
            padding: 32px 24px;
        }

        .footer-top {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            margin-bottom: 16px;
        }

        .footer-bottom {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.75);
        }

        @media (max-width: 640px) {
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ url('/') }}" class="brand">ARTHO</a>
            <ul class="nav-links">
                <li><a href="{{ url('/') }}">Tentang</a></li>
                <li><a href="{{ url('/') }}">Menu</a></li>
                <li><a href="{{ route('promo.index') }}" class="active">Info Promo</a></li>
                <li><a href="{{ url('/') }}">Lokasi</a></li>
            </ul>
            <a href="#daftar-promo" class="btn-pesan">Pesan</a>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="hero-header">
                <h1>Promo di Kedai Arto</h1>
                <p>Biar nongkrong makin hemat. Cek promo yang lagi jalan di bawah ini, semuanya bisa diklaim langsung di kasir.</p>
            </div>

            <div class="filter-group">
                <span class="filter-pill active">Semua</span>
                <span class="filter-pill">Pelajar & Mahasiswa</span>
                <span class="filter-pill">Potongan Langsung</span>
            </div>

            <section id="daftar-promo" class="promo-grid">
                @forelse ($promos as $promo)
                    <article class="promo-card">
                        <div>
                            <div class="promo-decor"></div>
                            <div class="promo-meta">
                                <span class="badge-aktif">Aktif</span>
                                @if (!empty($promo->kode))
                                    <span class="promo-period">Kode: {{ $promo->kode }}</span>
                                @elseif (!empty($promo->tanggal_selesai))
                                    <span class="promo-period">s.d. {{ \Carbon\Carbon::parse($promo->tanggal_selesai)->translatedFormat('d M Y') }}</span>
                                @endif
                            </div>
                            <h3>{{ $promo->nama ?: $promo->judul }}</h3>
                            <p>{{ $promo->deskripsi }}</p>
                        </div>
                        <a href="#promo-{{ $promo->id }}" class="btn-detail">Lihat detail</a>
                    </article>
                @empty
                    <p>Belum ada promo aktif saat ini.</p>
                @endforelse
            </section>

            <section class="steps-section">
                <h2>Cara pakai promo</h2>
                <p class="steps-subtitle">Tiga langkah gampang, tanpa ribet.</p>
                <div class="steps-grid">
                    <div class="step-card">
                        <span class="step-number">1</span>
                        <h4>Pilih promo</h4>
                        <p>Cari promo yang cocok, baca syarat dan jam berlakunya.</p>
                    </div>
                    <div class="step-card">
                        <span class="step-number">2</span>
                        <h4>Tunjukkan di kasir</h4>
                        <p>Sebut kode promo atau tunjukkan kartu pelajar/KTM ke kasir.</p>
                    </div>
                    <div class="step-card">
                        <span class="step-number">3</span>
                        <h4>Potongan terpasang</h4>
                        <p>Potongan otomatis masuk, tinggal bayar dan nikmati.</p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            <div class="footer-top">
                <span class="brand">ARTHO</span>
                <ul class="nav-links">
                    <li><a href="{{ url('/') }}">Tentang</a></li>
                    <li><a href="{{ url('/') }}">Menu</a></li>
                    <li><a href="{{ route('promo.index') }}">Info Promo</a></li>
                    <li><a href="{{ url('/') }}">Lokasi</a></li>
                </ul>
                <a href="#daftar-promo" class="btn-pesan">Pesan</a>
            </div>
            <div class="footer-bottom">
                <span>Kedai Arto Purwokerto</span>
                <span>Pesan langsung di kasir</span>
            </div>
        </div>
    </footer>
</body>
</html>