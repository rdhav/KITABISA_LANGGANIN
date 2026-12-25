@extends('layouts.dashboard')

@section('title', 'Metode pembayaran')
@section('heading', 'Metode pembayaran')
@section('subheading', 'Rekening bank dan e-wallet yang kamu pakai.')

@section('content')
    <div class="row g-3">

        {{-- FORM TAMBAH --}}
        <div class="col-lg-4" data-aos="fade-up">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Tambah metode pembayaran</h5>
                    <form action="/payment-methods" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                placeholder="Contoh: GoPay">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="logo" class="form-label">Link gambar logo</label>
                            <input type="text" name="logo" id="logo"
                                class="form-control @error('logo') is-invalid @enderror" value="{{ old('logo') }}"
                                placeholder="https://contoh.com/logo.png">
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-soft">Tempel link gambar PNG atau JPG.</div>
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Jenis</label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
                                <option value="">Pilih jenis</option>
                                <option value="bank" {{ old('type') == 'bank' ? 'selected' : '' }}>Bank</option>
                                <option value="e-wallet" {{ old('type') == 'e-wallet' ? 'selected' : '' }}>E-wallet</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="account_note" class="form-label">Catatan akun</label>
                            <input type="text" name="account_note" id="account_note"
                                class="form-control @error('account_note') is-invalid @enderror"
                                value="{{ old('account_note') }}" placeholder="Opsional, misalnya 4 digit terakhir">
                            @error('account_note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-amber w-100">Simpan metode</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- KARTU METODE (dua kolom) --}}
        <div class="col-lg-8">
            @if (count($methods) == 0)
                <div class="card" data-aos="fade-up">
                    <div class="card-body text-center py-5">
                        <h5 class="fw-bold">Belum ada metode pembayaran</h5>
                        <p class="text-soft mb-0">Tambahkan rekening atau e-wallet lewat form di sebelah kiri.</p>
                    </div>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($methods as $i => $method)
                        <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ min($i * 100, 500) }}">
                            <div
                                class="wallet wallet-sm {{ $method->type == 'bank' ? 'wallet-bank' : 'wallet-ewallet' }} h-100 d-flex flex-column">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center gap-3">
                                        @include('partials.logo', ['src' => $method->logo, 'name' => $method->name, 'size' => 40])
                                        <span class="fs-6 fw-bolder">{{ $method->name }}</span>
                                    </div>
                                    <span class="badge rounded-pill"
                                        style="background:rgba(255,255,255,.2)">{{ $method->type == 'bank' ? 'Bank' : 'E-wallet' }}</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-end mt-auto gap-3">
                                    <span class="small">{{ $method->account_note ?: '-' }}</span>
                                    <span class="d-flex gap-3 small">
                                        <a href="/payment-methods/{{ $method->id }}/edit">Ubah</a>
                                        <form action="/payment-methods/{{ $method->id }}" method="POST"
                                            onsubmit="return confirm('Hapus metode {{ $method->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Hapus</button>
                                        </form>
                                    </span>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
@endsection
