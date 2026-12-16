@extends('layouts.app')

@section('title', 'Form Masukan - Kedai Arto')

@push('styles')
<style>
    .msk-box { max-width: 600px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; border: 1px solid #e5e7eb; }
    .msk-group { margin-bottom: 14px; }
    .msk-group label { display: block; margin-bottom: 6px; font-weight: 600; }
    .msk-group input,
    .msk-group select,
    .msk-group textarea { width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; }
    .msk-group textarea { min-height: 120px; resize: vertical; }
    .msk-btn { padding: 10px 16px; border: none; border-radius: 6px; background: #1f2937; color: #fff; font-weight: 600; cursor: pointer; }
    .msk-err { color: #dc2626; font-size: 13px; margin-top: 4px; }
</style>
@endpush

@section('content')
<div class="msk-box">
    <h1 style="margin-bottom: 16px;">Form Masukan</h1>

    @if (session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('masukan.store') }}" method="POST">
        @csrf

        <div class="msk-group">
            <label for="nama">Nama (Opsional)</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $defaultNama ?? '') }}" placeholder="Boleh dikosongkan">
            @error('nama') <div class="msk-err">{{ $message }}</div> @enderror
        </div>

        <div class="msk-group">
            <label for="rating">Rating (1 - 5)</label>
            <select id="rating" name="rating" required>
                <option value="">-- Pilih Rating --</option>
                <option value="5" @selected(old('rating') == '5')>5 - Sangat Puas</option>
                <option value="4" @selected(old('rating') == '4')>4 - Puas</option>
                <option value="3" @selected(old('rating') == '3')>3 - Cukup</option>
                <option value="2" @selected(old('rating') == '2')>2 - Kurang</option>
                <option value="1" @selected(old('rating') == '1')>1 - Sangat Kurang</option>
            </select>
            @error('rating') <div class="msk-err">{{ $message }}</div> @enderror
        </div>

        <div class="msk-group">
            <label for="isi">Isi Masukan</label>
            <textarea id="isi" name="isi" required>{{ old('isi') }}</textarea>
            @error('isi') <div class="msk-err">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="msk-btn">Kirim Masukan</button>
    </form>
</div>
@endsection