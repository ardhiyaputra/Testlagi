@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4 py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-gradient-primary text-white p-4">
                    <h3 class="mb-0 fw-bold">💳 Konfirmasi Pembayaran</h3>
                </div>
                <div class="card-body p-4">
                    {{-- Event Info --}}
                    <div class="mb-4 p-3 bg-light rounded-3">
                        <h5 class="fw-bold text-primary mb-3">Detail Event</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <p class="mb-2"><strong class="text-dark">Event:</strong> <span class="text-muted">{{ $ticket->event->title }}</span></p>
                                <p class="mb-0"><strong class="text-dark">Tanggal:</strong> <span class="text-muted">{{ \Carbon\Carbon::parse($ticket->event->event_date)->format('d M Y H:i') }}</span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-0"><strong class="text-dark">Metode Pembayaran:</strong> 
                                    <span class="badge bg-secondary ms-2 px-2 py-1 rounded-pill">{{ $ticket->payment_method }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Tickets Summary --}}
                    <div class="mb-4">
                        <h5 class="fw-bold text-primary mb-3">Ringkasan Tiket</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover rounded-3 overflow-hidden">
                                <thead class="table-light">
                                    <tr>
                                        <th class="fw-semibold text-dark">Kelas Tiket</th>
                                        <th class="text-center fw-semibold text-dark">Jumlah</th>
                                        <th class="text-end fw-semibold text-dark">Harga Satuan</th>
                                        <th class="text-end fw-semibold text-dark">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="table-group-divider">
                                    @php 
                                        $grandTotal = 0; 
                                        $subtotalTickets = 0;
                                        $tickets = isset($allTickets) ? $allTickets : collect([$ticket]);
                                    @endphp
                                    
                                    @foreach($tickets as $ticketItem)
                                        @php
                                            $price = $ticketItem->class === 'vip' 
                                                ? $ticketItem->event->vip_price 
                                                : $ticketItem->event->regular_price;
                                            $subtotal = $price * $ticketItem->quantity;
                                            $subtotalTickets += $subtotal;
                                        @endphp
                                        <tr>
                                            <td>
                                                @if($ticketItem->class === 'vip')
                                                    <span class="badge bg-warning text-dark px-2 py-1 rounded-pill">VIP</span>
                                                @else
                                                    <span class="badge bg-info text-white px-2 py-1 rounded-pill">Regular</span>
                                                @endif
                                            </td>
                                            <td class="text-center fw-semibold">{{ $ticketItem->quantity }}</td>
                                            <td class="text-end text-muted">Rp {{ number_format($price, 0, ',', '.') }}</td>
                                            <td class="text-end fw-bold text-primary">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                    
                                    {{-- Calculate service fee --}}
                                    @php
                                        $serviceFee = $subtotalTickets > 0 ? max($subtotalTickets * 0.025, 25000) : 0;
                                        $grandTotal = $subtotalTickets + $serviceFee;
                                    @endphp
                                    
                                    {{-- Subtotal row --}}
                                    <tr class="table-light">
                                        <td colspan="3" class="text-end fw-bold text-dark">Subtotal:</td>
                                        <td class="text-end fw-bold text-primary">Rp {{ number_format($subtotalTickets, 0, ',', '.') }}</td>
                                    </tr>
                                    {{-- Service fee row --}}
                                    <tr class="table-light">
                                        <td colspan="3" class="text-end text-muted">Biaya Penanganan (2.5%):</td>
                                        <td class="text-end text-success">Rp {{ number_format($serviceFee, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                                <tfoot class="table-primary">
                                    <tr class="bg-gradient-primary">
                                        <th colspan="3" class="text-end fw-bold text-white">Total Pembayaran:</th>
                                        <th class="text-end fw-bold fs-5 text-white">Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- Payment Instructions --}}
                    <div class="mb-4">
                        <h5 class="fw-bold text-primary mb-3">Instruksi Pembayaran</h5>
                        <div class="alert alert-info rounded-3 border-0 shadow-sm">
                            @if($ticket->payment_method === 'Kartu Kredit/Debit')
                                <i class="fas fa-credit-card me-2 text-primary"></i>
                                <strong class="text-primary">Kartu Kredit/Debit</strong><br>
                                <span class="text-muted">Silakan lakukan pembayaran menggunakan kartu kredit atau debit Anda. Setelah pembayaran berhasil, klik tombol "Saya Sudah Bayar" di bawah.</span>
                            @elseif($ticket->payment_method === 'Virtual Account')
                                <i class="fas fa-university me-2 text-primary"></i>
                                <strong class="text-primary">Virtual Account</strong><br>
                                <span class="text-muted">Transfer ke nomor Virtual Account: </span><code class="bg-light p-1 rounded">1234567890 (Bank BCA)</code><br>
                                <span class="text-muted">Nominal: </span><strong class="text-primary">Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong><br>
                                <span class="text-muted">Setelah transfer, klik "Saya Sudah Bayar".</span>
                            @elseif($ticket->payment_method === 'QRIS/E-Wallet')
                                <i class="fas fa-qrcode me-2 text-primary"></i>
                                <strong class="text-primary">QRIS / E-Wallet</strong><br>
                                <span class="text-muted">Scan QR Code berikut untuk pembayaran:</span><br>
                                <div class="text-center mt-3 p-3 bg-white rounded-3 shadow-sm">
                                    @if(file_exists(public_path('images/qris-sample.jpg')))
                                        <img src="{{ asset('images/qris-sample.jpg') }}" alt="QR Code QRIS" class="img-fluid border rounded" style="max-width: 200px; background: white; padding: 10px;">
                                    @else
                                        <div class="bg-light p-4 d-inline-block rounded border" style="width: 200px; height: 200px;">
                                            <div class="d-flex align-items-center justify-content-center h-100">
                                                <div class="text-center">
                                                    <i class="fas fa-qrcode fa-4x text-muted mb-2"></i>
                                                    <br><small class="text-muted">QR Code QRIS</small>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <br><small class="text-muted">QR Code untuk pembayaran Rp {{ number_format($grandTotal, 0, ',', '.') }}</small>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Important Notes --}}
                    <div class="alert alert-warning rounded-3 border-0 shadow-sm mb-4">
                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i>
                        <strong class="text-warning">Penting!</strong>
                        <ul class="mb-0 mt-2 text-muted">
                            <li class="mb-1">Pastikan Anda melakukan pembayaran sesuai dengan nominal yang tertera</li>
                            <li class="mb-1">Tiket akan dikonfirmasi oleh admin setelah pembayaran terverifikasi</li>
                            <li class="mb-1">Anda dapat mengecek status tiket di halaman "Tiket Saya"</li>
                            <li>Silakan hubungi customer service jika ada kendala</li>
                        </ul>
                    </div>

                    {{-- Action Buttons --}}
                    @if($ticket->status === 'pending' && !in_array($ticket->status, ['confirmed', 'rejected']))
                        {{-- User belum bayar, bisa klik "Saya Sudah Bayar" --}}
                        <form action="{{ route('tickets.processPayment', $ticket->id) }}" method="POST" class="mb-0">
                            @csrf
                            <div class="d-flex justify-content-between gap-2">
                                <a href="{{ route('tickets.my') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Tiket Saya
                                </a>
                                <button type="submit" class="btn btn-success btn-lg px-4 py-2 rounded-3 fw-semibold shadow-sm">
                                    <i class="fas fa-check me-2"></i>Saya Sudah Bayar
                                </button>
                            </div>
                        </form>
                    @elseif($ticket->status === 'confirmed')
                        {{-- Tiket sudah dikonfirmasi admin --}}
                        <div class="alert alert-success text-center rounded-3 border-0 shadow-sm mb-3">
                            <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                            <h5 class="fw-bold text-success mb-2">Tiket Sudah Dikonfirmasi!</h5>
                            <p class="mb-0 text-success">Pembayaran Anda telah diverifikasi. Tiket siap digunakan.</p>
                        </div>
                        <div class="text-center">
                            <a href="{{ route('tickets.my') }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">
                                <i class="fas fa-ticket-alt me-2"></i>Lihat Tiket Saya
                            </a>
                        </div>
                    @elseif($ticket->status === 'rejected')
                        {{-- Tiket ditolak admin --}}
                        <div class="alert alert-danger text-center rounded-3 border-0 shadow-sm mb-3">
                            <i class="fas fa-times-circle fa-2x mb-2 text-danger"></i>
                            <h5 class="fw-bold text-danger mb-2">Tiket Ditolak</h5>
                            <p class="mb-0 text-danger">Maaf, pembayaran Anda tidak dapat diverifikasi. Silakan hubungi customer service.</p>
                        </div>
                        <div class="text-center">
                            <a href="{{ route('tickets.my') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Tiket Saya
                            </a>
                        </div>
                    @else
                        {{-- Status lainnya (paid, waiting confirmation) --}}
                        <div class="alert alert-info text-center rounded-3 border-0 shadow-sm mb-3">
                            <i class="fas fa-hourglass-half fa-2x mb-2 text-info"></i>
                            <h5 class="fw-bold text-info mb-2">Menunggu Verifikasi</h5>
                            <p class="mb-0 text-info">Pembayaran Anda sedang diverifikasi oleh admin. Mohon tunggu.</p>
                        </div>
                        <div class="text-center">
                            <a href="{{ route('tickets.my') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Tiket Saya
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.container-fluid {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff, #0056b3) !important;
}

.table th, .table td {
    vertical-align: middle;
    padding: 1rem;
    border-color: #dee2e6;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,123,255,0.05);
}

.badge {
    font-size: 0.85rem;
    font-weight: 500;
}

.alert {
    border-left: 4px solid;
}

.alert-info {
    border-left-color: #17a2b8;
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
}

.alert-warning {
    border-left-color: #ffc107;
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
}

.alert-success {
    border-left-color: #28a745;
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
}

.alert-danger {
    border-left-color: #dc3545;
    background: linear-gradient(135deg, #f8d7da, #f5c6cb);
}

.btn {
    transition: all 0.3s ease;
    border-radius: 8px;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

code {
    font-size: 0.9rem;
    color: #dc3545;
    background: #f8f9fa;
}

.img-fluid {
    transition: transform 0.3s ease;
}

.img-fluid:hover {
    transform: scale(1.02);
}

/* Responsive */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    .table th, .table td {
        padding: 0.75rem;
        font-size: 0.9rem;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn {
        width: 100%;
    }
}
</style>
@endpush