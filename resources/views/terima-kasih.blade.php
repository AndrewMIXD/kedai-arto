<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terima kasih | Kedai Artho</title>
    <link rel="stylesheet" href="{{ asset('css/auth-masukan.css') }}">
</head>
<body class="auth-page">
    <main class="thankyou-card">
        <img src="{{ asset('images/pos/logo.svg') }}" alt="Kedai Artho" class="thankyou-logo">

        <div class="thankyou-badge" aria-hidden="true">
            <svg class="thankyou-icon" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="thankyou-title">Terima kasih!</h1>
        <p class="thankyou-copy">Masukan kamu sudah kami terima. Cerita kamu bantu kami jadi lebih baik.</p>

        <div class="thankyou-actions">
            <a href="/" class="thankyou-btn thankyou-btn-primary">Kembali ke Menu</a>
            <a href="/masukan" class="thankyou-btn thankyou-btn-secondary">Kirim masukan lagi</a>
        </div>
    </main>
</body>
</html>