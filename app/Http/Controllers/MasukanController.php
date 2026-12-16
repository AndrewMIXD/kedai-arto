<?php

namespace App\Http\Controllers;

use App\Models\Masukan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasukanController extends Controller
{
    public function create(Request $request): View
    {
        return view('masukan.create', [
            'defaultNama' => $request->user()?->name ?? '',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'isi' => ['required', 'string', 'max:3000'],
        ]);

        Masukan::create([
            'nama' => $validated['nama'] ?: null,
            'rating' => $validated['rating'],
            'isi' => $validated['isi'],
            'status' => 'baru',
        ]);

        return redirect()
            ->route('masukan.create')
            ->with('success', 'Terima kasih, masukan Anda berhasil dikirim.');
    }

    public function adminIndex(Request $request): View
    {
        $status = $request->query('status');

        $query = Masukan::with('ditanganiOleh')->latest();

        if (in_array($status, ['baru', 'dibaca', 'selesai'], true)) {
            $query->where('status', $status);
        }

        $masukans = $query->paginate(10)->withQueryString();

        return view('admin.masukan.index', [
            'masukans' => $masukans,
            'activeStatus' => $status,
        ]);
    }

    public function updateStatus(Request $request, Masukan $masukan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,dibaca,selesai'],
        ]);

        $masukan->update([
            'status' => $validated['status'],
            'ditangani_oleh' => $request->user()?->id,
        ]);

        return back()->with('success', 'Status masukan diperbarui.');
    }

    public function destroy(Masukan $masukan): RedirectResponse
    {
        $masukan->delete();

        return back()->with('success', 'Masukan dihapus.');
    }
}