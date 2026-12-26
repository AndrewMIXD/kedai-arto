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
}