<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Promo extends Model
{
    protected $table = 'promo';

    protected $fillable = [
        'judul', 'nama', 'slug', 'tagline', 'deskripsi', 'banner', 'gambar',
        'tipe_diskon', 'nilai', 'potongan', 'kode',
        'hari_berlaku', 'jam_mulai', 'jam_selesai',
        'tanggal_mulai', 'tanggal_selesai',
        'syarat', 'cara_klaim', 'aktif', 'status_aktif',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'aktif' => 'boolean',
        'status_aktif' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Promo $promo) {
            if (empty($promo->judul) && ! empty($promo->nama)) {
                $promo->judul = $promo->nama;
            }
            if (empty($promo->nama) && ! empty($promo->judul)) {
                $promo->nama = $promo->judul;
            }
            if (empty($promo->slug)) {
                $dasar = Str::slug($promo->nama ?: $promo->judul ?: 'promo');
                $slug = $dasar;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $promo->id ?? 0)->exists()) {
                    $slug = $dasar . '-' . $i++;
                }
                $promo->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeAktif(Builder $q): Builder
    {
        $hariIni = now()->toDateString();

        return $q->where(function ($w) {
            $w->where('status_aktif', true)
              ->orWhere('aktif', true);
        })
            ->where(fn ($w) => $w->whereNull('tanggal_mulai')->orWhere('tanggal_mulai', '<=', $hariIni))
            ->where(fn ($w) => $w->whereNull('tanggal_selesai')->orWhere('tanggal_selesai', '>=', $hariIni));
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }
}