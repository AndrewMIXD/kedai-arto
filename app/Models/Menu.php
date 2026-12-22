<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    // Menu yang dihapus tetap disimpan supaya riwayat pesanan tidak rusak
    use SoftDeletes;

    // Ganti kalau nama tabel di migration berbeda (misal 'menus')
    protected $table = 'menu';

    public const KATEGORI = [
        'kopi' => 'Kopi',
        'non-kopi' => 'Non-Kopi',
        'makanan' => 'Makanan',
        'snack' => 'Snack',
    ];

    public const SUB_GRUP = [
        'kopi' => ['Americano', 'Kopsu', 'Latte dan lainnya'],
        'non-kopi' => ['Segar', 'Susu dan Soda', 'Cokelat dan Matcha'],
        'makanan' => ['Nasi', 'Mie'],
        'snack' => ['Gorengan', 'Roti Bakar', 'Lainnya'],
    ];

    protected $fillable = [
        'nama', 'slug', 'kategori', 'sub_grup', 'deskripsi',
        'harga', 'foto', 'label', 'catatan_kartu', 'opsi', 'tersedia', 'urutan',
    ];

    protected $casts = [
        'harga'    => 'integer',
        'tersedia' => 'boolean',
        'opsi'     => 'array',
    ];

    // Di view: $menu->harga_rp -> "Rp 23.000"
    public function getHargaRpAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Di view: $menu->foto_url -> alamat foto, atau null
    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        if (str_starts_with($this->foto, 'http')) {
            return $this->foto;
        }

        // Foto bawaan dan hasil upload ada di folder public
        if (str_starts_with($this->foto, 'images/') || str_starts_with($this->foto, 'uploads/')) {
            return asset($this->foto);
        }

        return asset('storage/' . $this->foto);
    }

    // Label di database bisa macam-macam, di kartu cuma ada "New!" dan "Best"
    public function getLabelKartuAttribute(): ?string
    {
        return match (strtolower((string) $this->label)) {
            'new!', 'new', 'baru' => 'New!',
            'best', 'best seller', 'favorit' => 'Best',
            default => null,
        };
    }

    // Teks kecil di pojok foto
    public function getTagKartuAttribute(): ?string
    {
        return $this->catatan_kartu ?: $this->sub_grup;
    }

    // Daftar grup opsi, contoh: [['nama' => 'Rasa', 'wajib' => true, 'pilihan' => [...]]]
    public function grupOpsi(): array
    {
        return $this->opsi ?: [];
    }

    // Menu::tersedia()->get()
    public function scopeTersedia($query)
    {
        return $query->where('tersedia', true);
    }
}
