<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $promo->nama ?: $promo->judul }} - Kedai Arto</title>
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

        .navbar, footer {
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
            color: var(--color-white);
            text-decoration: none;
            letter-spacing: 0.04em;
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

        main {
            flex: 1;
            padding: 36px 24px 64px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 24px;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid var(--color-espresso);
            color: var(--color-espresso);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .detail-top {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 28px;
            align-items: start;
            margin-bottom: 40px;
        }

        .highlight-box {
            background-color: var(--color-sand-card);
            border-radius: 22px;
            padding: 32px;
            min-height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .promo-period {
            font-size: 0.8rem;
            color: var(--color-taupe);
            font-weight: 600;
        }

        .detail-info h1 {
            font-size: clamp(1.75rem, 3vw, 2.35rem);
            font-weight: 800;
            margin-bottom: 10px;
        }

        .detail-info p {
            color: var(--color-taupe);
            margin-bottom: 20px;
        }

        .code-box {
            background-color: var(--color-burgundy);
            color: var(--color-white);
            border-radius: 16px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 24px;
        }

        .code-label {
            font-size: 0.75rem;
            opacity: 0.8;
            display: block;
        }

        .code-value {
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: 0.06em;
        }

        .btn-copy {
            background-color: var(--color-white);
            color: var(--color-burgundy);
            border: none;
            border-radius: 999px;
            padding: 8px 16px;
            font-weight: 700;
            font-size: 0.82rem;
            cursor: pointer;
        }

        .two-col {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 48px;
        }

        .info-card {
            background-color: var(--color-sand-card);
            border-radius: 18px;
            padding: 24px;
        }

        .info-card.dark {
            background-color: var(--color-burgundy);
            color: var(--color-white);
        }

        .info-card h2 {
            font-size: 1.15rem;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .info-card ol {
            padding-left: 18px;
            display: grid;
            gap: 8px;
            font-size: 0.9rem;
        }

        .other-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 16px;
        }

        .other-card {
            background-color: var(--color-sand-card);
            border-radius: 18px;
            padding: 20px;
        }

        .other-card h3 {
            font-size: 1.1rem;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .other-card p {
            font-size: 0.88rem;
            color: var(--color-taupe);
            margin-bottom: 14px;
        }

        .btn-detail {
            display: inline-block;
            padding: 7px 16px;
            border-radius: 999px;
            border: 1px solid var(--color-espresso);
            color: var(--color-espresso);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 700;
        }

        footer {
            margin-top: auto;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('promo.index') }}" class="brand">ARTHO</a>
            <a href="{{ route('promo.index') }}" class="btn-pesan">Info Promo</a>
        </div>
    </header>

    <main>
        <div class="container">
            <a href="{{ route('promo.index') }}" class="back-link">&larr; Kembali ke promo</a>

            <div class="detail-top">
                <div class="highlight-box">
                    <span class="promo-period" style="margin-bottom: 8px;">Promo Aktif Kedai Arto</span>
                    <h2 style="font-size: 1.6rem; font-weight: 800;">{{ $promo->nama ?: $promo->judul }}</h2>
                </div>

                <div class="detail-info">
                    <h1>{{ $promo->nama ?: $promo->judul }}</h1>
                    <p>{{ $promo->deskripsi }}</p>

                    @if (!empty($promo->kode))
                        <div class="code-box">
                            <div>
                                <span class="code-label">Kode Promo</span>
                                <span class="code-value" id="promoCode">{{ $promo->kode }}</span>
                            </div>
                            <button type="button" class="btn-copy" onclick="copyPromoCode()">Salin kode</button>
                        </div>
                    @endif

                    @if (!empty($promo->tanggal_mulai) || !empty($promo->tanggal_selesai))
                        <p style="font-size: 0.88rem;">
                            Berlaku:
                            <strong>{{ $promo->tanggal_mulai ? \Carbon\Carbon::parse($promo->tanggal_mulai)->translatedFormat('d M Y') : '-' }}</strong>
                            s.d.
                            <strong>{{ $promo->tanggal_selesai ? \Carbon\Carbon::parse($promo->tanggal_selesai)->translatedFormat('d M Y') : '-' }}</strong>
                        </p>
                    @endif
                </div>
            </div>

            <div class="two-col">
                <div class="info-card">
                    <h2>Syarat dan ketentuan</h2>
                    <ol>
                        <li>Berlaku selama periode promo berlangsung di Kedai Arto.</li>
                        <li>Tunjukkan kode promo atau identitas pendukung (jika diminta) kepada kasir.</li>
                        <li>Tidak dapat digabungkan dengan promo lain kecuali dinyatakan berbeda.</li>
                    </ol>
                </div>

                <div class="info-card dark">
                    <h2>Cara klaim</h2>
                    <ol>
                        <li>Pilih menu favorit kamu di Kedai Arto.</li>
                        <li>Sebutkan atau tunjukkan kode promo saat transaksi di kasir.</li>
                        <li>Potongan akan diterapkan sebelum pembayaran selesai.</li>
                    </ol>
                </div>
            </div>

            @if ($promoLainnya->isNotEmpty())
                <section>
                    <h2 style="font-size: 1.35rem; font-weight: 800;">Promo lainnya</h2>
                    <div class="other-grid">
                        @foreach ($promoLainnya as $lain)
                            <article class="other-card">
                                <h3>{{ $lain->nama ?: $lain->judul }}</h3>
                                <p>{{ $lain->deskripsi }}</p>
                                <a href="{{ route('promo.show', $lain) }}" class="btn-detail">Lihat detail</a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            <span>Kedai Arto Purwokerto &bull; Info Promo</span>
        </div>
    </footer>

    <script>
        function copyPromoCode() {
            const codeEl = document.getElementById('promoCode');
            if (!codeEl) return;
            navigator.clipboard?.writeText(codeEl.textContent.trim());
        }
    </script>
</body>
</html>