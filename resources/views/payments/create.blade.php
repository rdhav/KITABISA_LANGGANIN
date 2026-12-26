@extends('layouts.dashboard')

@section('title', 'Catat pembayaran')
@section('heading', 'Catat pembayaran')
@section('subheading', 'Jatuh tempo berikutnya diperbarui otomatis.')

@section('content')

    @if (count($subscriptions) == 0)
        <div class="alert alert-danger" data-aos="fade-down">
            Belum ada langganan aktif. <a href="/subscriptions/create" class="link-amber">Tambah langganan</a> dulu.
        </div>
    @endif

    <div class="row g-3">

        {{-- Form catat pembayaran --}}
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card">
                <div class="card-body">
                    <form action="/payments" method="POST" class="row g-3">
                        @csrf

                        <div class="col-12">
                            <label for="subscription_id" class="form-label">Langganan</label>
                            <select name="subscription_id" id="subscription_id"
                                class="form-select @error('subscription_id') is-invalid @enderror"
                                onchange="fillFromSubscription(); updateSummary()">
                                <option value="">Pilih langganan</option>
                                @foreach ($subscriptions as $subscription)
                                    <option value="{{ $subscription->id }}" data-price="{{ $subscription->price }}"
                                        data-method="{{ $subscription->payment_method_id }}"
                                        data-due="{{ $subscription->next_due_date->format('Y-m-d') }}"
                                        data-cycle="{{ $subscription->billing_cycle }}" {{ old('subscription_id', $selectedId) == $subscription->id ? 'selected' : '' }}>
                                        {{ $subscription->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('subscription_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="amount" class="form-label">Nominal (Rp)</label>
                            <input type="number" name="amount" id="amount" min="1" step="1"
                                class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}"
                                placeholder="Contoh: 186000">
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-soft">Terisi otomatis dari harga langganan.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="paid_at" class="form-label">Tanggal bayar</label>
                            <input type="date" name="paid_at" id="paid_at"
                                class="form-control @error('paid_at') is-invalid @enderror"
                                value="{{ old('paid_at', date('Y-m-d')) }}">
                            @error('paid_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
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

                        <div class="col-12">
                            <label for="notes" class="form-label">Catatan</label>
                            <input type="text" name="notes" id="notes"
                                class="form-control @error('notes') is-invalid @enderror" value="{{ old('notes') }}"
                                placeholder="Opsional, misalnya Tagihan Desember">
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2">
                            <a href="/payments" class="btn btn-ghost">Kembali</a>
                            <button type="submit" class="btn btn-amber">Simpan pembayaran</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Ringkasan jatuh tempo sekarang dan berikutnya --}}
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Setelah disimpan</h5>

                    <div class="text-soft small">Jatuh tempo sekarang</div>
                    <div class="fs-4 fw-bolder mb-3" id="dueNow">-</div>

                    <div class="p-3 rounded-4 mb-3 panel-amber">
                        <div class="small text-soft">Jatuh tempo berikutnya</div>
                        <div class="fs-4 fw-bolder text-amber" id="dueNext">-</div>
                    </div>

                    <p class="text-soft small mb-0">Siklus bulanan memajukan jatuh tempo 1 bulan. Siklus tahunan
                        memajukannya 1 tahun.</p>
                </div>
            </div>
        </div>

    </div>

    <script src="{{ asset('assets/js/payment-form.js') }}"></script>
@endsection
