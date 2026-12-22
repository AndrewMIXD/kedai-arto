<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function status(Pesanan $pesanan)
    {
        // Cuma pemesan (dari browser yang sama) atau admin yang boleh lihat
        abort_unless(
            in_array($pesanan->nomor_pesanan, session('pesananku', []))
                || Auth::user()?->role === 'admin',
            404
        );

        return view('pesanan.status', [
            'pesanan' => $pesanan->load('detail'),
        ]);
    }

    public function adminIndex(Request $request)
    {
        $metode = $request->query('metode');

        $aktif = Pesanan::with('detail')
            ->whereNot('status', 'selesai')
            ->latest('id')
            ->get();

        $tampil = in_array($metode, ['qris', 'kasir'])
            ? $aktif->where('metode_bayar', $metode)
            : $aktif;

        return view('admin.pesanan', [
            'kolom' => [
                'menunggu' => [
                    'judul' => 'Menunggu konfirmasi',
                    'ikon' => 'hourglass',
                    'pesanan' => $tampil->whereIn('status', ['menunggu_pembayaran', 'menunggu_konfirmasi', 'belum_diterima']),
                ],
                'dibayar' => ['judul' => 'Dibayar', 'ikon' => 'check-circle-garis', 'pesanan' => $tampil->where('status', 'dibayar')],
                'diproses' => ['judul' => 'Diproses', 'ikon' => 'cooking-pot', 'pesanan' => $tampil->where('status', 'diproses')],
                'siap' => ['judul' => 'Siap diambil', 'ikon' => 'shopping-bag', 'pesanan' => $tampil->where('status', 'siap_diambil')],
            ],
            'metode' => $metode,
            'jumlah' => [
                'semua' => $aktif->count(),
                'qris' => $aktif->where('metode_bayar', 'qris')->count(),
                'kasir' => $aktif->where('metode_bayar', 'kasir')->count(),
            ],
        ]);
    }

    public function konfirmasi(Pesanan $pesanan)
    {
        $pesanan->pindahKe('dibayar', ['dikonfirmasi_oleh' => Auth::id()]);

        return back();
    }

    public function tolak(Pesanan $pesanan)
    {
        $pesanan->pindahKe('belum_diterima');

        return back();
    }

    public function diproses(Pesanan $pesanan)
    {
        $pesanan->pindahKe('diproses');

        return back();
    }

    public function siap(Pesanan $pesanan)
    {
        $pesanan->pindahKe('siap_diambil');

        return back();
    }

    public function selesai(Pesanan $pesanan)
    {
        $pesanan->pindahKe('selesai');

        return back();
    }
}
