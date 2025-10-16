<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $events = Event::all();
        $tickets = Ticket::with('user', 'event')->get();
        return view('admin.dashboard', compact('events', 'tickets'));
    }

    // Create Event
    public function storeEvent(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('events', 'public');
        }

        Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Event berhasil dibuat.');
    }

    // Delete Event
    public function deleteEvent(Event $event)
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }
        $event->delete();
        return back()->with('success', 'Event berhasil dihapus.');
    }

    // Hide / Unhide Event
    public function toggleEvent(Event $event)
    {
        $event->is_hidden = !$event->is_hidden;
        $event->save();
        return back()->with('success', 'Status event diperbarui.');
    }

    // Konfirmasi Tiket
    public function confirmTicket(Ticket $ticket)
    {
        $ticket->update(['status' => 'confirmed']);
        return back()->with('success', 'Tiket berhasil dikonfirmasi.');
    }

    // Reject Tiket
    public function rejectTicket(Ticket $ticket)
    {
        $ticket->update(['status' => 'rejected']);
        return back()->with('success', 'Tiket ditolak.');
    }
}
