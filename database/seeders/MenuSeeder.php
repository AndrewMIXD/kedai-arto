<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Makanan
            ['nama' => 'Beef Black Pepper Bowl', 'kategori' => 'makanan', 'harga' => 30000, 'label' => 'Baru', 'deskripsi' => 'Nasi dengan daging sapi saus lada hitam.'],
            ['nama' => 'Beef Teriyaki Bowl', 'kategori' => 'makanan', 'harga' => 30000, 'label' => 'Baru', 'deskripsi' => 'Nasi dengan daging sapi saus teriyaki.'],
            ['nama' => 'Beef Bulgogi Bowl', 'kategori' => 'makanan', 'harga' => 30000, 'label' => 'Baru', 'deskripsi' => 'Nasi dengan daging sapi bumbu bulgogi.'],
            ['nama' => 'Paket Ayam ARTHO', 'kategori' => 'makanan', 'harga' => 19000, 'label' => null, 'deskripsi' => 'Ayam goreng dengan nasi dan lalapan segar.'],
            ['nama' => 'Nasgor ARTHO', 'kategori' => 'makanan', 'harga' => 18000, 'label' => null, 'deskripsi' => 'Nasi goreng andalan. Porsi kuli tambah Rp 2.000.'],
            ['nama' => 'Nasi Telur Pontianak', 'kategori' => 'makanan', 'harga' => 18000, 'label' => null, 'deskripsi' => 'Nasi dengan telur ala Pontianak.'],
            ['nama' => 'Nasi Omelet', 'kategori' => 'makanan', 'harga' => 16000, 'label' => null, 'deskripsi' => 'Nasi dengan telur omelet.'],
            ['nama' => 'Nasgor Singapore', 'kategori' => 'makanan', 'harga' => 22000, 'label' => 'Baru', 'deskripsi' => 'Nasi goreng gaya Singapore, porsi kenyang.'],
            ['nama' => 'Mie Tek Tek (Nyemek)', 'kategori' => 'makanan', 'harga' => 15000, 'label' => null, 'deskripsi' => 'Mie tek-tek dengan kuah sedikit.'],
            ['nama' => 'Mie Dogdog (Kuah)', 'kategori' => 'makanan', 'harga' => 15000, 'label' => null, 'deskripsi' => 'Mie dogdog berkuah hangat.'],

            // Bakso ARTHO
            ['nama' => 'Bakso Urat', 'kategori' => 'bakso', 'harga' => 28000, 'label' => null, 'deskripsi' => 'Bakso dengan isian urat.'],
            ['nama' => 'Bakso Cincang', 'kategori' => 'bakso', 'harga' => 25000, 'label' => null, 'deskripsi' => 'Bakso dengan isian daging cincang.'],
            ['nama' => 'Bakso Keju', 'kategori' => 'bakso', 'harga' => 20000, 'label' => null, 'deskripsi' => 'Bakso dengan isian keju.'],
            ['nama' => 'Bakso Puyuh', 'kategori' => 'bakso', 'harga' => 18000, 'label' => null, 'deskripsi' => 'Bakso dengan telur puyuh.'],

            // Camilan / Snack
            ['nama' => 'ARTHO Platter', 'kategori' => 'snack', 'harga' => 25000, 'label' => 'Favorit', 'deskripsi' => 'Cireng, arthotilla, saus, dan french fries.'],
            ['nama' => 'ARTHOTILLA', 'kategori' => 'snack', 'harga' => 20000, 'label' => null, 'deskripsi' => 'Camilan andalan Artho.'],
            ['nama' => 'Dimsum', 'kategori' => 'snack', 'harga' => 18000, 'label' => null, 'deskripsi' => 'Dimsum hangat, enak dibagi.'],
            ['nama' => 'Roti Bakar', 'kategori' => 'snack', 'harga' => 17000, 'label' => null, 'deskripsi' => 'Pilih rasa: cokelat, vanilla, atau matcha.'],
            ['nama' => 'Roti Bakar Mix', 'kategori' => 'snack', 'harga' => 18000, 'label' => null, 'deskripsi' => 'Roti bakar dengan rasa campur.'],
            ['nama' => 'Cireng', 'kategori' => 'snack', 'harga' => 15000, 'label' => 'Favorit', 'deskripsi' => 'Cireng dengan isian ayam.'],
            ['nama' => 'Enoki Krispi', 'kategori' => 'snack', 'harga' => 15000, 'label' => null, 'deskripsi' => 'Enoki goreng tepung yang renyah.'],
            ['nama' => 'Pisang Goreng', 'kategori' => 'snack', 'harga' => 15000, 'label' => null, 'deskripsi' => 'Pisang goreng, disajikan hangat.'],
            ['nama' => 'French Fries', 'kategori' => 'snack', 'harga' => 15000, 'label' => null, 'deskripsi' => 'Kentang goreng renyah.'],

            // Kopi
            ['nama' => 'Vanilla Cloudy', 'kategori' => 'kopi', 'harga' => 23000, 'label' => 'Baru', 'deskripsi' => 'Kopi susu vanila dengan foam lembut.'],
            ['nama' => 'Butterscotch Sea Salt', 'kategori' => 'kopi', 'harga' => 23000, 'label' => 'Best Seller', 'deskripsi' => 'Kopi susu butterscotch dengan taburan sea salt.'],
            ['nama' => 'Caramel Macchiato', 'kategori' => 'kopi', 'harga' => 23000, 'label' => 'Baru', 'deskripsi' => 'Espresso, susu, dan saus karamel.'],
            ['nama' => 'Cappuccino', 'kategori' => 'kopi', 'harga' => 22000, 'label' => null, 'deskripsi' => 'Espresso dengan susu berbusa.'],
            ['nama' => 'Coffee Latte', 'kategori' => 'kopi', 'harga' => 22000, 'label' => null, 'deskripsi' => 'Espresso dengan susu yang lembut.'],
            ['nama' => 'Kopsu ARTHO', 'kategori' => 'kopi', 'harga' => 20000, 'label' => 'Best Seller', 'deskripsi' => 'Kopi susu andalan dengan topping khas Artho.'],
            ['nama' => 'Kopsu Mocha', 'kategori' => 'kopi', 'harga' => 22000, 'label' => null, 'deskripsi' => 'Kopi susu rasa mocha.'],
            ['nama' => 'Kopsu ARENTHO', 'kategori' => 'kopi', 'harga' => 20000, 'label' => 'Baru', 'deskripsi' => 'Kopi susu dengan gula aren.'],
            ['nama' => 'Americano Special', 'kategori' => 'kopi', 'harga' => 22000, 'label' => null, 'deskripsi' => 'Berry, lemon, lychee, mango.'],
            ['nama' => 'Americano 2 Shot', 'kategori' => 'kopi', 'harga' => 20000, 'label' => null, 'deskripsi' => 'Americano dua shot espresso.'],
            ['nama' => 'Americano 1 Shot', 'kategori' => 'kopi', 'harga' => 18000, 'label' => null, 'deskripsi' => 'Americano satu shot espresso.'],
            ['nama' => 'V60 Series - Taneh Kayo', 'kategori' => 'kopi', 'harga' => 24000, 'label' => 'Baru', 'deskripsi' => 'Manual brew V60 varian Taneh Kayo.'],
            ['nama' => 'V60 Series - Kintamani Bali', 'kategori' => 'kopi', 'harga' => 24000, 'label' => 'Baru', 'deskripsi' => 'Manual brew V60 varian Kintamani Bali.'],
            ['nama' => 'V60 Series - Manggarai Flores', 'kategori' => 'kopi', 'harga' => 22000, 'label' => 'Baru', 'deskripsi' => 'Manual brew V60 varian Manggarai Flores.'],
            ['nama' => 'V60 Series - Gayo Honey', 'kategori' => 'kopi', 'harga' => 22000, 'label' => 'Baru', 'deskripsi' => 'Manual brew V60 varian Gayo Honey.'],

            // Non-kopi
            ['nama' => 'Choco Oreo', 'kategori' => 'non-kopi', 'harga' => 22000, 'label' => 'Best Seller', 'deskripsi' => 'Cokelat dingin dengan remah Oreo.'],
            ['nama' => 'Matcha Oreo', 'kategori' => 'non-kopi', 'harga' => 22000, 'label' => 'Best Seller', 'deskripsi' => 'Matcha susu dengan remah Oreo.'],
            ['nama' => 'Taro', 'kategori' => 'non-kopi', 'harga' => 20000, 'label' => null, 'deskripsi' => 'Minuman taro ungu yang creamy.'],
            ['nama' => 'Cokelat', 'kategori' => 'non-kopi', 'harga' => 20000, 'label' => null, 'deskripsi' => 'Cokelat dingin, manis pas.'],
            ['nama' => 'Matcha', 'kategori' => 'non-kopi', 'harga' => 20000, 'label' => 'Best Seller', 'deskripsi' => 'Matcha susu dingin.'],
            ['nama' => 'Milo Lava', 'kategori' => 'non-kopi', 'harga' => 20000, 'label' => null, 'deskripsi' => 'Milo pekat dengan topping lava.'],
            ['nama' => 'Honey Lemonade', 'kategori' => 'non-kopi', 'harga' => 20000, 'label' => 'Baru', 'deskripsi' => 'Lemonade segar dengan madu.'],
            ['nama' => 'ARTHO Gembira', 'kategori' => 'non-kopi', 'harga' => 18000, 'label' => null, 'deskripsi' => 'Minuman merah muda yang segar.'],
            ['nama' => 'ARTHO Soda', 'kategori' => 'non-kopi', 'harga' => 18000, 'label' => null, 'deskripsi' => 'Minuman soda segar Kedai ARTHO.'],
            ['nama' => 'Lemon Tea', 'kategori' => 'non-kopi', 'harga' => 15000, 'label' => null, 'deskripsi' => 'Teh lemon segar.'],
            ['nama' => 'Lychee Tea', 'kategori' => 'non-kopi', 'harga' => 15000, 'label' => null, 'deskripsi' => 'Teh leci segar.'],
            ['nama' => 'Berry Tea', 'kategori' => 'non-kopi', 'harga' => 15000, 'label' => null, 'deskripsi' => 'Teh berry segar.'],
            ['nama' => 'Jeruk', 'kategori' => 'non-kopi', 'harga' => 12000, 'label' => null, 'deskripsi' => 'Minuman rasa jeruk segar.'],
            ['nama' => 'Teh Manis', 'kategori' => 'non-kopi', 'harga' => 8000, 'label' => null, 'deskripsi' => 'Teh manis hangat atau dingin.'],
            ['nama' => 'Air Mineral', 'kategori' => 'non-kopi', 'harga' => 5000, 'label' => null, 'deskripsi' => 'Air mineral kemasan.'],
        ];

        foreach ($items as $item) {
            $menuLama = Menu::where('nama', $item['nama'])->first();
            $slug = $menuLama?->slug ?: $this->buatSlugUnik($item['nama']);

            $fotoUrl = null;
            $slugFile = Str::slug($item['nama']);

            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ekstensi) {
                $pathRelatif = "images/menu/{$slugFile}.{$ekstensi}";
                if (file_exists(public_path($pathRelatif))) {
                    $fotoUrl = '/' . $pathRelatif;
                    break;
                }
            }

            Menu::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'slug' => $slug,
                    'kategori' => $item['kategori'],
                    'harga' => $item['harga'],
                    'deskripsi' => $item['deskripsi'],
                    'label' => $item['label'],
                  'foto_url' => $fotoUrl ?? $menuLama?->foto_url,
                ]
            );
        }
    }

    private function buatSlugUnik(string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'menu';
        $slug = $dasar;
        $counter = 2;

        while (Menu::where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . $counter++;
        }

        return $slug;
    }
}