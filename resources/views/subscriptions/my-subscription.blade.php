@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 2rem;">
    <h2 class="text-4xl font-bold mb-6">My Subscription</h2>

    @if($user->hasActiveSubscription())
        <div style="background-color: #1a1a1a; border-radius: 8px; padding: 2rem; margin-bottom: 2rem;">
            @if($user->isOnTrial())
                <div style="background-color: #1DB954; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                    <strong>🎵 Free Trial Active</strong>
                    <p style="margin-top: 0.5rem; margin-bottom: 0;">Your trial expires on {{ $user->trial_ends_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
            @endif

            @if($user->subscription)
                <h3 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 1rem;">{{ $user->subscription->name }}</h3>
                
                @if($user->subscription_expires_at)
                    <p style="color: #a3a3a3; margin-bottom: 1rem;">
                        Subscription expires on: <strong style="color: white;">{{ $user->subscription_expires_at->format('F j, Y \a\t g:i A') }}</strong>
                    </p>
                @endif

                @if($user->subscription->description)
                    <p style="color: #e5e5e5; margin-bottom: 1rem;">{{ $user->subscription->description }}</p>
                @endif

                <div style="margin-top: 1.5rem;">
                    <a href="{{ route('subscriptions.index') }}" 
                       style="display: inline-block; padding: 0.75rem 1.5rem; background-color: #1DB954; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
                        Change Plan
                    </a>
                </div>
            @endif
        </div>
    @else
        <div style="background-color: #ef4444; color: white; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
            <strong>⚠️ No Active Subscription</strong>
            <p style="margin-top: 0.5rem; margin-bottom: 0;">You need an active subscription to play songs.</p>
        </div>

        <div style="text-align: center;">
            <a href="{{ route('subscriptions.index') }}" 
               style="display: inline-block; padding: 1rem 2rem; background-color: #1DB954; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 1.1rem;">
                Choose a Subscription Plan
            </a>
        </div>
    @endif
</div>
@endsection
