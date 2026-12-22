<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class QrisController extends Controller
{
    // Admin mengganti gambar QRIS yang dilihat customer
    public function simpan(Request $request)
    {
        $request->validate([
            'qris' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'qris.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
        ]);

        $file = $request->file('qris');
        $lama = Pengaturan::where('kunci', 'qris_gambar')->value('nilai');
        $nama = 'qris-' . time() . '.' . $file->extension();
        $namaAsli = $file->getClientOriginalName();

        $file->move(public_path('uploads/qris'), $nama);

        Pengaturan::updateOrCreate(['kunci' => 'qris_gambar'], ['nilai' => 'uploads/qris/' . $nama]);
        Pengaturan::updateOrCreate(['kunci' => 'qris_nama'], ['nilai' => $namaAsli]);

        if ($lama && str_starts_with($lama, 'uploads/')) {
            File::delete(public_path($lama));
        }

        return back()->with('toast', 'Gambar QRIS diganti');
    }
}
