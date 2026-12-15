@extends('layouts.app')

@section('title', 'Pilih Menu | Kedai Arto')

@section('content')
    <h1>Pilih Menu</h1>

    <div class="menu-grid">
        @foreach ($menu as $item)
            <div class="card">
                <h3>{{ $item->nama }}</h3>
                <p>{{ $item->kategori }}</p>
                <p>Rp {{ number_format($item->harga, 0, ',', '.') }}</p>

                <form action="{{ route('keranjang.tambah') }}" method="POST">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{ $item->id }}">
                    <input type="number" name="jumlah" value="1" min="1" max="99">
                    <button type="submit" class="btn">Tambah</button>
                </form>
            </div>
        @endforeach
    </div>

    <p><a href="{{ route('keranjang.index') }}">Lihat keranjang</a></p>
@endsection
