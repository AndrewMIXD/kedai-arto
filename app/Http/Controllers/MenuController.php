<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::where('tersedia', true)->get();

        return view('menu.index', compact('menu'));
    }
}