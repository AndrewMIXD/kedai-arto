<a href="{{ route('menu.show', $item->slug ?: $item->id) }}"
   class="group block rounded-2xl border border-sand/80 bg-cream p-2.5 transition hover:border-burgundy/40 hover:bg-white">
    <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-sand">
        @if ($item->foto_url)
            <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}"
                 loading="lazy"
                 class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <span class="absolute left-3 top-2.5 text-[11px] font-medium text-taupe">
                Photo menu
            </span>
        @endif

        @if ($item->label)
            <span class="absolute right-2.5 top-2.5 rounded-full bg-burgundy px-2.5 py-0.5 text-[10px] font-semibold text-cream">
                {{ $item->label }}
            </span>
        @endif

        <span class="absolute bottom-2.5 left-2.5 rounded-full bg-cream px-3 py-1 text-xs font-extrabold text-espresso shadow-sm">
            {{ $item->harga_rp }}
        </span>
    </div>

    <div class="px-1 pb-1 pt-2.5">
        <h3 class="text-sm font-bold leading-snug text-espresso transition group-hover:text-burgundy">
            {{ $item->nama }}
        </h3>
        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-taupe">
            {{ $item->deskripsi ?: 'Menu pilihan dari Kedai ARTHO.' }}
        </p>
    </div>
</a>