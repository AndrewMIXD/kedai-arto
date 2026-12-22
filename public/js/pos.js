// Interaksi kecil di layar POS. Semua data tetap diproses di server.
const semua = (pilih, akar = document) => [...akar.querySelectorAll(pilih)];
const satu = (pilih, akar = document) => akar.querySelector(pilih);
const rupiah = (angka) => 'Rp ' + angka.toLocaleString('id-ID');

/* ---------- Posisi scroll tetap setelah form dikirim ---------- */
const KUNCI_SCROLL = 'posisi-scroll';

function simpanPosisi() {
    try {
        sessionStorage.setItem(KUNCI_SCROLL, JSON.stringify({
            halaman: location.pathname,
            y: window.scrollY,
            baris: semua('[data-geser]').map((el) => el.scrollLeft),
        }));
    } catch (e) { /* penyimpanan browser dimatikan, lewati saja */ }
}

// Lebar layar tanpa scrollbar, dipakai CSS untuk baris kartu selebar layar
new ResizeObserver(() => {
    document.documentElement.style.setProperty('--lebar', document.documentElement.clientWidth + 'px');
}).observe(document.documentElement);
document.documentElement.style.setProperty('--lebar', document.documentElement.clientWidth + 'px');

try {
    const lama = JSON.parse(sessionStorage.getItem(KUNCI_SCROLL));
    sessionStorage.removeItem(KUNCI_SCROLL);

    if (lama && lama.halaman === location.pathname) {
        window.scrollTo({ top: lama.y, behavior: 'instant' });
        semua('[data-geser]').forEach((el, i) => el.scrollTo({ left: lama.baris[i] || 0, behavior: 'instant' }));
    }
} catch (e) { /* abaikan */ }

document.addEventListener('submit', simpanPosisi);

/* ---------- Modal ---------- */
function bukaModal(modal) {
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
}

function tutupModal(modal) {
    modal.hidden = true;
    document.body.style.overflow = '';
}

document.addEventListener('click', (e) => {
    const pembuka = e.target.closest('[data-modal-buka]');
    if (pembuka) {
        bukaModal(document.getElementById(pembuka.dataset.modalBuka));
        return;
    }

    if (e.target.closest('[data-modal-tutup]') || e.target.matches('[data-modal]')) {
        tutupModal(e.target.closest('[data-modal]'));
    }
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        semua('[data-modal]:not([hidden])').forEach(tutupModal);
        tutupDropdown();
    }
});

if (satu('[data-modal]:not([hidden])')) {
    document.body.style.overflow = 'hidden';
}

/* ---------- Modal menu customer: jumlah, opsi wajib, total harga ---------- */
semua('.modal-menu').forEach((form) => {
    const jumlah = satu('input[name="jumlah"]', form);
    const tombol = satu('[data-kirim]', form);

    const hitung = () => {
        const tambahan = semua('input[data-tambahan]:checked', form)
            .reduce((total, el) => total + Number(el.dataset.tambahan), 0);
        const lengkap = semua('[data-wajib]', form).every((grup) => satu('input:checked', grup));

        tombol.textContent = 'Tambah ke keranjang, ' + rupiah((Number(form.dataset.harga) + tambahan) * Number(jumlah.value));
        tombol.disabled = !lengkap;
    };

    semua('[data-qty]', form).forEach((el) => el.addEventListener('click', () => {
        jumlah.value = Math.min(99, Math.max(1, Number(jumlah.value) + Number(el.dataset.qty)));
        satu('output', form).textContent = jumlah.value;
        hitung();
    }));

    form.addEventListener('change', hitung);
    hitung();
});

/* ---------- Pilihan meja ---------- */
function tutupDropdown() {
    semua('[data-dropdown-isi]').forEach((el) => { el.hidden = true; });
    semua('[data-dropdown-buka]').forEach((el) => el.setAttribute('aria-expanded', 'false'));
}

document.addEventListener('click', (e) => {
    const tombol = e.target.closest('[data-dropdown-buka]');

    if (tombol) {
        const isi = satu('[data-dropdown-isi]', tombol.closest('[data-dropdown]'));
        const tadinyaTertutup = isi.hidden;
        tutupDropdown();
        isi.hidden = !tadinyaTertutup;
        tombol.setAttribute('aria-expanded', String(tadinyaTertutup));
        if (tadinyaTertutup) satu('input', isi)?.focus();
    } else if (!e.target.closest('[data-dropdown]')) {
        tutupDropdown();
    }
});

/* ---------- Checkout: nama pemesan dan meja wajib ---------- */
const checkout = satu('[data-checkout]');

if (checkout) {
    const nama = satu('input[name="nama_pemesan"]', checkout);
    const tombol = satu('button[type="submit"]', checkout);
    const petunjuk = satu('[data-petunjuk]', checkout);
    const adaMeja = checkout.dataset.meja === '1';
    // Isian disimpan sementara supaya tidak hilang waktu halaman dimuat ulang (misalnya habis pilih meja)
    const isian = [nama, satu('input[name="catatan"]')];

    isian.forEach((el) => {
        const kunci = 'draf-' + el.name;
        try { el.value = sessionStorage.getItem(kunci) ?? el.value; } catch (e) { /* abaikan */ }
        el.addEventListener('input', () => {
            try { sessionStorage.setItem(kunci, el.value); } catch (e) { /* abaikan */ }
        });
    });

    const periksa = () => {
        const adaNama = nama.value.trim() !== '';
        tombol.disabled = !(adaNama && adaMeja);

        if (!adaNama && !adaMeja) petunjuk.textContent = 'Isi nama pemesan dan pilih meja di bagian atas dulu ya.';
        else if (!adaNama) petunjuk.textContent = 'Isi nama pemesan dulu ya.';
        else if (!adaMeja) petunjuk.textContent = 'Pilih meja di bagian atas dulu ya.';
        else petunjuk.textContent = 'Metode bayar dipilih di langkah berikutnya.';
    };

    nama.addEventListener('input', periksa);
    periksa();
}

satu('[data-cari-meja]')?.addEventListener('input', (e) => {
    const kata = e.target.value.trim().toLowerCase();
    semua('.meja-item').forEach((el) => { el.hidden = !el.textContent.toLowerCase().includes(kata); });
});

/* ---------- Beranda: chip sub-grup, geser baris, pintasan "Baru" ---------- */
let hanyaBaru = false;

function saringKategori(seksi) {
    const sub = satu('.chip.aktif', seksi).dataset.sub;
    let tampil = 0;

    semua('.kartu-menu', seksi).forEach((kartu) => {
        const cocok = (!sub || kartu.dataset.sub === sub) && (!hanyaBaru || kartu.dataset.label === 'New!');
        kartu.hidden = !cocok;
        if (cocok) tampil++;
    });

    seksi.hidden = hanyaBaru && tampil === 0;
    aturPanah(seksi);
}

// Tombol panah disembunyikan kalau semua kartu sudah kelihatan
function aturPanah(seksi) {
    const baris = satu('[data-geser]', seksi);
    satu('[data-geser-kanan]', seksi).hidden = baris.scrollWidth <= baris.clientWidth + 4;
}

semua('[data-kategori]').forEach((seksi) => {
    const baris = satu('[data-geser]', seksi);

    semua('.chip', seksi).forEach((chip) => chip.addEventListener('click', () => {
        semua('.chip', seksi).forEach((el) => el.classList.toggle('aktif', el === chip));
        saringKategori(seksi);
        baris.scrollTo({ left: 0 });
    }));

    satu('[data-geser-kanan]', seksi).addEventListener('click', () => {
        const mentok = baris.scrollLeft + baris.clientWidth >= baris.scrollWidth - 4;
        baris.scrollTo({ left: mentok ? 0 : baris.scrollLeft + 480 });
    });

    aturPanah(seksi);
});

// Papan antrean admin, panahnya kembali ke awal kalau sudah mentok
const papan = satu('[data-papan]');

if (papan) {
    const baris = satu('[data-geser]', papan);
    const panah = satu('[data-geser-kanan]', papan);

    new ResizeObserver(() => { aturPanah(papan); }).observe(baris);
    panah.addEventListener('click', () => {
        const mentok = baris.scrollLeft + baris.clientWidth >= baris.scrollWidth - 4;
        baris.scrollTo({ left: mentok ? 0 : baris.scrollLeft + 344 });
    });
}

function modeBaru(aktif) {
    hanyaBaru = aktif;
    const seksi = semua('[data-kategori]');
    seksi.forEach(saringKategori);
    const kosong = satu('.kosong-baru');
    if (kosong) kosong.hidden = !(aktif && seksi.every((el) => el.hidden));
}

semua('.pintasan a').forEach((tautan) => tautan.addEventListener('click', () => {
    modeBaru(tautan.hasAttribute('data-baru'));
}));
satu('[data-semua]')?.addEventListener('click', () => modeBaru(false));

/* ---------- Halaman cari: hasil muncul sambil diketik ---------- */
const cari = satu('[data-cari-langsung]');

if (cari) {
    const panel = satu('[data-hasil]');

    const saring = () => {
        const kata = cari.value.trim().toLowerCase();
        let tampil = 0;

        semua('.kartu-menu', panel).forEach((kartu) => {
            const cocok = kata !== '' && `${kartu.dataset.nama} ${(kartu.dataset.sub || '').toLowerCase()}`.includes(kata);
            kartu.hidden = !cocok;
            if (cocok) tampil++;
        });

        panel.hidden = kata === '';
        satu('[data-hasil-jumlah]').textContent = tampil
            ? `${tampil} hasil untuk "${cari.value.trim()}"`
            : `Tidak ada menu yang cocok dengan "${cari.value.trim()}"`;

        history.replaceState(null, '', kata ? `?q=${encodeURIComponent(cari.value.trim())}` : location.pathname);
    };

    cari.addEventListener('input', saring);
    satu('[data-cari-bersih]').addEventListener('click', () => {
        cari.value = '';
        saring();
        cari.focus();
    });
    saring();
}

/* ---------- Login PIN ---------- */
const pin = satu('[data-pin]');

if (pin) {
    const kotak = semua('input[type="password"]', pin);
    const hasil = satu('input[name="pin"]', pin);
    const tombol = satu('[data-pin-kirim]');

    const perbarui = () => {
        hasil.value = kotak.map((el) => el.value).join('');
        tombol.disabled = hasil.value.length !== kotak.length;
    };

    const isi = (mulai, teks) => {
        const angka = teks.replace(/\D/g, '').split('');
        angka.slice(0, kotak.length - mulai).forEach((digit, i) => { kotak[mulai + i].value = digit; });
        if (angka.length) kotak[Math.min(mulai + angka.length, kotak.length - 1)].focus();
        perbarui();
    };

    kotak.forEach((el, i) => {
        el.addEventListener('input', () => {
            const teks = el.value;
            el.value = '';
            isi(i, teks);
            perbarui();
        });
        el.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !el.value && i > 0) {
                kotak[i - 1].value = '';
                kotak[i - 1].focus();
                e.preventDefault();
                perbarui();
            }
        });
        el.addEventListener('paste', (e) => {
            e.preventDefault();
            isi(i, e.clipboardData.getData('text'));
        });
        // Kotak yang sudah terisi bisa langsung ditimpa
        el.addEventListener('focus', () => el.select());
    });

    // Kirim di belakang layar: kalau PIN salah, digitnya tetap terlihat
    const form = pin.closest('form');
    const pesan = satu('[data-pin-pesan]', form);

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        tombol.disabled = true;

        try {
            const jawaban = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });
            const data = await jawaban.json();

            if (jawaban.ok) {
                location.assign(data.tujuan);
                return;
            }

            if (!data.errors) {
                location.reload(); // sesi halaman sudah kedaluwarsa
                return;
            }

            satu('span', pesan).textContent = data.errors.pin[0];
            pesan.hidden = false;
            pin.classList.add('salah');
            tombol.disabled = false;
            kotak[0].focus();
        } catch (galat) {
            form.submit();
        }
    });

    pin.addEventListener('input', () => {
        pin.classList.remove('salah');
        pesan.hidden = true;
    });
}

/* ---------- Kelola menu dan promo ---------- */
// Pencarian di daftar menu admin
semua('[data-saring]').forEach((input) => input.addEventListener('input', () => {
    const kata = input.value.trim().toLowerCase();
    semua(input.dataset.saring).forEach((el) => { el.hidden = !el.dataset.nama.includes(kata); });
}));

// Pilih gambar QRIS langsung dikirim
semua('[data-kirim-otomatis]').forEach((input) => input.addEventListener('change', () => {
    if (input.files.length) input.form.requestSubmit();
}));

semua('[data-pilih-berkas]').forEach((input) => input.addEventListener('change', () => {
    const nama = satu('[data-nama-berkas]', input.closest('.unggah-foto'));
    if (input.files.length) nama.textContent = input.files[0].name;
}));

semua('[data-ribuan]').forEach((input) => input.addEventListener('input', () => {
    const angka = input.value.replace(/\D/g, '');
    input.value = angka ? Number(angka).toLocaleString('id-ID') : '';
}));

// Sub-grup mengikuti kategori yang dipilih
semua('[data-kategori-pilih]').forEach((kategori) => {
    const sub = satu('[data-sub-pilih]', kategori.form);
    const daftar = semua('option', sub);

    const atur = () => {
        const cocok = daftar.filter((o) => !o.dataset.untuk || o.dataset.untuk === kategori.value);
        const terpilih = cocok.find((o) => o.defaultSelected) || cocok[0];
        sub.replaceChildren(...cocok);
        if (terpilih) terpilih.selected = true;
    };

    kategori.addEventListener('change', atur);
    atur();
});

// Tambah dan hapus grup opsi beserta pilihannya
let nomorBaru = Date.now();

semua('[data-opsi-editor]').forEach((editor) => {
    editor.addEventListener('click', (e) => {
        if (e.target.closest('[data-tambah-grup]')) {
            const templat = satu('[data-templat-grup]', editor).innerHTML.replaceAll('__G__', nomorBaru++);
            satu('[data-daftar-grup]', editor).insertAdjacentHTML('beforeend', templat);
        }

        e.target.closest('[data-hapus-grup]') && e.target.closest('.grup-opsi').remove();

        const tambah = e.target.closest('[data-tambah-pilihan]');
        if (tambah) {
            const grup = tambah.closest('.grup-opsi');
            const dasar = `opsi[${grup.dataset.grup}][pilihan][${nomorBaru++}]`;
            const baris = satu('[data-templat-grup]', editor).content.querySelector('.baris-pilihan').cloneNode(true);
            const [nama, harga] = semua('input', baris);
            nama.name = `${dasar}[nama]`;
            harga.name = `${dasar}[harga]`;
            satu('[data-daftar-pilihan]', grup).append(baris);
            nama.focus();
        }

        e.target.closest('[data-hapus-pilihan]') && e.target.closest('.baris-pilihan').remove();
    });
});

/* ---------- Toast dan muat ulang berkala ---------- */
const toast = satu('.toast');
if (toast) setTimeout(() => toast.classList.add('pergi'), 3000);

const segarkan = satu('[data-segarkan]');
if (segarkan) {
    setInterval(() => {
        // Jangan muat ulang kalau tab tidak dilihat atau ada modal yang terbuka
        if (document.hidden || satu('[data-modal]:not([hidden])')) return;
        simpanPosisi();
        location.reload();
    }, Number(segarkan.dataset.segarkan) * 1000);
}
