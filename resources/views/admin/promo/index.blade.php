@extends('layouts.pos-admin')

@section('title', 'Kode promo')

@section('content')
<div class="kelola-promo">
    <div class="judul-admin">
        <div>
            <h1>Kode promo</h1>
            <p>Buat dan pantau kode diskon yang bisa dipakai customer saat checkout.</p>
        </div>
        <button type="button" class="tombol-utama" data-modal-buka="promo-baru">
            <x-ikon nama="plus" :ukuran="20" /> Buat kode
        </button>
    </div>

    <ul class="daftar-promo">
        @forelse ($promos as $promo)
            @php
                $aktif = $promo->status_aktif || $promo->aktif;
                $lewat = $promo->kedaluwarsa();
                $dipakai = $promo->dipakai();
            @endphp
            <li @class(['panel', 'lewat' => $lewat])>
                <span class="ikon-promo"><x-ikon nama="ticket" /></span>
                <div class="info">
                    <div>
                        <strong>{{ $promo->kode }}</strong>
                        <span class="lencana">{{ $promo->label_potongan }}</span>
                        @if ($lewat)
                            <span class="lencana kedaluwarsa">Kedaluwarsa</span>
                        @endif
                    </div>
                    <p>{{ $promo->periode }} · {{ $promo->batas_pemakaian ? "{$dipakai} dari {$promo->batas_pemakaian} dipakai" : "{$dipakai} kali dipakai" }}</p>
                </div>

                <form action="{{ route('admin.promo.toggle', $promo) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" @class(['saklar', 'nyala' => $aktif && ! $lewat])>
                        <i></i> {{ $aktif && ! $lewat ? 'Aktif' : 'Nonaktif' }}
                    </button>
                </form>

                <button type="button" class="tombol-bulat" data-modal-buka="promo-{{ $promo->id }}" aria-label="Edit {{ $promo->kode }}">
                    <x-ikon nama="pencil-simple" :ukuran="20" />
                </button>
            </li>
        @empty
            <li class="panel kosong">Belum ada kode promo.</li>
        @endforelse
    </ul>
</div>

@include('admin.promo._form', ['promo' => new \App\Models\Promo(['tipe_diskon' => 'persen']), 'idModal' => 'promo-baru', 'buka' => old('_modal') === 'baru'])

@foreach ($promos as $promo)
    @include('admin.promo._form', ['idModal' => 'promo-' . $promo->id, 'buka' => old('_modal') === 'edit-' . $promo->id || $edit === $promo->id])
@endforeach
@endsection
