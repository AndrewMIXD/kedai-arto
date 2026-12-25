<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | Kedai Artho</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-cream text-burgundy flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-3xl border border-sand p-8">
        <h1 class="text-3xl font-bold mb-6 text-center">Daftar</h1>
        @if ($errors->any())
            <p class="bg-sand rounded-xl p-3 mb-4">{{ $errors->first() }}</p>
        @endif
        <form method="POST" action="/register" class="space-y-4">
            @csrf
            <input name="name" placeholder="Nama" value="{{ old('name') }}" required class="w-full rounded-full border border-sand px-5 py-3">
            <input name="email" type="email" placeholder="Email" value="{{ old('email') }}" required class="w-full rounded-full border border-sand px-5 py-3">
            <input name="password" type="password" placeholder="Password (min. 8 karakter)" required class="w-full rounded-full border border-sand px-5 py-3">
            <input name="password_confirmation" type="password" placeholder="Ulangi password" required class="w-full rounded-full border border-sand px-5 py-3">
            <button class="w-full rounded-full bg-burgundy text-cream py-3 font-semibold">Daftar</button>
        </form>
        <p class="mt-4 text-center">Sudah punya akun? <a href="/login" class="underline">Masuk</a></p>
    </div>
</body>
</html>
