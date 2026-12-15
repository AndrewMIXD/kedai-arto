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
}