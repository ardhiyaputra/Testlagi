@extends('layouts.admin')

@section('title', 'Edit Creator')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    <div class="max-w-2xl mx-auto">
        {{-- Header --}}
        <div class="mb-6">
            <a href="{{ route('admin.creators.index') }}" 
               class="text-purple-600 hover:text-purple-800 mb-2 inline-block">
                ← Back to Creators
            </a>
            <h1 class="text-3xl font-bold">Edit Creator</h1>
            <p class="text-gray-600 mt-1">Update information for {{ $creator->name }}</p>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('admin.creators.update', $creator) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Name --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Creator Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name', $creator->name) }}"
                           placeholder="e.g. John Doe"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('name') border-red-500 @enderror"
                           required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">
                        Current slug: <span class="font-mono">{{ $creator->slug }}</span>
                    </p>
                </div>

                {{-- Bio --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Bio/Description
                    </label>
                    <textarea name="bio" 
                              rows="4"
                              placeholder="Ceritakan tentang creator ini..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('bio') border-red-500 @enderror">{{ old('bio', $creator->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Avatar --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Avatar Image
                    </label>
                    
                    {{-- Current Avatar --}}
                    <div class="mb-3">
                        <p class="text-xs text-gray-600 mb-2">Current Avatar:</p>
                        <img src="{{ $creator->avatar_url }}" 
                             alt="{{ $creator->name }}"
                             class="w-24 h-24 rounded-full object-cover border-2 border-gray-300"
                             id="current-avatar">
                    </div>

                    {{-- New Avatar Upload --}}
                    <div class="flex items-center gap-4">
                        <div id="preview-container" class="hidden">
                            <img id="image-preview" 
                                 class="w-24 h-24 rounded-full object-cover border-2 border-purple-500" 
                                 alt="New Preview">
                        </div>
                        <div class="flex-1">
                            <input type="file" 
                                   name="avatar" 
                                   id="avatar-input"
                                   accept="image/jpeg,image/png,image/jpg"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 @error('avatar') border-red-500 @enderror"
                                   onchange="previewImage(event)">
                            <p class="text-xs text-gray-500 mt-1">
                                Format: JPG, PNG, JPEG (Max: 2MB)
                                <br>
                                Upload gambar baru untuk mengganti avatar
                            </p>
                        </div>
                    </div>
                    @error('avatar')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Featured Checkbox --}}
                <div class="mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" 
                               name="is_featured" 
                               value="1"
                               {{ old('is_featured', $creator->is_featured) ? 'checked' : '' }}
                               class="w-5 h-5 text-purple-600 rounded focus:ring-2 focus:ring-purple-500">
                        <span class="ml-3">
                            <span class="text-sm font-medium text-gray-900">⭐ Mark as Featured Creator</span>
                            <span class="block text-xs text-gray-500">Featured creators akan tampil di homepage</span>
                        </span>
                    </label>
                </div>

                {{-- Stats Info (Read-only) --}}
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Creator Statistics</h3>
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="bg-white rounded-lg p-3 border">
                            <p class="text-2xl font-bold text-purple-600">{{ $creator->events_count }}</p>
                            <p class="text-xs text-gray-600">Total Events</p>
                        </div>
                        <div class="bg-white rounded-lg p-3 border">
                            <p class="text-2xl font-bold text-purple-600">{{ $creator->followers_count }}</p>
                            <p class="text-xs text-gray-600">Followers</p>
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <hr class="my-6">

                {{-- Buttons --}}
                <div class="flex gap-3">
                    <button type="submit" 
                            class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition font-medium">
                        Update Creator
                    </button>
                    <a href="{{ route('admin.creators.index') }}" 
                       class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition font-medium">
                        Cancel
                    </a>
                    <a href="{{ route('creators.show', $creator->slug) }}" 
                       target="_blank"
                       class="ml-auto bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                        View Profile
                    </a>
                </div>
            </form>
        </div>

        {{-- Danger Zone --}}
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 mt-6">
            <h3 class="text-lg font-semibold text-red-800 mb-2">Danger Zone</h3>
            <p class="text-sm text-red-600 mb-4">
                Deleting this creator will set all related events to have no creator. This action cannot be undone.
            </p>
            <form action="{{ route('admin.creators.destroy', $creator) }}" 
                  method="POST" 
                  onsubmit="return confirm('Are you sure? All events from this creator will be unlinked (but not deleted).')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition font-medium">
                    Delete Creator
                </button>
            </form>
        </div>
    </div>

</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('image-preview');
    const container = document.getElementById('preview-container');
    const currentAvatar = document.getElementById('current-avatar');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('hidden');
            currentAvatar.style.opacity = '0.5';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection