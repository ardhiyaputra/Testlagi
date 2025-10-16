@extends('layouts.app')

@section('content')
<style>
    /* Custom CSS for Professional Dark Admin Panel Styling */
    .admin-panel-container {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 3rem 0;
        color: #ffffff;
        min-height: 100vh;
    }

    .admin-panel-container .container {
        max-width: 1200px;
        padding: 0 1rem;
    }

    .admin-panel-container h1 {
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 3rem;
        font-size: 2.5rem;
        text-align: center;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        letter-spacing: 1px;
    }

    .admin-panel-container .row {
        margin-bottom: 2rem;
    }

    .admin-panel-container .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: linear-gradient(135deg, #2c2c2c 0%, #1e1e1e 100%);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 2rem;
        position: relative;
        overflow: hidden;
        color: #ffffff;
        text-align: center;
    }

    .admin-panel-container .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #007bff, #28a745);
    }

    .admin-panel-container .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.4);
    }

    .admin-panel-container .card h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 1rem;
        text-shadow: 0 1px 2px rgba(0,0,0,0.3);
    }

    .admin-panel-container .card p {
        color: #adb5bd;
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        flex-grow: 1;
    }

    .admin-panel-container .btn {
        background: linear-gradient(135deg, #007bff, #0056b3);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,123,255,0.3);
        width: 100%;
        color: #ffffff;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .admin-panel-container .btn:hover {
        background: linear-gradient(135deg, #0056b3, #004085);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,123,255,0.4);
        color: #ffffff;
    }

    .admin-panel-container .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        box-shadow: 0 4px 12px rgba(40,167,69,0.3);
    }

    .admin-panel-container .btn-success:hover {
        background: linear-gradient(135deg, #20c997, #1ba87e);
        box-shadow: 0 6px 16px rgba(40,167,69,0.4);
    }

    .admin-panel-container .btn-warning {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #212529;
        box-shadow: 0 4px 12px rgba(255,193,7,0.3);
    }

    .admin-panel-container .btn-warning:hover {
        background: linear-gradient(135deg, #e0a800, #d39e00);
        color: #212529;
        box-shadow: 0 6px 16px rgba(255,193,7,0.4);
    }

    @media (max-width: 768px) {
        .admin-panel-container {
            padding: 2rem 0;
        }

        .admin-panel-container h1 {
            font-size: 2rem;
            margin-bottom: 2rem;
        }

        .admin-panel-container .card {
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .admin-panel-container .card h3 {
            font-size: 1.25rem;
        }

        .admin-panel-container .card p {
            font-size: 0.95rem;
        }

        .admin-panel-container .btn {
            padding: 0.75rem 1.5rem;
            font-size: 0.95rem;
        }
    }

    @media (max-width: 576px) {
        .admin-panel-container .row.g-4 {
            --bs-gutter-x: 1rem;
        }

        .admin-panel-container .col-md-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
</style>

<div class="admin-panel-container">
    <div class="container py-5">
        <h1 class="mb-5 text-center fw-bold">𓏬 Admin Control Panel</h1>

        <div class="row g-4 justify-content-center">
            <!-- Kelola Event -->
            <div class="col-md-4">
                <div class="card shadow-sm text-center p-4 h-100">
                    <h3 class="mb-3">📅 Event Management</h3>
                    <p>Create, edit, delete, hide, or show events.</p>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-primary w-100">Manage Events</a>
                </div>
            </div>

            <!-- Konfirmasi Tiket -->
            <div class="col-md-4">
                <div class="card shadow-sm text-center p-4 h-100">
                    <h3 class="mb-3">🎟 Ticket Verification</h3>
                    <p>User ticket validation: pending, confirmed, or rejected.</p>
                    <a href="{{ route('admin.tickets.index') }}" class="btn btn-success w-100">Kelola Tiket</a>
                </div>
            </div>

            <!-- Statistik -->
            <div class="col-md-4">
                <div class="card shadow-sm text-center p-4 h-100">
                    <h3 class="mb-3">📊 Statistics</h3>
                    <p>View event & ticket counts (feature in development).</p>
                    <a href="{{ route('admin.statistics') }}" class="btn btn-warning w-100">Lihat Statistik</a>
                </div>
            </div>

            <!-- 🔍 QR Scanner -->
            <div class="col-md-4">
                <div class="card shadow-sm text-center p-4 h-100">
                    <h3 class="mb-3">🔍 QR Ticket Scanner</h3>
                    <p>Scan and verify tickets directly using your camera.</p>
                    <a href="{{ route('admin.tickets.scan') }}" class="btn btn-warning w-100">Open Scanner</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
