<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $table = 'promo';

    protected $fillable = [
        'judul', 'deskripsi', 'banner', 'tipe_diskon', 'nilai',
        'kode', 'tanggal_mulai', 'tanggal_selesai', 'aktif',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'aktif' => 'boolean',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }
}
