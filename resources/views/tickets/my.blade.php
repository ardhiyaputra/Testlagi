@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark dark-mode-text">🎫 Tiket Saya</h2>
            <a href="{{ url('/') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill fw-semibold shadow-sm btn-custom transition-all">
                <i class="fas fa-home me-2"></i>Kembali ke Beranda
            </a>
        </div>

        {{-- Alert Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($tickets->isEmpty())
            <div class="card shadow-sm border-0 rounded-4 dashboard-card">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-ticket-alt fa-3x text-muted dark-mode-muted"></i>
                    </div>
                    <h4 class="text-muted dark-mode-text fw-semibold mb-3">Belum Ada Tiket</h4>
                    <p class="text-muted dark-mode-text mb-4">Anda belum memesan tiket apapun. Mulai jelajahi event menarik sekarang!</p>
                    <a href="{{ url('/') }}" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold shadow-sm btn-custom">
                        <i class="fas fa-search me-2"></i>Jelajahi Event
                    </a>
                </div>
            </div>
        @else
            <div class="card shadow-sm border-0 rounded-4 dashboard-card overflow-hidden mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th class="fw-semibold">#</th>
                                    <th class="fw-semibold">Event</th>
                                    <th class="fw-semibold text-center">Tanggal Event</th>
                                    <th class="fw-semibold">Kelas Tiket</th>
                                    <th class="fw-semibold text-center">Jumlah</th>
                                    <th class="fw-semibold text-end">Total Harga</th>
                                    <th class="fw-semibold">Metode Pembayaran</th>
                                    <th class="fw-semibold">Status</th>
                                    <th class="fw-semibold">Tanggal Pesan</th>
                                    <th class="fw-semibold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                @foreach($tickets as $ticket)
                                    <tr class="align-middle">
                                        <td class="fw-semibold text-dark dark-mode-text">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="fw-bold text-dark dark-mode-text">{{ $ticket->event->title ?? '-' }}</div>
                                            @if($ticket->event->image)
                                                <small class="text-muted dark-mode-muted d-block">
                                                    <img src="{{ asset('storage/' . $ticket->event->image) }}" alt="Event" class="rounded" style="width: 40px; height: 30px; object-fit: cover;">
                                                </small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-semibold text-primary dark-mode-primary">
                                                {{ $ticket->event ? \Carbon\Carbon::parse($ticket->event->event_date)->format('d M Y, H:i') : '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($ticket->class === 'vip')
                                                <span class="badge bg-warning text-dark px-2 py-1 rounded-pill fw-semibold">VIP</span>
                                            @else
                                                <span class="badge bg-info text-white px-2 py-1 rounded-pill fw-semibold">Regular</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold text-dark dark-mode-text">{{ $ticket->quantity }}</span> tiket
                                        </td>
                                        <td class="text-end">
                                            @php
                                                $price = ($ticket->class === 'vip' && $ticket->event) 
                                                    ? $ticket->event->vip_price 
                                                    : ($ticket->event ? $ticket->event->regular_price : 0);
                                                $total = $price * $ticket->quantity;
                                            @endphp
                                            <span class="fw-bold text-success fs-6">
                                                Rp {{ number_format($total, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary px-2 py-1 rounded-pill text-dark dark-mode-text">{{ $ticket->payment_method }}</span>
                                        </td>
                                        <td>
                                            @if($ticket->status === 'pending')
                                                <span class="badge bg-warning text-dark px-2 py-1 rounded-pill">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @elseif($ticket->status === 'confirmed')
                                                <span class="badge bg-success px-2 py-1 rounded-pill">
                                                    <i class="fas fa-check me-1"></i>Confirmed
                                                </span>
                                            @elseif($ticket->status === 'rejected')
                                                <span class="badge bg-danger px-2 py-1 rounded-pill">
                                                    <i class="fas fa-times me-1"></i>Rejected
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted dark-mode-muted d-block">
                                                {{ $ticket->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            @if($ticket->status === 'confirmed')
                                                <a href="{{ route('tickets.qr', $ticket->id) }}" 
                                                   class="btn btn-sm btn-success px-3 py-1 rounded-pill fw-semibold shadow-sm btn-custom" 
                                                   target="_blank">
                                                    <i class="fas fa-qrcode me-1"></i>QR Code
                                                </a>
                                            @else
                                                <span class="text-muted dark-mode-muted small fw-semibold">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Summary Statistics --}}
            <div class="row mt-4 g-3">
                <div class="col-md-3 col-sm-6">
                    <div class="card bg-warning text-dark border-0 shadow-sm rounded-3 h-100 dashboard-card">
                        <div class="card-body text-center p-3">
                            <i class="fas fa-clock fa-2x mb-2 opacity-75"></i>
                            <h3 class="fw-bold mb-1">{{ $tickets->where('status', 'pending')->count() }}</h3>
                            <small class="text-muted fw-semibold">Pending</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card bg-success text-white border-0 shadow-sm rounded-3 h-100 dashboard-card">
                        <div class="card-body text-center p-3">
                            <i class="fas fa-check-circle fa-2x mb-2"></i>
                            <h3 class="fw-bold mb-1">{{ $tickets->where('status', 'confirmed')->count() }}</h3>
                            <small class="text-white-50 fw-semibold">Confirmed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card bg-danger text-white border-0 shadow-sm rounded-3 h-100 dashboard-card">
                        <div class="card-body text-center p-3">
                            <i class="fas fa-times-circle fa-2x mb-2"></i>
                            <h3 class="fw-bold mb-1">{{ $tickets->where('status', 'rejected')->count() }}</h3>
                            <small class="text-white-50 fw-semibold">Rejected</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card bg-primary text-white border-0 shadow-sm rounded-3 h-100 dashboard-card">
                        <div class="card-body text-center p-3">
                            <i class="fas fa-tickets-alt fa-2x mb-2"></i>
                            <h3 class="fw-bold mb-1">{{ $tickets->count() }}</h3>
                            <small class="text-white-50 fw-semibold">Total Tickets</small>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
/* Light Theme (Default) */
.container-fluid {
    background: transparent;
}

.text-dark {
    color: #212529 !important;
}

.dark-mode-text {
    color: #212529 !important;
}

.dark-mode-muted {
    color: #6c757d !important;
}

.dark-mode-primary {
    color: #007bff !important;
}

.table {
    background: #ffffff;
    color: #212529;
}

.table th {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #ffffff;
    border: none;
    padding: 1rem;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table td {
    padding: 1rem;
    vertical-align: middle;
    border-color: #e9ecef;
    color: #212529;
    transition: background-color 0.3s ease;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,123,255,0.05);
    transform: scale(1.01);
}

.badge.bg-secondary {
    background-color: #6c757d !important;
    color: #ffffff !important;
}

.card.dashboard-card {
    background: #ffffff;
    border: 1px solid #e9ecef;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card.dashboard-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.btn-custom {
    transition: all 0.3s ease;
    border-radius: 20px;
    padding: 6px 16px;
    font-weight: 500;
}

.btn-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.alert-success {
    border-left: 4px solid #28a745;
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
}

.alert-danger {
    border-left: 4px solid #dc3545;
    background: linear-gradient(135deg, #f8d7da, #f5c6cb);
    color: #721c24;
}

/* Dark Mode Overrides */
body.dark-mode .text-dark,
body.dark-mode .dark-mode-text {
    color: #eaeaea !important;
}

body.dark-mode .dark-mode-muted {
    color: #adb5bd !important;
}

body.dark-mode .dark-mode-primary {
    color: #4dabf7 !important;
}

body.dark-mode .table {
    background: #1e1e1e;
    color: #eaeaea;
    border-color: #2c2c2c;
}

body.dark-mode .table th {
    background: linear-gradient(135deg, #1f1f1f, #2c2c2c);
    color: #ffffff;
    border-color: #2c2c2c;
}

body.dark-mode .table td {
    border-color: #2c2c2c;
    color: #eaeaea;
}

body.dark-mode .table-hover tbody tr:hover {
    background-color: rgba(255,255,255,0.05);
}

body.dark-mode .badge.bg-secondary {
    background-color: #495057 !important;
    color: #ffffff !important;
}

body.dark-mode .card.dashboard-card {
    background: #1e1e1e;
    color: #eaeaea;
    border: 1px solid #2c2c2c;
    box-shadow: 0 4px 8px rgba(255,255,255,0.05);
}

body.dark-mode .card.dashboard-card:hover {
    box-shadow: 0 8px 25px rgba(255,255,255,0.1);
}

body.dark-mode .btn-outline-primary {
    color: #4dabf7;
    border-color: #4dabf7;
}

body.dark-mode .btn-outline-primary:hover {
    background-color: #4dabf7;
    color: #000;
}

body.dark-mode .alert-success {
    background: linear-gradient(135deg, #1e4620, #2d501f);
    color: #c3e6cb;
    border-left-color: #28a745;
}

body.dark-mode .alert-danger {
    background: linear-gradient(135deg, #4a1c1c, #5e1f1f);
    color: #f5c6cb;
    border-left-color: #dc3545;
}

/* Statistics Cards in Dark Mode */
body.dark-mode .card.bg-warning {
    background: linear-gradient(135deg, #ff8c00, #e67e22) !important;
    color: #ffffff !important;
}

body.dark-mode .card.bg-warning .text-muted {
    color: rgba(255,255,255,0.7) !important;
}

body.dark-mode .card.bg-success {
    background: linear-gradient(135deg, #1e7e34, #155724) !important;
}

body.dark-mode .card.bg-danger {
    background: linear-gradient(135deg, #c82333, #a71e2a) !important;
}

body.dark-mode .card.bg-primary {
    background: linear-gradient(135deg, #004085, #003d82) !important;
}

/* Empty State in Dark Mode */
body.dark-mode .card-body.text-center.py-5 {
    background: linear-gradient(135deg, #1e1e1e, #2c2c2c);
}

/* Responsive */
@media (max-width: 768px) {
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .btn-custom {
        width: 100%;
        justify-content: center;
    }
    
    .table th, .table td {
        padding: 0.75rem;
        font-size: 0.9rem;
    }
    
    .row.g-3 {
        --bs-gutter-x: 1rem;
    }
    
    .col-md-3.col-sm-6 {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

@media (max-width: 576px) {
    .container {
        padding: 0 1rem;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
    
    h2 {
        text-align: center;
    }
}
</style>
@endpush