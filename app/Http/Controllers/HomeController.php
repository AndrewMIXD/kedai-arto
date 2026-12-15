<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        $menu = Menu::where('tersedia', true)->take(4)->get();

        return view('beranda', compact('menu'));
    }
}