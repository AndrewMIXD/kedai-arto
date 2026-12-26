@extends('layouts.pos-admin')

@section('content')
<style>
    .masukan-wrap { max-width: 720px; margin: 0 auto; padding: 16px; }
    .masukan-kotak { background: #fff; border: 1px solid #eddccb; border-radius: 16px; padding: 16px; margin-bottom: 12px; color: #2b1613; }
    .masukan-baris { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
    .masukan-kecil { color: #8a6f63; font-size: 13px; }
    .masukan-status { background: #eddccb; color: #5a2327; border-radius: 999px; padding: 2px 10px; font-size: 13px; }
    .masukan-isi { margin: 12px 0; white-space: pre-line; overflow-wrap: anywhere; }
    .masukan-aksi { display: flex; justify-content: flex-end; gap: 8px; }
</style>

<div class="masukan-wrap">
    <h1>Kelola Masukan</h1>

    @forelse ($daftarMasukan as $masukan)
        <div class="masukan-kotak">
            <div class="masukan-baris">
                <div>
                    <strong>{{ $masukan->nama ?? 'Anonim' }}</strong>
                    <div class="masukan-kecil">{{ $masukan->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div>
                    <span>{{ $masukan->rating }} ★</span>
                    <span class="masukan-status">{{ ucfirst($masukan->status) }}</span>
                </div>
            </div>

            <div class="masukan-isi">{{ $masukan->isi }}</div>

            <div class="masukan-aksi">
                @if ($masukan->status !== 'selesai')
                    <form action="{{ route('admin.masukan.selesai', $masukan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="pil">Selesai</button>
                    </form>
                @endif

                <form action="{{ route('admin.masukan.destroy', $masukan) }}" method="POST"
                    onsubmit="return confirm('Hapus masukan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="pil">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="masukan-kotak">Belum ada masukan.</div>
    @endforelse

    {{ $daftarMasukan->links('pagination::simple-tailwind') }}
</div>
@endsection