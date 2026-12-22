<div class="grup-opsi" data-grup="{{ $g }}">
    <div class="grup-atas">
        <input type="text" name="opsi[{{ $g }}][nama]" value="{{ $grup['nama'] ?? '' }}" placeholder="Nama grup, misal Rasa" maxlength="40" aria-label="Nama grup">
        <div class="segmen">
            <label><input type="radio" name="opsi[{{ $g }}][wajib]" value="1" @checked($grup['wajib'] ?? false)><span>Wajib</span></label>
            <label><input type="radio" name="opsi[{{ $g }}][wajib]" value="0" @checked(! ($grup['wajib'] ?? false))><span>Opsional</span></label>
        </div>
        <button type="button" class="tombol-bulat" data-hapus-grup aria-label="Hapus grup"><x-ikon nama="trash" :ukuran="20" /></button>
    </div>

    <div class="grup-kolom"><span>Pilihan</span><span>Harga tambahan</span></div>

    <div data-daftar-pilihan>
        @foreach ($grup['pilihan'] ?? [] as $p => $pilihan)
            <div class="baris-pilihan">
                <input type="text" name="opsi[{{ $g }}][pilihan][{{ $p }}][nama]" value="{{ $pilihan['nama'] ?? '' }}" maxlength="40" aria-label="Nama pilihan">
                <input type="text" name="opsi[{{ $g }}][pilihan][{{ $p }}][harga]" value="+Rp {{ number_format((int) preg_replace('/\D/', '', (string) ($pilihan['harga'] ?? 0)), 0, ',', '.') }}" inputmode="numeric" aria-label="Harga tambahan">
                <button type="button" class="tombol-bulat" data-hapus-pilihan aria-label="Hapus pilihan"><x-ikon nama="x" :ukuran="20" /></button>
            </div>
        @endforeach
    </div>

    <button type="button" class="tambah-pilihan" data-tambah-pilihan><x-ikon nama="plus" :ukuran="16" /> Tambah pilihan</button>
</div>
