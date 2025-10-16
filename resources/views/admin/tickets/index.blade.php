@extends('layouts.app')

@section('content')
<style>
    /* Elegant Monochrome Ticket Verification */
    .ticket-verification-container {
        background: #ffffffff;
        font-family: 'Inter', 'Segoe UI', sans-serif;
        padding: 2rem 0;
        min-height: 100vh;
    }

    .ticket-verification-container .container {
        max-width: 1400px;
        padding: 0 1.5rem;
    }

    .ticket-verification-container h2.fw-bold {
        color: #1f2937;
        font-weight: 700;
        margin-bottom: 2rem;
        font-size: 2rem;
    }

    /* Alert Styling - Subtle */
    .ticket-verification-container .alert {
        border: 1px solid;
        border-radius: 8px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }

    .ticket-verification-container .alert-success {
        background: #f0fdf4;
        color: #166534;
        border-color: #86efac;
    }

    .ticket-verification-container .alert-danger {
        background: #fef2f2;
        color: #991b1b;
        border-color: #fca5a5;
    }

    /* Card Styling */
    .ticket-verification-container .card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        overflow: hidden;
        background: #ffffff;
    }

    .ticket-verification-container .card-body {
        padding: 0;
    }

    /* Table Styling - Clean Monochrome */
    .ticket-verification-container .table {
        margin-bottom: 0;
        color: #1f2937;
    }

    .ticket-verification-container .table thead th {
        background: #1f2937;
        border: none;
        font-weight: 600;
        color: #ffffff;
        padding: 1rem 1rem;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        vertical-align: middle;
    }

    .ticket-verification-container .table tbody td {
        padding: 1rem 1rem;
        vertical-align: middle;
        border-color: #f3f4f6;
        transition: all 0.2s ease;
        color: #374151;
        font-weight: 500;
        background: #ffffff;
    }

    .ticket-verification-container .table-hover tbody tr:hover {
        background-color: #f9fafb !important;
    }

    .ticket-verification-container .table tbody td:first-child {
        font-weight: 700;
        color: #1f2937;
    }

    /* Badges - Monochrome */
    .ticket-verification-container .badge {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .ticket-verification-container .badge.bg-purple {
        background: #4b5563 !important;
        color: #fff;
    }

    .ticket-verification-container .badge.bg-info {
        background: #6b7280 !important;
        color: #fff;
    }

    .ticket-verification-container .badge.bg-warning {
        background: #d1d5db !important;
        color: #1f2937;
    }

    .ticket-verification-container .badge.bg-success {
        background: #374151 !important;
        color: #fff;
    }

    .ticket-verification-container .badge.bg-danger {
        background: #9ca3af !important;
        color: #fff;
    }

    .ticket-verification-container .badge.bg-secondary {
        background: #6b7280 !important;
        color: #fff;
    }

    /* Action Buttons - Subtle */
    .ticket-verification-container .btn-sm {
        padding: 0.5rem 1.25rem;
        font-size: 0.875rem;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 1px solid;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        margin: 0.25rem;
    }

    .ticket-verification-container .btn-success {
        background: #1f2937;
        color: #ffffff;
        border-color: #1f2937;
    }

    .ticket-verification-container .btn-success:hover {
        background: #111827;
        border-color: #111827;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }

    .ticket-verification-container .btn-danger {
        background: #6b7280;
        color: #ffffff;
        border-color: #6b7280;
    }

    .ticket-verification-container .btn-danger:hover {
        background: #4b5563;
        border-color: #4b5563;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }

    .ticket-verification-container em.text-muted {
        font-style: italic;
        color: #9ca3af !important;
        font-weight: 500;
    }

    /* Empty State */
    .ticket-verification-container .text-center.text-muted {
        color: #6b7280 !important;
        padding: 3rem 1rem;
        font-style: italic;
        font-weight: 500;
    }

    .ticket-verification-container .text-center.text-muted i {
        color: #9ca3af !important;
    }

    /* Table Responsive */
    .ticket-verification-container .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .ticket-verification-container {
            padding: 1rem 0;
        }

        .ticket-verification-container h2.fw-bold {
            font-size: 1.5rem;
        }

        .ticket-verification-container .table thead th,
        .ticket-verification-container .table tbody td {
            padding: 1rem 0.75rem;
            font-size: 0.875rem;
        }

        .ticket-verification-container .btn-sm {
            width: 100%;
            justify-content: center;
            margin: 0.25rem 0;
        }
    }
</style>

<div class="ticket-verification-container">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">🎟 Ticket Verification</h2>
        </div>

        {{-- Alert --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Event</th>
                                <th>Class</th>
                                <th>Qty</th>
                                <th>Status</th>
                                <th>Booking Date</th>
                                <th>Payment</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $ticket)
                                <tr>
                                    <td class="fw-semibold">{{ $loop->iteration }}</td>
                                    <td>{{ $ticket->user->name }}</td>
                                    <td>{{ $ticket->event->title }}</td>
                                    <td>
                                        @if($ticket->class === 'vip')
                                            <span class="badge bg-purple">VIP</span>
                                        @else
                                            <span class="badge bg-info">Reguler</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $ticket->quantity }}</td>
                                    <td>
                                        @if($ticket->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($ticket->status === 'confirmed')
                                            <span class="badge bg-success">Confirmed</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>{{ $ticket->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($ticket->payment_method) }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if($ticket->status === 'pending')
                                            <form action="{{ route('admin.tickets.confirm', $ticket->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    ✅ Confirm
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.tickets.reject', $ticket->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    ❌ Reject
                                                </button>
                                            </form>
                                        @else
                                            <em class="text-muted">No Action</em>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        <i class="bi bi-ticket-detailed fs-3 d-block mb-2"></i>
                                        No tickets available
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .bg-purple {
        background-color: #4b5563 !important;
    }
</style>
@endpush
@endsection