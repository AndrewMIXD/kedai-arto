<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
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

        $menus = Menu::query()
            ->when(in_array($kategoriAktif, self::KATEGORI, true), function ($query) use ($kategoriAktif) {
                $query->whereRaw('LOWER(kategori) = ?', [$kategoriAktif]);
            })
            ->orderByRaw("CASE LOWER(kategori) WHEN 'kopi' THEN 1 WHEN 'non-kopi' THEN 2 WHEN 'makanan' THEN 3 WHEN 'snack' THEN 4 ELSE 5 END")
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('admin.index', [
            'menus' => $menus,
            'kategoriAktif' => $kategoriAktif,
            'edit' => $request->integer('edit'),
            'tambah' => $request->boolean('tambah'),
            'qris' => Pengaturan::where('kunci', 'qris_gambar')->value('nilai'),
            'qrisNama' => Pengaturan::where('kunci', 'qris_nama')->value('nilai'),
        ]);
    }

    // Form tambah dan edit tampil sebagai modal di halaman daftar
    public function create()
    {
        return redirect()->route('admin.menu.index', ['tambah' => 1]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $data['slug'] = $this->buatSlugUnik($data['nama']);
        $data['tersedia'] = $request->boolean('tersedia');

        Menu::create($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('toast', 'Menu berhasil ditambahkan');
    }

    public function edit(Menu $menu)
    {
        return redirect()->route('admin.menu.index', ['edit' => $menu->id]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validasi($request, $menu);

        if ($menu->nama !== $data['nama'] || empty($menu->slug)) {
            $data['slug'] = $this->buatSlugUnik($data['nama'], $menu->id);
        }

        $data['tersedia'] = $request->boolean('tersedia');

        $menu->update($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('toast', 'Menu berhasil diperbarui');
    }

    public function toggleTersedia(int $id)
    {
        $menu = Menu::findOrFail($id);

        $menu->update([
            'tersedia' => ! $menu->tersedia,
        ]);

        return back()->with('toast', 'Status stok ' . $menu->nama . ' diperbarui');
    }

    public function destroy(Menu $menu)
    {
        // Soft delete: riwayat pesanan yang memakai menu ini tetap aman
        $menu->delete();

        return redirect()
            ->route('admin.menu.index')
            ->with('toast', 'Menu berhasil dihapus');
    }

    private function validasi(Request $request, ?Menu $menu = null): array
    {
        // Harga boleh diketik "16.000", titiknya dibuang dulu
        $request->merge(['harga' => preg_replace('/\D/', '', (string) $request->input('harga'))]);

        $kategori = (string) $request->input('kategori');

        // Kategori lama di luar empat ini (misal bakso) tetap boleh disimpan
        $pilihanKategori = array_filter([...self::KATEGORI, $menu?->kategori]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'in:' . implode(',', $pilihanKategori)],
            'sub_grup' => ['nullable', 'in:' . implode(',', Menu::SUB_GRUP[$kategori] ?? [])],
            'harga' => ['required', 'integer', 'min:0', 'max:10000000'],
            'catatan_kartu' => ['nullable', 'string', 'max:60'],
            'deskripsi' => ['nullable', 'string'],
            'label' => ['nullable', 'in:none,New!,Best'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'opsi' => ['nullable', 'array'],
            'opsi.*.nama' => ['nullable', 'string', 'max:40'],
            'opsi.*.wajib' => ['nullable', 'boolean'],
            'opsi.*.pilihan.*.nama' => ['nullable', 'string', 'max:40'],
            'opsi.*.pilihan.*.harga' => ['nullable', 'string', 'max:20'],
        ], [
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data['label'] = ($data['label'] ?? 'none') === 'none' ? null : $data['label'];
        $data['opsi'] = $this->rapikanOpsi($data['opsi'] ?? []);

        if (! array_key_exists('deskripsi', $data)) {
            unset($data['deskripsi']);
        }

        unset($data['foto']);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama = Str::slug($data['nama']) . '-' . time() . '.' . $file->extension();
            $file->move(public_path('uploads/menu'), $nama);
            $data['foto'] = 'uploads/menu/' . $nama;

            if ($menu && str_starts_with((string) $menu->foto, 'uploads/')) {
                File::delete(public_path($menu->foto));
            }
        }

        return $data;
    }

    // Buang grup dan pilihan yang kosong, ubah "+Rp 2.000" jadi 2000
    private function rapikanOpsi(array $opsi): ?array
    {
        $hasil = [];

        foreach ($opsi as $grup) {
            $pilihan = [];

            foreach ($grup['pilihan'] ?? [] as $p) {
                if (filled($p['nama'] ?? null)) {
                    $pilihan[] = [
                        'nama' => trim(str_replace(',', ' ', $p['nama'])),
                        'harga' => (int) preg_replace('/\D/', '', (string) ($p['harga'] ?? '')),
                    ];
                }
            }

            if (filled($grup['nama'] ?? null) && $pilihan) {
                $hasil[] = [
                    'nama' => trim($grup['nama']),
                    'wajib' => (bool) ($grup['wajib'] ?? false),
                    'pilihan' => $pilihan,
                ];
            }
        }

        return $hasil ?: null;
    }

    private function buatSlugUnik(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama) ?: 'menu';
        $slug = $dasar;
        $counter = 2;

        while (
            Menu::withTrashed()
                ->where('slug', $slug)
                ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
                ->exists()
        ) {
            $slug = $dasar . '-' . $counter++;
        }

        return $slug;
    }
}
