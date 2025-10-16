<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;

class StatisticController extends Controller
{
    public function index()
    {
        // Total event
        $totalEvents = Event::count();

        // Total tiket
        $totalTickets = Ticket::count();

        // Tiket berdasarkan status
        $pending = Ticket::where('status', 'pending')->count();
        $confirmed = Ticket::where('status', 'confirmed')->count();
        $rejected = Ticket::where('status', 'rejected')->count();

        // Event terlaris (paling banyak tiket terjual)
        $bestEvent = Event::withCount('tickets')
            ->orderBy('tickets_count', 'desc')
            ->first();

        return view('admin.statistics.index', compact(
            'totalEvents',
            'totalTickets',
            'pending',
            'confirmed',
            'rejected',
            'bestEvent'
        ));
    }
}
