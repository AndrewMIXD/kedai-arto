<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kedai ARTHO') | Kedai ARTHO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              burgundy: '#5a2327',
              espresso: '#2b1613',
              sand: '#eddccb',
              taupe: '#8a6f63',
              cream: '#faf7f2',
            }
          }
        }
      }
    </script>
</head>
<body class="bg-cream text-espresso antialiased">

<header class="bg-burgundy text-cream">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
        <a href="{{ route('menu.index') }}" class="inline-flex flex-col items-center leading-none text-cream select-none">
            <span class="flex w-full items-center gap-1.5 text-[8px] font-semibold tracking-[0.26em] text-cream/90">
                <span class="h-[1px] flex-1 bg-cream/40"></span>
                <span>KEDAI</span>
                <span class="h-[1px] flex-1 bg-cream/40"></span>
            </span>
            <span class="mt-0.5 flex items-center font-serif text-xl font-bold tracking-[0.06em] text-cream md:text-2xl">
                <span>ARTH</span>
                <span class="relative mx-[1px] inline-flex items-center justify-center">
                    <span class="sr-only">O</span>
                    <svg viewBox="0 0 24 24" class="h-5 w-5 fill-cream" aria-hidden="true">
                        <ellipse cx="12" cy="12" rx="7.5" ry="10.2" transform="rotate(-14 12 12)" />
                        <path d="M9.5 3.5 C12.5 8.5, 11.5 15.5, 14.5 20.5"
                              fill="none"
                              stroke="#5a2327"
                              stroke-width="2.1"
                              stroke-linecap="round" />
                    </svg>
                </span>
            </span>
        </a>

        <nav class="hidden gap-6 text-sm font-medium text-cream/85 md:flex">
            <a href="#" class="hover:text-cream">Tentang</a>
            <a href="{{ route('menu.index') }}" class="font-semibold text-cream underline underline-offset-4">Menu</a>
            <a href="#" class="hover:text-cream">Info Promo</a>
            <a href="#" class="hover:text-cream">Lokasi</a>
        </nav>

        <a href="#"
           class="inline-flex items-center gap-1.5 rounded-full bg-cream px-4 py-2 text-sm font-semibold text-burgundy transition hover:bg-sand">
            <svg viewBox="0 0 24 24" class="h-4 w-4 fill-burgundy" aria-hidden="true">
                <path d="M4 6h13v7a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V6zm13 1h2.5a2.5 2.5 0 0 1 0 5H17V7zM3 19h15v1.5H3V19z" />
            </svg>
            <span>Pesan</span>
        </a>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="mt-16 bg-burgundy text-cream">
    <div class="mx-auto max-w-6xl px-4 py-9">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
            <a href="{{ route('menu.index') }}" class="inline-flex flex-col items-center leading-none text-cream select-none">
                <span class="flex w-full items-center gap-1.5 text-[8px] font-semibold tracking-[0.26em] text-cream/90">
                    <span class="h-[1px] flex-1 bg-cream/40"></span>
                    <span>KEDAI</span>
                    <span class="h-[1px] flex-1 bg-cream/40"></span>
                </span>
                <span class="mt-0.5 flex items-center font-serif text-xl font-bold tracking-[0.06em] text-cream md:text-2xl">
                    <span>ARTH</span>
                    <span class="relative mx-[1px] inline-flex items-center justify-center">
                        <span class="sr-only">O</span>
                        <svg viewBox="0 0 24 24" class="h-5 w-5 fill-cream" aria-hidden="true">
                            <ellipse cx="12" cy="12" rx="7.5" ry="10.2" transform="rotate(-14 12 12)" />
                            <path d="M9.5 3.5 C12.5 8.5, 11.5 15.5, 14.5 20.5"
                                  fill="none"
                                  stroke="#5a2327"
                                  stroke-width="2.1"
                                  stroke-linecap="round" />
                        </svg>
                    </span>
                </span>
            </a>

            <nav class="flex flex-wrap items-center gap-6 text-xs font-medium text-cream/85 md:text-sm">
                <a href="#" class="hover:text-cream">Tentang</a>
                <a href="#" class="hover:text-cream">Masukan</a>
                <a href="#" class="hover:text-cream">Lokasi</a>
            </nav>

            <a href="#"
               class="inline-flex items-center gap-1.5 rounded-full bg-cream px-4 py-2 text-xs font-semibold text-burgundy transition hover:bg-sand md:text-sm">
                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-burgundy" aria-hidden="true">
                    <path d="M4 6h13v7a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V6zm13 1h2.5a2.5 2.5 0 0 1 0 5H17V7zM3 19h15v1.5H3V19z" />
                </svg>
                <span>Pesan</span>
            </a>
        </div>

        <div class="mt-8 border-t border-cream/15 pt-5 flex flex-col justify-between gap-2 text-xs text-cream/75 sm:flex-row sm:items-center">
            <p>Kedai Arto Purwokerto</p>
            <p>Pesan langsung di kasir.</p>
        </div>
    </div>
</footer>

</body>
</html>