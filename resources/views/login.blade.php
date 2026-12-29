<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Kedai Artho</title>
    <link rel="stylesheet" href="{{ asset('css/auth-masukan.css') }}">
</head>
<body class="auth-page">
    <main class="auth-container">
        <h1 class="auth-title">Masuk</h1>

        @if ($errors->any())
            <p class="alert alert-error auth-error">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="/login" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="email" class="sr-only">Email</label>
                <input id="email" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required class="auth-input">
            </div>

            <div class="form-group">
                <label for="password" class="sr-only">Password</label>
                <input id="password" name="password" type="password" placeholder="Password" required class="auth-input">
            </div>

            <button type="submit" class="btn auth-submit">Masuk</button>
        </form>
    </main>
</body>
</html>