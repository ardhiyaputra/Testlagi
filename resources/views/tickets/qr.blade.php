@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            @foreach($qrCodes as $index => $qrData)
            <div class="ticket-wrapper mb-4">
                <div class="ticket-header">
                    <div class="ticket-logo">
                        <div class="logo-circle">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                    </div>
                    <h1 class="ticket-type">E-TICKET</h1>
                    <div class="ticket-status">
                        <span class="status-indicator"></span>
                        <span class="status-text">CONFIRMED</span>
                    </div>
                </div>

                <div class="ticket-event">
                    <h2 class="event-title">{{ $ticket->event->title }}</h2>
                    <div class="event-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span>{{ \Carbon\Carbon::parse($ticket->event->event_date)->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span>{{ \Carbon\Carbon::parse($ticket->event->event_date)->format('H:i') }} WIB</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $ticket->event->location ?? 'Lokasi akan diumumkan' }}</span>
                        </div>
                    </div>
                </div>

                <div class="ticket-qr text-center my-3">
                    <div class="qr-frame d-inline-block p-3 bg-white rounded shadow-sm">
                        {!! QrCode::size(200)->encoding('UTF-8')->generate($qrData) !!}
                    </div>
                    <p class="qr-text mt-2 small text-muted">Tiket #{{ $index + 1 }} dari {{ $ticket->quantity }}</p>
                </div>
            </div>
            @endforeach

            <div class="text-center mt-4">
                <button onclick="window.print()" class="btn btn-primary px-4 py-2 rounded-3">
                    <i class="fas fa-print me-2"></i>Cetak Semua Tiket
                </button>
                <a href="{{ route('tickets.my') }}" class="btn btn-secondary px-4 py-2 rounded-3 ms-2">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
