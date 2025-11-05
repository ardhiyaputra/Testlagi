@extends('layouts.app')

@section('title', $creator->name . ' - Creator Profile')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    {{-- Creator Header --}}
    <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-8 mb-8 text-white">
        <div class="flex flex-col md:flex-row items-center gap-6">
            {{-- Avatar --}}
            <div class="w-32 h-32 rounded-full overflow-hidden ring-4 ring-white shadow-xl flex-shrink-0">
                <img src="{{ $creator->avatar_url }}" 
                     alt="{{ $creator->name }}"
                     class="w-full h-full object-cover">
            </div>
            
            {{-- Info --}}
            <div class="flex-1 text-center md:text-left">
                <h1 class="text-4xl font-bold mb-2">{{ $creator->name }}</h1>
                
                @if($creator->bio)
                <p class="text-lg opacity-90 mb-4">{{ $creator->bio }}</p>
                @endif
                
                <div class="flex flex-wrap gap-4 justify-center md:justify-start text-sm">
                    <div class="bg-white/20 backdrop-blur px-4 py-2 rounded-lg">
                        <span class="font-semibold">{{ $creator->events_count }}</span> Events
                    </div>
                    <div class="bg-white/20 backdrop-blur px-4 py-2 rounded-lg">
                        <span class="font-semibold" id="followers-count">{{ $creator->followers_count }}</span> Followers
                    </div>
                </div>
            </div>
            
            {{-- Follow Button --}}
            @auth
            <div class="flex-shrink-0">
                <button onclick="toggleFollow({{ $creator->id }})" 
                        id="follow-btn"
                        data-following="{{ $isFollowing ? 'true' : 'false' }}"
                        class="px-6 py-3 rounded-lg font-semibold transition shadow-lg {{ $isFollowing ? 'bg-white text-purple-600 hover:bg-gray-100' : 'bg-purple-600 text-white hover:bg-purple-700' }}">
                    <span id="follow-text">{{ $isFollowing ? '✓ Following' : '+ Follow' }}</span>
                </button>
            </div>
            @else
            <div class="flex-shrink-0">
                <a href="{{ route('login') }}" 
                   class="inline-block px-6 py-3 bg-white text-purple-600 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                    Login to Follow
                </a>
            </div>
            @endauth
        </div>
    </div>

    {{-- Upcoming Events --}}
    @if($upcomingEvents->count() > 0)
    <div class="mb-12">
        <h2 class="text-2xl font-bold mb-6">🎉 Upcoming Events</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($upcomingEvents as $event)
            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition overflow-hidden">
                <div class="h-48 bg-gray-200 overflow-hidden">
                    <img src="{{ $event->image_url }}" 
                         alt="{{ $event->title }}"
                         class="w-full h-full object-cover">
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-lg mb-2 line-clamp-2">{{ $event->title }}</h3>
                    <p class="text-sm text-gray-600 mb-3">
                        📅 {{ $event->formatted_date }}
                    </p>
                    @if($event->location)
                    <p class="text-sm text-gray-600 mb-3">
                        📍 {{ $event->location }}
                    </p>
                    @endif
                    <a href="{{ route('events.detail', $event->id) }}" 
                       class="inline-block w-full text-center bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Past Events --}}
    @if($pastEvents->count() > 0)
    <div>
        <h2 class="text-2xl font-bold mb-6">📚 Past Events</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($pastEvents as $event)
            <div class="bg-white rounded-lg shadow hover:shadow-md transition overflow-hidden opacity-75 hover:opacity-100">
                <div class="h-32 bg-gray-200 overflow-hidden">
                    <img src="{{ $event->image_url }}" 
                         alt="{{ $event->title }}"
                         class="w-full h-full object-cover">
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-sm mb-1 line-clamp-2">{{ $event->title }}</h3>
                    <p class="text-xs text-gray-500">
                        {{ $event->event_date->format('d M Y') }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Empty State --}}
    @if($upcomingEvents->count() === 0 && $pastEvents->count() === 0)
    <div class="text-center py-12">
        <p class="text-gray-500 text-lg">Creator ini belum memiliki event.</p>
    </div>
    @endif

</div>

@auth
<script>
async function toggleFollow(creatorId) {
    const btn = document.getElementById('follow-btn');
    const text = document.getElementById('follow-text');
    const countEl = document.getElementById('followers-count');
    const isFollowing = btn.dataset.following === 'true';
    
    try {
        const response = await fetch(`/creators/${creatorId}/toggle-follow`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Update button
            btn.dataset.following = data.is_following;
            text.textContent = data.is_following ? '✓ Following' : '+ Follow';
            
            if (data.is_following) {
                btn.className = 'px-6 py-3 rounded-lg font-semibold transition shadow-lg bg-white text-purple-600 hover:bg-gray-100';
            } else {
                btn.className = 'px-6 py-3 rounded-lg font-semibold transition shadow-lg bg-purple-600 text-white hover:bg-purple-700';
            }
            
            // Update count
            countEl.textContent = data.followers_count;
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan. Silakan coba lagi.');
    }
}
</script>
@endauth
@endsection