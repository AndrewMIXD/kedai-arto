@extends('layouts.app')

@section('title', 'Masuk | Kedai Arto')

@section('content')
    <div class="auth-page">
        <div class="auth-card">
            <h1>Masuk admin kasir</h1>

            @if ($errors->any())
                <div class="auth-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" class="auth-form">
                @csrf

                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@kedaiarto.test"
                    required
                >

                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Password"
                    required
                >

                <button type="submit" class="btn auth-submit">
                    Masuk
                </button>
            </form>
        </div>
    </div>
@endsection