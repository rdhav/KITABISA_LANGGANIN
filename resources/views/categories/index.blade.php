@extends('layouts.dashboard')

@section('title', 'Kategori')
@section('heading', 'Kategori')
@section('subheading', 'Kelompokkan langgananmu, misalnya Hiburan atau Musik.')

@section('content')

{{-- CARD SEMUA KATEGORI (tepat di bawah judul) --}}
<div class="row g-3 mb-4">
  @if (count($categories) == 0)
    <div class="col-12" data-aos="fade-up">
      <div class="card"><div class="card-body text-center py-5">
        <h5 class="fw-bold">Belum ada kategori</h5>
        <p class="text-soft mb-0">Tambahkan kategori pertamamu lewat form di bawah.</p>
      </div></div>
    </div>
  @else
    @foreach ($categories as $i => $category)
      <div class="col-12 col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="{{ min($i * 100, 500) }}">
        <div class="card h-100">
          <div class="card-body d-flex flex-column gap-2">
            <div class="d-flex justify-content-between align-items-center">
              <span class="icon-tile" style="background:{{ $category->color }}22;color:{{ $category->color }}"><i class="bi bi-tag"></i></span>
              <span class="badge-soft">{{ $category->subscription_count }} langganan</span>
            </div>
            <h5 class="fw-bold mb-0">{{ $category->name }}</h5>
            <div>
              <span class="fs-5 fw-bolder" style="color:{{ $category->color }}">Rp {{ number_format($category->monthly_total, 0, ',', '.') }}</span>
              <small class="text-soft">/ bulan</small>
            </div>
            <div class="logo-stack">
              @foreach ($category->subscription_list->take(4) as $s)
                @include('partials.logo', ['src' => $s->logo, 'name' => $s->name, 'size' => 32])
              @endforeach
            </div>
          </div>
        </div>
      </div>
    @endforeach
  @endif
</div>

<div class="row g-3">

  {{-- FORM TAMBAH --}}
  <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
    <div class="card"><div class="card-body">
      <h5 class="fw-bold mb-3">Tambah kategori</h5>
      <form action="/categories" method="POST">
        @csrf
        <div class="mb-3">
          <label for="name" class="form-label">Nama kategori</label>
          <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                 value="{{ old('name') }}" placeholder="Contoh: Hiburan">
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label class="form-label d-block">Warna</label>
          <div class="d-flex gap-2">
            @foreach ($colors as $i => $w)
              <input type="radio" class="btn-check" name="color" id="color{{ $i }}" value="{{ $w }}"
                     {{ old('color', $colors[0]) == $w ? 'checked' : '' }}>
              <label class="swatch" for="color{{ $i }}" style="background:{{ $w }}"></label>
            @endforeach
          </div>
          @error('color')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn btn-amber w-100">Simpan kategori</button>
      </form>
    </div></div>
  </div>

  {{-- DAFTAR KATEGORI --}}
  <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
    <div class="card"><div class="card-body py-2">
      @foreach ($categories as $category)
        <div class="row-item d-flex align-items-center gap-3 py-3">
          <span class="icon-tile" style="background:{{ $category->color }}22">
            <span class="rounded-circle d-inline-block" style="width:14px;height:14px;background:{{ $category->color }}"></span>
          </span>
          <span class="fw-bold flex-grow-1">{{ $category->name }}</span>
          <span class="badge-soft">{{ $category->subscription_count }} langganan</span>
          <a href="/categories/{{ $category->id }}/edit" class="link-amber">Ubah</a>

          <form action="/categories/{{ $category->id }}" method="POST"
                onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="link-bad">Hapus</button>
          </form>
        </div>
      @endforeach
    </div></div>
    <p class="small text-soft mt-2">Kategori yang masih dipakai langganan tidak bisa dihapus.</p>
  </div>

</div>
@endsection
