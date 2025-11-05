@extends('layouts.admin')

@section('title', 'Create Creator')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    <div class="max-w-2xl mx-auto">
        {{-- Header --}}
        <div class="mb-6">
            <a href="{{ route('admin.creators.index') }}" 
               class="text-purple-600 hover:text-purple-800 mb-2 inline-block">
                ← Back to Creators
            </a>
            <h1 class="text-3xl font-bold">Create New Creator</h1>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('admin.creators.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                {{-- Name --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Creator Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name') }}"
                           placeholder="e.g. John Doe"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('name') border-red-500 @enderror"
                           required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Slug akan dibuat otomatis dari nama</p>
                </div>

                {{-- Bio --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Bio/Description
                    </label>
                    <textarea name="bio" 
                              rows="4"
                              placeholder="Ceritakan tentang creator ini..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('bio') border-red-500 @enderror">{{ old('bio') }}</textarea>
                    @error('bio')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Avatar --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Avatar Image
                    </label>
                    <div class="flex items-center gap-4">
                        <div id="preview-container" class="hidden">
                            <img id="image-preview" 
                                 class="w-24 h-24 rounded-full object-cover border-2 border-gray-300" 
                                 alt="Preview">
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
                                Kosongkan untuk menggunakan avatar default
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
                               {{ old('is_featured') ? 'checked' : '' }}
                               class="w-5 h-5 text-purple-600 rounded focus:ring-2 focus:ring-purple-500">
                        <span class="ml-3">
                            <span class="text-sm font-medium text-gray-900">⭐ Mark as Featured Creator</span>
                            <span class="block text-xs text-gray-500">Featured creators akan tampil di homepage</span>
                        </span>
                    </label>
                </div>

                {{-- Divider --}}
                <hr class="my-6">

                {{-- Buttons --}}
                <div class="flex gap-3">
                    <button type="submit" 
                            class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition font-medium">
                        Create Creator
                    </button>
                    <a href="{{ route('admin.creators.index') }}" 
                       class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition font-medium">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('image-preview');
    const container = document.getElementById('preview-container');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection