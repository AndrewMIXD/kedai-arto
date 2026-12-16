@extends('layouts.app')

@section('title', 'Login - Kedai Arto')

@push('styles')
<style>
    .auth-box { max-width: 420px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; border: 1px solid #e5e7eb; }
    .auth-group { margin-bottom: 14px; }
    .auth-group label { display: block; margin-bottom: 6px; font-weight: 600; }
    .auth-group input[type="email"],
    .auth-group input[type="password"] { width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; }
    .auth-btn { width: 100%; padding: 10px 14px; border: none; border-radius: 6px; background: #1f2937; color: #fff; font-weight: 600; cursor: pointer; }
    .auth-err { color: #dc2626; font-size: 13px; margin-top: 4px; }
    .auth-link { margin-top: 14px; text-align: center; font-size: 14px; }
</style>
@endpush

@section('content')
<div class="auth-box">
    <h1 style="margin-bottom: 16px;">Login</h1>

    @if (session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:6px;margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="auth-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="auth-err">{{ $message }}</div> @enderror
        </div>

        <div class="auth-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password') <div class="auth-err">{{ $message }}</div> @enderror
        </div>

        <div class="auth-group">
            <label style="display:inline-flex;align-items:center;gap:6px;font-weight:normal;">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>
        </div>

        <button type="submit" class="auth-btn">Masuk</button>
    </form>

    <p class="auth-link">
        Belum punya akun? <a href="{{ route('register') }}">Register</a>
    </p>
</div>
@endsection