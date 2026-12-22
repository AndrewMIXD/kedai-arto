<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MejaController extends Controller
{
    // Customer memilih meja dari dropdown di header
    public function pilih(Request $request)
    {
        $data = $request->validate([
            'meja' => ['required', 'string', Rule::exists(Meja::class, 'nama_meja')],
        ]);

        session(['meja' => $data['meja']]);

        return back();
    }
}
