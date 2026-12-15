# Kedai Arto

Website dan POS untuk Kedai Arto, coffee shop di Purwokerto. Tugas besar mata kuliah Pengembangan Aplikasi Web, Kelompok 8, S1 Sistem Informasi Telkom University Purwokerto.

## Stack
- Laravel 13.x, PHP 8.3 atau lebih baru
- MySQL (via Laragon)
- Blade, Eloquent

## Pembagian fitur
| Anggota | Fitur |
|---|---|
| Andrew | Homepage, POS, pesanan dan pembayaran QRIS, middleware role |
| Laela | Menu (katalog, detail, kelola menu di admin) |
| Nisa | Promo (info, detail, kelola promo di admin) |
| Jeki | Masukan (form dan kelola di admin), login dan register |

Rancangan ada di folder `docs/`:
- [Use case list](docs/use-case.md)
- [ERD](docs/erd.md)

## Setup di laptop sendiri

Prasyarat: Laragon (PHP 8.3+, MySQL, Composer), Git, VS Code.

1. Nyalakan Laragon, klik **Start All**.
2. Clone repo ke folder web Laragon:
   ```
   cd D:\Laragon\www
   git clone https://github.com/AndrewMIXD/college-appnweb-tubes-kedaiarto.git kedai-arto
   cd kedai-arto
   ```
3. Install dependency:
   ```
   composer install
   ```
4. Siapkan file environment:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
5. Buka `.env`, ubah bagian database:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kedai_arto
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Buat tabel dan isi data contoh:
   ```
   php artisan migrate --seed
   ```
   Kalau database `kedai_arto` belum ada, Laravel akan menawarkan untuk membuatnya. Jawab `yes`.
7. Jalankan:
   ```
   php artisan serve
   ```
   lalu buka alamat yang muncul (biasanya http://127.0.0.1:8000).

Tiap kali ada perubahan dari teman, jalankan `git pull` lalu `php artisan migrate`.

## Aturan kerja tim
- Jangan push langsung ke `main`. Satu branch per fitur, contoh `fitur-menu`, `fitur-promo`.
- Alur harian: `git pull`, kerja di branch sendiri, `git add .`, `git commit -m "..."`, `git push`, lalu buka Pull Request ke `main`.
- Commit kecil, satu perubahan satu commit, pesan jelas (contoh: `Tambah migration tabel menu`).
- Pakai akun GitHub sendiri untuk commit.
- Jangan commit file `.env`.
- Kalau mengubah struktur tabel, update juga `docs/erd.md`.
