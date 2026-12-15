# Use Case List (draft, belum disepakati tim)

Aktor: Customer (tanpa login), Kasir, Admin.

| Kode | Use case | Aktor | Pemilik fitur |
|---|---|---|---|
| UC-01 | Melihat katalog menu | Customer | Laela |
| UC-02 | Melihat detail menu | Customer | Laela |
| UC-03 | Melihat info dan detail promo | Customer | Nisa |
| UC-04 | Memilih menu ke keranjang dan membuat pesanan | Customer | Andrew |
| UC-05 | Memilih metode bayar dan membayar (QRIS atau di kasir) | Customer | Andrew |
| UC-06 | Mengirim masukan | Customer | Jeki |
| UC-07 | Login | Admin, Kasir | Jeki |
| UC-08 | Register akun staf | Admin | Jeki |
| UC-09 | Kelola menu (tambah, lihat, ubah, hapus) | Admin | Laela |
| UC-10 | Kelola promo (tambah, lihat, ubah, hapus) | Admin | Nisa |
| UC-11 | Kelola masukan (lihat, tandai selesai, hapus) | Admin | Jeki |
| UC-12 | Mengonfirmasi pembayaran | Kasir | Andrew |
| UC-13 | Mengelola pesanan (lihat, ubah status, batalkan) | Kasir | Andrew |
| UC-14 | Mengatur gambar QRIS | Admin | Andrew |

## Perbedaan dengan dokumen APSI Tubes Kelompok 8
- Ditambah: masukan (UC-06, UC-11), register (UC-08), konfirmasi pembayaran QRIS (UC-12), pengaturan QRIS (UC-14).
- Perlu diputuskan: siapa yang membuat pesanan, customer sendiri (self-order, lalu kasir konfirmasi) atau kasir yang input. APSI menulis kasir yang input, brief checkout menulis customer. Skema DB di `erd.md` cocok untuk keduanya.
