@extends('layouts.pos-admin')

@section('content')
    <h1>Daftar Masukan</h1>

    <table style="width:100%; border-collapse:collapse; text-align:left;">
        <thead>
            <tr>
                <th style="padding:8px;">Tanggal</th>
                <th style="padding:8px;">Nama</th>
                <th style="padding:8px;">Rating</th>
                <th style="padding:8px;">Masukan</th>
                <th style="padding:8px;">Status</th>
                <th style="padding:8px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarMasukan as $masukan)
                <tr style="border-top:1px solid #eddccb; vertical-align:top;">
                    <td style="padding:8px;">{{ $masukan->created_at->format('d/m/Y H:i') }}</td>
                    <td style="padding:8px;">{{ $masukan->nama ?? 'Anonim' }}</td>
                    <td style="padding:8px;">{{ $masukan->rating }} ★</td>
                    <td style="padding:8px; overflow-wrap:anywhere;">{{ $masukan->isi }}</td>
                    <td style="padding:8px;">{{ ucfirst($masukan->status) }}</td>
                    <td style="padding:8px;">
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
</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:16px; text-align:center;">Belum ada masukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $daftarMasukan->links('pagination::simple-tailwind') }}
@endsection