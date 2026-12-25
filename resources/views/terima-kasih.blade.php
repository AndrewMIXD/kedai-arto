<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terima kasih | Kedai Artho</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-cream text-burgundy flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-3xl border border-sand p-10 text-center shadow-lg">
        <img src="{{ asset('images/pos/logo.svg') }}" alt="Kedai Artho" class="mx-auto mb-8 w-36">

        <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-sand">
            <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-3xl font-bold mb-2">Terima kasih!</h1>
        <p class="text-taupe mb-8">Masukan kamu sudah kami terima. Cerita kamu bantu kami jadi lebih baik.</p>

        <div class="space-y-3">
            <a href="/" class="block rounded-full bg-burgundy text-cream py-3 font-semibold hover:opacity-90">Kembali ke Menu</a>
            <a href="/masukan" class="block rounded-full bg-sand py-3 font-semibold hover:opacity-90">Kirim masukan lagi</a>
        </div>
    </div>
</body>
</html>