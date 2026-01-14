@php
    use Illuminate\Support\Facades\Storage;
@endphp

<div class="p-6">
    <div class="space-y-4">
        <!-- Song Info -->
        <div class="flex items-center space-x-4">
            @if($song->cover_image)
                <img src="{{ Storage::url($song->cover_image) }}"
                     alt="{{ $song->title }}"
                     class="w-24 h-24 rounded-lg object-cover">
            @else
                <div class="w-24 h-24 rounded-lg bg-gray-200 flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                    </svg>
                </div>
            @endif
            <div>
                <h3 class="text-lg font-semibold">{{ $song->title }}</h3>
                <p class="text-sm text-gray-600">{{ $song->artist->name ?? 'Unknown Artist' }}</p>
                @if($song->album)
                    <p class="text-xs text-gray-500">{{ $song->album->title }}</p>
                @endif
            </div>
        </div>

        <!-- Audio Player -->
        <div class="space-y-4">
            <!-- Play/Pause Controls -->
            <div class="flex items-center justify-center space-x-6">
                <button id="prev-btn" class="p-3 rounded-full hover:bg-gray-100 disabled:opacity-50 transition-colors" disabled title="Previous">
                    <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.445 14.832A1 1 0 0010 14v-2.798l5.445 3.63A1 1 0 0017 14V6a1 1 0 00-1.555-.832L10 8.798V6a1 1 0 00-1.555-.832l-6 4a1 1 0 000 1.664l6 4z"></path>
                    </svg>
                </button>

                <!-- Pause Button -->
                <button id="pause-btn" class="p-5 bg-blue-600 text-white rounded-full hover:bg-blue-700 active:bg-blue-800 transition-all shadow-lg hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" type="button" title="Pause">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </button>

                <button id="next-btn" class="p-3 rounded-full hover:bg-gray-100 disabled:opacity-50 transition-colors" disabled title="Next">
                    <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4.555 5.168A1 1 0 003 6v8a1 1 0 001.555.832L10 11.202V14a1 1 0 001.555.832l6-4a1 1 0 000-1.664l-6-4A1 1 0 0011 6v2.798l-5.445-3.63z"></path>
                    </svg>
                </button>
            </div>

            <!-- Progress Bar -->
            <div class="space-y-1">
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span id="current-time">0:00</span>
                    <span id="duration">0:00</span>
                </div>
                <input type="range" id="progress-bar"
                       class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600"
                       min="0" max="100" value="0"
                       style="background: linear-gradient(to right, #3b82f6 0%, #3b82f6 0%, #e5e7eb 0%, #e5e7eb 100%);">
            </div>

            <!-- Volume Control -->
            <div class="flex items-center justify-center space-x-3 pt-2 border-t border-gray-200">
                <button id="mute-btn" class="p-2 rounded-full hover:bg-gray-100 transition-colors" type="button" title="Mute/Unmute">
                    <!-- Volume High Icon -->
                    <svg id="volume-high-icon" class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.383 3.076A1 1 0 0110 4v12a1 1 0 01-1.617.793L4.383 13H2a1 1 0 01-1-1V8a1 1 0 011-1h2.383l4-4.617a1 1 0 011.617-.307zM14.657 2.929a1 1 0 011.414 0A9.972 9.972 0 0119 10a9.972 9.972 0 01-2.929 7.071 1 1 0 01-1.414-1.414A7.971 7.971 0 0017 10c0-2.21-.894-4.208-2.343-5.657a1 1 0 010-1.414zm-2.829 2.828a1 1 0 011.415 0A5.983 5.983 0 0115 10a5.984 5.984 0 01-1.757 4.243 1 1 0 01-1.415-1.415A3.984 3.984 0 0013 10a3.983 3.983 0 00-1.172-2.828 1 1 0 010-1.415z" clip-rule="evenodd"></path>
                    </svg>
                    <!-- Volume Low Icon -->
                    <svg id="volume-low-icon" class="w-5 h-5 text-gray-600 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                    </svg>
                    <!-- Volume Muted Icon -->
                    <svg id="volume-muted-icon" class="w-5 h-5 text-gray-600 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"></path>
                    </svg>
                </button>
                <div class="flex items-center space-x-2 flex-1 max-w-xs">
                    <input type="range" id="volume-bar"
                           class="volume-slider flex-1 h-1.5 bg-gray-300 rounded-lg appearance-none cursor-pointer accent-blue-600"
                           min="0" max="100" value="50"
                           style="background: linear-gradient(to right, #3b82f6 0%, #3b82f6 50%, #d1d5db 50%, #d1d5db 100%);">
                    <span id="volume-value" class="text-xs text-gray-500 w-10 text-right">50%</span>
                </div>
            </div>
        </div>

        <!-- Hidden Audio Element -->
        <audio id="modal-audio-{{ $song->id }}" preload="metadata" style="display: none;"></audio>
    </div>
</div>

<script>
(function() {
    const songId = {{ $song->id }};
    const audioId = 'modal-audio-' + songId;
    const audio = document.getElementById(audioId);
    const pauseBtn = document.getElementById('pause-btn');
    const progressBar = document.getElementById('progress-bar');
    const volumeBar = document.getElementById('volume-bar');
    const currentTimeEl = document.getElementById('current-time');
    const durationEl = document.getElementById('duration');
    const muteBtn = document.getElementById('mute-btn');
    const volumeHighIcon = document.getElementById('volume-high-icon');
    const volumeLowIcon = document.getElementById('volume-low-icon');
    const volumeMutedIcon = document.getElementById('volume-muted-icon');
    const volumeValue = document.getElementById('volume-value');

    let isPlaying = false;
    let streamUrl = null;
    let previousVolume = 50;
    let isMuted = false;

    // Format time helper
    function formatTime(seconds) {
        if (!seconds || isNaN(seconds)) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    // Fetch streaming URL
    async function loadAudio() {
        if (streamUrl) {
            audio.src = streamUrl;
            return;
        }

        try {
            pauseBtn.disabled = true;
            pauseBtn.innerHTML = '<svg class="animate-spin h-8 w-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

            const response = await fetch(`/songs/${songId}/play`, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error('Failed to get streaming URL');
            }

            const contentType = response.headers.get('content-type') || '';

            if (contentType.includes('audio/') || response.url.includes('/stream/')) {
                streamUrl = response.url;
            } else {
                const data = await response.json();
                streamUrl = data.stream_url || data.url || response.url;
            }

            audio.src = streamUrl;

            // Auto-play when loaded
            try {
                await audio.play();
                isPlaying = true;
            } catch (playError) {
                console.error('Auto-play failed:', playError);
            }

            pauseBtn.disabled = false;
            pauseBtn.innerHTML = '<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>';
        } catch (error) {
            console.error('Error loading audio:', error);
            alert('Error loading song. Please try again.');
            pauseBtn.disabled = false;
            pauseBtn.innerHTML = '<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>';
        }
    }

    // Pause button - stops the music
    pauseBtn.addEventListener('click', () => {
        if (audio.paused) {
            // If paused, play the music
            if (!streamUrl) {
                loadAudio();
            } else {
                audio.play().catch(error => {
                    console.error('Play error:', error);
                });
            }
        } else {
            // If playing, pause the music
            audio.pause();
            isPlaying = false;
        }
    });

    // Update progress bar visual
    function updateProgressBar() {
        if (audio.duration) {
            const progress = (audio.currentTime / audio.duration) * 100;
            progressBar.value = progress;
            const percentage = progress + '%';
            progressBar.style.background = `linear-gradient(to right, #3b82f6 0%, #3b82f6 ${percentage}, #e5e7eb ${percentage}, #e5e7eb 100%)`;
        }
    }

    // Progress bar
    audio.addEventListener('timeupdate', () => {
        if (audio.duration) {
            updateProgressBar();
            currentTimeEl.textContent = formatTime(audio.currentTime);
        }
    });

    audio.addEventListener('loadedmetadata', () => {
        durationEl.textContent = formatTime(audio.duration);
    });

    progressBar.addEventListener('input', (e) => {
        if (audio.duration) {
            const time = (e.target.value / 100) * audio.duration;
            audio.currentTime = time;
        }
    });

    // Update volume bar visual
    function updateVolumeBar() {
        const value = volumeBar.value;
        const percentage = value + '%';
        volumeBar.style.background = `linear-gradient(to right, #3b82f6 0%, #3b82f6 ${percentage}, #d1d5db ${percentage}, #d1d5db 100%)`;
        volumeValue.textContent = value + '%';

        // Update volume icon based on level
        if (value == 0) {
            volumeHighIcon.classList.add('hidden');
            volumeLowIcon.classList.add('hidden');
            volumeMutedIcon.classList.remove('hidden');
        } else if (value < 50) {
            volumeHighIcon.classList.add('hidden');
            volumeMutedIcon.classList.add('hidden');
            volumeLowIcon.classList.remove('hidden');
        } else {
            volumeLowIcon.classList.add('hidden');
            volumeMutedIcon.classList.add('hidden');
            volumeHighIcon.classList.remove('hidden');
        }
    }

    // Volume control
    volumeBar.addEventListener('input', (e) => {
        const value = parseInt(e.target.value);
        audio.volume = value / 100;
        previousVolume = value;
        isMuted = false;
        updateVolumeBar();
    });

    // Mute/Unmute button
    muteBtn.addEventListener('click', () => {
        if (isMuted) {
            // Unmute
            audio.volume = previousVolume / 100;
            volumeBar.value = previousVolume;
            isMuted = false;
        } else {
            // Mute
            previousVolume = parseInt(volumeBar.value);
            audio.volume = 0;
            volumeBar.value = 0;
            isMuted = true;
        }
        updateVolumeBar();
    });

    // Set initial volume and update UI
    audio.volume = 0.5;
    volumeBar.value = 50;
    updateVolumeBar();

    // Update pause button icon on audio events
    audio.addEventListener('play', () => {
        isPlaying = true;
        pauseBtn.innerHTML = '<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>';
        pauseBtn.title = 'Pause';
    });

    audio.addEventListener('pause', () => {
        isPlaying = false;
        pauseBtn.innerHTML = '<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path></svg>';
        pauseBtn.title = 'Play';
    });

    // Handle audio end
    audio.addEventListener('ended', () => {
        isPlaying = false;
        pauseBtn.innerHTML = '<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path></svg>';
        pauseBtn.title = 'Play';
    });

    // Auto-load when modal opens
    loadAudio();
})();
</script>

