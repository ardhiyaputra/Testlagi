@extends('layouts.app')

@section('content')
<div class="container my-5">

    <div class="position-relative rounded-4 overflow-hidden shadow-lg mb-5">
        @if($event->image)
            <img src="{{ asset('storage/' . $event->image) }}" 
                 alt="{{ $event->title }}" 
                 class="w-100" 
                 style="max-height: 420px; object-fit: cover;">
        @else
            <div class="d-flex align-items-center justify-content-center bg-light" style="height: 420px;">
                <span class="text-muted fs-1">📷</span>
            </div>
        @endif
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
        <div class="position-absolute bottom-0 start-0 p-4 text-white">
            <h1 class="fw-bold display-5">{{ $event->title }}</h1>
            <p class="mb-0">📍 {{ $event->location ?? 'Lokasi belum tersedia' }}</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3 text-primary">Tentang Event</h3>
                    <p class="text-muted" style="line-height: 1.7; font-size: 1.05rem;">
                        {{ $event->description }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4 text-dark">📌 Detail Informasi</h4>

                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-calendar-event text-primary me-3 fs-4"></i>
                        <div>
                            <small class="text-muted d-block">Tanggal & Waktu</small>
                            <span class="fw-semibold">
                                {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-geo-alt text-danger me-3 fs-4"></i>
                        <div>
                            <small class="text-muted d-block">Lokasi</small>
                            <span class="fw-semibold">
                                {{ $event->location ?? 'Lokasi akan segera diumumkan' }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-ticket-perforated text-success me-3 fs-4"></i>
                            <small class="text-muted">Harga Tiket</small>
                        </div>
                        
                        @if($event->regular_quota > 0 && $event->regular_price > 0)
                        <div class="d-flex justify-content-between align-items-center mb-2 ps-5">
                            <span class="fw-semibold">Regular</span>
                            <span class="badge bg-primary rounded-pill">
                                Rp{{ number_format($event->regular_price, 0, ',', '.') }}
                            </span>
                        </div>
                        @endif

                        @if($event->vip_quota > 0 && $event->vip_price > 0)
                        <div class="d-flex justify-content-between align-items-center ps-5">
                            <span class="fw-semibold">VIP</span>
                            <span class="badge bg-warning text-dark rounded-pill">
                                Rp{{ number_format($event->vip_price, 0, ',', '.') }}
                            </span>
                        </div>
                        @endif

                        @if(($event->regular_quota == 0 || $event->regular_price == 0) && ($event->vip_quota == 0 || $event->vip_price == 0))
                        <div class="ps-5">
                            <span class="text-muted fst-italic">Harga akan segera diumumkan</span>
                        </div>
                        @endif
                    </div>

                    @guest
                        <a href="{{ route('login') }}" 
                           class="btn btn-lg btn-gradient-warning w-100 rounded-pill fw-bold shadow-sm">
                            🔐 Daftar / Login Terlebih Dahulu
                        </a>
                        <p class="text-center text-muted small mt-2 mb-0">
                            Belum punya akun? <a href="{{ route('register') }}" class="text-primary">Daftar di sini</a>
                        </p>
                    @else
                        @if(\Carbon\Carbon::parse($event->event_date)->isPast())
                            <button class="btn btn-lg btn-secondary w-100 rounded-pill fw-bold shadow-sm" disabled>
                                ⏰ Event Sudah Berakhir
                            </button>
                            <p class="text-center text-muted small mt-2 mb-0">
                                Maaf, event ini sudah kadaluarsa dan tidak bisa dibeli lagi.
                            </p>
                        @else
                            <a href="{{ route('events.show', $event->id) }}" 
                               class="btn btn-lg btn-gradient-primary w-100 rounded-pill fw-bold shadow-sm">
                                🎟 Pesan Tiket Sekarang
                            </a>
                        @endif
                    @endguest

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.btn-gradient-primary {
    background: linear-gradient(135deg, #4a90e2, #357ABD);
    color: #fff;
    border: none;
    transition: all 0.3s ease;
}

.btn-gradient-primary:hover {
    background: linear-gradient(135deg, #357ABD, #2d5f9a);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(53, 122, 189, 0.4);
    color: #fff;
}

.btn-gradient-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    border: none;
    transition: all 0.3s ease;
}

.btn-gradient-warning:hover {
    background: linear-gradient(135deg, #d97706, #b45309);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
    color: #fff;
}

.card {
    border-radius: 1.2rem;
}

.card-body h3, .card-body h4 {
    letter-spacing: -0.5px;
}

body.dark-mode .text-muted {
    color: #9ca3af !important;
}

body.dark-mode .card {
    background: #1e293b;
    color: #e2e8f0;
}
</style>
@endpush