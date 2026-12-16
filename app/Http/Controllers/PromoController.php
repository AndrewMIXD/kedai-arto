<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        return view('promo.index', ['promos' => Promo::latest()->get()]);
    }

    public function show(Promo $promo)
    {
        $promoLainnya = Promo::where('id', '!=', $promo->id)->latest()->take(2)->get();

        return view('promo.show', compact('promo', 'promoLainnya'));
    }

    public function adminIndex()
    {
        return view('admin.promo.index', ['promos' => Promo::latest()->get()]);
    }

    public function store(Request $request)
    {
        $payload = $this->validatedPromoData($request);

        Promo::create($payload + [
            'tagline' => $payload['tagline'] ?? 'Promo spesial Kedai Arto.',
            'deskripsi' => $payload['deskripsi'] ?? 'Nikmati potongan spesial untuk menu pilihan di Kedai Arto.',
            'hari_berlaku' => $payload['hari_berlaku'] ?? 'Senin–Jumat',
            'jam_mulai' => $payload['jam_mulai'] ?? '12.30',
            'jam_selesai' => $payload['jam_selesai'] ?? '17.00',
            'aktif' => true,
            'status_aktif' => true,
        ]);

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function update(Request $request, Promo $promo)
    {
        $payload = $this->validatedPromoData($request, $promo);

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

        $v = $request->validate([
            'kode' => 'required|string|max:40|' . $uniqueKode,
            'nama' => 'nullable|string|max:120',
            'judul' => 'nullable|string|max:120',
            'tagline' => 'nullable|string|max:200',
            'deskripsi' => 'nullable|string|max:1000',
            'tipe_diskon' => 'required|string|max:30',
            'nilai' => 'required|numeric|min:0',
            'potongan' => 'nullable|string|max:60',
            'hari_berlaku' => 'nullable|string|max:80',
            'jam_mulai' => 'nullable|string|max:20',
            'jam_selesai' => 'nullable|string|max:20',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'syarat' => 'nullable|string|max:1000',
            'cara_klaim' => 'nullable|string|max:1000',
        ]);

        $kodeBersih = strtoupper(trim($v['kode']));
        $judulPromo = $v['judul'] ?? ($v['nama'] ?? ('Promo ' . $kodeBersih));
        $potonganLabel = $v['potongan'] ?? (
            str_contains(strtolower($v['tipe_diskon']), 'nominal') || str_contains(strtolower($v['tipe_diskon']), 'rp')
                ? 'Rp ' . number_format((float) $v['nilai'], 0, ',', '.')
                : rtrim(rtrim((string) $v['nilai'], '0'), '.') . '%'
        );

        return [
            'kode' => $kodeBersih,
            'judul' => $judulPromo,
            'nama' => $v['nama'] ?? $judulPromo,
            'tagline' => $v['tagline'] ?? $promo?->tagline,
            'deskripsi' => $v['deskripsi'] ?? $promo?->deskripsi,
            'tipe_diskon' => $v['tipe_diskon'],
            'nilai' => $v['nilai'],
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