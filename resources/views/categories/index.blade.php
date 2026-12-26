@extends('layouts.dashboard')

@section('title', 'Kategori')
@section('heading', 'Kategori')
@section('subheading', 'Kelompokkan langgananmu, misalnya Hiburan atau Musik.')

@section('content')

    {{-- Form tambah kategori (satu baris) --}}
    <div class="card mb-4" data-aos="fade-up">
        <div class="card-body">
            <form action="/categories" method="POST" class="row g-3 align-items-start">
                @csrf

                <div class="col-md-4">
                    <label for="name" class="form-label">Nama kategori</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Contoh: Hiburan">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label class="form-label d-block">Warna</label>
                    <div class="d-flex align-items-center gap-2 swatch-row">
                        @foreach ($colors as $i => $color)
                            <input type="radio" class="btn-check" name="color" id="color{{ $i }}" value="{{ $color }}"
                                {{ old('color', $colors[0]) == $color ? 'checked' : '' }}>
                            <label class="swatch" for="color{{ $i }}" style="background:{{ $color }}"></label>
                        @endforeach
                    </div>
                    @error('color')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label d-block">&nbsp;</label>
                    <button type="submit" class="btn btn-amber w-100">Simpan kategori</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Card semua kategori (tombol Ubah dan Hapus ada di tiap card) --}}
    <div class="row g-3">
        @forelse ($categories as $i => $category)
            <div class="col-12 col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="{{ min($i * 100, 500) }}">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column gap-2">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="icon-tile" style="background:{{ $category->color }}22;color:{{ $category->color }}">
                                <i class="bi bi-tag"></i>
                            </span>
                            <span class="badge-soft">{{ $category->subscription_count }} langganan</span>
                        </div>

                        <h5 class="fw-bold mb-0">{{ $category->name }}</h5>

                        <div>
                            <span class="fs-5 fw-bolder" style="color:{{ $category->color }}">
                                Rp {{ number_format($category->monthly_total, 0, ',', '.') }}
                            </span>
                            <small class="text-soft">/ bulan</small>
                        </div>

                        <div class="logo-stack logo-stack-row mb-2">
                            @foreach ($category->subscription_list->take(4) as $s)
                                @include('partials.logo', ['src' => $s->logo, 'name' => $s->name, 'size' => 32])
                            @endforeach
                        </div>

                        {{-- Tombol aksi selalu di dasar card --}}
                        <div class="d-flex gap-3 pt-3 mt-auto divider-top">
                            <a href="/categories/{{ $category->id }}/edit" class="link-amber">Ubah</a>
                            <form action="/categories/{{ $category->id }}" method="POST"
                                onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-bad">Hapus</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12" data-aos="fade-up">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <h5 class="fw-bold">Belum ada kategori</h5>
                        <p class="text-soft mb-0">Tambahkan kategori pertamamu lewat form di atas.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <p class="small text-soft mt-3" data-aos="fade-up" data-aos-delay="150">Kategori yang masih dipakai langganan tidak bisa dihapus.</p>

@endsection
