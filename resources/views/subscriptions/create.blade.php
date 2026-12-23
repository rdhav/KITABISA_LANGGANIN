@extends('layouts.dashboard')

@section('title', 'Tambah langganan')
@section('heading', 'Tambah langganan')
@section('subheading', 'Isi data layanan yang kamu bayar rutin.')

@section('content')

    @if (count($categories) == 0 || count($methods) == 0)
        <div class="alert alert-danger" data-aos="fade-down">
            Sebelum menambah langganan, buat dulu
            @if (count($categories) == 0) <a href="/categories" class="link-amber">kategori</a> @endif
            @if (count($categories) == 0 && count($methods) == 0) dan @endif
            @if (count($methods) == 0) <a href="/payment-methods" class="link-amber">metode pembayaran</a> @endif.
        </div>
    @endif

    <div class="row g-3">

        {{-- FORM --}}
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card">
                <div class="card-body">
                    <form action="/subscriptions" method="POST" class="row g-3">
                        @csrf

                        <div class="col-12">
                            <label for="name" class="form-label">Nama layanan</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                placeholder="Contoh: Netflix Premium" oninput="updatePreview()">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="logo" class="form-label">Link gambar logo</label>
                            <input type="text" name="logo" id="logo"
                                class="form-control @error('logo') is-invalid @enderror" value="{{ old('logo') }}"
                                placeholder="https://contoh.com/logo.png" oninput="updatePreview()">
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-soft">Tempel link gambar PNG atau JPG. Link ini dipakai langsung
                                sebagai src gambar logo.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select name="category_id" id="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="payment_method_id" class="form-label">Metode pembayaran</label>
                            <select name="payment_method_id" id="payment_method_id"
                                class="form-select @error('payment_method_id') is-invalid @enderror">
                                <option value="">Pilih metode</option>
                                @foreach ($methods as $method)
                                    <option value="{{ $method->id }}" {{ old('payment_method_id') == $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                                @endforeach
                            </select>
                            @error('payment_method_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="price" class="form-label">Harga (Rp)</label>
                            <input type="number" name="price" id="price"
                                class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}"
                                placeholder="Contoh: 186000" oninput="updatePreview()">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="billing_cycle" class="form-label">Siklus tagihan</label>
                            <select name="billing_cycle" id="billing_cycle"
                                class="form-select @error('billing_cycle') is-invalid @enderror" onchange="updatePreview()">
                                <option value="bulanan" {{ old('billing_cycle') == 'bulanan' ? 'selected' : '' }}>Bulanan
                                </option>
                                <option value="tahunan" {{ old('billing_cycle') == 'tahunan' ? 'selected' : '' }}>Tahunan
                                </option>
                            </select>
                            @error('billing_cycle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Tanggal mulai</label>
                            <input type="date" name="start_date" id="start_date"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date') }}">
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="next_due_date" class="form-label">Jatuh tempo berikutnya</label>
                            <input type="date" name="next_due_date" id="next_due_date"
                                class="form-control @error('next_due_date') is-invalid @enderror"
                                value="{{ old('next_due_date') }}">
                            @error('next_due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a href="/subscriptions" class="btn btn-ghost">Batal</a>
                            <button type="submit" class="btn btn-amber">Simpan langganan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- PRATINJAU (berubah saat form diketik) --}}
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">Pratinjau</h5>
                    <p class="text-soft small">Begini tampilan langganan ini di daftar.</p>
                    <div class="p-3 rounded-4" style="background:var(--bg-main);border:1px solid var(--border-subtle)">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span id="previewLogo"></span>
                            <span class="fw-bold" id="previewName">Nama layanan</span>
                        </div>
                        <span class="fs-4 fw-bolder" id="previewPrice">Rp 0</span>
                        <small class="text-soft" id="previewCycle">/ bulan</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        // Pratinjau langsung: dipanggil setiap kali nama, link logo, harga, atau siklus berubah
        function updatePreview() {
            var name = document.getElementById('name').value;
            var logo = document.getElementById('logo').value;
            var price = parseInt(document.getElementById('price').value) || 0;
            var cycle = document.getElementById('billing_cycle').value;

            document.getElementById('previewName').textContent = name || 'Nama layanan';
            document.getElementById('previewPrice').textContent = 'Rp ' + price.toLocaleString('id-ID');
            document.getElementById('previewCycle').textContent = cycle == 'tahunan' ? '/ tahun' : '/ bulan';

            var box = document.getElementById('previewLogo');
            if (logo) {
                box.innerHTML = '<img src="' + logo + '" alt="Logo" class="logo-img" style="width:44px;height:44px">';
            } else {
                box.innerHTML = '<span class="logo-img logo-empty" style="width:44px;height:44px">' + (name.charAt(0).toUpperCase() || '?') + '</span>';
            }
        }

        updatePreview();
    </script>
@endsection