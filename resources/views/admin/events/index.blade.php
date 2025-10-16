@extends('layouts.app')

@section('content')
<style>
    /* Custom CSS for Professional Event List Styling - Scoped to Content */
    .event-list-container {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 2rem 0;
    }

    .event-list-container .container {
        max-width: 1200px;
        padding-left: 1rem;
        padding-right: 1rem;
    }

    .event-list-container .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .event-list-container .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .event-list-container .card-body {
        padding: 2rem;
        background: #ffffff;
    }

    .event-list-container h4.fw-bold {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 0;
        font-size: 1.5rem;
    }

    .event-list-container .d-flex.justify-content-between.align-items-center {
        margin-bottom: 2rem;
    }

    .event-list-container .btn-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,123,255,0.3);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .event-list-container .btn-primary:hover {
        background: linear-gradient(135deg, #0056b3, #004085);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,123,255,0.4);
    }

    /* Alert Styling */
    .event-list-container .alert {
        border: none;
        border-radius: 8px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        font-weight: 500;
    }

    .event-list-container .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        color: #155724;
        border-left: 4px solid #28a745;
    }

    /* Table Styling */
    .event-list-container .table {
        margin-bottom: 0;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .event-list-container .table thead th {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border: none;
        font-weight: 600;
        color: #495057;
        padding: 1rem;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .event-list-container .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-color: #f1f3f4;
        transition: background-color 0.3s ease;
    }

    .event-list-container .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transform: scale(1.01);
    }

    .event-list-container .table tbody td.fw-semibold {
        color: #2c3e50;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .event-list-container .text-muted {
        color: #6c757d !important;
    }

    /* Image in Table */
    .event-list-container img.rounded.shadow-sm {
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .event-list-container img.rounded.shadow-sm:hover {
        transform: scale(1.05);
    }

    .event-list-container .text-muted.fst-italic {
        font-style: italic;
        color: #adb5bd !important;
    }

    /* Badges */
    .event-list-container .badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .event-list-container .badge.bg-success {
        background: linear-gradient(135deg, #28a745, #20c997) !important;
    }

    .event-list-container .badge.bg-secondary {
        background: linear-gradient(135deg, #6c757d, #5a6268) !important;
        color: #ffffff;
    }

    /* Action Buttons */
    .event-list-container .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        border: none;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .event-list-container .btn-warning {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #212529;
    }

    .event-list-container .btn-warning:hover {
        background: linear-gradient(135deg, #e0a800, #d39e00);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(255,193,7,0.3);
    }

    .event-list-container .btn-danger {
        background: linear-gradient(135deg, #dc3545, #c82333);
    }

    .event-list-container .btn-danger:hover {
        background: linear-gradient(135deg, #c82333, #bd2130);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(220,53,69,0.3);
    }

    .event-list-container .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
    }

    .event-list-container .btn-success:hover {
        background: linear-gradient(135deg, #20c997, #1ba87e);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(40,167,69,0.3);
    }

    .event-list-container .btn-secondary {
        background: linear-gradient(135deg, #6c757d, #5a6268);
    }

    .event-list-container .btn-secondary:hover {
        background: linear-gradient(135deg, #5a6268, #545b62);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(108,117,125,0.3);
    }

    .event-list-container .d-flex.justify-content-center.gap-2 {
        gap: 0.5rem;
    }

    /* Empty State */
    .event-list-container .text-center.text-muted.py-4 {
        padding: 3rem 1rem !important;
        color: #adb5bd !important;
        font-style: italic;
    }

    .event-list-container .bi-calendar-x {
        color: #dee2e6;
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .event-list-container {
            padding: 1rem 0;
        }

        .event-list-container .container {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }

        .event-list-container .card-body {
            padding: 1.5rem;
        }

        .event-list-container .table thead th,
        .event-list-container .table tbody td {
            padding: 0.75rem;
            font-size: 0.9rem;
        }

        .event-list-container .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch;
        }

        .event-list-container .btn-primary {
            justify-content: center;
        }

        .event-list-container .d-flex.justify-content-center.gap-2 {
            flex-wrap: wrap;
            justify-content: center;
        }

        .event-list-container img.rounded.shadow-sm {
            width: 80px;
            height: 50px;
        }
    }

    /* Table Responsive Enhancements */
    .event-list-container .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }
</style>

<div class="event-list-container">
    <div class="container py-1">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">📅 Event List</h4>
                    <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Create Event
                    </a>
                </div>

                {{-- Alert --}}
                @if(session('success'))
                    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events as $event)
                            <tr>
                                <td class="fw-semibold">{{ $loop->iteration }}</td>
                                <td>{{ $event->title }}</td>
                                <td class="text-muted">{{ Str::limit($event->description, 60) }}</td>
                                <td>
                                    @if($event->image)
                                        <img src="{{ asset('storage/' . $event->image) }}" 
                                             alt="{{ $event->title }}" 
                                             class="rounded shadow-sm" 
                                             style="width: 100px; height: 60px; object-fit: cover;">
                                    @else
                                        <span class="text-muted fst-italic">No image</span>
                                    @endif
                                </td>
                                <td>
                                    @if($event->is_hidden)
                                        <span class="badge bg-secondary">Hidden</span>
                                    @else
                                        <span class="badge bg-success">Active</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.events.edit', $event) }}" 
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form action="{{ route('admin.events.destroy', $event) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete this event?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>

                                        @if($event->is_hidden)
                                            <form action="{{ route('admin.events.unhide', $event) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-eye"></i> Unhide
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.events.hide', $event) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-secondary">
                                                    <i class="bi bi-eye-slash"></i> Hide
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                                    No events available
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
@endsection