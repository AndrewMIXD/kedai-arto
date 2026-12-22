@php
    $baru = ! $promo->exists;
    $tanda = $baru ? 'baru' : 'edit-' . $promo->id;
    $pakaiLama = old('_modal') === $tanda;
    $nilai = fn ($kolom, $awal) => $pakaiLama ? old($kolom, $awal) : $awal;
    $tipe = $nilai('tipe_diskon', $promo->tipe_diskon) === 'nominal' ? 'nominal' : 'persen';
@endphp

<div class="modal-latar" id="{{ $idModal }}" data-modal @unless($buka) hidden @endunless>
    <div class="modal modal-form">
        <div class="modal-kepala">
            <h2>{{ $baru ? 'Buat kode promo' : 'Edit kode promo' }}</h2>
            <button type="button" class="tombol-bulat" data-modal-tutup aria-label="Tutup"><x-ikon nama="x" :ukuran="20" /></button>
        </div>

        <form action="{{ $baru ? route('admin.promo.store') : route('admin.promo.update', $promo) }}" method="POST" class="form-promo">
            @csrf
            @unless ($baru) @method('PUT') @endunless
            <input type="hidden" name="_modal" value="{{ $tanda }}">

            <label class="bidang">
                <span>Kode</span>
                <input type="text" name="kode" required maxlength="40" value="{{ $nilai('kode', $promo->kode) }}" placeholder="ARTOHEMAT">
            </label>

            <div class="dua-bidang">
                <fieldset class="bidang">
                    <legend>Tipe</legend>
                    <div class="segmen penuh">
                        <label><input type="radio" name="tipe_diskon" value="persen" @checked($tipe === 'persen')><span>Persen</span></label>
                        <label><input type="radio" name="tipe_diskon" value="nominal" @checked($tipe === 'nominal')><span>Nominal</span></label>
                    </div>
                </fieldset>
                <label class="bidang">
                    <span>Nilai</span>
                    <input type="text" name="nilai" required inputmode="numeric" value="{{ $nilai('nilai', $promo->nilai === null ? '' : (int) $promo->nilai) }}" placeholder="15%">
                </label>
            </div>

            <div class="dua-bidang">
                <label class="bidang">
                    <span>Min. belanja (opsional)</span>
                    <input type="text" name="min_belanja" inputmode="numeric" value="{{ $nilai('min_belanja', $promo->min_belanja) }}" placeholder="Rp 30.000">
                </label>
                <label class="bidang">
                    <span>Batas pemakaian</span>
                    <input type="text" name="batas_pemakaian" inputmode="numeric" value="{{ $nilai('batas_pemakaian', $promo->batas_pemakaian) }}" placeholder="50">
                </label>
            </div>

            <div class="dua-bidang">
                <label class="bidang">
                    <span>Tanggal mulai</span>
                    <input type="date" name="tanggal_mulai" required value="{{ $nilai('tanggal_mulai', $promo->tanggal_mulai?->format('Y-m-d')) }}">
                </label>
                <label class="bidang">
                    <span>Tanggal selesai</span>
                    <input type="date" name="tanggal_selesai" required value="{{ $nilai('tanggal_selesai', $promo->tanggal_selesai?->format('Y-m-d')) }}">
                </label>
            </div>

            <div class="modal-kaki">
                @unless ($baru)
                    <button type="submit" form="hapus-promo-{{ $promo->id }}" class="tombol-teks kiri">Hapus kode</button>
                @endunless
                <button type="button" class="tombol-lunak" data-modal-tutup>Batal</button>
                <button type="submit" class="tombol-utama">Simpan</button>
            </div>
        </form>

        @unless ($baru)
            <form id="hapus-promo-{{ $promo->id }}" action="{{ route('admin.promo.destroy', $promo) }}" method="POST"
                  onsubmit="return confirm('Hapus kode {{ $promo->kode }}?')">
                @csrf
                @method('DELETE')
            </form>
        @endunless
    </div>
</div>
