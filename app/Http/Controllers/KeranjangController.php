<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);
        $items = Menu::whereIn('id', array_keys($keranjang))->get();

        $total = 0;
        foreach ($items as $menu) {
            $total += $menu->harga * $keranjang[$menu->id];
        }

        return view('keranjang', compact('items', 'keranjang', 'total'));
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'menu_id' => 'required|exists:menu,id',
            'jumlah' => 'required|integer|min:1|max:99',
        ]);

        $keranjang = session('keranjang', []);
        $id = $data['menu_id'];
        $keranjang[$id] = ($keranjang[$id] ?? 0) + $data['jumlah'];
        session(['keranjang' => $keranjang]);

        return redirect()->back(fallback: route('keranjang.index'));
    }

    public function kurangi(Request $request)
    {
        $data = $request->validate([
            'menu_id' => 'required|integer|exists:menu,id',
        ]);

        $keranjang = session('keranjang', []);
        $id = (int) $data['menu_id'];

        if (isset($keranjang[$id])) {
            $jumlah = (int) $keranjang[$id] - 1;

            if ($jumlah > 0) {
                $keranjang[$id] = $jumlah;
            } else {
                unset($keranjang[$id]);
            }

            session(['keranjang' => $keranjang]);
        }

        return redirect()->back(fallback: route('keranjang.index'));
    }

    public function hapus($id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);
        session(['keranjang' => $keranjang]);

        return redirect()->route('keranjang.index');
    }
}