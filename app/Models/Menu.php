<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    // Ganti kalau nama tabel di migration berbeda (misal 'menus')
    protected $table = 'menu';

    protected $fillable = [
        'nama', 'slug', 'kategori', 'deskripsi',
        'harga', 'foto', 'label', 'tersedia',
    ];

    protected $casts = [
        'harga'    => 'integer',
        'tersedia' => 'boolean',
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

        return str_starts_with($this->foto, 'http')
            ? $this->foto
            : asset('storage/' . $this->foto);
    }

    // Menu::tersedia()->get()
    public function scopeTersedia($query)
    {
        return $query->where('tersedia', true);
    }
   
}