<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\Promo;
use App\Support\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index()
    {
        $items = Keranjang::isi();

        if ($items->isEmpty()) {
            return redirect()->route('keranjang.index');
        }

        if (! session('pemesan') || ! session('meja')) {
            return redirect()->route('keranjang.index')->with('toast', 'Lengkapi nama dan meja dulu ya');
        }

        $subtotal = $items->sum('subtotal');
        [$promo, $pesanPromo] = $this->promoAktif($subtotal);
        $diskon = $promo?->hitungDiskon($subtotal) ?? 0;

        return view('pembayaran', [
            'items' => $items,
            'subtotal' => $subtotal,
            'promo' => $promo,
            'pesanPromo' => $pesanPromo,
            'diskon' => $diskon,
            'total' => $subtotal - $diskon,
        ]);
    }

    public function pakaiPromo(Request $request)
    {
        $data = $request->validate(['kode' => 'required|string|max:40']);
        $kode = strtoupper(trim($data['kode']));

        $promo = Promo::where('kode', $kode)->first();
        $alasan = $promo
            ? $promo->alasanDitolak(Keranjang::isi()->sum('subtotal'))
            : 'Kode tidak ditemukan atau sudah kedaluwarsa';

        if ($alasan) {
            session()->forget('kode_promo');

            return back()->with(['promo_gagal' => $alasan, 'promo_ketik' => $kode]);
        }

        session(['kode_promo' => $promo->kode]);

        return back();
    }

    public function hapusPromo()
    {
        session()->forget('kode_promo');

        return back();
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'metode_bayar' => ['required', 'in:qris,kasir'],
        ]);

        $items = Keranjang::isi();
        $pemesan = session('pemesan');
        $meja = session('meja');

        if ($items->isEmpty() || ! $pemesan || ! $meja) {
            return redirect()->route('keranjang.index');
        }

        // Ada menu yang habis atau dihapus setelah masuk keranjang
        $habis = $items->filter(fn ($item) => ! $item->menu->tersedia);

        if ($habis->isNotEmpty() || $items->count() !== count(Keranjang::mentah())) {
            $habis->each(fn ($item) => Keranjang::hapus($item->kunci));

            return redirect()
                ->route('keranjang.index')
                ->with('toast', 'Ada menu yang baru saja habis, cek keranjangmu lagi');
        }

        $pesanan = DB::transaction(function () use ($data, $items, $pemesan, $meja) {
            $subtotal = $items->sum('subtotal');
            [$promo] = $this->promoAktif($subtotal, kunci: true);
            $diskon = $promo?->hitungDiskon($subtotal) ?? 0;

            $pesanan = Pesanan::create([
                'nomor_pesanan' => Pesanan::nomorBaru(),
                'nomor_meja' => $meja,
                'nama_pemesan' => $pemesan['nama_pemesan'],
                'catatan' => $pemesan['catatan'] ?? null,
                'metode_bayar' => $data['metode_bayar'],
                'status' => 'menunggu_pembayaran',
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'total' => $subtotal - $diskon,
                'promo_id' => $promo?->id,
            ]);

            foreach ($items as $item) {
                $pesanan->detail()->create([
                    'menu_id' => $item->menu->id,
                    'nama_menu' => $item->menu->nama,
                    'harga_satuan' => $item->harga_satuan,
                    'jumlah' => $item->jumlah,
                    'subtotal' => $item->subtotal,
                    'opsi' => implode(', ', $item->opsi) ?: null,
                    'catatan' => $item->catatan ?: null,
                ]);
            }

            return $pesanan;
        });

        Keranjang::kosongkan();
        session()->push('pesananku', $pesanan->nomor_pesanan);

        return $pesanan->metode_bayar === 'qris'
            ? redirect()->route('pembayaran.qris', $pesanan)
            : redirect()->route('pesanan.status', $pesanan);
    }

    public function qris(Pesanan $pesanan)
    {
        $this->pastikanMilikSaya($pesanan);
        abort_if($pesanan->metode_bayar !== 'qris', 404);

        if (! in_array($pesanan->status, ['menunggu_pembayaran', 'belum_diterima'])) {
            return redirect()->route('pesanan.status', $pesanan);
        }

        return view('pembayaran.qris', [
            'pesanan' => $pesanan->load('detail'),
            'gambarQris' => Pengaturan::where('kunci', 'qris_gambar')->value('nilai'),
            'namaMerchant' => Pengaturan::where('kunci', 'nama_merchant')->value('nilai') ?: 'Kedai Arto Purwokerto',
        ]);
    }

    // Tombol "Saya Sudah Bayar"
    public function dibayar(Pesanan $pesanan)
    {
        $this->pastikanMilikSaya($pesanan);
        abort_if($pesanan->metode_bayar !== 'qris', 404);

        $pesanan->pindahKe('menunggu_konfirmasi');

        return redirect()->route('pesanan.status', $pesanan);
    }

    // Tombol "Ganti Metode" di halaman QRIS: pindah jadi bayar di kasir
    public function gantiMetode(Pesanan $pesanan)
    {
        $this->pastikanMilikSaya($pesanan);
        abort_unless(in_array($pesanan->status, ['menunggu_pembayaran', 'belum_diterima']), 422);

        $pesanan->update(['metode_bayar' => 'kasir', 'status' => 'menunggu_pembayaran']);

        return redirect()
            ->route('pesanan.status', $pesanan)
            ->with('toast', 'Metode diganti ke bayar di kasir');
    }

    // Kode promo di session dicek ulang setiap kali dipakai
    private function promoAktif(int $subtotal, bool $kunci = false): array
    {
        $kode = session('kode_promo');

        if (! $kode) {
            return [null, null];
        }

        $promo = Promo::where('kode', $kode)->when($kunci, fn ($q) => $q->lockForUpdate())->first();
        $alasan = $promo ? $promo->alasanDitolak($subtotal) : 'Kode tidak ditemukan atau sudah kedaluwarsa';

        return $alasan ? [null, $alasan] : [$promo, null];
    }

    private function pastikanMilikSaya(Pesanan $pesanan): void
    {
        abort_unless(in_array($pesanan->nomor_pesanan, session('pesananku', [])), 404);
    }
}
