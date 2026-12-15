<h1>Promo di Kedai Arto</h1>

@foreach ($promos as $promo)
    <h3>{{ $promo->nama ?: $promo->judul }}</h3>
    <p>{{ $promo->deskripsi }}</p>
@endforeach
