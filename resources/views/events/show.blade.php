@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- FORM KIRI -->
    <div class="col-lg-7">
        <div class="card shadow border-0 p-4 rounded-4">
            <h3 class="fw-bold mb-4">Isi Data Pemesan</h3>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tickets.store', $event) }}" method="POST" id="ticketForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="customer_name" class="form-control form-control-lg rounded-3" placeholder="Masukkan nama lengkap" value="{{ old('customer_name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="customer_email" class="form-control form-control-lg rounded-3" placeholder="email@example.com" value="{{ old('customer_email') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="tel" name="customer_phone" class="form-control form-control-lg rounded-3" placeholder="08xxxxxxxxxx" value="{{ old('customer_phone') }}">
                </div>

                <!-- PILIHAN TIKET -->
                <h4 class="fw-bold mb-3">Pilih Tiket</h4>
                <div class="row g-3 mb-4">
                    @if($event->regular_quota > 0 && $event->regular_price > 0)
                    <div class="col-md-6">
                        <div class="card ticket-option" data-price="{{ $event->regular_price }}" data-class="regular">
                            <div class="card-body">
                                <h5 class="fw-bold">Regular</h5>
                                <p class="text-muted mb-2">Rp {{ number_format($event->regular_price, 0, ',', '.') }}</p>
                                <p class="small">Tersisa: <span class="fw-bold text-primary">{{ $event->regular_quota }}</span> tiket</p>
                                <div class="d-flex align-items-center">
                                    <label class="me-2">Jumlah:</label>
                                    <input type="number" name="regular_quantity" class="form-control quantity-input" min="0" max="{{ $event->regular_quota }}" value="{{ old('regular_quantity', 0) }}" style="width: 80px;" onchange="updatePricing()" oninput="updatePricing()">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($event->vip_quota > 0 && $event->vip_price > 0)
                    <div class="col-md-6">
                        <div class="card ticket-option" data-price="{{ $event->vip_price }}" data-class="vip">
                            <div class="card-body">
                                <h5 class="fw-bold">VIP</h5>
                                <p class="text-muted mb-2">Rp {{ number_format($event->vip_price, 0, ',', '.') }}</p>
                                <p class="small">Tersisa: <span class="fw-bold text-warning">{{ $event->vip_quota }}</span> tiket</p>
                                <div class="d-flex align-items-center">
                                    <label class="me-2">Jumlah:</label>
                                    <input type="number" name="vip_quantity" class="form-control quantity-input" min="0" max="{{ $event->vip_quota }}" value="{{ old('vip_quantity', 0) }}" style="width: 80px;" onchange="updatePricing()" oninput="updatePricing()">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- PILIHAN METODE BAYAR -->
                <h4 class="fw-bold mb-3">Metode Pembayaran</h4>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-dark px-4 py-2 payment-btn" onclick="selectPayment(this, 'Kartu Kredit/Debit')">💳 Kartu Kredit/Debit</button>
                    <button type="button" class="btn btn-outline-dark px-4 py-2 payment-btn" onclick="selectPayment(this, 'Virtual Account')">🏦 Virtual Account</button>
                    <button type="button" class="btn btn-outline-primary px-4 py-2 payment-btn" onclick="selectPayment(this, 'QRIS/E-Wallet')">📱 QRIS / E-Wallet</button>
                </div>

                <!-- Hidden input untuk payment method -->
                <input type="hidden" name="payment_method" id="selectedPaymentMethod" value="{{ old('payment_method') }}" required>

                <!-- DETAIL METODE -->
                <div id="paymentDetail" class="mt-4"></div>
            </form>
        </div>
    </div>

    <!-- RINGKASAN KANAN -->
    <div class="col-lg-5">
        <div class="position-relative">
            <!-- COUNTDOWN -->
            <div class="text-end mb-2">
                <span class="badge bg-success fs-6 px-3 py-2 shadow">
                    ⏳ <span id="countdown">15:00</span>
                </span>
            </div>

            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <!-- Thumbnail -->
                <div class="position-relative" style="height:160px; background:url('{{ $event->image ? asset('storage/'.$event->image) : asset('images/default-event.jpg') }}') center/cover no-repeat; filter: blur(4px);"></div>

                <div class="card-body position-relative" style="margin-top:-80px;">
                    <div class="bg-white rounded-4 shadow p-4">
                        <h5 class="fw-bold">Ringkasan Pesanan</h5>
                        <hr>

                        <p class="mb-1 text-muted">Nama Acara</p>
                        <p class="fw-bold">{{ $event->title }}</p>

                        <p class="mb-1 text-muted">Tanggal Event</p>
                        <p class="fw-bold">{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y, H:i') }}</p>

                        <p class="mb-1 text-muted">Lokasi</p>
                        <p class="fw-bold">{{ $event->location ?? 'Jakarta Convention Center' }}</p>

                        <div id="ticketSummary" class="mb-3" style="display: none;">
                            <p class="mb-1 text-muted">Tiket Dipilih</p>
                            <div id="selectedTickets"></div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <span id="subtotalAmount">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between" id="serviceFeeRow" style="display: none;">
                            <span>Biaya Penanganan (2.5%)</span>
                            <span id="serviceFee">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span class="fw-bold fs-5">Total Pembayaran</span>
                            <span class="fw-bold fs-4 text-dark" id="totalAmount">Rp 0</span>
                        </div>

                        <button type="submit" form="ticketForm" class="btn btn-neon w-100 py-3 rounded-3 mt-4 fw-bold" id="submitBtn" disabled>
                            Lanjutkan Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.btn-neon {
    background: linear-gradient(90deg, #ff007f, #ffdd00);
    color: white;
    font-size: 1.1rem;
    text-transform: uppercase;
    transition: all .3s ease;
    border: none;
}
.btn-neon:hover:not(:disabled) {
    box-shadow: 0 0 20px rgba(255,0,127,0.6), 0 0 30px rgba(255,221,0,0.6);
    transform: translateY(-2px);
    color: white;
}
.btn-neon:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    background: #6c757d;
}
.payment-btn.active {
    background: #ff007f;
    color: #fff;
    border-color: #ff007f;
}
.ticket-option {
    transition: all 0.3s ease;
    cursor: pointer;
}
.ticket-option:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.ticket-option.selected {
    border-color: #ff007f;
    background: rgba(255,0,127,0.05);
    box-shadow: 0 0 0 2px rgba(255,0,127,0.2);
}
</style>
@endpush

@push('scripts')
<script>
// Global variables
let timeLeft = 15 * 60;
let countdownInterval = null;

// Start countdown
function startCountdown() {
    if (countdownInterval) clearInterval(countdownInterval);
    
    const countdownEl = document.getElementById("countdown");
    if (!countdownEl) return;
    
    countdownInterval = setInterval(function() {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        
        countdownEl.textContent = minutes.toString().padStart(2, '0') + ':' + seconds.toString().padStart(2, '0');
        
        const badge = countdownEl.parentElement;
        if (timeLeft <= 2 * 60) {
            badge.className = 'badge bg-danger fs-6 px-3 py-2 shadow';
        } else if (timeLeft <= 5 * 60) {
            badge.className = 'badge bg-warning fs-6 px-3 py-2 shadow';
        } else {
            badge.className = 'badge bg-success fs-6 px-3 py-2 shadow';
        }
        
        if (timeLeft <= 0) {
            clearInterval(countdownInterval);
            document.getElementById('ticketForm').style.pointerEvents = 'none';
            document.getElementById('submitBtn').disabled = true;
            alert('Waktu pemesanan habis! Silakan refresh halaman.');
            return;
        }
        
        timeLeft--;
    }, 1000);
}

// Update pricing
function updatePricing() {
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const subtotalEl = document.getElementById('subtotalAmount');
    const totalEl = document.getElementById('totalAmount');
    const serviceFeeEl = document.getElementById('serviceFee');
    const ticketSummaryEl = document.getElementById('ticketSummary');
    const selectedTicketsEl = document.getElementById('selectedTickets');
    const submitBtn = document.getElementById('submitBtn');
    const serviceFeeRow = document.getElementById('serviceFeeRow');
    
    let subtotal = 0;
    let hasTickets = false;
    let ticketSummary = '';
    
    quantityInputs.forEach(function(input) {
        const quantity = parseInt(input.value) || 0;
        
        if (quantity > 0) {
            const card = input.closest('.ticket-option');
            const price = parseFloat(card.getAttribute('data-price'));
            const ticketClass = card.getAttribute('data-class');
            const total = quantity * price;
            
            subtotal += total;
            hasTickets = true;
            
            const displayClass = ticketClass === 'regular' ? 'Regular' : 'VIP';
            ticketSummary += '<div class="d-flex justify-content-between mb-1"><span>' + displayClass + ' x' + quantity + '</span><span class="fw-bold">Rp ' + total.toLocaleString('id-ID') + '</span></div>';
            
            card.classList.add('selected');
        } else {
            const card = input.closest('.ticket-option');
            if (card) card.classList.remove('selected');
        }
    });
    
    // Service fee (2.5% min 25,000)
    const serviceFee = subtotal > 0 ? Math.max(subtotal * 0.025, 25000) : 0;
    const total = subtotal + serviceFee;
    
    // Update display
    subtotalEl.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    serviceFeeEl.textContent = 'Rp ' + serviceFee.toLocaleString('id-ID');
    totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
    
    // Show/hide elements
    if (hasTickets) {
        ticketSummaryEl.style.display = 'block';
        selectedTicketsEl.innerHTML = ticketSummary;
        serviceFeeRow.style.display = 'flex';
    } else {
        ticketSummaryEl.style.display = 'none';
        serviceFeeRow.style.display = 'none';
    }
    
    // Check button state
    const hasPaymentMethod = document.getElementById('selectedPaymentMethod').value !== '';
    submitBtn.disabled = !hasTickets || !hasPaymentMethod;
}

// Select payment method
function selectPayment(button, method) {
    document.querySelectorAll('.payment-btn').forEach(function(btn) {
        btn.classList.remove('active');
    });
    
    button.classList.add('active');
    document.getElementById('selectedPaymentMethod').value = method;
    
    const paymentDetail = document.getElementById('paymentDetail');
    if (method === 'Kartu Kredit/Debit') {
        paymentDetail.innerHTML = '<div class="alert alert-info rounded-3 mt-3"><i class="fas fa-credit-card me-2"></i>Detail kartu akan diisi di halaman selanjutnya.</div>';
    } else if (method === 'Virtual Account') {
        paymentDetail.innerHTML = '<div class="alert alert-warning rounded-3 mt-3"><i class="fas fa-university me-2"></i>Nomor Virtual Account akan diberikan setelah konfirmasi.</div>';
    } else if (method === 'QRIS/E-Wallet') {
        paymentDetail.innerHTML = '<div class="alert alert-success rounded-3 mt-3 text-center"><i class="fas fa-qrcode me-2"></i>QR Code akan ditampilkan di halaman pembayaran.</div>';
    }
    
    updatePricing();
}

// Form validation
function validateForm(e) {
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const hasTickets = Array.from(quantityInputs).some(function(input) {
        return parseInt(input.value) > 0;
    });
    
    const hasPaymentMethod = document.getElementById('selectedPaymentMethod').value !== '';
    
    if (!hasTickets) {
        e.preventDefault();
        alert('Pilih minimal 1 tiket!');
        return false;
    }
    
    if (!hasPaymentMethod) {
        e.preventDefault();
        alert('Pilih metode pembayaran!');
        return false;
    }
    
    return true;
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    startCountdown();
    updatePricing();
    
    // Restore payment method if page reloaded with errors
    const savedPaymentMethod = document.getElementById('selectedPaymentMethod').value;
    if (savedPaymentMethod) {
        const paymentBtn = document.querySelector('[onclick*="' + savedPaymentMethod + '"]');
        if (paymentBtn) {
            selectPayment(paymentBtn, savedPaymentMethod);
        }
    }
    
    document.getElementById('ticketForm').addEventListener('submit', validateForm);
});
</script>
@endpush