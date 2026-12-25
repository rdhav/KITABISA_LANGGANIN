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

        {{-- FORM --}}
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

        {{-- RINGKASAN: JATUH TEMPO SEKARANG DAN BERIKUTNYA --}}
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Setelah disimpan</h5>

                    <div class="text-soft small">Jatuh tempo sekarang</div>
                    <div class="fs-4 fw-bolder mb-3" id="dueNow">-</div>

                    <div class="p-3 rounded-4 mb-3"
                        style="background:rgba(245,166,35,.14);border:1px solid rgba(245,166,35,.4)">
                        <div class="small" style="color:var(--text-muted)">Jatuh tempo berikutnya</div>
                        <div class="fs-4 fw-bolder" id="dueNext" style="color:var(--accent-amber)">-</div>
                    </div>

                    <p class="text-soft small mb-0">Siklus bulanan memajukan jatuh tempo 1 bulan. Siklus tahunan
                        memajukannya 1 tahun.</p>
                </div>
            </div>
        </div>

    </div>

    <script>
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // Ubah objek tanggal menjadi teks seperti '22 Des 2026'
        function formatDate(date) {
            return date.getDate() + ' ' + months[date.getMonth()] + ' ' + date.getFullYear();
        }

        // Tambah bulan ke tanggal berformat '2026-12-22'.
        // Jika tanggalnya tidak ada di bulan tujuan (31 Jan + 1 bulan), dipakai tanggal terakhir bulan itu.
        function addMonths(dateString, count) {
            var parts = dateString.split('-');
            var year = parseInt(parts[0]);
            var month = parseInt(parts[1]) - 1 + count;   // bulan di JavaScript mulai dari 0
            var day = parseInt(parts[2]);
            var lastDay = new Date(year, month + 1, 0).getDate();
            if (day > lastDay) {
                day = lastDay;
            }
            return new Date(year, month, day);
        }

        // Isi nominal dan metode dari langganan yang dipilih
        function fillFromSubscription() {
            var select = document.getElementById('subscription_id');
            var option = select.options[select.selectedIndex];
            if (option.value == '') {
                return;
            }
            document.getElementById('amount').value = option.dataset.price;
            document.getElementById('payment_method_id').value = option.dataset.method;
        }

        // Tampilkan jatuh tempo sekarang dan berikutnya
        function updateSummary() {
            var select = document.getElementById('subscription_id');
            var option = select.options[select.selectedIndex];
            if (option.value == '') {
                document.getElementById('dueNow').textContent = '-';
                document.getElementById('dueNext').textContent = '-';
                return;
            }
            var count = option.dataset.cycle == 'tahunan' ? 12 : 1;
            document.getElementById('dueNow').textContent = formatDate(addMonths(option.dataset.due, 0));
            document.getElementById('dueNext').textContent = formatDate(addMonths(option.dataset.due, count));
        }

        // Saat halaman dibuka: kalau langganan sudah terpilih (dari dashboard) dan nominal masih kosong, isi otomatis
        if (document.getElementById('amount').value == '') {
            fillFromSubscription();
        }
        updateSummary();
    </script>
@endsection
