<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Promo::firstOrCreate(['kode' => 'BUKA10'], [
            'judul' => 'Diskon Pembukaan',
            'deskripsi' => 'Diskon 10 persen untuk semua menu.',
            'tipe_diskon' => 'persen',
            'nilai' => 10,
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2027-01-31',
            'aktif' => true,
        ]);

        Promo::firstOrCreate(['kode' => 'HEMAT5'], [
            'judul' => 'Potongan Lima Ribu',
            'deskripsi' => 'Potongan Rp5.000 untuk pembelian apa saja.',
            'tipe_diskon' => 'nominal',
            'nilai' => 5000,
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2027-01-31',
            'aktif' => true,
        ]);
    }
}
