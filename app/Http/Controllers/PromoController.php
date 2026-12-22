<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        return view('promo.index', ['promos' => Promo::where('tampil_publik', true)->latest()->get()]);
    }

    public function show(Promo $promo)
    {
        abort_unless($promo->tampil_publik, 404);

        $promoLainnya = Promo::where('tampil_publik', true)->where('id', '!=', $promo->id)->latest()->take(2)->get();

        return view('promo.show', compact('promo', 'promoLainnya'));
    }

    public function adminIndex(Request $request)
    {
        return view('admin.promo.index', [
            'promos' => Promo::orderByDesc('status_aktif')->orderByDesc('tanggal_selesai')->orderBy('id')->get(),
            'edit' => $request->integer('edit'),
        ]);
    }

    public function store(Request $request)
    {
        $payload = $this->validatedPromoData($request);

        $payload['tagline'] ??= 'Promo spesial Kedai Arto.';
        $payload['deskripsi'] ??= 'Nikmati potongan spesial untuk menu pilihan di Kedai Arto.';

        // Kode dari kasir tidak otomatis muncul di halaman promo publik
        Promo::create($payload + [
            'tampil_publik' => false,
            'aktif' => true,
            'status_aktif' => true,
        ]);

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function update(Request $request, Promo $promo)
    {
        $payload = $this->validatedPromoData($request, $promo);

        // Nama dan judul promo publik jangan tertimpa kode kalau form tidak mengirimnya
        if (! $request->filled('nama') && ! $request->filled('judul')) {
            unset($payload['nama'], $payload['judul']);
        }

        $promo->update($payload);

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function toggleStatus(Promo $promo)
    {
        $statusBaru = ! ($promo->status_aktif || $promo->aktif);

        $promo->update([
            'aktif' => $statusBaru,
            'status_aktif' => $statusBaru,
        ]);

        return redirect()->route('admin.promo.index')->with('success', 'Status promo diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil dihapus.');
    }

    private function validatedPromoData(Request $request, ?Promo $promo = null): array
    {
        $uniqueKode = 'unique:promo,kode' . ($promo ? ',' . $promo->id : '');

        // Angka boleh diketik "Rp 30.000" atau "15%"
        foreach (['nilai', 'min_belanja', 'batas_pemakaian'] as $kolom) {
            $angka = preg_replace('/\D/', '', (string) $request->input($kolom));
            $request->merge([$kolom => $angka === '' ? null : $angka]);
        }

        $persen = $request->input('tipe_diskon') === 'persen';

        $v = $request->validate([
            'kode' => 'required|string|max:40|' . $uniqueKode,
            'nama' => 'nullable|string|max:120',
            'judul' => 'nullable|string|max:120',
            'tagline' => 'nullable|string|max:200',
            'deskripsi' => 'nullable|string|max:1000',
            'tipe_diskon' => 'required|in:persen,nominal',
            'nilai' => 'required|integer|min:1|max:' . ($persen ? 100 : 10000000),
            'min_belanja' => 'nullable|integer|min:0',
            'batas_pemakaian' => 'nullable|integer|min:1',
            'potongan' => 'nullable|string|max:60',
            'hari_berlaku' => 'nullable|string|max:80',
            'jam_mulai' => 'nullable|string|max:20',
            'jam_selesai' => 'nullable|string|max:20',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'syarat' => 'nullable|string|max:1000',
            'cara_klaim' => 'nullable|string|max:1000',
        ]);

        $kodeBersih = strtoupper(trim($v['kode']));
        $judulPromo = $v['judul'] ?? ($v['nama'] ?? ('Promo ' . $kodeBersih));
        $potonganLabel = $v['potongan'] ?? (
            $v['tipe_diskon'] === 'nominal'
                ? 'Rp ' . number_format((float) $v['nilai'], 0, ',', '.')
                : ((int) $v['nilai']) . '%'
        );

        return [
            'kode' => $kodeBersih,
            'judul' => $judulPromo,
            'nama' => $v['nama'] ?? $judulPromo,
            'tagline' => $v['tagline'] ?? $promo?->tagline,
            'deskripsi' => $v['deskripsi'] ?? $promo?->deskripsi,
            'tipe_diskon' => $v['tipe_diskon'],
            'nilai' => $v['nilai'],
            'min_belanja' => $v['min_belanja'] ?? null,
            'batas_pemakaian' => $v['batas_pemakaian'] ?? null,
            'potongan' => $potonganLabel,
            'hari_berlaku' => $v['hari_berlaku'] ?? $promo?->hari_berlaku,
            'jam_mulai' => $v['jam_mulai'] ?? $promo?->jam_mulai,
            'jam_selesai' => $v['jam_selesai'] ?? $promo?->jam_selesai,
            'tanggal_mulai' => $v['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $v['tanggal_selesai'] ?? null,
            'syarat' => $v['syarat'] ?? $promo?->syarat,
            'cara_klaim' => $v['cara_klaim'] ?? $promo?->cara_klaim,
        ];
    }
}