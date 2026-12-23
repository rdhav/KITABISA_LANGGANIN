@extends('layouts.dashboard')

@section('title', 'Edit kategori')
@section('heading', 'Edit kategori')
@section('subheading', 'Ubah nama dan warna kategori ' . $category->name . '.')

@section('content')

{{-- FORM EDIT (terisi data lama dengan old('name', $category->name), sama seperti edit-profile) --}}
<div class="card mb-3" data-aos="fade-up"><div class="card-body">
  <form action="/categories/{{ $category->id }}" method="POST" class="row g-3">
    @csrf
    @method('PUT')

    <div class="col-md-6">
      <label for="name" class="form-label">Nama kategori</label>
      <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
             value="{{ old('name', $category->name) }}">
      @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-md-6">
      <label class="form-label d-block">Warna</label>
      <div class="d-flex gap-2">
        @foreach ($colors as $i => $w)
          <input type="radio" class="btn-check" name="color" id="color{{ $i }}" value="{{ $w }}"
                 {{ old('color', $category->color) == $w ? 'checked' : '' }}>
          <label class="swatch" for="color{{ $i }}" style="background:{{ $w }}"></label>
        @endforeach
      </div>
      @error('color')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-12 d-flex justify-content-end gap-2">
      <a href="/categories" class="btn btn-ghost d-inline-flex align-items-center">Batal</a>
      <button type="submit" class="btn btn-amber px-4">Simpan perubahan</button>
    </div>
  </form>
</div></div>

<div class="row g-3">

  {{-- PRATINJAU --}}
  <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
    <div class="card h-100"><div class="card-body">
      <h5 class="fw-bold mb-3">Pratinjau</h5>
      <div class="d-flex flex-column gap-2 p-3 rounded-4" style="background:var(--bg-main);border:1px solid var(--border-subtle)">
        <div class="d-flex justify-content-between align-items-center">
          <span class="icon-tile" style="background:{{ $category->color }}22;color:{{ $category->color }}"><i class="bi bi-tag"></i></span>
          <span class="badge-soft">{{ count($subscriptions) }} langganan</span>
        </div>
        <h5 class="fw-bold mb-0">{{ $category->name }}</h5>
        <div>
          <span class="fs-5 fw-bolder" style="color:{{ $category->color }}">Rp {{ number_format($total, 0, ',', '.') }}</span>
          <small class="text-soft">/ bulan</small>
        </div>
        <div class="logo-stack">
          @foreach ($subscriptions->take(4) as $s)
            @include('partials.logo', ['src' => $s->logo, 'name' => $s->name, 'size' => 32])
          @endforeach
        </div>
      </div>
    </div></div>
  </div>

  {{-- DAFTAR LAYANAN DI KATEGORI INI --}}
  <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
    <div class="card h-100"><div class="card-body">
      <h5 class="fw-bold mb-3">Layanan di kategori ini</h5>
      @if (count($subscriptions) == 0)
        <p class="text-soft mb-0">Belum ada langganan di kategori ini.</p>
      @else
        @foreach ($subscriptions as $s)
          <div class="d-flex align-items-center gap-3 py-2">
            @include('partials.logo', ['src' => $s->logo, 'name' => $s->name, 'size' => 36])
            <div class="flex-grow-1">
              <div class="fw-bold small">{{ $s->name }}</div>
              <div class="text-soft" style="font-size:12px">{{ ucfirst($s->billing_cycle) }}{{ $s->status == 'nonaktif' ? ' (nonaktif)' : '' }}</div>
            </div>
            <span class="fw-bold small">Rp {{ number_format($s->price, 0, ',', '.') }}</span>
          </div>
        @endforeach
      @endif
    </div></div>
  </div>

</div>
@endsection
