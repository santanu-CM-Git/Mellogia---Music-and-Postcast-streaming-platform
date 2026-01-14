@extends('layouts.app')

@section('title', 'Welcome! Set Your Preferences')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-bold mb-2">Welcome to {{ \App\Models\SiteSetting::getAppName() }}!</h1>
        <p class="text-gray-400">Let's personalize your music experience</p>
    </div>

    <form method="POST" action="{{ route('onboarding.store') }}" class="space-y-8">
        @csrf

        <!-- Follow Artists Section -->
        <section class="bg-gray-800 p-6 rounded-lg">
            <h2 class="text-2xl font-bold mb-4">Follow Your Favorite Artists</h2>
            <p class="text-gray-400 mb-4">Select artists you'd like to follow. Their songs will appear first on your home screen.</p>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 max-h-96 overflow-y-auto">
                @foreach($artists as $artist)
                <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-700 cursor-pointer transition">
                    <input type="checkbox" 
                           name="artists[]" 
                           value="{{ $artist->id }}"
                           class="w-5 h-5 rounded border-gray-600 bg-gray-700 text-green-500 focus:ring-green-500">
                    <div class="flex-1">
                        <div class="font-medium">{{ $artist->name }}</div>
                        <div class="text-sm text-gray-400">{{ $artist->songs_count }} songs</div>
                    </div>
                </label>
                @endforeach
            </div>
        </section>

        <!-- Language Preferences Section -->
        @if($languages->count() > 0)
        <section class="bg-gray-800 p-6 rounded-lg">
            <h2 class="text-2xl font-bold mb-4">Preferred Languages</h2>
            <p class="text-gray-400 mb-4">Select languages you prefer. Songs in these languages will be prioritized.</p>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($languages as $language)
                <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-700 cursor-pointer transition">
                    <input type="checkbox" 
                           name="languages[]" 
                           value="{{ $language }}"
                           class="w-5 h-5 rounded border-gray-600 bg-gray-700 text-green-500 focus:ring-green-500">
                    <span class="font-medium">{{ $language }}</span>
                </label>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Category Preferences Section -->
        @if($categories->count() > 0)
        <section class="bg-gray-800 p-6 rounded-lg">
            <h2 class="text-2xl font-bold mb-4">Preferred Categories</h2>
            <p class="text-gray-400 mb-4">Select music categories you enjoy. Songs in these categories will be prioritized.</p>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($categories as $category)
                <label class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-700 cursor-pointer transition">
                    <input type="checkbox" 
                           name="categories[]" 
                           value="{{ $category->name }}"
                           class="w-5 h-5 rounded border-gray-600 bg-gray-700 text-green-500 focus:ring-green-500">
                    <span class="font-medium">{{ $category->name }}</span>
                </label>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Submit Button -->
        <div class="flex justify-center">
            <button type="submit" 
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-500 px-8 py-3 text-lg font-semibold text-white shadow-sm transition hover:bg-green-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600">
                Continue to Home
            </button>
        </div>

        <p class="text-center text-gray-400 text-sm">
            You can skip any section. You can always update your preferences later.
        </p>
    </form>
</div>
@endsection

