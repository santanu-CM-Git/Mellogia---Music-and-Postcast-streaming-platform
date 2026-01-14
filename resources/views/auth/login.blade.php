@extends('layouts.app')

@section('content')
<div style="max-width: 400px; margin: 50px auto; padding: 2rem; background-color: #1a1a1a; border-radius: 8px;">
    <h2 class="text-3xl font-bold mb-6 text-center">Login to Mellogia</h2>

    @if(session('error'))
        <div style="background-color: #ef4444; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div style="margin-bottom: 1rem;">
            <label for="email" style="display: block; margin-bottom: 0.5rem; color: #e5e5e5;">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required 
                   style="width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #404040; background-color: #282828; color: white;"
                   autofocus>
            @error('email')
                <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="password" style="display: block; margin-bottom: 0.5rem; color: #e5e5e5;">Password</label>
            <input type="password" id="password" name="password" required 
                   style="width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #404040; background-color: #282828; color: white;">
            @error('password')
                <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; color: #e5e5e5;">
                <input type="checkbox" name="remember" style="margin-right: 0.5rem;">
                Remember me
            </label>
        </div>

        <button type="submit" 
                style="width: 100%; padding: 0.75rem; background-color: #1DB954; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-bottom: 1rem;">
            Login
        </button>
    </form>

    <div style="text-align: center; margin: 1.5rem 0; color: #a3a3a3;">
        <span>or</span>
    </div>

    <a href="{{ route('google.login') }}" 
       style="display: block; width: 100%; padding: 0.75rem; background-color: #4285F4; color: white; text-align: center; border-radius: 4px; text-decoration: none; font-weight: bold; margin-bottom: 1rem;">
        Continue with Google
    </a>

    <div style="text-align: center; color: #a3a3a3;">
        Don't have an account? 
        <a href="{{ route('register') }}" style="color: #1DB954; text-decoration: none;">Register here</a>
    </div>
</div>
@endsection
