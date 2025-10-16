@extends('layouts.app')

@section('content')
<style>
    /* Custom CSS for Professional Dark Dashboard Styling - Scoped to Content */
    .dashboard-container {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0;
        color: #ffffff;
    }

    .dashboard-container .container {
        max-width: 1200px;
        padding: 0 1rem;
    }

    .dashboard-container .w-100 {
        width: 100%;
    }

    .dashboard-container h2.fw-bold {
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 2rem;
        font-size: 2rem;
        text-align: center;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }

    /* Stats Cards */
    .dashboard-container .row {
        margin-bottom: 2rem;
    }

    .dashboard-container .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #2c2c2c;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        color: #ffffff;
    }

    .dashboard-container .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--bs-primary), var(--bs-info));
    }

    .dashboard-container .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.5);
    }

    .dashboard-container .card h6 {
        font-size: 0.95rem;
        font-weight: 600;
        color: #adb5bd;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .dashboard-container .card h2, 
    .dashboard-container .card h3 {
        font-weight: 700;
        margin: 0;
        font-size: 2.5rem;
        line-height: 1.2;
    }

    /* Specific Card Colors */
    .dashboard-container .total-event .card::before {
        background: linear-gradient(90deg, #007bff, #0056b3);
    }

    .dashboard-container .total-event h2 {
        color: #007bff;
    }

    .dashboard-container .total-tickets .card::before {
        background: linear-gradient(90deg, #28a745, #20c997);
    }

    .dashboard-container .total-tickets h2 {
        color: #28a745;
    }

    .dashboard-container .pending .card::before {
        background: linear-gradient(90deg, #ffc107, #e0a800);
    }

    .dashboard-container .pending h3 {
        color: #ffc107;
    }

    .dashboard-container .confirmed .card::before {
        background: linear-gradient(90deg, #28a745, #20c997);
    }

    .dashboard-container .confirmed h3 {
        color: #28a745;
    }

    .dashboard-container .rejected .card::before {
        background: linear-gradient(90deg, #dc3545, #c82333);
    }

    .dashboard-container .rejected h3 {
        color: #dc3545;
    }

    /* Best Event Card */
    .dashboard-container .best-event-card {
        background: linear-gradient(135deg, #2c2c2c 0%, #1e1e1e 100%);
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-top: 2rem;
        padding: 2rem;
        text-align: center;
        position: relative;
        color: #ffffff;
    }

    .dashboard-container .best-event-card::before {
        content: '🏆';
        position: absolute;
        top: -10px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 2rem;
        background: #2c2c2c;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.5);
    }

    .dashboard-container .best-event-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(0,0,0,0.5);
    }

    .dashboard-container .best-event-card h5 {
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }

    .dashboard-container .best-event-card p {
        margin-bottom: 0.5rem;
        color: #adb5bd;
    }

    .dashboard-container .best-event-card strong {
        color: #007bff;
        font-weight: 700;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem 0;
            min-height: auto;
        }

        .dashboard-container h2.fw-bold {
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
        }

        .dashboard-container .row {
            margin-bottom: 1.5rem;
        }

        .dashboard-container .col-md-2 {
            margin-bottom: 1rem;
        }

        .dashboard-container .card {
            padding: 1rem;
        }

        .dashboard-container .card h2, 
        .dashboard-container .card h3 {
            font-size: 2rem;
        }

        .dashboard-container .card h6 {
            font-size: 0.9rem;
        }

        .dashboard-container .best-event-card {
            padding: 1.5rem;
            margin-top: 1.5rem;
        }

        .dashboard-container .best-event-card h5 {
            font-size: 1.25rem;
        }
    }

    @media (max-width: 576px) {
        .dashboard-container .row.g-4 {
            --bs-gutter-x: 1rem;
        }

        .dashboard-container .col-md-2 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }

    /* Ensure full height on larger screens */
    .dashboard-container .d-flex.align-items-center.justify-content-center {
        min-height: 90vh;
    }
</style>

<div class="dashboard-container d-flex align-items-center justify-content-center min-vh-90">
    <div class="container">
        <div class="w-100">
            <h2 class="fw-bold mb-4 text-center">📊 Statistik Sistem</h2>

            <div class="row g-4 justify-content-center">
                <div class="col-md-2 total-event">
                    <div class="card shadow-sm text-center p-3 h-100">
                        <h6>Total Event</h6>
                        <h2 class="fw-bold text-primary">{{ $totalEvents }}</h2>
                    </div>
                </div>

                <div class="col-md-2 total-tickets">
                    <div class="card shadow-sm text-center p-3 h-100">
                        <h6>Total Tickets</h6>
                        <h2 class="fw-bold text-success">{{ $totalTickets }}</h2>
                    </div>
                </div>

                <div class="col-md-2 pending">
                    <div class="card shadow-sm text-center p-3 h-100">
                        <h6>Pending</h6>
                        <h3 class="text-warning">{{ $pending }}</h3>
                    </div>
                </div>

                <div class="col-md-2 confirmed">
                    <div class="card shadow-sm text-center p-3 h-100">
                        <h6>Confirmed</h6>
                        <h3 class="text-success">{{ $confirmed }}</h3>
                    </div>
                </div>

                <div class="col-md-2 rejected">
                    <div class="card shadow-sm text-center p-3 h-100">
                        <h6>Rejected</h6>
                        <h3 class="text-danger">{{ $rejected }}</h3>
                    </div>
                </div>
            </div>

            @if($bestEvent)
                <div class="best-event-card shadow-sm">
                    <div class="card-body text-center">
                        <h5>Best Selling Events</h5>
                        <p><strong>{{ $bestEvent->title }}</strong></p>
                        <p>Total Tickets Sold: <span class="fw-bold">{{ $bestEvent->tickets_count }}</span></p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection