# ERD (draft, belum disepakati tim)

Diagram ini tampil otomatis di GitHub.

```mermaid
erDiagram
    users ||--o{ pesanan : "mengonfirmasi"
    users ||--o{ masukan : "menangani"
    promo ||--o{ pesanan : "dipakai di"
    pesanan ||--|{ detail_pesanan : "berisi"
    menu ||--o{ detail_pesanan : "dipesan di"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | kasir"
        timestamps timestamps
    }
    menu {
        bigint id PK
        string nama
        text deskripsi
        string kategori "kopi | non-kopi | makanan | snack"
        decimal harga
        string foto "nullable"
        boolean tersedia
        timestamps timestamps
    }
    promo {
        bigint id PK
        string judul
        text deskripsi
        string banner "nullable"
        string tipe_diskon "persen | nominal"
        decimal nilai "persen maks 20"
        string kode "nullable, unik"
        date tanggal_mulai
        date tanggal_selesai
        boolean aktif
        timestamps timestamps
    }
    pesanan {
        bigint id PK
        string nomor_pesanan UK
        string nomor_meja
        string metode_bayar "qris | kasir"
        string status "menunggu_pembayaran | menunggu_konfirmasi | dibayar | diproses | selesai"
        decimal subtotal
        decimal diskon
        decimal total
        bigint promo_id FK "nullable"
        bigint dikonfirmasi_oleh FK "nullable, users"
        timestamps timestamps
    }
    detail_pesanan {
        bigint id PK
        bigint pesanan_id FK
        bigint menu_id FK
        string nama_menu "salinan saat dipesan"
        decimal harga_satuan
        int jumlah
        decimal subtotal
        timestamps timestamps
    }
    masukan {
        bigint id PK
        string nama "nullable"
        tinyint rating "1 sampai 5"
        text isi
        string status "baru | selesai"
        bigint ditangani_oleh FK "nullable, users"
        timestamps timestamps
    }
    pengaturan {
        bigint id PK
        string kunci UK "contoh: qris_gambar, nama_merchant"
        text nilai
    }
```

## Catatan keputusan
- `pesanan.dikonfirmasi_oleh` boleh kosong karena pesanan baru dibuat sebelum kasir konfirmasi.
- `detail_pesanan` menyimpan salinan nama dan harga menu, supaya riwayat pesanan tidak berubah kalau menu diedit.
- Stok bahan baku (dari laporan PPB) sengaja belum dimasukkan. Tambahkan tabel jika tim memutuskan itu bagian tubes.
