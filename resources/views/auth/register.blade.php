@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h1 class="h4 fw-bold text-white mb-1">Buat akun</h1>
    <p class="small mb-4" style="color: var(--text-muted);">
        Mulai catat langganan digitalmu dalam satu layar.
    </p>

    @php
        $registerAction = Route::has('register.process')
            ? route('register.process')
            : (Route::has('register') ? route('register') : '#');
    @endphp

    <form method="POST" action="{{ $registerAction }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="auth-label">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                class="form-control auth-input @error('name') is-invalid @enderror" placeholder="Nama kamu" required
                autofocus>
            @error('name')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="auth-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="form-control auth-input @error('email') is-invalid @enderror" placeholder="contoh@email.com"
                required>
            @error('email')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="auth-label">Kata sandi</label>
            <input id="password" type="password" name="password"
                class="form-control auth-input @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter"
                required>
            @error('password')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="auth-label">Konfirmasi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                class="form-control auth-input @error('password_confirmation') is-invalid @enderror"
                placeholder="Ulangi kata sandi" required>
            @error('password_confirmation')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-amber w-100 py-2">Daftar sekarang</button>
    </form>

    <p class="text-center small mt-4 mb-0" style="color: var(--text-muted);">
        Sudah punya akun?
        <a href="{{ Route::has('login') ? route('login') : '#' }}" class="auth-link">Masuk</a>
    </p>
@endsection