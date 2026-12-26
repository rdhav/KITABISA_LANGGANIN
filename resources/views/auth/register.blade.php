@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h1 class="h4 fw-bold text-white mb-1">Buat akun</h1>
    <p class="small text-soft mb-4">Mulai catat langganan digitalmu dalam satu layar.</p>

    <form method="POST" action="/register">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror" placeholder="Nama kamu" required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror" placeholder="contoh@email.com" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password" type="password" name="password"
                class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Konfirmasi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi kata sandi"
                required>
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-amber w-100 py-2">Daftar sekarang</button>
    </form>

    <p class="text-center small text-soft mt-4 mb-0">
        Sudah punya akun? <a href="/login" class="link-amber">Masuk</a>
    </p>
@endsection
