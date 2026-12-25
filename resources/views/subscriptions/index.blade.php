@extends('layouts.dashboard')

@section('title', 'Langganan')
@section('heading', 'Langganan')
@section('subheading', 'Semua layanan yang kamu bayar rutin.')

@section('actions')
    <a href="/subscriptions/create" class="btn btn-amber"><i class="bi bi-plus-lg"></i> Tambah langganan</a>
@endsection

@section('content')

    {{-- PILL KATEGORI (semua kategori tampil) + PENCARIAN --}}
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4" data-aos="fade-up">
        <a href="/subscriptions" class="pill {{ !$categoryId ? 'active' : '' }}">Semua {{ $totalAll }}</a>

        @foreach ($categories as $category)
            <a href="/subscriptions?category={{ $category->id }}"
                class="pill {{ $categoryId == $category->id ? 'active' : '' }}">
                <span class="dot" style="background:{{ $category->color }}"></span>
                {{ $category->name }} {{ $category->subscription_count }}
            </a>
        @endforeach

        <form action="/subscriptions" method="GET" class="ms-auto" style="width:260px">
            @if ($categoryId)
                <input type="hidden" name="category" value="{{ $categoryId }}">
            @endif
            <input type="text" name="q" class="form-control border-0" value="{{ $keyword }}"
                placeholder="Cari layanan, lalu tekan Enter">
        </form>
    </div>

    {{-- DAFTAR LANGGANAN --}}
    @if (count($subscriptions) == 0)
        <div class="card" data-aos="fade-up">
            <div class="card-body text-center py-5">
                @if ($totalAll == 0)
                    <h5 class="fw-bold">Belum ada langganan</h5>
                    <p class="text-soft">Tambahkan langganan pertamamu untuk mulai mencatat pengeluaran rutin.</p>
                    <a href="/subscriptions/create" class="btn btn-amber">Tambah langganan</a>
                @else
                    <h5 class="fw-bold">Tidak ada langganan yang cocok</h5>
                    <p class="text-soft mb-0">Coba pilih kategori lain atau ubah kata pencarian.</p>
                @endif
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($subscriptions as $i => $subscription)
                <div class="col-12 col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="{{ min($i * 100, 500) }}">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column gap-3">

                            <div class="d-flex align-items-center gap-3">
                                @include('partials.logo', ['src' => $subscription->logo, 'name' => $subscription->name, 'size' => 48])
                                <div>
                                    <div class="fw-bold">{{ $subscription->name }}</div>
                                    <span class="chip mt-1"
                                        style="background:{{ $subscription->category_color }}22;color:{{ $subscription->category_color }}">
                                        <span class="dot" style="background:{{ $subscription->category_color }}"></span>
                                        {{ $subscription->category_name }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <span class="fs-3 fw-bolder">Rp {{ number_format($subscription->price, 0, ',', '.') }}</span>
                                <small class="text-soft">/
                                    {{ $subscription->billing_cycle == 'tahunan' ? 'tahun' : 'bulan' }}
                                </small>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-3"
                                style="border-top:1px solid var(--border-subtle)">
                                <div>
                                    <div class="text-soft" style="font-size:12px">Jatuh tempo</div>
                                    <div class="fw-bold small">{{ $subscription->next_due_date->translatedFormat('d M Y') }}</div>
                                </div>
                                @if ($subscription->status == 'aktif')
                                    <span class="badge-soft badge-active">Aktif</span>
                                @else
                                    <span class="badge-soft">Nonaktif</span>
                                @endif
                            </div>

                            <div class="d-flex gap-3">
                                <a href="/subscriptions/{{ $subscription->id }}/edit" class="link-amber">Ubah</a>
                                <form action="/subscriptions/{{ $subscription->id }}" method="POST"
                                    onsubmit="return confirm('Hapus langganan {{ $subscription->name }}? Riwayat pembayarannya ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-bad">Hapus</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
