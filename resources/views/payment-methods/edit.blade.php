@extends('layouts.dashboard')

@section('title', 'Edit metode pembayaran')
@section('heading', 'Edit metode pembayaran')
@section('subheading', 'Ubah data ' . $method->name . '.')

@section('content')

    {{-- FORM EDIT --}}
    <div class="card mb-3" data-aos="fade-up">
        <div class="card-body">
            <form action="/payment-methods/{{ $method->id }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $method->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="type" class="form-label">Jenis</label>
                    <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
                        <option value="bank" {{ old('type', $method->type) == 'bank' ? 'selected' : '' }}>Bank</option>
                        <option value="e-wallet" {{ old('type', $method->type) == 'e-wallet' ? 'selected' : '' }}>E-wallet
                        </option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="logo" class="form-label">Link gambar logo</label>
                    <input type="text" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror"
                        value="{{ old('logo', $method->logo) }}" placeholder="https://contoh.com/logo.png">
                    @error('logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text text-soft">Tempel link gambar PNG atau JPG.</div>
                </div>

                <div class="col-md-6">
                    <label for="account_note" class="form-label">Catatan akun</label>
                    <input type="text" name="account_note" id="account_note"
                        class="form-control @error('account_note') is-invalid @enderror"
                        value="{{ old('account_note', $method->account_note) }}">
                    @error('account_note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="/payment-methods" class="btn btn-ghost d-inline-flex align-items-center">Batal</a>
                    <button type="submit" class="btn btn-amber px-4">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">

        {{-- PRATINJAU KARTU --}}
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Pratinjau kartu</h5>
                    <div class="wallet {{ $method->type == 'bank' ? 'wallet-bank' : 'wallet-ewallet' }}">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center gap-3">
                                @include('partials.logo', ['src' => $method->logo, 'name' => $method->name, 'size' => 44])
                                <span class="fs-5 fw-bolder">{{ $method->name }}</span>
                            </div>
                            <span class="badge rounded-pill"
                                style="background:rgba(255,255,255,.2)">{{ $method->type == 'bank' ? 'Bank' : 'E-wallet' }}</span>
                        </div>
                        <span>{{ $method->account_note ?: '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- LANGGANAN YANG MEMAKAI METODE INI --}}
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Dipakai oleh langganan</h5>
                    @if (count($subscriptions) == 0)
                        <p class="text-soft mb-0">Belum dipakai langganan mana pun.</p>
                    @else
                        @foreach ($subscriptions as $s)
                            <div class="d-flex align-items-center gap-3 py-2">
                                @include('partials.logo', ['src' => $s->logo, 'name' => $s->name, 'size' => 36])
                                <div class="flex-grow-1">
                                    <div class="fw-bold small">{{ $s->name }}</div>
                                    <div class="text-soft" style="font-size:12px">{{ ucfirst($s->billing_cycle) }}</div>
                                </div>
                                <span class="fw-bold small">Rp {{ number_format($s->price, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

    </div>
@endsection
