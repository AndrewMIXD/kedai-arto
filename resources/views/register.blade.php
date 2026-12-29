<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | Kedai Artho</title>
    <link rel="stylesheet" href="{{ asset('css/auth-masukan.css') }}">
</head>
<body class="auth-page">
    <main class="auth-container">
        <h1 class="auth-title">Daftar</h1>

        @if ($errors->any())
            <p class="alert alert-error auth-error">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="/register" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="name" class="sr-only">Nama</label>
                <input id="name" name="name" type="text" placeholder="Nama" value="{{ old('name') }}" required class="auth-input">
            </div>

            <div class="form-group">
                <label for="email" class="sr-only">Email</label>
                <input id="email" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required class="auth-input">
            </div>

            <div class="form-group">
                <label for="password" class="sr-only">Password</label>
                <input id="password" name="password" type="password" placeholder="Password (min. 8 karakter)" required class="auth-input">
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="sr-only">Ulangi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password" required class="auth-input">
            </div>

            <button type="submit" class="btn auth-submit">Daftar</button>
        </form>

        <p class="auth-footer">
            Sudah punya akun? <a href="/login" class="auth-link">Masuk</a>
        </p>
    </main>
</body>
</html>
