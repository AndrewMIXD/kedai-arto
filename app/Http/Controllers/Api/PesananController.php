<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class PesananController extends Controller
{
    // GET /api/pesanan/KA-261222-001 : status pesanan, tanpa data pribadi pemesan
    public function show(Pesanan $pesanan)
    {
        return response()->json([
            'data' => [
                'nomor_pesanan' => $pesanan->nomor_pesanan,
                'nomor_meja' => $pesanan->nomor_meja,
                'status' => $pesanan->status,
                'status_label' => Pesanan::LABEL_STATUS[$pesanan->status] ?? $pesanan->status,
                'total' => $pesanan->total,
            ],
        ]);
    }
}
