<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Promo - Kedai Arto</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/promo.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('promo.index') }}" class="brand"><small>KEDAI</small><strong>ARTHO</strong></a>
            <nav class="nav-tabs"><a href="{{ route('admin.promo.index') }}" class="nav-tab active">Promo</a></nav>
            <a href="{{ route('promo.index') }}" class="btn-kasir">Lihat Info Promo</a>
        </div>
    </header>

    <main class="container">
        <div class="page-head">
            <div>
                <h1 class="page-title">Kode promo</h1>
                <p class="page-sub">Kelola data promo yang tersimpan di database Kedai Arto.</p>
            </div>
            <button type="button" id="btnBukaCreate" class="btn-primary">+ Buat kode</button>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <ul style="padding-left: 18px;">
                    @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="promo-list">
            @forelse ($promos as $promo)
                @php
                    $aktif = (bool) ($promo->status_aktif ?? $promo->aktif ?? true);
                    $expired = $promo->tanggal_selesai && now()->gt($promo->tanggal_selesai);
                    $nominal = str_contains(strtolower((string) $promo->tipe_diskon), 'nominal') || str_contains(strtolower((string) $promo->tipe_diskon), 'rp');
                    $nilai = rtrim(rtrim(number_format((float) ($promo->nilai ?? 0), 2, '.', ''), '0'), '.');
                    $potongan = $promo->potongan ?: ($nominal ? 'Potongan Rp ' . number_format((float) ($promo->nilai ?? 0), 0, ',', '.') : 'Diskon ' . $nilai . '%');
                    $periode = ($promo->tanggal_mulai && $promo->tanggal_selesai)
                        ? $promo->tanggal_mulai->format('j M') . ' – ' . $promo->tanggal_selesai->format('j M Y')
                        : ($promo->hari_berlaku ?? 'Setiap hari');
                    $judul = $promo->judul ?? $promo->nama;
                    $kode = $promo->kode ?: strtoupper($judul ?? 'PROMO');
                @endphp
                <div class="promo-row">
                    <div class="promo-left">
                        <div class="ticket-box">%</div>
                        <div>
                            <div class="code-line">
                                <span class="code-text">{{ $kode }}</span>
                                <span class="pill-discount">{{ $potongan }}</span>
                                @if ($expired) <span class="pill-expired">Kedaluwarsa</span> @endif
                            </div>
                            <div class="meta-line">{{ $judul }} &bull; {{ $periode }}</div>
                            @if ($promo->slug)
                                <div class="usage-line"><a href="{{ route('promo.show', $promo->slug) }}" style="color:inherit;">Buka halaman detail</a></div>
                            @endif
                        </div>
                    </div>

                    <div class="promo-actions">
                        <span class="status-label">{{ $aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        <form action="{{ route('admin.promo.toggle', $promo) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="switch-btn {{ $aktif ? 'on' : 'off' }}" title="Ubah status"></button>
                        </form>
                        <button type="button" class="icon-btn btn-edit" title="Edit promo"
                            data-id="{{ $promo->id }}" data-kode="{{ $promo->kode }}" data-judul="{{ $judul }}"
                            data-deskripsi="{{ $promo->deskripsi }}" data-tipe="{{ $nominal ? 'nominal' : 'persen' }}"
                            data-nilai="{{ $nilai }}" data-mulai="{{ optional($promo->tanggal_mulai)->format('Y-m-d') }}"
                            data-selesai="{{ optional($promo->tanggal_selesai)->format('Y-m-d') }}">&#9998;</button>
                        <form action="{{ route('admin.promo.destroy', $promo) }}" method="POST" onsubmit="return confirm('Hapus promo {{ $kode }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="icon-btn" title="Hapus promo">&times;</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="promo-row"><p class="page-sub">Belum ada promo. Klik <strong>+ Buat kode</strong> untuk menambah.</p></div>
            @endforelse
        </div>
    </main>

    <div id="promoModal" class="modal-backdrop">
        <div class="modal-card">
            <div class="modal-head">
                <h2 id="modalTitle" class="modal-title">Buat kode promo</h2>
                <button type="button" id="btnTutupModal" class="close-x">&times;</button>
            </div>
            <form id="promoForm" action="{{ route('admin.promo.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="form-group">
                    <label class="form-label" for="inputKode">Kode</label>
                    <input type="text" id="inputKode" name="kode" class="form-input" placeholder="ARTOHEMAT" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="inputJudul">Judul / Nama Promo</label>
                    <input type="text" id="inputJudul" name="judul" class="form-input" placeholder="Diskon Pelajar">
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label">Tipe</label>
                        <input type="hidden" name="tipe_diskon" id="inputTipe" value="persen">
                        <div class="tipe-group">
                            <button type="button" class="tipe-option active" data-tipe="persen">Persen</button>
                            <button type="button" class="tipe-option" data-tipe="nominal">Nominal</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inputNilai">Nilai</label>
                        <input type="number" step="any" id="inputNilai" name="nilai" class="form-input" value="15" min="0" required>
                    </div>
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="inputMulai">Tanggal mulai</label>
                        <input type="date" id="inputMulai" name="tanggal_mulai" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inputSelesai">Tanggal selesai</label>
                        <input type="date" id="inputSelesai" name="tanggal_selesai" class="form-input">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="inputDeskripsi">Deskripsi singkat</label>
                    <input type="text" id="inputDeskripsi" name="deskripsi" class="form-input" placeholder="Berlaku untuk menu pilihan di Kedai Arto">
                </div>
                <div class="modal-foot">
                    <button type="button" id="btnBatalModal" class="btn-batal">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('promoModal');
        const form = document.getElementById('promoForm');
        const tipeBtns = document.querySelectorAll('.tipe-option');
        const setTipe = (tipe) => {
            document.getElementById('inputTipe').value = tipe;
            tipeBtns.forEach((b) => b.classList.toggle('active', b.dataset.tipe === tipe));
        };
        const bukaModal = (title, action, method, d = {}) => {
            document.getElementById('modalTitle').textContent = title;
            form.action = action;
            document.getElementById('formMethod').value = method;
            document.getElementById('inputKode').value = d.kode || '';
            document.getElementById('inputJudul').value = d.judul || '';
            setTipe(d.tipe || 'persen');
            document.getElementById('inputNilai').value = d.nilai ?? 15;
            document.getElementById('inputMulai').value = d.mulai || '';
            document.getElementById('inputSelesai').value = d.selesai || '';
            document.getElementById('inputDeskripsi').value = d.deskripsi || '';
            modal.classList.add('open');
        };
        tipeBtns.forEach((b) => b.addEventListener('click', () => setTipe(b.dataset.tipe)));
        document.getElementById('btnBukaCreate').addEventListener('click', () => bukaModal('Buat kode promo', "{{ route('admin.promo.store') }}", 'POST'));
        document.querySelectorAll('.btn-edit').forEach((btn) => {
            btn.addEventListener('click', () => bukaModal('Edit kode promo', `/admin/promo/${btn.dataset.id}`, 'PUT', btn.dataset));
        });
        const tutup = () => modal.classList.remove('open');
        document.getElementById('btnTutupModal').addEventListener('click', tutup);
        document.getElementById('btnBatalModal').addEventListener('click', tutup);
        modal.addEventListener('click', (e) => { if (e.target === modal) tutup(); });
    </script>
</body>
</html>
