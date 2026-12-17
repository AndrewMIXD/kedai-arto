<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    private const KATEGORI = [
        'kopi',
        'non-kopi',
        'makanan',
        'snack',
    ];

    public function index(Request $request)
    {
        $kategoriAktif = strtolower((string) $request->query('kategori', 'semua'));
        $cari = trim((string) $request->query('q', ''));

        $menus = Menu::query()
            ->when(in_array($kategoriAktif, self::KATEGORI, true), function ($query) use ($kategoriAktif) {
                $query->whereRaw('LOWER(kategori) = ?', [$kategoriAktif]);
            })
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('nama', 'like', '%' . $cari . '%')
                        ->orWhere('deskripsi', 'like', '%' . $cari . '%');
                });
            })
            ->orderBy('nama')
            ->get();

        $kategoriList = self::KATEGORI;

        return view('admin.index', compact('menus', 'kategoriList', 'kategoriAktif', 'cari'));
    }

    public function create()
    {
        $kategoriList = self::KATEGORI;

        return view('admin.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'in:kopi,non-kopi,makanan,snack'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'label' => ['nullable', 'in:none,New!,Best'],
            'tersedia' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->buatSlugUnik($data['nama']);
        $data['label'] = ($data['label'] ?? 'none') === 'none' ? null : $data['label'];
        $data['tersedia'] = $request->boolean('tersedia', true);

        Menu::create($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('status', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $kategoriList = self::KATEGORI;

        return view('admin.edit', compact('menu', 'kategoriList'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'in:kopi,non-kopi,makanan,snack'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'label' => ['nullable', 'in:none,New!,Best'],
            'tersedia' => ['nullable', 'boolean'],
        ]);

        if ($menu->nama !== $data['nama'] || empty($menu->slug)) {
            $data['slug'] = $this->buatSlugUnik($data['nama'], $menu->id);
        }

        $data['label'] = ($data['label'] ?? 'none') === 'none' ? null : $data['label'];
        $data['tersedia'] = $request->boolean('tersedia');

        $menu->update($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('status', 'Menu berhasil diperbarui.');
    }

    public function toggleTersedia(int $id)
    {
        $menu = Menu::findOrFail($id);

        $menu->update([
            'tersedia' => ! $menu->tersedia,
        ]);

        return redirect()
            ->route('admin.menu.index')
            ->with('status', 'Status stok ' . $menu->nama . ' diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()
            ->route('admin.menu.index')
            ->with('status', 'Menu berhasil dihapus.');
    }

    private function buatSlugUnik(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama) ?: 'menu';
        $slug = $dasar;
        $counter = 2;

        while (
            Menu::where('slug', $slug)
                ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
                ->exists()
        ) {
            $slug = $dasar . '-' . $counter++;
        }

        return $slug;
    }
}