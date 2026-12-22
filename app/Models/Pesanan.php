<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    // Status => label yang tampil di layar
    public const LABEL_STATUS = [
        'menunggu_pembayaran' => 'Menunggu pembayaran',
        'menunggu_konfirmasi' => 'Menunggu konfirmasi',
        'belum_diterima' => 'Belum diterima',
        'dibayar' => 'Dibayar',
        'diproses' => 'Diproses',
        'siap_diambil' => 'Siap diambil',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    // Status asal => status tujuan yang boleh
    public const ALUR = [
        'menunggu_pembayaran' => ['menunggu_konfirmasi', 'dibayar', 'dibatalkan'],
        'menunggu_konfirmasi' => ['dibayar', 'belum_diterima', 'dibatalkan'],
        'belum_diterima' => ['menunggu_konfirmasi', 'dibayar', 'dibatalkan'],
        'dibayar' => ['diproses'],
        'diproses' => ['siap_diambil'],
        'siap_diambil' => ['selesai'],
    ];

    protected $fillable = [
        'nomor_pesanan', 'nomor_meja', 'nama_pemesan', 'catatan', 'metode_bayar',
        'status', 'subtotal', 'diskon', 'total', 'promo_id', 'dikonfirmasi_oleh',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'diskon' => 'integer',
        'total' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'nomor_pesanan';
    }

    // KA-261222-007 ditampilkan sebagai #007
    public function getNomorPendekAttribute(): string
    {
        $bagian = explode('-', $this->nomor_pesanan);

        return '#' . end($bagian);
    }

    public function getRingkasanAttribute(): string
    {
        return $this->detail
            ->map(function ($item) {
                $opsi = $item->opsi ? " ({$item->opsi})" : '';

                return "{$item->jumlah}x {$item->nama_menu}{$opsi}";
            })
            ->implode(', ');
    }

    public function bisaJadi(string $statusBaru): bool
    {
        return in_array($statusBaru, self::ALUR[$this->status] ?? [], true);
    }

    public function pindahKe(string $statusBaru, array $tambahan = []): void
    {
        abort_unless($this->bisaJadi($statusBaru), 422, 'Status pesanan tidak bisa diubah.');

        $this->update(['status' => $statusBaru] + $tambahan);
    }

    // Nomor urut per hari: KA-261222-001, KA-261222-002, dst
    public static function nomorBaru(): string
    {
        $awalan = 'KA-' . now()->format('ymd') . '-';

        $terakhir = static::where('nomor_pesanan', 'like', $awalan . '%')
            ->lockForUpdate()
            ->orderByDesc('nomor_pesanan')
            ->value('nomor_pesanan');

        $urut = $terakhir ? ((int) substr($terakhir, strlen($awalan))) + 1 : 1;

        return $awalan . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    public function dikonfirmasi()
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }
}
