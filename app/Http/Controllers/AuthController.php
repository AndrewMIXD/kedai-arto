<?php

// Dibuat oleh: Jeki - Login & Logout

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
{
    $data = $request->validate([
        'name' => ['required', 'max:100'],
        'email' => ['required', 'email', 'unique:users'],
        'password' => ['required', 'min:8', 'confirmed'],
    ]);

   $user = User::create($data); // password otomatis di-hash
$user->forceFill(['role' => 'pelanggan'])->save();
Auth::login($user); // password otomatis di-hash

    $request->session()->regenerate();

    return redirect('/');
}
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.pesanan')
            : redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}