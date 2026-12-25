@extends('layouts.dashboard')

@section('title', 'Edit langganan')
@section('heading', 'Edit langganan')
@section('subheading', 'Ubah data ' . $subscription->name . '.')

@section('content')
    <div class="row g-3">

        {{-- FORM EDIT (terisi data lama dengan old('field', $subscription->field)) --}}
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card">
                <div class="card-body">
                    <form action="/subscriptions/{{ $subscription->id }}" method="POST" class="row g-3">
                        @csrf
                        @method('PUT')

                        <div class="col-12">
                            <label for="name" class="form-label">Nama layanan</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $subscription->name) }}" oninput="updatePreview()">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="logo" class="form-label">Link gambar logo</label>
                            <input type="text" name="logo" id="logo"
                                class="form-control @error('logo') is-invalid @enderror"
                                value="{{ old('logo', $subscription->logo) }}" placeholder="https://contoh.com/logo.png"
                                oninput="updatePreview()">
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
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $subscription->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}
                                    </option>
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
                                @foreach ($methods as $method)
                                    <option value="{{ $method->id }}" {{ old('payment_method_id', $subscription->payment_method_id) == $method->id ? 'selected' : '' }}>{{ $method->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('payment_method_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="price" class="form-label">Harga (Rp)</label>
                            <input type="number" name="price" id="price" step="1" min="1"
                                class="form-control @error('price') is-invalid @enderror"
                                value="{{ old('price', is_null($subscription->price) ? '' : (int) $subscription->price) }}"
                                oninput="updatePreview()">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="billing_cycle" class="form-label">Siklus tagihan</label>
                            <select name="billing_cycle" id="billing_cycle"
                                class="form-select @error('billing_cycle') is-invalid @enderror" onchange="updatePreview()">
                                <option value="bulanan" {{ old('billing_cycle', $subscription->billing_cycle) == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                                <option value="tahunan" {{ old('billing_cycle', $subscription->billing_cycle) == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                            </select>
                            @error('billing_cycle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Tanggal mulai</label>
                            <input type="date" name="start_date" id="start_date"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', $subscription->start_date->format('Y-m-d')) }}">
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="next_due_date" class="form-label">Jatuh tempo berikutnya</label>
                            <input type="date" name="next_due_date" id="next_due_date"
                                class="form-control @error('next_due_date') is-invalid @enderror"
                                value="{{ old('next_due_date', $subscription->next_due_date->format('Y-m-d')) }}">
                            @error('next_due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="aktif" {{ old('status', $subscription->status) == 'aktif' ? 'selected' : '' }}>
                                    Aktif</option>
                                <option value="nonaktif" {{ old('status', $subscription->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a href="/subscriptions" class="btn btn-ghost">Batal</a>
                            <button type="submit" class="btn btn-amber">Simpan perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: PRATINJAU + PEMBAYARAN TERAKHIR --}}
        <div class="col-lg-4 d-flex flex-column gap-3">

            <div class="card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">Pratinjau</h5>
                    <p class="text-soft small">Begini tampilan langganan ini di daftar.</p>
                    <div class="p-3 rounded-4" style="background:var(--bg-main);border:1px solid var(--border-subtle)">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span id="previewLogo"></span>
                            <span class="fw-bold" id="previewName">{{ $subscription->name }}</span>
                        </div>
                        <span class="fs-4 fw-bolder" id="previewPrice">Rp 0</span>
                        <small class="text-soft" id="previewCycle">/ bulan</small>
                    </div>
                </div>
            </div>

            <div class="card" data-aos="fade-up" data-aos-delay="200">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Pembayaran terakhir</h5>
                    @if (count($payments) == 0)
                        <p class="text-soft mb-0">Belum ada pembayaran untuk langganan ini.</p>
                    @else
                        @foreach ($payments as $payment)
                            <div class="row-item d-flex justify-content-between py-2">
                                <span class="text-soft small">{{ $payment->paid_at->translatedFormat('d M Y') }}</span>
                                <span class="fw-bold small">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    @endif
                    <a href="/payments" class="link-amber d-inline-block mt-3 small">Lihat riwayat</a>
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
