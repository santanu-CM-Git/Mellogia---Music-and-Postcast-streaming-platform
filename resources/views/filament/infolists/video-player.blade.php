<div>
    @if($getState())
        <video controls style="width: 100%; max-width: 800px; border-radius: 8px;" preload="metadata">
            <source src="{{ $getState() }}" type="video/mp4">
            Your browser does not support the video element.
        </video>
    @else
        <p style="color: #9ca3af;">No video file available</p>
    @endif
</div>
