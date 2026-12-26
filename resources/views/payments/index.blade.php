@extends('layouts.dashboard')

@section('title', 'Riwayat pembayaran')
@section('heading', 'Riwayat pembayaran')
@section('subheading', 'Semua pembayaran yang sudah kamu catat.')

@section('actions')
    <a href="/payments/create" class="btn btn-amber"><i class="bi bi-plus-lg"></i> Catat pembayaran</a>
@endsection

@section('content')

    @if (count($payments) == 0)
        <div class="card" data-aos="fade-up">
            <div class="card-body text-center py-5">
                <h5 class="fw-bold">Belum ada pembayaran</h5>
                <p class="text-soft">Catat pembayaran pertamamu supaya jatuh tempo berikutnya terhitung otomatis.</p>
                <a href="/payments/create" class="btn btn-amber">Catat pembayaran</a>
            </div>
        </div>
    @else
        <div class="card" data-aos="fade-up">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Layanan</th>
                            <th>Metode</th>
                            <th>Catatan</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $i => $payment)
                            <tr data-aos="fade-up" data-aos-delay="{{ min($i * 100, 500) }}">
                                <td>{{ $payment->paid_at->translatedFormat('d M Y') }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @include('partials.logo', ['src' => $payment->subscription_logo, 'name' => $payment->subscription_name, 'size' => 32])
                                        <span class="fw-bold">{{ $payment->subscription_name }}</span>
                                    </div>
                                </td>
                                <td class="text-soft">{{ $payment->method_name }}</td>
                                <td class="text-soft">{{ $payment->notes ?: '-' }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection
