<div>
    @if($getState())
        <audio controls style="width: 100%; max-width: 600px;" preload="metadata">
            <source src="{{ $getState() }}" type="audio/mpeg">
            Your browser does not support the audio element.
        </audio>
    @else
        <p style="color: #9ca3af;">No audio file available</p>
    @endif
</div>
