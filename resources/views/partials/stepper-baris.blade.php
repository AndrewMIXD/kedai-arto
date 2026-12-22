<div @class(['stepper', 'stepper-kecil' => $kecil ?? false])>
    <form action="{{ route('keranjang.ubah', $item->kunci) }}" method="POST">
        @csrf
        @method('PATCH')
        <input type="hidden" name="selisih" value="-1">
        <button type="submit" aria-label="Kurangi {{ $item->menu->nama }}"><x-ikon nama="minus" :ukuran="($kecil ?? false) ? 16 : 20" /></button>
    </form>
    <span>{{ $item->jumlah }}</span>
    <form action="{{ route('keranjang.ubah', $item->kunci) }}" method="POST">
        @csrf
        @method('PATCH')
        <input type="hidden" name="selisih" value="1">
        <button type="submit" aria-label="Tambah {{ $item->menu->nama }}"><x-ikon nama="plus" :ukuran="($kecil ?? false) ? 16 : 20" /></button>
    </form>
</div>
