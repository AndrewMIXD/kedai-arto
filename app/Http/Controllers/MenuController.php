<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $kategori = strtolower((string) $request->query('kategori', 'semua'));
        $cari = trim((string) $request->query('q', ''));

        $menus = Menu::query()
            ->tersedia()
            ->when(in_array($kategori, ['kopi', 'non-kopi', 'makanan', 'snack'], true), function ($query) use ($kategori) {
                $query->whereRaw('LOWER(kategori) = ?', [$kategori]);
            })
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('nama', 'like', '%' . $cari . '%')
                        ->orWhere('deskripsi', 'like', '%' . $cari . '%');
                });
            })
            ->orderBy('nama')
            ->get();

        return view('menu.index', compact('menus', 'kategori', 'cari'));
    }

    public function show(Menu $menu)
    {
        $serupa = Menu::query()
            ->tersedia()
            ->where('kategori', $menu->kategori)
            ->where('id', '!=', $menu->id)
            ->orderBy('nama')
            ->take(3)
            ->get();

        return view('menu.show', compact('menu', 'serupa'));
    }
}