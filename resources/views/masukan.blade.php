<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masukan - Kedai Arto</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream text-espresso font-sans px-4 py-10">
    <main class="mx-auto max-w-md rounded-2xl border border-sand bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-burgundy">Kirim Masukan</h1>
        <p class="mt-1 text-sm text-taupe">Ceritakan pengalamanmu di Kedai Arto.</p>

        @if ($errors->any())
            <ul class="mt-4 rounded-lg bg-sand p-3 text-sm text-burgundy">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('masukan.store') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="nama" class="block text-sm font-medium">Nama (opsional)</label>
                <input type="text" id="nama" name="nama" maxlength="100" value="{{ old('nama') }}"
                    class="mt-1 w-full rounded-lg border border-sand px-3 py-2">
            </div>

            <fieldset>
                <legend class="text-sm font-medium">Rating</legend>
                <div class="mt-1 flex gap-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only"
                                required @checked(old('rating') == $i)>
                            <span class="block rounded-lg border border-sand py-2 text-center peer-checked:bg-burgundy peer-checked:text-cream peer-focus-visible:ring-2 peer-focus-visible:ring-taupe">
                                {{ $i }} ★
                            </span>
                        </label>
                    @endfor
                </div>
            </fieldset>

            <div>
                <label for="isi" class="block text-sm font-medium">Masukan</label>
                <textarea id="isi" name="isi" rows="4" maxlength="2000" required
                    class="mt-1 w-full rounded-lg border border-sand px-3 py-2">{{ old('isi') }}</textarea>
            </div>

            <button type="submit" class="w-full rounded-lg bg-burgundy py-2.5 font-semibold text-cream hover:bg-espresso">
                Kirim
            </button>
        </form>
    </main>
</body>
</html>