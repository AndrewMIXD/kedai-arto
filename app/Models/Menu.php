<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';

    protected $fillable = [
        'nama', 'deskripsi', 'kategori', 'harga', 'foto', 'tersedia',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'tersedia' => 'boolean',
    ];

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
