<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pengaturan::firstOrCreate(['kunci' => 'nama_merchant'], ['nilai' => 'Kedai Arto']);
        Pengaturan::firstOrCreate(['kunci' => 'qris_gambar'], ['nilai' => null]);
    }
}
