<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function status(Pesanan $pesanan)
    {
        $pesanan->load('detail');

        return view('pesanan.status', [
            'pesanan' => $pesanan,
        ]);
    }

    public function adminIndex()
    {
        abort_unless(
            in_array(Auth::user()->role, ['admin', 'kasir']),
            403
        );

        $pesanan = Pesanan::with('detail')
            ->latest()
            ->get();

        return view('admin.pesanan', [
            'pesanan' => $pesanan,
        ]);
    }

    public function konfirmasi(Pesanan $pesanan)
    {
        $this->pastikanAdminKasir();

        abort_unless(
            in_array($pesanan->status, [
                'menunggu_pembayaran',
                'menunggu_konfirmasi',
            ]),
            422
        );

        $pesanan->update([
            'status' => 'dibayar',
            'dikonfirmasi_oleh' => Auth::id(),
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function diproses(Pesanan $pesanan)
    {
        $this->pastikanAdminKasir();

        abort_unless(
            $pesanan->status === 'dibayar',
            422
        );

        $pesanan->update([
            'status' => 'diproses',
        ]);

        return back()->with('success', 'Pesanan sedang diproses.');
    }

    public function siap(Pesanan $pesanan)
    {
        $this->pastikanAdminKasir();

        abort_unless(
            $pesanan->status === 'diproses',
            422
        );

        $pesanan->update([
            'status' => 'siap_diambil',
        ]);

        return back()->with('success', 'Pesanan siap diambil.');
    }

    private function pastikanAdminKasir(): void
    {
        abort_unless(
            in_array(Auth::user()->role, ['admin', 'kasir']),
            403
        );
    }
}