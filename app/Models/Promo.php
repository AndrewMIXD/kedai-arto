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
        'min_belanja', 'batas_pemakaian', 'tampil_publik',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'aktif' => 'boolean',
        'status_aktif' => 'boolean',
        'tampil_publik' => 'boolean',
        'min_belanja' => 'integer',
        'batas_pemakaian' => 'integer',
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

    // Berapa kali kode sudah dipakai (pesanan batal tidak dihitung)
    public function dipakai(): int
    {
        return $this->pesanan()->where('status', '!=', 'dibatalkan')->count();
    }

    public function kedaluwarsa(): bool
    {
        return $this->tanggal_selesai !== null && $this->tanggal_selesai->lt(today());
    }

    // null kalau kode boleh dipakai, kalau tidak isinya alasan penolakan
    public function alasanDitolak(int $subtotal): ?string
    {
        $tidakBerlaku = 'Kode tidak ditemukan atau sudah kedaluwarsa';

        if (! $this->aktif || $this->kedaluwarsa()) {
            return $tidakBerlaku;
        }

        if ($this->tanggal_mulai && $this->tanggal_mulai->gt(today())) {
            return $tidakBerlaku;
        }

        if ($this->jam_mulai && $this->jam_selesai) {
            // Jam bisa tersimpan sebagai 12.30 atau 12:30
            $mulai = substr(str_replace('.', ':', $this->jam_mulai), 0, 5);
            $selesai = substr(str_replace('.', ':', $this->jam_selesai), 0, 5);
            $sekarang = now()->format('H:i');

            if ($sekarang < $mulai || $sekarang > $selesai) {
                return "Kode ini cuma berlaku jam {$mulai} sampai {$selesai}";
            }
        }

        if ($this->min_belanja && $subtotal < $this->min_belanja) {
            return 'Minimal belanja Rp ' . number_format($this->min_belanja, 0, ',', '.') . ' untuk kode ini';
        }

        if ($this->batas_pemakaian && $this->dipakai() >= $this->batas_pemakaian) {
            return 'Kuota kode ini sudah habis';
        }

        return null;
    }

    // Teks untuk label di daftar admin: "Diskon 10%" / "Potongan Rp 5.000"
    public function getLabelPotonganAttribute(): string
    {
        return $this->tipe_diskon === 'persen'
            ? 'Diskon ' . (float) $this->nilai . '%'
            : 'Potongan Rp ' . number_format((float) $this->nilai, 0, ',', '.');
    }

    // "1 - 31 Des 2026"
    public function getPeriodeAttribute(): string
    {
        $mulai = $this->tanggal_mulai?->locale('id');
        $selesai = $this->tanggal_selesai?->locale('id');

        if (! $mulai || ! $selesai) {
            return 'Tanpa batas tanggal';
        }

        $awal = match (true) {
            $mulai->format('Y-m') === $selesai->format('Y-m') => $mulai->format('j'),
            $mulai->year === $selesai->year => $mulai->translatedFormat('j M'),
            default => $mulai->translatedFormat('j M Y'),
        };

        return $awal . ' - ' . $selesai->translatedFormat('j M Y');
    }

    public function hitungDiskon(int $subtotal): int
    {
        $diskon = $this->tipe_diskon === 'persen'
            ? (int) floor($subtotal * min((float) $this->nilai, 100) / 100)
            : (int) $this->nilai;

        return min($diskon, $subtotal);
    }
}
