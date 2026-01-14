@extends('layouts.app')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
    <h2 class="text-4xl font-bold mb-6">Choose Your Subscription</h2>

    @if(session('error'))
        <div style="background-color: #ef4444; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 2rem;">
            {{ session('error') }}
        </div>
    @endif

    @if($user->isOnTrial())
        <div style="background-color: #1DB954; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 2rem;">
            <strong>🎵 You're currently on a free trial!</strong> Your trial expires on {{ $user->trial_ends_at->format('F j, Y') }}.
        </div>
    @endif

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 2rem;">
        @foreach($subscriptions as $subscription)
            <div style="background-color: #1a1a1a; border-radius: 8px; padding: 2rem; border: 2px solid {{ str_contains(strtolower($subscription->duration), 'year') ? '#1DB954' : '#404040' }};">
                <h3 style="font-size: 1.5rem; font-weight: bold; margin-bottom: 0.5rem;">{{ $subscription->name }}</h3>
                
                @if($subscription->description)
                    <p style="color: #a3a3a3; margin-bottom: 1.5rem; font-size: 0.9rem;">{{ $subscription->description }}</p>
                @endif

                <div style="margin-bottom: 1.5rem;">
                    <span style="font-size: 2.5rem; font-weight: bold;">${{ number_format($subscription->price, 2) }}</span>
                    <span style="color: #a3a3a3;">
                        / @php
                            $days = (int) $subscription->duration;
                            if ($days > 0) {
                                echo $days . ($days == 1 ? ' day' : ' days');
                            } else {
                                // Fallback: try to parse string
                                $duration = strtolower(trim($subscription->duration));
                                if (preg_match('/(\d+)/', $duration, $matches)) {
                                    $days = (int) $matches[1];
                                    echo $days . ($days == 1 ? ' day' : ' days');
                                } else {
                                    echo ucfirst($duration);
                                }
                            }
                        @endphp
                    </span>
                </div>

                @if($subscription->trial_days > 0)
                    <div style="background-color: #1DB954; color: white; padding: 0.5rem; border-radius: 4px; margin-bottom: 1rem; text-align: center; font-weight: bold;">
                        {{ $subscription->trial_days }} days free trial
                    </div>
                @endif

                @if($subscription->features)
                    <ul style="list-style: none; padding: 0; margin-bottom: 2rem;">
                        @foreach($subscription->features as $feature)
                            <li style="padding: 0.5rem 0; color: #e5e5e5;">
                                ✓ {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form method="POST" action="{{ route('subscriptions.subscribe', $subscription) }}">
                    @csrf
                    <button type="submit" 
                            style="width: 100%; padding: 0.75rem; background-color: #1DB954; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
                        {{ $user->subscription_id === $subscription->id ? 'Current Plan' : 'Subscribe Now' }}
                    </button>
                </form>
            </div>
        @endforeach
    </div>

    <div style="margin-top: 3rem; text-align: center;">
        <a href="{{ route('subscriptions.my') }}" style="color: #1DB954; text-decoration: none;">View My Subscription</a>
    </div>
</div>
@endsection
