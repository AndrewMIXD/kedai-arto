@extends('layouts.app')

@section('title', 'Keranjang | Kedai Arto')

@section('content')
    <h1>Keranjang</h1>

    @forelse ($items as $item)
        <div class="card">
            <h3>{{ $item->nama }}</h3>
            <p>{{ $keranjang[$item->id] }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</p>

            <form action="{{ route('keranjang.hapus', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn">Hapus</button>
            </form>
        </div>
    @empty
        <p>Keranjang masih kosong.</p>
    @endforelse

    <p><strong>Total: Rp {{ number_format($total, 0, ',', '.') }}</strong></p>
    <p><a href="{{ route('menu.index') }}">Kembali pilih menu</a></p>
@endsection