@php
    $baru = ! $menu->exists;
    $tanda = $baru ? 'tambah' : 'edit-' . $menu->id;
    $pakaiLama = old('_modal') === $tanda;
    $nilai = fn ($kolom, $awal) => $pakaiLama ? old($kolom, $awal) : $awal;
    $kategori = $nilai('kategori', $menu->kategori);
    $opsi = $nilai('opsi', $menu->opsi ?? []) ?: [];
    $label = $nilai('label', $menu->label_kartu ?? 'none');
@endphp

<div class="modal-latar" id="{{ $idModal }}" data-modal @unless($buka) hidden @endunless>
    <div class="modal modal-form">
        <div class="modal-kepala">
            <h2>{{ $baru ? 'Tambah menu' : 'Edit menu' }}</h2>
            <button type="button" class="tombol-bulat" data-modal-tutup aria-label="Tutup"><x-ikon nama="x" :ukuran="20" /></button>
        </div>

        <form action="{{ $baru ? route('admin.menu.store') : route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data" class="form-menu">
            @csrf
            @unless ($baru) @method('PUT') @endunless
            <input type="hidden" name="_modal" value="{{ $tanda }}">

            <label class="bidang">
                <span>Nama menu</span>
                <input type="text" name="nama" required maxlength="150" value="{{ $nilai('nama', $menu->nama) }}">
            </label>

            <div class="dua-bidang">
                <label class="bidang">
                    <span>Kategori</span>
                    <select name="kategori" data-kategori-pilih>
                        @foreach (\App\Models\Menu::KATEGORI as $k => $teks)
                            <option value="{{ $k }}" @selected($kategori === $k)>{{ $teks }}</option>
                        @endforeach
                        @if ($kategori && ! isset(\App\Models\Menu::KATEGORI[$kategori]))
                            <option value="{{ $kategori }}" selected>{{ ucfirst($kategori) }}</option>
                        @endif
                    </select>
                </label>
                <label class="bidang">
                    <span>Sub-grup</span>
                    <select name="sub_grup" data-sub-pilih>
                        @if (! $baru && ! $menu->sub_grup)
                            <option value="">Tidak tampil di customer</option>
                        @endif
                        @foreach (\App\Models\Menu::SUB_GRUP as $k => $daftar)
                            @foreach ($daftar as $sub)
                                <option value="{{ $sub }}" data-untuk="{{ $k }}" @selected($kategori === $k && $nilai('sub_grup', $menu->sub_grup) === $sub)>{{ $sub }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="dua-bidang">
                <label class="bidang">
                    <span>Harga (Rp)</span>
                    <input type="text" name="harga" inputmode="numeric" required data-ribuan
                           value="{{ $menu->harga === null ? $nilai('harga', '') : number_format((int) $nilai('harga', $menu->harga), 0, ',', '.') }}">
                </label>
                <label class="bidang">
                    <span>Catatan di kartu (opsional)</span>
                    <input type="text" name="catatan_kartu" maxlength="60" value="{{ $nilai('catatan_kartu', $menu->catatan_kartu) }}">
                </label>
            </div>

            <div class="opsi-editor" data-opsi-editor>
                <div class="opsi-editor-kepala">
                    <div>
                        <strong>Opsi</strong>
                        <small>Pilihan yang muncul di modal menu customer</small>
                    </div>
                    <button type="button" class="tombol-lunak kecil" data-tambah-grup><x-ikon nama="plus" :ukuran="16" /> Tambah grup</button>
                </div>

                <div data-daftar-grup>
                    @foreach ($opsi as $g => $grup)
                        @include('admin._grup-opsi', ['g' => $g, 'grup' => $grup])
                    @endforeach
                </div>

                <template data-templat-grup>
                    @include('admin._grup-opsi', ['g' => '__G__', 'grup' => ['nama' => '', 'wajib' => false, 'pilihan' => [['nama' => '', 'harga' => 0]]]])
                </template>
            </div>

            <div class="bidang">
                <span>Foto menu</span>
                <div class="unggah-foto">
                    <span class="bulatan putih"><x-ikon nama="image" /></span>
                    <div>
                        <strong data-nama-berkas>{{ $menu->foto ? basename($menu->foto) : 'Belum ada foto' }}</strong>
                        <small>JPG atau PNG, maks 2 MB</small>
                    </div>
                    <label class="tombol-putih">
                        {{ $menu->foto ? 'Ganti foto' : 'Pilih foto' }}
                        <input type="file" name="foto" accept="image/png,image/jpeg" hidden data-pilih-berkas>
                    </label>
                </div>
            </div>

            <div class="label-stok">
                <fieldset>
                    <legend>Label menu</legend>
                    <div class="segmen">
                        @foreach (['none' => 'None', 'New!' => 'New!', 'Best' => 'Best'] as $v => $teks)
                            <label><input type="radio" name="label" value="{{ $v }}" @checked($label === $v)><span>{{ $teks }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="stok">
                    <span>Status stok</span>
                    <label class="saklar saklar-cek">
                        <input type="checkbox" name="tersedia" value="1" @checked($pakaiLama ? old('tersedia') : $menu->tersedia)>
                        <i></i> <b data-nyala="Tersedia" data-mati="Habis"></b>
                    </label>
                </div>
            </div>

            <div class="modal-kaki">
                @unless ($baru)
                    <button type="submit" form="hapus-menu-{{ $menu->id }}" class="tombol-teks kiri">Hapus menu</button>
                @endunless
                <button type="button" class="tombol-lunak" data-modal-tutup>Batal</button>
                <button type="submit" class="tombol-utama">Simpan</button>
            </div>
        </form>

        @unless ($baru)
            <form id="hapus-menu-{{ $menu->id }}" action="{{ route('admin.menu.destroy', $menu) }}" method="POST"
                  onsubmit="return confirm('Hapus menu {{ addslashes($menu->nama) }}?')">
                @csrf
                @method('DELETE')
            </form>
        @endunless
    </div>
</div>
