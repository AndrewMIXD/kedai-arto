@extends('layouts.app')

@section('title', 'Edit Menu - Kedai ARTHO')

@section('content')
@php
    $labelKategori = [
        'kopi' => 'Kopi',
        'non-kopi' => 'Non-Kopi',
        'makanan' => 'Makanan',
        'snack' => 'Snack',
    ];
    $labelTerpilih = old('label', $menu->label ?: 'none');
    $tersediaTerpilih = old('tersedia') !== null ? (bool) old('tersedia') : (bool) $menu->tersedia;
@endphp

<section class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-espresso sm:text-3xl">Edit menu</h1>
            <p class="mt-1 text-sm text-taupe">
                Perbarui informasi untuk <span class="font-semibold text-espresso">{{ $menu->nama }}</span>.
            </p>
        </div>

        <a href="{{ route('admin.menu.index') }}"
           class="rounded-xl border border-sand bg-white px-4 py-2 text-xs font-semibold text-espresso transition hover:bg-sand/50">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Periksa kembali inputan berikut:</p>
            <ul class="mt-1.5 list-disc space-y-1 pl-5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.menu.update', $menu->id) }}"
          method="POST"
          class="space-y-5 rounded-2xl border border-sand bg-white p-5 shadow-xs sm:p-6">
        @csrf
        @method('PUT')

        <div>
            <label for="nama" class="block text-sm font-semibold text-espresso">
                Nama menu <span class="text-burgundy">*</span>
            </label>
            <input type="text"
                   id="nama"
                   name="nama"
                   value="{{ old('nama', $menu->nama) }}"
                   required
                   class="mt-1.5 w-full rounded-xl border border-sand bg-cream/40 px-4 py-2.5 text-sm text-espresso focus:border-burgundy focus:bg-white focus:outline-none">
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="kategori" class="block text-sm font-semibold text-espresso">
                    Kategori <span class="text-burgundy">*</span>
                </label>
                <select id="kategori"
                        name="kategori"
                        required
                        class="mt-1.5 w-full rounded-xl border border-sand bg-cream/40 px-4 py-2.5 text-sm text-espresso focus:border-burgundy focus:bg-white focus:outline-none">
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ strtolower(old('kategori', $menu->kategori)) === $kat ? 'selected' : '' }}>
                            {{ $labelKategori[$kat] ?? ucfirst($kat) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="harga" class="block text-sm font-semibold text-espresso">
                    Harga (Rp) <span class="text-burgundy">*</span>
                </label>
                <input type="number"
                       id="harga"
                       name="harga"
                       value="{{ old('harga', $menu->harga) }}"
                       min="0"
                       step="500"
                       required
                       class="mt-1.5 w-full rounded-xl border border-sand bg-cream/40 px-4 py-2.5 text-sm text-espresso focus:border-burgundy focus:bg-white focus:outline-none">
            </div>
        </div>

        <div>
            <label for="label" class="block text-sm font-semibold text-espresso">
                Label badge
            </label>
            <select id="label"
                    name="label"
                    class="mt-1.5 w-full rounded-xl border border-sand bg-cream/40 px-4 py-2.5 text-sm text-espresso focus:border-burgundy focus:bg-white focus:outline-none">
                <option value="none" {{ $labelTerpilih === 'none' ? 'selected' : '' }}>None</option>
                <option value="New!" {{ $labelTerpilih === 'New!' ? 'selected' : '' }}>New!</option>
                <option value="Best" {{ $labelTerpilih === 'Best' ? 'selected' : '' }}>Best</option>
            </select>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-semibold text-espresso">
                Deskripsi
            </label>
            <textarea id="deskripsi"
                      name="deskripsi"
                      rows="3"
                      class="mt-1.5 w-full rounded-xl border border-sand bg-cream/40 px-4 py-2.5 text-sm text-espresso focus:border-burgundy focus:bg-white focus:outline-none">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-sand bg-cream/50 px-4 py-3">
            <div>
                <label for="tersedia" class="text-sm font-semibold text-espresso">
                    Status ketersediaan
                </label>
                <p class="text-xs text-taupe">
                    Atur apakah menu saat ini tersedia atau habis.
                </p>
            </div>

            <input type="checkbox"
                   id="tersedia"
                   name="tersedia"
                   value="1"
                   {{ $tersediaTerpilih ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-sand text-burgundy focus:ring-burgundy">
        </div>

        <div class="flex items-center justify-between gap-4 rounded-xl border border-dashed border-sand bg-cream/30 px-4 py-3 text-xs text-taupe">
            <span>
                Foto saat ini: <strong class="text-espresso">{{ $menu->foto ?: 'Belum diatur di database/seeder' }}</strong>
            </span>
            @if ($menu->foto_url)
                <img src="{{ $menu->foto_url }}"
                     alt="{{ $menu->nama }}"
                     class="h-10 w-10 rounded-lg border border-sand object-cover">
            @endif
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.menu.index') }}"
               class="rounded-xl border border-sand px-4 py-2.5 text-sm font-semibold text-espresso transition hover:bg-sand/50">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-burgundy px-5 py-2.5 text-sm font-semibold text-cream shadow-xs transition hover:opacity-95">
                Simpan perubahan
            </button>
        </div>
    </form>
</section>
@endsection