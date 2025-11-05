<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Creator;
use Illuminate\Support\Str;

class CreatorController extends Controller
{
    // ================== USER - PUBLIC ==================
    
    // List featured creators (untuk homepage/landing)
    public function index()
    {
        $featuredCreators = Creator::where('is_featured', true)
            ->withCount('events')
            ->orderBy('followers_count', 'desc')
            ->get();

        $allCreators = Creator::withCount('events')
            ->orderBy('followers_count', 'desc')
            ->get();

        return view('creators.index', compact('featuredCreators', 'allCreators'));
    }

    // Creator profile page (show events)
    public function show($slug)
    {
        $creator = Creator::where('slug', $slug)
            ->withCount('events', 'followers')
            ->firstOrFail();

        $upcomingEvents = $creator->upcomingEvents()->get();
        $pastEvents = $creator->pastEvents()->get();

        $isFollowing = auth()->check() ? $creator->isFollowedBy(auth()->id()) : false;

        return view('creators.show', compact('creator', 'upcomingEvents', 'pastEvents', 'isFollowing'));
    }

    // Follow/Unfollow creator
    public function toggleFollow(Creator $creator)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ], 401);
        }

        $isNowFollowing = $creator->toggleFollow(auth()->id());

        return response()->json([
            'success' => true,
            'is_following' => $isNowFollowing,
            'followers_count' => $creator->followers_count,
            'message' => $isNowFollowing ? 'Berhasil follow creator!' : 'Berhasil unfollow creator!'
        ]);
    }

    // ================== ADMIN ==================
    
    public function adminIndex()
    {
        $creators = Creator::withCount('events', 'followers')
            ->latest()
            ->get();

        return view('admin.creators.index', compact('creators'));
    }

    public function create()
    {
        return view('admin.creators.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'is_featured' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('creators', 'public');
        }

        Creator::create($validated);

        return redirect()->route('admin.creators.index')
            ->with('success', 'Creator berhasil dibuat!');
    }

    public function edit(Creator $creator)
    {
        return view('admin.creators.edit', compact('creator'));
    }

    public function update(Request $request, Creator $creator)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'is_featured' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($creator->avatar && file_exists(storage_path('app/public/' . $creator->avatar))) {
                unlink(storage_path('app/public/' . $creator->avatar));
            }
            $validated['avatar'] = $request->file('avatar')->store('creators', 'public');
        }

        $creator->update($validated);

        return redirect()->route('admin.creators.index')
            ->with('success', 'Creator berhasil diupdate!');
    }

    public function destroy(Creator $creator)
    {
        // Delete avatar
        if ($creator->avatar && file_exists(storage_path('app/public/' . $creator->avatar))) {
            unlink(storage_path('app/public/' . $creator->avatar));
        }

        // Set events creator_id to null instead of deleting events
        $creator->events()->update(['creator_id' => null]);

        $creator->delete();

        return back()->with('success', 'Creator berhasil dihapus!');
    }

    public function toggleFeatured(Creator $creator)
    {
        $creator->update(['is_featured' => !$creator->is_featured]);

        $message = $creator->is_featured 
            ? 'Creator berhasil ditandai sebagai featured!' 
            : 'Creator berhasil dihapus dari featured!';

        return back()->with('success', $message);
    }
}