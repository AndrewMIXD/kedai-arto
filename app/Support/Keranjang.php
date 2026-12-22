<?php

namespace App\Support;

use App\Models\Menu;
use Illuminate\Support\Collection;

// Isi keranjang disimpan di session, satu baris per kombinasi menu + opsi + catatan
class Keranjang
{
    private const KUNCI = 'keranjang_pos';

    public static function mentah(): array
    {
        return session(self::KUNCI, []);
    }

    private static function simpan(array $baris): void
    {
        session([self::KUNCI => $baris]);
    }

    public static function tambah(Menu $menu, int $jumlah, array $opsi = [], ?string $catatan = null): void
    {
        $catatan = trim((string) $catatan);
        $kunci = substr(md5($menu->id . '|' . implode(',', $opsi) . '|' . $catatan), 0, 12);

        $baris = self::mentah();
        $lama = $baris[$kunci]['jumlah'] ?? 0;

        $baris[$kunci] = [
            'menu_id' => $menu->id,
            'jumlah' => min($lama + $jumlah, 99),
            'opsi' => $opsi,
            'catatan' => $catatan,
        ];

        self::simpan($baris);
    }

    public static function ubah(string $kunci, int $selisih): void
    {
        $baris = self::mentah();

        if (! isset($baris[$kunci])) {
            return;
        }

        $baris[$kunci]['jumlah'] = min($baris[$kunci]['jumlah'] + $selisih, 99);

        if ($baris[$kunci]['jumlah'] < 1) {
            unset($baris[$kunci]);
        }

        self::simpan($baris);
    }

    public static function hapus(string $kunci): void
    {
        $baris = self::mentah();
        unset($baris[$kunci]);
        self::simpan($baris);
    }

    public static function kosongkan(): void
    {
        session()->forget([self::KUNCI, 'kode_promo']);
    }

    // Harga selalu dihitung ulang dari database, bukan dari kiriman browser
    public static function isi(): Collection
    {
        $baris = self::mentah();
        $menu = Menu::whereIn('id', array_column($baris, 'menu_id'))->get()->keyBy('id');

        return collect($baris)
            ->filter(fn ($b) => $menu->has($b['menu_id']))
            ->map(function ($b, $kunci) use ($menu) {
                $m = $menu[$b['menu_id']];
                $harga = $m->harga + self::tambahanHarga($m, $b['opsi']);

                return (object) [
                    'kunci' => $kunci,
                    'menu' => $m,
                    'jumlah' => $b['jumlah'],
                    'opsi' => $b['opsi'],
                    'catatan' => $b['catatan'],
                    'harga_satuan' => $harga,
                    'subtotal' => $harga * $b['jumlah'],
                ];
            })
            ->values();
    }

    public static function tambahanHarga(Menu $menu, array $dipilih): int
    {
        $total = 0;

        foreach ($menu->grupOpsi() as $grup) {
            foreach ($grup['pilihan'] as $pilihan) {
                if (in_array($pilihan['nama'], $dipilih, true)) {
                    $total += (int) $pilihan['harga'];
                }
            }
        }

        return $total;
    }
}
