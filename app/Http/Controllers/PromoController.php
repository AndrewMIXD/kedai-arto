<?php

namespace App\Http\Controllers;

use App\Models\Promo;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::aktif()->get();

        return view('promo.index', compact('promos'));
    }

    public function show(Promo $promo)
    {
        $promoLainnya = Promo::aktif()
            ->where('id', '!=', $promo->id)
            ->take(2)
            ->get();

        return view('promo.show', compact('promo', 'promoLainnya'));
    }
}