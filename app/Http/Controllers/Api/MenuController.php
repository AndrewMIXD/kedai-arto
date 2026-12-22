<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // GET /api/menu?kategori=kopi
    public function index(Request $request)
    {
        $menu = Menu::query()
            ->when($request->query('kategori'), fn ($q, $kategori) => $q->where('kategori', $kategori))
            ->orderBy('nama')
            ->get()
            ->map(fn (Menu $m) => [
                'id' => $m->id,
                'nama' => $m->nama,
                'kategori' => $m->kategori,
                'sub_grup' => $m->sub_grup,
                'harga' => $m->harga,
                'tersedia' => $m->tersedia,
                'foto' => $m->foto_url,
                'opsi' => $m->grupOpsi(),
            ]);

        return response()->json(['data' => $menu]);
    }
}
