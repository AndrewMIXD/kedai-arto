<?php

namespace Database\Seeders;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pengaturan;
use App\Models\Promo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

// Data menu, meja, dan kode promo persis seperti di desain POS (Figma)
class PosSeeder extends Seeder
{
    public function run(): void
    {
        $this->meja();
        $this->menu();
        $this->promo();

        // Nama merchant di halaman QRIS disamakan dengan desain
        Pengaturan::where('kunci', 'nama_merchant')
            ->where('nilai', 'Kedai Arto')
            ->update(['nilai' => 'Kedai Arto Purwokerto']);
    }

    private function meja(): void
    {
        foreach (range(1, 7) as $nomor) {
            Meja::firstOrCreate(['nama_meja' => 'Meja ' . $nomor]);
        }
    }

    private function menu(): void
    {
        $porsiKuli = [['nama' => 'Tambahan', 'wajib' => false, 'pilihan' => [['nama' => 'Porsi kuli', 'harga' => 2000]]]];
        $mentai = [['nama' => 'Tambahan', 'wajib' => false, 'pilihan' => [['nama' => 'Mentai', 'harga' => 2000]]]];
        $rasa = fn (array $daftar) => [[
            'nama' => 'Rasa',
            'wajib' => true,
            'pilihan' => array_map(fn ($nama) => ['nama' => $nama, 'harga' => 0], $daftar),
        ]];

        // nama, kategori, sub_grup, harga, label, catatan di kartu, opsi
        $daftar = [
            ['Americano', 'kopi', 'Americano', 15000],
            ['Americano Special', 'kopi', 'Americano', 17000],
            ['Kopsu Artho', 'kopi', 'Kopsu', 20000],
            ['Kopsu Milo', 'kopi', 'Kopsu', 20000, 'New!'],
            ['Kopsu Mocha', 'kopi', 'Kopsu', 22000, 'New!'],
            ['Kopsu Arentho', 'kopi', 'Kopsu', 22000, 'New!'],
            ['Coffee Latte', 'kopi', 'Latte dan lainnya', 22000],
            ['Butterscotch Sea Salt', 'kopi', 'Latte dan lainnya', 22000],
            ['Caramel Macchiato', 'kopi', 'Latte dan lainnya', 22000],
            ['Cappuccino', 'kopi', 'Latte dan lainnya', 22000],
            ['V-60 Series', 'kopi', 'Latte dan lainnya', 22000],

            ['Honey Lemonade', 'non-kopi', 'Segar', 18000],
            ['Artho Gembira', 'non-kopi', 'Susu dan Soda', 15000, 'New!'],
            ['Susunya Artho', 'non-kopi', 'Susu dan Soda', 18000],
            ['Artho Soda', 'non-kopi', 'Susu dan Soda', 18000],
            ['Taro', 'non-kopi', 'Susu dan Soda', 20000],
            ['Vanilla Cloudy', 'non-kopi', 'Susu dan Soda', 20000],
            ['Cokelat', 'non-kopi', 'Cokelat dan Matcha', 20000],
            ['Matcha', 'non-kopi', 'Cokelat dan Matcha', 20000, 'Best'],
            ['Milo Lava', 'non-kopi', 'Cokelat dan Matcha', 20000, 'New!'],
            ['Cokelat Oreo', 'non-kopi', 'Cokelat dan Matcha', 22000, 'New!'],
            ['Matcha Oreo', 'non-kopi', 'Cokelat dan Matcha', 22000, 'New!'],

            ['Beef Bowl Series', 'makanan', 'Nasi', 25000],
            ['Paket Ayam Artho', 'makanan', 'Nasi', 22000],
            ['Nasi Telur Pontianak', 'makanan', 'Nasi', 18000],
            ['Nasgor Singapore', 'makanan', 'Nasi', 18000],
            ['Nasgor Artho', 'makanan', 'Nasi', 18000, 'Best', 'Porsi kuli +Rp 2.000', $porsiKuli],
            ['Nasi Omelet', 'makanan', 'Nasi', 15000],
            ['Mie Nyemek', 'makanan', 'Mie', 15000, null, 'Nyemek'],
            ['Mie Dogdog', 'makanan', 'Mie', 15000, null, 'Kuah'],

            ['Cireng', 'snack', 'Gorengan', 15000],
            ['Enoki Krispi', 'snack', 'Gorengan', 15000, 'New!'],
            ['Pisang Goreng', 'snack', 'Gorengan', 15000],
            ['French Fries', 'snack', 'Gorengan', 15000],
            ['Roti Bakar', 'snack', 'Roti Bakar', 16000, null, 'Cokelat, Vanilla, Matcha', $rasa(['Cokelat', 'Vanilla', 'Matcha'])],
            ['Arthotilla', 'snack', 'Lainnya', 18000, 'New!', 'Asin, Pedas, Mix', $rasa(['Asin', 'Pedas', 'Mix'])],
            ['Dimsum', 'snack', 'Lainnya', 18000, 'Best', 'Mentai +Rp 2.000', $mentai],
            ['Artho Platter', 'snack', 'Lainnya', 25000],
        ];

        foreach ($daftar as $urutan => $baris) {
            [$nama, $kategori, $subGrup, $harga] = $baris;
            $slugFoto = Str::slug($nama === 'Mie Dogdog' ? 'Mie Nyemek' : ($nama === 'Kopsu Mocha' || $nama === 'Cappuccino' ? 'Kopsu Milo' : $nama));

            $menu = Menu::withTrashed()->whereRaw('LOWER(nama) = ?', [strtolower($nama)])->first();
            $menu ??= new Menu(['slug' => $this->slugUnik($nama), 'tersedia' => true]);

            $menu->fill([
                'nama' => $nama,
                'kategori' => $kategori,
                'sub_grup' => $subGrup,
                'harga' => $harga,
                'label' => $baris[4] ?? null,
                'catatan_kartu' => $baris[5] ?? null,
                'opsi' => $baris[6] ?? null,
                'urutan' => $urutan + 1,
                'foto' => "images/menu/{$slugFoto}.jpg",
            ])->save();
        }
    }

    private function promo(): void
    {
        // kode, tipe, nilai, mulai, selesai, batas, aktif
        $daftar = [
            ['ARTO10', 'persen', 10, '2026-12-01', '2026-12-31', 50, true],
            ['MAHASISWA5K', 'nominal', 5000, '2026-12-05', '2026-12-25', 100, true],
            ['JUMATBERKAH', 'persen', 15, '2026-12-12', '2026-12-26', 30, false],
            ['NGOPISORE', 'nominal', 5000, '2026-11-01', '2026-11-30', 50, false],
        ];

        foreach ($daftar as [$kode, $tipe, $nilai, $mulai, $selesai, $batas, $aktif]) {
            Promo::firstOrCreate(['kode' => $kode], [
                'judul' => $kode,
                'nama' => $kode,
                'deskripsi' => 'Kode promo untuk checkout.',
                'tipe_diskon' => $tipe,
                'nilai' => $nilai,
                'potongan' => $tipe === 'persen' ? $nilai . '%' : 'Rp' . number_format($nilai, 0, ',', '.'),
                'tanggal_mulai' => $mulai,
                'tanggal_selesai' => $selesai,
                'batas_pemakaian' => $batas,
                'tampil_publik' => false,
                'aktif' => $aktif,
                'status_aktif' => $aktif,
            ]);
        }
    }

    private function slugUnik(string $nama): string
    {
        $dasar = Str::slug($nama);
        $slug = $dasar;
        $i = 2;

        while (Menu::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}
