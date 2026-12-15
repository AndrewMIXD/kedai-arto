@extends('layouts.app')

@section('title', 'Beranda | Kedai Arto')

@section('content')
    <h1>Selamat datang di Kedai Arto</h1>
    <p>Kopi dan makanan favoritmu, langsung dari meja.</p>

    <div class="menu-grid">
        @forelse ($menu as $item)
            <div class="card">
                <h3>{{ $item->nama }}</h3>
                <p>{{ $item->kategori }}</p>
                <p>Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
            </div>
        @empty
            <p>Belum ada menu.</p>
        @endforelse
    </div>
@endsection