@extends('layouts.pos')

@section('title', 'Cari Menu')

@section('content')
<div class="halaman-cari">
    <h1>Cari Menu</h1>

    <div class="cari-fokus">
        <x-ikon nama="magnifying-glass" />
        <input type="search" value="{{ $kata }}" placeholder="Cari kopi, nasi goreng, camilan..." aria-label="Cari menu" data-cari-langsung autofocus>
        <button type="button" data-cari-bersih aria-label="Bersihkan"><x-ikon nama="x" /></button>
    </div>

    <div class="hasil-cari" data-hasil hidden>
        <p data-hasil-jumlah></p>
        <div class="hasil-kartu">
            @foreach ($menus as $menu)
                @include('partials.kartu-menu')
            @endforeach
        </div>
    </div>
</div>

@foreach ($menus as $menu)
    @include('partials.modal-menu')
@endforeach
@endsection
