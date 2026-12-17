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
            'nama' => 'Diskon Pembukaan',
            'deskripsi' => 'Diskon 10 persen untuk semua menu.',
            'tipe_diskon' => 'persen',
            'nilai' => 10,
            'potongan' => '10%',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2027-01-31',
            'aktif' => true,
            'status_aktif' => true,
        ]);

        Promo::firstOrCreate(['kode' => 'HEMAT5'], [
            'judul' => 'Potongan Lima Ribu',
            'nama' => 'Potongan Lima Ribu',
            'deskripsi' => 'Potongan Rp5.000 untuk pembelian apa saja.',
            'tipe_diskon' => 'nominal',
            'nilai' => 5000,
            'potongan' => 'Rp5.000',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2027-01-31',
            'aktif' => true,
            'status_aktif' => true,
        ]);

        Promo::updateOrCreate(
            ['slug' => 'diskon-pelajar'],
            [
                'judul' => 'Diskon Pelajar',
                'nama' => 'Diskon Pelajar',
                'tagline' => 'Kuliah capek, dompet jangan ikut capek.',
                'deskripsi' => 'Tunjukkan kartu pelajar atau mahasiswa, langsung dapat potongan.',
                'kode' => 'PELAJAR10',
                'tipe_diskon' => 'persen',
                'nilai' => 10,
                'potongan' => '10%',
                'hari_berlaku' => 'Senin-Jumat',
                'jam_mulai' => '12:30',
                'jam_selesai' => '17:00',
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2027-01-31',
                'syarat' => "Tunjukkan kartu pelajar atau KTM yang masih aktif.\nBerlaku untuk makan di tempat.\nTidak bisa digabung dengan promo lain.",
                'cara_klaim' => "Pilih menu favoritmu.\nTunjukkan kartu pelajar ke kasir.\nPotongan otomatis terpasang.",
                'aktif' => true,
                'status_aktif' => true,
            ]
        );
    }
}