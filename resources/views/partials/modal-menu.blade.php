<div class="modal-latar" id="menu-{{ $menu->id }}" data-modal hidden>
    <form action="{{ route('keranjang.tambah') }}" method="POST" class="modal modal-menu" data-harga="{{ $menu->harga }}">
        @csrf
        <input type="hidden" name="menu_id" value="{{ $menu->id }}">

        <div class="modal-foto">
            @if ($menu->foto_url)
                <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama }}" loading="lazy">
            @endif
            <button type="button" class="modal-tutup" data-modal-tutup aria-label="Tutup"><x-ikon nama="x" /></button>
        </div>

        <div class="modal-judul">
            <div>
                <h2>{{ $menu->nama }}</h2>
                <p>{{ \App\Models\Menu::KATEGORI[$menu->kategori] ?? $menu->kategori }} · {{ $menu->sub_grup }}</p>
            </div>
            <strong>@rp($menu->harga)</strong>
        </div>

        @foreach ($menu->grupOpsi() as $i => $grup)
            <fieldset class="opsi" @if ($grup['wajib']) data-wajib @endif>
                <legend>{{ $grup['wajib'] ? 'Pilih ' . strtolower($grup['nama']) : $grup['nama'] }}</legend>

                <div class="{{ $grup['wajib'] ? 'opsi-chip' : 'opsi-daftar' }}">
                    @foreach ($grup['pilihan'] as $pilihan)
                        <label>
                            <input type="{{ $grup['wajib'] ? 'radio' : 'checkbox' }}"
                                   name="opsi[{{ $i }}{{ $grup['wajib'] ? '' : '-' . $loop->index }}]"
                                   value="{{ $pilihan['nama'] }}"
                                   data-tambahan="{{ $pilihan['harga'] }}">
                            <span>{{ $pilihan['nama'] }}</span>
                            @if ($pilihan['harga'])
                                <em>+@rp($pilihan['harga'])</em>
                            @endif
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach

        <label class="bidang">
            <span>Catatan <small>(opsional)</small></span>
            <input type="text" name="catatan" maxlength="120"
                   placeholder="{{ $menu->kategori === 'snack' && $menu->sub_grup === 'Roti Bakar' ? 'Contoh: jangan terlalu gosong ya...' : ($menu->kategori === 'makanan' || $menu->kategori === 'snack' ? 'Contoh: chili oil dipisah ya...' : 'Contoh: es dikit aja ya...') }}">
        </label>

        <div class="modal-aksi">
            <div class="stepper-modal">
                <button type="button" data-qty="-1" aria-label="Kurangi"><x-ikon nama="minus" :ukuran="20" /></button>
                <output>1</output>
                <button type="button" data-qty="1" aria-label="Tambah"><x-ikon nama="plus" :ukuran="20" /></button>
                <input type="hidden" name="jumlah" value="1">
            </div>
            <button type="submit" class="tombol-utama" data-kirim>Tambah ke keranjang, @rp($menu->harga)</button>
        </div>
    </form>
</div>
