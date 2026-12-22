@php $jumlah = $jumlahPerMenu[$menu->id] ?? 0; @endphp
<article class="kartu-menu" data-sub="{{ $menu->sub_grup }}" data-nama="{{ strtolower($menu->nama) }}" data-label="{{ $menu->label_kartu }}">
    <div class="kartu-foto">
        <button type="button" class="kartu-buka" data-modal-buka="menu-{{ $menu->id }}" aria-label="Lihat {{ $menu->nama }}">
            @if ($menu->foto_url)
                <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama }}" loading="lazy">
            @endif
        </button>

        <span class="tag-foto">{{ $menu->tag_kartu }}</span>

        @if ($menu->label_kartu)
            <span @class(['tag-label', 'best' => $menu->label_kartu === 'Best'])>{{ $menu->label_kartu }}</span>
        @endif

        <div @class(['stepper-kartu', 'ada-isi' => $jumlah > 0])>
            @if ($jumlah > 0)
                <form action="{{ route('keranjang.kurangi') }}" method="POST">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                    <button type="submit" aria-label="Kurangi {{ $menu->nama }}"><x-ikon nama="minus" :ukuran="20" /></button>
                </form>
                <span>{{ $jumlah }}</span>
            @endif

            @if ($menu->grupOpsi())
                {{-- Menu yang punya pilihan dibuka dulu modalnya --}}
                <button type="button" data-modal-buka="menu-{{ $menu->id }}" aria-label="Tambah {{ $menu->nama }}"><x-ikon nama="plus" :ukuran="20" /></button>
            @else
                <form action="{{ route('keranjang.tambah') }}" method="POST">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                    <button type="submit" aria-label="Tambah {{ $menu->nama }}"><x-ikon nama="plus" :ukuran="20" /></button>
                </form>
            @endif
        </div>
    </div>

    <div class="kartu-teks">
        <h3>{{ $menu->nama }}</h3>
        <p>@rp($menu->harga)</p>
    </div>
</article>
