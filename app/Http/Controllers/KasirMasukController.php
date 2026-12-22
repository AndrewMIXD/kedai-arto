<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class KasirMasukController extends Controller
{
    public function form()
    {
        if (Auth::user()?->role === 'admin') {
            return redirect()->route('admin.pesanan');
        }

        return view('auth.pin');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate(['pin' => 'required|digits:6']);

        // Maksimal 5 kali salah per menit supaya PIN tidak bisa ditebak-tebak
        $kunci = 'pin:' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            throw ValidationException::withMessages(['pin' => "Terlalu banyak percobaan. Coba lagi {$detik} detik lagi, ya."]);
        }

        $user = User::where('role', 'admin')
            ->whereNotNull('pin')
            ->get()
            ->first(fn (User $u) => Hash::check($data['pin'], $u->pin));

        if (! $user) {
            RateLimiter::hit($kunci, 60);

            throw ValidationException::withMessages(['pin' => 'PIN belum cocok. Coba periksa lagi atau ulangi dari awal, ya.']);
        }

        RateLimiter::clear($kunci);
        Auth::login($user);
        $request->session()->regenerate();

        // Layar PIN mengirim lewat fetch supaya digitnya tidak hilang saat salah
        return $request->expectsJson()
            ? response()->json(['tujuan' => route('admin.pesanan')])
            : redirect()->route('admin.pesanan');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('kasir.masuk');
    }
}
