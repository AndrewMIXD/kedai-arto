@extends('layouts.jeki')

@section('title', 'Kelola Masukan')

@section('content')
<div class="card">
    <h1>Kelola Masukan</h1>

    <div class="filter-bar">
        <a href="{{ route('admin.masukan.index') }}" class="btn btn-sm {{ !$activeStatus ? '' : 'btn-secondary' }}">Semua</a>
        <a href="{{ route('admin.masukan.index', ['status' => 'baru']) }}" class="btn btn-sm {{ $activeStatus === 'baru' ? '' : 'btn-secondary' }}">Baru</a>
        <a href="{{ route('admin.masukan.index', ['status' => 'dibaca']) }}" class="btn btn-sm {{ $activeStatus === 'dibaca' ? '' : 'btn-secondary' }}">Dibaca</a>
        <a href="{{ route('admin.masukan.index', ['status' => 'selesai']) }}" class="btn btn-sm {{ $activeStatus === 'selesai' ? '' : 'btn-secondary' }}">Selesai</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Rating</th>
                    <th>Isi Masukan</th>
                    <th>Status</th>
                    <th>Ditangani Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($masukans as $index => $item)
                    <tr>
                        <td>{{ $masukans->firstItem() + $index }}</td>
                        <td>{{ $item->nama ?: 'Anonim' }}</td>
                        <td>{{ $item->rating }} / 5</td>
                        <td>{{ $item->isi }}</td>
                        <td>
                            <span class="badge badge-{{ $item->status }}">{{ strtoupper($item->status) }}</span>
                        </td>
                        <td>{{ $item->ditanganiOleh?->name ?? '-' }}</td>
                        <td>
                            <form action="{{ route('admin.masukan.status', $item) }}" method="POST" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <select name="status">
                                    <option value="baru" @selected($item->status === 'baru')>Baru</option>
                                    <option value="dibaca" @selected($item->status === 'dibaca')>Dibaca</option>
                                    <option value="selesai" @selected($item->status === 'selesai')>Selesai</option>
                                </select>
                                <button type="submit" class="btn btn-sm">Simpan</button>
                            </form>

                            <form action="{{ route('admin.masukan.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus masukan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center;">Belum ada data masukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $masukans->links() }}
    </div>
</div>
@endsection