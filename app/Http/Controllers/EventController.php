<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Creator; // ✅ TAMBAHAN

class EventController extends Controller
{
    // ================== ADMIN ==================
    public function index()
    {
        $events = Event::with('creator')->latest()->get(); // ✅ TAMBAHAN: with creator
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $creators = Creator::orderBy('name')->get(); // ✅ TAMBAHAN
        return view('admin.events.create', compact('creators'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'creator_id' => 'nullable|exists:creators,id', // ✅ TAMBAHAN
            'title' => 'required|string|max:255',
            'description' => 'required',
            'event_date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'category' => 'required|in:featured,upcoming',
            'quota' => 'required|integer|min:1',
            'regular_quota' => 'nullable|integer|min:0',
            'regular_price' => 'nullable|numeric|min:0',
            'vip_quota' => 'nullable|integer|min:0',
            'vip_price' => 'nullable|numeric|min:0',
            'payment_methods' => 'nullable|array|min:0',
            'payment_methods.*' => 'string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Default payment methods kalau admin tidak isi
        $defaultMethods = ['Transfer Bank','QRIS','OVO','Gopay','Dana'];
        $validated['payment_methods'] = json_encode(
            $request->payment_methods ?? $defaultMethods
        );

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat!');
    }

    public function edit(Event $event)
    {
        $creators = Creator::orderBy('name')->get(); // ✅ TAMBAHAN
        return view('admin.events.edit', compact('event', 'creators'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'creator_id' => 'nullable|exists:creators,id', // ✅ TAMBAHAN
            'title' => 'required|string|max:255',
            'description' => 'required',
            'event_date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'category' => 'required|in:featured,upcoming',
            'quota' => 'required|integer|min:1',
            'regular_quota' => 'nullable|integer|min:0',
            'regular_price' => 'nullable|numeric|min:0',
            'vip_quota' => 'nullable|integer|min:0',
            'vip_price' => 'nullable|numeric|min:0',
            'payment_methods' => 'nullable|array|min:0',
            'payment_methods.*' => 'string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Default payment methods kalau admin tidak isi
        $defaultMethods = ['Transfer Bank','QRIS','OVO','Gopay','Dana'];
        $validated['payment_methods'] = json_encode(
            $request->payment_methods ?? $defaultMethods
        );

        if ($request->hasFile('image')) {
            // Delete old image
            if ($event->image && file_exists(storage_path('app/public/' . $event->image))) {
                unlink(storage_path('app/public/' . $event->image));
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diupdate!');
    }

    public function destroy(Event $event)
    {
        if ($event->image && file_exists(storage_path('app/public/' . $event->image))) {
            unlink(storage_path('app/public/' . $event->image));
        }
        $event->delete();
        return back()->with('success', 'Event berhasil dihapus');
    }

    public function hide(Event $event)
    {
        $event->update(['is_hidden' => true]);
        return back()->with('success', 'Event berhasil disembunyikan.');
    }

    public function unhide(Event $event)
    {
        $event->update(['is_hidden' => false]);
        return back()->with('success', 'Event berhasil ditampilkan kembali.');
    }

    // ================== USER ==================
    public function show(Event $event)
    {
        if ($event->is_hidden) {
            abort(404);
        }
        $event->load('creator'); // ✅ TAMBAHAN: load creator relationship
        return view('events.show', compact('event'));
    }

    public function detail(Event $event)
    {
        if ($event->is_hidden) {
            abort(404);
        }
        $event->load('creator'); // ✅ TAMBAHAN: load creator relationship
        return view('events.detail', compact('event'));
    }
}