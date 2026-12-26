<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Masukan;

class MasukanController extends Controller
{
    public function index()
    {
        $daftarMasukan = Masukan::latest()->paginate(10);

        return view('admin.masukan', compact('daftarMasukan'));
    }
        public function selesai(Masukan $masukan)
    {
        $masukan->update([
            'status' => 'selesai',
            'ditangani_oleh' => auth()->id(),
        ]);

        return back();
    }
    public function destroy(Masukan $masukan)
    {
        $masukan->delete();

        return back();
    }
}