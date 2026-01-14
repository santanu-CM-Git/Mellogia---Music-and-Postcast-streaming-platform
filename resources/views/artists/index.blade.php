@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Artists - Mellogia')

@section('content')
<div class="space-y-8">
    <h1 class="text-4xl font-bold">Artists</h1>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
        @foreach($artists as $artist)
        <a href="{{ route('artists.show', $artist) }}" class="bg-gray-800 p-4 rounded-lg hover:bg-gray-700 transition text-center group">
            <div class="relative mb-3">
                <img src="{{ $artist->image ? Storage::url($artist->image) : 'https://via.placeholder.com/300' }}" 
                     alt="{{ $artist->name }}" 
                     class="w-full aspect-square object-cover rounded-full">
            </div>
            <h3 class="font-medium truncate">{{ $artist->name }}</h3>
            <p class="text-sm text-gray-400">{{ $artist->songs_count }} songs</p>
        </a>
        @endforeach
    </div>
    {{ $artists->links() }}
</div>
@endsection
