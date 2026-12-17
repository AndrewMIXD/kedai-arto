@extends('layouts.app')

@section('title', 'Tambah Menu - Kedai ARTHO')

@section('content')
@php
    $labelKategori = [
        'kopi' => 'Kopi',
        'non-kopi' => 'Non-Kopi',
        'makanan' => 'Makanan',
        'snack' => 'Snack',
    ];
@endphp

<section class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-espresso sm:text-3xl">Tambah menu</h1>
            <p class="mt-1 text-sm text-taupe">
                Tambahkan item menu baru ke katalog Kedai ARTHO.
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

    <form action="{{ route('admin.menu.store') }}"
          method="POST"
          class="space-y-5 rounded-2xl border border-sand bg-white p-5 shadow-xs sm:p-6">
        @csrf

        <div>
            <label for="nama" class="block text-sm font-semibold text-espresso">
                Nama menu <span class="text-burgundy">*</span>
            </label>
            <input type="text"
                   id="nama"
                   name="nama"
                   value="{{ old('nama') }}"
                   required
                   placeholder="Contoh: Matcha Oreo"
                   class="mt-1.5 w-full rounded-xl border border-sand bg-cream/40 px-4 py-2.5 text-sm text-espresso placeholder:text-taupe focus:border-burgundy focus:bg-white focus:outline-none">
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
                    <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>Pilih kategori</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>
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
                       value="{{ old('harga') }}"
                       min="0"
                       step="500"
                       required
                       placeholder="Contoh: 23000"
                       class="mt-1.5 w-full rounded-xl border border-sand bg-cream/40 px-4 py-2.5 text-sm text-espresso placeholder:text-taupe focus:border-burgundy focus:bg-white focus:outline-none">
            </div>
        </div>

        <div>
            <label for="label" class="block text-sm font-semibold text-espresso">
                Label badge
            </label>
            <select id="label"
                    name="label"
                    class="mt-1.5 w-full rounded-xl border border-sand bg-cream/40 px-4 py-2.5 text-sm text-espresso focus:border-burgundy focus:bg-white focus:outline-none">
                <option value="none" {{ old('label', 'none') === 'none' ? 'selected' : '' }}>None</option>
                <option value="New!" {{ old('label') === 'New!' ? 'selected' : '' }}>New!</option>
                <option value="Best" {{ old('label') === 'Best' ? 'selected' : '' }}>Best</option>
            </select>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-semibold text-espresso">
                Deskripsi
            </label>
            <textarea id="deskripsi"
                      name="deskripsi"
                      rows="3"
                      placeholder="Deskripsi singkat menu..."
                      class="mt-1.5 w-full rounded-xl border border-sand bg-cream/40 px-4 py-2.5 text-sm text-espresso placeholder:text-taupe focus:border-burgundy focus:bg-white focus:outline-none">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="flex items-center justify-between rounded-xl border border-sand bg-cream/50 px-4 py-3">
            <div>
                <label for="tersedia" class="text-sm font-semibold text-espresso">
                    Status ketersediaan
                </label>
                <p class="text-xs text-taupe">
                    Aktifkan jika menu langsung tersedia untuk dipesan.
                </p>
            </div>

            <input type="checkbox"
                   id="tersedia"
                   name="tersedia"
                   value="1"
                   {{ old('tersedia', '1') ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-sand text-burgundy focus:ring-burgundy">
        </div>

        <div class="rounded-xl border border-dashed border-sand bg-cream/30 px-4 py-3 text-xs text-taupe">
            Foto menu dikelola melalui basis data/seeder agar tetap konsisten tanpa unggahan file terpisah dari form admin.
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.menu.index') }}"
               class="rounded-xl border border-sand px-4 py-2.5 text-sm font-semibold text-espresso transition hover:bg-sand/50">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-burgundy px-5 py-2.5 text-sm font-semibold text-cream shadow-xs transition hover:opacity-95">
                Simpan menu
            </button>
        </div>
    </form>
</section>
@endsection