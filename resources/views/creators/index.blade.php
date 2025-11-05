@extends('layouts.app')

@section('title', 'Favorite Creators')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    {{-- Featured Creators Section --}}
    @if($featuredCreators->count() > 0)
    <div class="mb-12">
        <h2 class="text-3xl font-bold mb-6">⭐ Featured Creators</h2>
        
        <div class="flex gap-6 overflow-x-auto pb-4 scrollbar-hide">
            @foreach($featuredCreators as $creator)
            <a href="{{ route('creators.show', $creator->slug) }}" 
               class="flex-shrink-0 text-center group">
                <div class="w-24 h-24 mx-auto mb-3 rounded-full overflow-hidden ring-4 ring-purple-500 ring-offset-2 group-hover:ring-purple-600 transition">
                    <img src="{{ $creator->avatar_url }}" 
                         alt="{{ $creator->name }}"
                         class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-sm group-hover:text-purple-600 transition">
                    {{ $creator->name }}
                </h3>
                <p class="text-xs text-gray-500">
                    {{ $creator->events_count }} Events
                </p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- All Creators Grid --}}
    <div>
        <h2 class="text-3xl font-bold mb-6">All Creators</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            @forelse($allCreators as $creator)
            <a href="{{ route('creators.show', $creator->slug) }}" 
               class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-4 text-center group">
                <div class="w-20 h-20 mx-auto mb-3 rounded-full overflow-hidden ring-2 ring-gray-200 group-hover:ring-purple-500 transition">
                    <img src="{{ $creator->avatar_url }}" 
                         alt="{{ $creator->name }}"
                         class="w-full h-full object-cover">
                </div>
                <h3 class="font-semibold text-sm mb-1 group-hover:text-purple-600 transition">
                    {{ $creator->name }}
                </h3>
                <p class="text-xs text-gray-500 mb-2">
                    {{ $creator->followers_count }} Followers
                </p>
                <p class="text-xs text-purple-600 font-medium">
                    {{ $creator->events_count }} Events
                </p>
                
                @if($creator->is_featured)
                <span class="inline-block mt-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">
                    ⭐ Featured
                </span>
                @endif
            </a>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">Belum ada creator.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<style>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
@endsection