@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1 class="h4 fw-bold text-white mb-1">Masuk</h1>
    <p class="small mb-4" style="color: var(--text-muted);">
        Lanjutkan mencatat langgananmu.
    </p>

    {{-- Pesan sukses (setelah daftar akun, logout, atau hapus akun) --}}
    @if (session('success'))
        <div class="rounded-3 px-3 py-2 mb-3 small"
            style="background:rgba(52,211,153,0.14);border:1px solid rgba(52,211,153,0.3);color:#34d399;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="mb-3">
            <label for="email" class="auth-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="form-control auth-input @error('email') is-invalid @enderror" placeholder="contoh@email.com" required
                autofocus>
            @error('email')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="auth-label">Kata sandi</label>
            <input id="password" type="password" name="password"
                class="form-control auth-input @error('password') is-invalid @enderror" placeholder="••••••••" required>
            @error('password')
                <div class="auth-error">{{ $message }}</div>
            @elseif (session('error'))
                <div class="auth-error">{{ session('error') }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-amber w-100 py-2">Masuk</button>
    </form>

    <p class="text-center small mt-4 mb-0" style="color: var(--text-muted);">
        Belum punya akun?
        <a href="/register" class="auth-link">Daftar</a>
    </p>
@endsection
