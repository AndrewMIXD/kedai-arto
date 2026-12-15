<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftar = [
            ['Kopi Susu', 'kopi', 18000],
            ['Americano', 'kopi', 15000],
            ['Latte', 'kopi', 22000],
            ['Matcha Latte', 'non-kopi', 24000],
            ['Cokelat Dingin', 'non-kopi', 20000],
            ['Nasi Goreng', 'makanan', 25000],
            ['Mie Goreng', 'makanan', 23000],
            ['Kentang Goreng', 'snack', 15000],
        ];

        foreach ($daftar as [$nama, $kategori, $harga]) {
            Menu::firstOrCreate(['nama' => $nama], [
                'kategori' => $kategori,
                'harga' => $harga,
            ]);
        }
    }
}
