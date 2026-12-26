@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1 class="h4 fw-bold text-white mb-1">Masuk</h1>
    <p class="small text-soft mb-4">Lanjutkan mencatat langgananmu.</p>

    {{-- Pesan sukses (setelah daftar akun, logout, atau hapus akun) dan pesan gagal login --}}
    @if (session('success'))
        <div class="alert alert-success small">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger small">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror" placeholder="contoh@email.com" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password" type="password" name="password"
                class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-amber w-100 py-2">Masuk</button>
    </form>

    <p class="text-center small text-soft mt-4 mb-0">
        Belum punya akun? <a href="/register" class="link-amber">Daftar</a>
    </p>
@endsection
