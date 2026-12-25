@extends('layouts.dashboard')

@section('title', 'Edit profil')
@section('heading', 'Edit profil')
@section('subheading', 'Perbarui informasi akun, kata sandi, atau hapus akunmu.')

@section('content')

    <div class="row g-3">

        {{-- FORM EDIT PROFIL (Update) --}}
        <div class="col-lg-6" data-aos="fade-up">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Informasi akun</h5>

                    <form action="/profile" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama lengkap</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" maxlength="255" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label">Alamat email</label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" maxlength="255" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="/dashboard" class="btn btn-ghost d-inline-flex align-items-center">Batal</a>
                            <button type="submit" class="btn btn-amber">Simpan perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- FORM GANTI PASSWORD (Update) --}}
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Ganti kata sandi</h5>

                    <form action="/profile/password" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password lama</label>
                            <input type="password" name="current_password" id="current_password"
                                class="form-control @error('current_password') is-invalid @enderror"
                                placeholder="Masukkan password lama" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password baru</label>
                            <input type="password" name="new_password" id="new_password"
                                class="form-control @error('new_password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter" required>
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="new_password_confirmation" class="form-label">Konfirmasi password baru</label>
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                class="form-control @error('new_password_confirmation') is-invalid @enderror"
                                placeholder="Ulangi password baru" required>
                            @error('new_password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-amber">Simpan password baru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- FORM HAPUS AKUN (Delete) --}}
        <div class="col-12" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="fw-bold mb-1" style="color:var(--status-danger)">Hapus akun</h5>
                        <p class="text-soft small mb-0">
                            Menghapus akun akan menghapus seluruh kategori, metode pembayaran, langganan, dan riwayat pembayaran secara permanen.
                        </p>
                    </div>

                    <form action="/profile" method="POST"
                        onsubmit="return confirm('Hapus akun dan seluruh data langganan Anda secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger fw-semibold px-4">Hapus akun</button>
                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection
