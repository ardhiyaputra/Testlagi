@extends('admin.layouts.app')

@section('title', 'Manage Creators')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Manage Creators</h1>
        <a href="{{ route('admin.creators.create') }}" 
           class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition">
            + Add Creator
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
    @endif

    {{-- Creators Table --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Creator</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Events</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Followers</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($creators as $creator)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-12 w-12">
                                <img class="h-12 w-12 rounded-full object-cover" 
                                     src="{{ $creator->avatar_url }}" 
                                     alt="{{ $creator->name }}">
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $creator->name }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $creator->slug }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $creator->events_count }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $creator->followers_count }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($creator->is_featured)
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            ⭐ Featured
                        </span>
                        @else
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                            Regular
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        {{-- Toggle Featured --}}
                        <form action="{{ route('admin.creators.toggleFeatured', $creator) }}" 
                              method="POST" 
                              class="inline">
                            @csrf
                            <button type="submit" 
                                    class="text-yellow-600 hover:text-yellow-900">
                                {{ $creator->is_featured ? 'Unfeature' : 'Feature' }}
                            </button>
                        </form>

                        {{-- Edit --}}
                        <a href="{{ route('admin.creators.edit', $creator) }}" 
                           class="text-indigo-600 hover:text-indigo-900">
                            Edit
                        </a>

                        {{-- View --}}
                        <a href="{{ route('creators.show', $creator->slug) }}" 
                           target="_blank"
                           class="text-green-600 hover:text-green-900">
                            View
                        </a>

                        {{-- Delete --}}
                        <form action="{{ route('admin.creators.destroy', $creator) }}" 
                              method="POST" 
                              class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus creator ini? Events akan tetap ada tapi tidak terhubung dengan creator.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="text-red-600 hover:text-red-900">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        Belum ada creator. <a href="{{ route('admin.creators.create') }}" class="text-purple-600 hover:underline">Buat creator baru</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection