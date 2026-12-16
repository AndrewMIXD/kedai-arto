<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()
                ->route('keranjang.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $items = Menu::whereIn('id', array_keys($keranjang))->get();

        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += $item->harga * $keranjang[$item->id];
        }

        $meja = collect(range(1, 7))->map(
            fn ($nomor) => 'Meja ' . $nomor
        );

        return view('pembayaran', [
            'items' => $items,
            'keranjang' => $keranjang,
            'subtotal' => $subtotal,
            'meja' => $meja,
        ]);
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'nomor_meja' => ['required', 'string', 'regex:/^Meja (1|2|3|4|5|6|7)$/'],
            'metode_bayar' => ['required', 'in:qris,kasir'],
        ]);

        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()
                ->route('keranjang.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $items = Menu::whereIn('id', array_keys($keranjang))->get();

        if ($items->count() !== count($keranjang)) {
            session()->forget('keranjang');

            return redirect()
                ->route('menu.index')
                ->with('error', 'Ada menu yang tidak lagi tersedia.');
        }

        $pesanan = DB::transaction(function () use ($data, $keranjang, $items) {
            $subtotal = 0;

            foreach ($items as $item) {
                $subtotal += $item->harga * $keranjang[$item->id];
            }

            $pesanan = Pesanan::create([
                'nomor_pesanan' => $this->buatNomorPesanan(),
                'nomor_meja' => $data['nomor_meja'],
                'metode_bayar' => $data['metode_bayar'],
                'status' => $data['metode_bayar'] === 'qris'
                    ? 'menunggu_pembayaran'
                    : 'menunggu_pembayaran',
                'subtotal' => $subtotal,
                'diskon' => 0,
                'total' => $subtotal,
                'promo_id' => null,
                'dikonfirmasi_oleh' => null,
            ]);

            foreach ($items as $item) {
                $jumlah = $keranjang[$item->id];

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $item->id,
                    'nama_menu' => $item->nama,
                    'harga_satuan' => $item->harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $item->harga * $jumlah,
                ]);
            }

            return $pesanan;
        });

        session()->forget('keranjang');

        if ($pesanan->metode_bayar === 'qris') {
            return redirect()->route('pembayaran.qris', $pesanan);
        }

        return redirect()->route('pesanan.status', $pesanan);
    }

    public function qris(Pesanan $pesanan)
    {
        abort_if(
            $pesanan->metode_bayar !== 'qris',
            404
        );

        return view('pembayaran.qris', [
            'pesanan' => $pesanan,
        ]);
    }

    public function dibayar(Request $request, Pesanan $pesanan)
    {
        abort_if(
            $pesanan->metode_bayar !== 'qris'
            || $pesanan->status !== 'menunggu_pembayaran',
            404
        );

        $pesanan->update([
            'status' => 'menunggu_konfirmasi',
        ]);

        return redirect()->route('pesanan.status', $pesanan);
    }

    private function buatNomorPesanan(): string
    {
        do {
            $nomor = 'ART-' . now()->format('His') . '-' . str_pad(
                (string) random_int(1, 999),
                3,
                '0',
                STR_PAD_LEFT
            );
        } while (Pesanan::where('nomor_pesanan', $nomor)->exists());

        return $nomor;
    }
}