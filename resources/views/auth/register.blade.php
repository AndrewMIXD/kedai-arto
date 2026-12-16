@extends('layouts.app')

@section('title', 'Register - Kedai Arto')

@push('styles')
<style>
    .auth-box { max-width: 420px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 8px; border: 1px solid #e5e7eb; }
    .auth-group { margin-bottom: 14px; }
    .auth-group label { display: block; margin-bottom: 6px; font-weight: 600; }
    .auth-group input { width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; }
    .auth-btn { width: 100%; padding: 10px 14px; border: none; border-radius: 6px; background: #1f2937; color: #fff; font-weight: 600; cursor: pointer; }
    .auth-err { color: #dc2626; font-size: 13px; margin-top: 4px; }
    .auth-link { margin-top: 14px; text-align: center; font-size: 14px; }
</style>
@endpush

@section('content')
<div class="auth-box">
    <h1 style="margin-bottom: 16px;">Register</h1>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="auth-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            @error('name') <div class="auth-err">{{ $message }}</div> @enderror
        </div>

        <div class="auth-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="auth-err">{{ $message }}</div> @enderror
        </div>

        <div class="auth-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password') <div class="auth-err">{{ $message }}</div> @enderror
        </div>

        <div class="auth-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit" class="auth-btn">Daftar</button>
    </form>

    <p class="auth-link">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </p>
</div>
@endsection