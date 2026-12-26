<?php

namespace App\Http\Controllers;

use App\Models\Masukan;
use Illuminate\Http\Request;

class MasukanController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'nullable|string|max:100',
            'rating' => 'required|integer|between:1,5',
            'isi'    => 'required|string|max:2000',
        ]);

        Masukan::create($data);

        return redirect('/masukan/terima-kasih');
    }
}