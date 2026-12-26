<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Kedai Artho</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-cream text-burgundy flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-3xl border border-sand p-8">
        <h1 class="text-3xl font-bold mb-6 text-center">Masuk</h1>
        @if ($errors->any())
            <p class="bg-sand rounded-xl p-3 mb-4">{{ $errors->first() }}</p>
        @endif
        <form method="POST" action="/login" class="space-y-4">
            @csrf
            <input name="email" type="email" placeholder="Email" value="{{ old('email') }}" required class="w-full rounded-full border border-sand px-5 py-3">
            <input name="password" type="password" placeholder="Password" required class="w-full rounded-full border border-sand px-5 py-3">
            <button class="w-full rounded-full bg-burgundy text-cream py-3 font-semibold">Masuk</button>
        </form>
    </div>
</body>
</html>