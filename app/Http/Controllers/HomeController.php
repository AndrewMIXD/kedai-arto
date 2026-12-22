<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Support\Keranjang;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $menus = $this->menuCustomer();
        $items = Keranjang::isi();

        return view('beranda', [
            'perKategori' => $menus->groupBy('kategori'),
            'jumlahPerMenu' => $items->groupBy('menu.id')->map->sum('jumlah'),
            'items' => $items,
            'total' => $items->sum('subtotal'),
        ]);
    }

    public function cari(Request $request)
    {
        return view('cari', [
            'menus' => $this->menuCustomer(),
            'kata' => trim((string) $request->query('q', '')),
            'jumlahPerMenu' => Keranjang::isi()->groupBy('menu.id')->map->sum('jumlah'),
        ]);
    }

    // Yang tampil di halaman customer: stok tersedia dan sudah punya sub-grup
    private function menuCustomer()
    {
        return Menu::tersedia()
            ->whereNotNull('sub_grup')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();
    }
}
