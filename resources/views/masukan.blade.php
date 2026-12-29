<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masukan - Kedai Arto</title>
    <link rel="stylesheet" href="{{ asset('css/auth-masukan.css') }}">
</head>
<body class="masukan-page">
    <main class="masukan-wrap">
        <h1 class="masukan-title">Kirim Masukan</h1>
        <p class="subtitle">Ceritakan pengalamanmu di Kedai Arto.</p>

        @if ($errors->any())
            <ul class="alert alert-error masukan-errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('masukan.store') }}" method="POST" class="masukan-form">
            @csrf

            <div class="form-group">
                <label for="nama">Nama (opsional)</label>
                <input type="text" id="nama" name="nama" maxlength="100" value="{{ old('nama') }}">
            </div>

            <fieldset class="rating-fieldset">
                <legend class="rating-legend">Rating</legend>
                <div class="rating-group">
                    @for ($i = 1; $i <= 5; $i++)
                        <label class="rating-item">
                            <input type="radio" name="rating" value="{{ $i }}" class="rating-input"
                                required @checked(old('rating') == $i)>
                            <span class="rating-pill">{{ $i }} ★</span>
                        </label>
                    @endfor
                </div>
            </fieldset>

            <div class="form-group">
                <label for="isi">Masukan</label>
                <textarea id="isi" name="isi" rows="4" maxlength="2000" required>{{ old('isi') }}</textarea>
            </div>

            <button type="submit" class="btn masukan-submit">Kirim</button>
        </form>
    </main>
</body>
</html>