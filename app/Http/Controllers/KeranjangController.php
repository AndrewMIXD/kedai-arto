<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Support\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::isi();

        return view('keranjang', [
            'items' => $items,
            'total' => $items->sum('subtotal'),
        ]);
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'menu_id' => 'required|integer',
            'jumlah' => 'nullable|integer|min:1|max:99',
            'opsi' => 'nullable|array',
            'opsi.*' => 'nullable|string|max:60',
            'catatan' => 'nullable|string|max:120',
        ]);

        $menu = Menu::tersedia()->find($data['menu_id']);

        if (! $menu) {
            return back()->with('toast', 'Maaf, menu ini lagi habis');
        }

        $opsi = $this->opsiSah($menu, array_filter($data['opsi'] ?? []));

        Keranjang::tambah($menu, $data['jumlah'] ?? 1, $opsi, $data['catatan'] ?? null);

        return back()->with('toast', 'Ditambahkan ke keranjang');
    }

    // Tombol + dan - (selisih 1 atau -1)
    public function ubah(Request $request, string $kunci)
    {
        $data = $request->validate(['selisih' => 'required|integer|in:-1,1']);

        Keranjang::ubah($kunci, (int) $data['selisih']);

        return back();
    }

    // Tombol - di kartu menu: kurangi baris terakhir milik menu tersebut
    public function kurangiMenu(Request $request)
    {
        $data = $request->validate(['menu_id' => 'required|integer']);

        $baris = Keranjang::isi()->last(fn ($item) => $item->menu->id === (int) $data['menu_id']);

        if ($baris) {
            Keranjang::ubah($baris->kunci, -1);
        }

        return back();
    }

    public function hapus(string $kunci)
    {
        Keranjang::hapus($kunci);

        return back();
    }

    public function kosongkan()
    {
        Keranjang::kosongkan();

        return back();
    }

    // Simpan nama pemesan dan catatan, lalu lanjut ke pembayaran
    public function lanjut(Request $request)
    {
        $data = $request->validate([
            'nama_pemesan' => 'required|string|max:60',
            'catatan' => 'nullable|string|max:255',
        ], [
            'nama_pemesan.required' => 'Isi nama pemesan dulu ya, biar gampang dipanggil.',
        ]);

        session(['pemesan' => $data]);

        if (! session('meja')) {
            return back()->with('toast', 'Pilih mejamu dulu di bagian atas');
        }

        return redirect()->route('pembayaran.index');
    }

    // Pilihan yang dikirim browser dicocokkan dengan opsi di database
    private function opsiSah(Menu $menu, array $dipilih): array
    {
        $sah = [];

        foreach ($menu->grupOpsi() as $grup) {
            $cocok = array_values(array_intersect(array_column($grup['pilihan'], 'nama'), $dipilih));

            if ($grup['wajib'] && count($cocok) !== 1) {
                throw ValidationException::withMessages([
                    'opsi' => 'Pilih ' . strtolower($grup['nama']) . ' dulu ya.',
                ]);
            }

            array_push($sah, ...$cocok);
        }

        return $sah;
    }
}
