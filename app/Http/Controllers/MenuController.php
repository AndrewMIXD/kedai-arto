<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));

        $menu = Menu::where('tersedia', true)
            ->when($cari !== '', fn ($query) => $query->where('nama', 'like', '%' . $cari . '%'))
            ->orderBy('id')
            ->get();

        $keranjang = session('keranjang', []);
        $itemKeranjang = Menu::whereIn('id', array_keys($keranjang))->get();

        $totalKeranjang = 0;
        foreach ($itemKeranjang as $item) {
            $totalKeranjang += $item->harga * $keranjang[$item->id];
        }

        return view('menu.index', compact(
            'menu',
            'cari',
            'keranjang',
            'itemKeranjang',
            'totalKeranjang'
        ));
    }
}
