@extends('layouts.app')

@section('title', 'Kelola Masukan - Kedai Arto')

@push('styles')
<style>
    .adm-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 24px; margin: 20px auto; }
    .adm-filter { display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; }
    .adm-btn { display: inline-block; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; border: none; cursor: pointer; background: #1f2937; color: #fff; }
    .adm-btn-muted { background: #6b7280; }
    .adm-btn-danger { background: #dc2626; }
    .adm-table-wrap { overflow-x: auto; }
    .adm-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .adm-table th, .adm-table td { border: 1px solid #e5e7eb; padding: 10px; text-align: left; vertical-align: top; }
    .adm-table th { background: #f3f4f6; }
    .adm-inline { display: flex; gap: 6px; align-items: center; margin-bottom: 6px; }
    .adm-inline select { padding: 5px 8px; border: 1px solid #cbd5e1; border-radius: 6px; }
</style>
@endpush

@section('content')
<div class="adm-card">
    <h1 style="margin-bottom: 16px;">Kelola Masukan</h1>

    @if (session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif
    @error('status')
        <div style="background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;">
            {{ $message }}
        </div>
    @enderror

    <div class="adm-filter">
        <a href="{{ route('admin.masukan.index') }}" class="adm-btn {{ !$activeStatus ? '' : 'adm-btn-muted' }}">Semua</a>
        <a href="{{ route('admin.masukan.index', ['status' => 'baru']) }}" class="adm-btn {{ $activeStatus === 'baru' ? '' : 'adm-btn-muted' }}">Baru</a>
        <a href="{{ route('admin.masukan.index', ['status' => 'dibaca']) }}" class="adm-btn {{ $activeStatus === 'dibaca' ? '' : 'adm-btn-muted' }}">Dibaca</a>
        <a href="{{ route('admin.masukan.index', ['status' => 'selesai']) }}" class="adm-btn {{ $activeStatus === 'selesai' ? '' : 'adm-btn-muted' }}">Selesai</a>
    </div>

    <div class="adm-table-wrap">
        <table class="adm-table">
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
                        <td>{{ strtoupper($item->status) }}</td>
                        <td>{{ $item->ditanganiOleh?->name ?? '-' }}</td>
                        <td>
                            <form action="{{ route('admin.masukan.status', $item) }}" method="POST" class="adm-inline">
                                @csrf
                                @method('PATCH')
                                <select name="status">
                                    <option value="baru" @selected($item->status === 'baru')>Baru</option>
                                    <option value="dibaca" @selected($item->status === 'dibaca')>Dibaca</option>
                                    <option value="selesai" @selected($item->status === 'selesai')>Selesai</option>
                                </select>
                                <button type="submit" class="adm-btn">Simpan</button>
                            </form>

                            <form action="{{ route('admin.masukan.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus masukan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="adm-btn adm-btn-danger">Hapus</button>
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