<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $appName = \App\Models\SiteSetting::getAppName();
    @endphp
    <title>@yield('title', $appName . ' - Music Streaming')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- HLS.js for HLS streaming support -->
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #121212;
            color: #ffffff;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-black p-6 flex flex-col">
            <div class="mb-8">
                @php
                    $appName = \App\Models\SiteSetting::getAppName();
                    $appLogo = \App\Models\SiteSetting::getAppLogo();
                @endphp
                @if($appLogo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($appLogo) }}" alt="{{ $appName }}" class="h-10 mb-2">
                @else
                    <h1 class="text-2xl font-bold text-green-500">{{ $appName }}</h1>
                @endif
            </div>
                  <nav class="flex-1 space-y-2">
                      <a href="{{ route('home') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition {{ request()->routeIs('home') ? 'bg-gray-800 text-white' : 'text-gray-400' }}">
                          Home
                      </a>
                      <a href="{{ route('songs.index') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition {{ request()->routeIs('songs.*') ? 'bg-gray-800 text-white' : 'text-gray-400' }}">
                          Songs
                      </a>
                      <a href="{{ route('artists.index') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition {{ request()->routeIs('artists.*') ? 'bg-gray-800 text-white' : 'text-gray-400' }}">
                          Artists
                      </a>
                      <a href="{{ route('albums.index') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition {{ request()->routeIs('albums.*') ? 'bg-gray-800 text-white' : 'text-gray-400' }}">
                          Albums
                      </a>
                      <a href="{{ route('playlists.index') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition {{ request()->routeIs('playlists.*') ? 'bg-gray-800 text-white' : 'text-gray-400' }}">
                          Playlists
                      </a>
                      @auth
                      <a href="{{ route('playlists.my') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition {{ request()->routeIs('playlists.my') ? 'bg-gray-800 text-white' : 'text-gray-400' }}">
                          My Playlists
                      </a>
                      @endauth
                  </nav>
            @auth
                <div class="border-t border-gray-800 pt-4 space-y-2">
                    @if(auth()->user()->isNormalUser() || (auth()->user()->artistProfile && auth()->user()->artistProfile->isPending()))
                        <a href="{{ route('artist-profile.show') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition text-gray-400">
                            Artist Profile
                        </a>
                    @endif
                    @if(auth()->user()->isArtist())
                        <a href="{{ route('artist-dashboard.index') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition {{ request()->routeIs('artist-dashboard.*') ? 'bg-gray-800 text-white' : 'text-gray-400' }}">
                            Artist Dashboard
                        </a>
                    @endif
                    <a href="{{ route('subscriptions.my') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition text-gray-400">
                        My Subscription
                    </a>
                    @if(auth()->user()->hasRole('super_admin') || auth()->user()->isAdmin())
                    <a href="/admin" class="block px-4 py-3 rounded hover:bg-gray-800 transition text-gray-400">
                        Admin Panel
                    </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="px-4">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-white w-full text-left">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <div class="border-t border-gray-800 pt-4">
                    <a href="{{ route('login') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition text-gray-400">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="block px-4 py-3 rounded hover:bg-gray-800 transition text-gray-400">
                        Register
                    </a>
                </div>
            @endauth
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-gradient-to-b from-gray-900 to-black">
            <div class="p-8">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Player -->
    <div id="audio-player" class="hidden fixed bottom-0 left-0 right-0 bg-gray-800 border-t border-gray-700 p-4">
        <div class="max-w-screen-xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-4 w-1/4">
                <img id="player-cover" src="" alt="" class="w-14 h-14 rounded">
                <div>
                    <div id="player-title" class="font-medium text-sm"></div>
                    <div id="player-artist" class="text-xs text-gray-400"></div>
                </div>
            </div>
            <div class="flex-1 flex flex-col items-center space-y-2">
                <div class="flex items-center space-x-4">
                    <button id="prev-btn" class="text-gray-400 hover:text-white">⏮</button>
                    <button id="play-pause-btn" class="bg-white text-black rounded-full w-10 h-10 flex items-center justify-center hover:scale-110 transition">▶</button>
                    <button id="next-btn" class="text-gray-400 hover:text-white">⏭</button>
                </div>
                <div class="w-full flex items-center space-x-2">
                    <span id="current-time" class="text-xs text-gray-400">0:00</span>
                    <input type="range" id="progress-bar" class="flex-1 h-1 bg-gray-700 rounded-lg appearance-none cursor-pointer" min="0" max="100" value="0">
                    <span id="duration" class="text-xs text-gray-400">0:00</span>
                </div>
            </div>
            <div class="w-1/4 flex justify-end">
                <input type="range" id="volume-bar" class="w-24 h-1 bg-gray-700 rounded-lg appearance-none cursor-pointer" min="0" max="100" value="50">
            </div>
        </div>
        <audio id="audio" preload="metadata" style="display: none;" crossorigin="anonymous"></audio>
    </div>

    <script>
        // Audio Player JavaScript
        const audio = document.getElementById('audio');
        const player = document.getElementById('audio-player');
        const playPauseBtn = document.getElementById('play-pause-btn');
        const progressBar = document.getElementById('progress-bar');
        const volumeBar = document.getElementById('volume-bar');
        const currentTimeEl = document.getElementById('current-time');
        const durationEl = document.getElementById('duration');
        let currentSong = null;

        function formatTime(seconds) {
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
        }

        // Secure play function - only takes song ID, fetches secure URL server-side
        async function playSong(songId, title, artist, cover) {
            currentSong = { id: songId, title, artist, cover };
            
            // Show loading state
            playPauseBtn.innerHTML = '⏳';
            playPauseBtn.disabled = true;
            
            try {
                // Fetch secure streaming token from server
                const response = await fetch(`/songs/${songId}/play`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json',
                    },
                });
                
                if (!response.ok) {
                    if (response.status === 403) {
                        alert('You need an active subscription to play songs. Please subscribe to continue.');
                        window.location.href = '/subscriptions';
                        return;
                    }
                    throw new Error('Failed to get streaming URL');
                }
                
                // Check if response is JSON or audio
                const contentType = response.headers.get('content-type') || '';
                
                // If response is audio (redirect was followed to stream endpoint), use the URL directly
                if (contentType.includes('audio/') || response.url.includes('/stream/')) {
                    const secureUrl = response.url;
                    audio.src = secureUrl;
                    document.getElementById('player-title').textContent = title;
                    document.getElementById('player-artist').textContent = artist;
                    document.getElementById('player-cover').src = cover || '/placeholder-cover.jpg';
                    player.classList.remove('hidden');
                    await audio.play();
                    playPauseBtn.innerHTML = '⏸';
                    playPauseBtn.disabled = false;
                    return;
                }
                
                // Try to parse as JSON
                let data;
                try {
                    const text = await response.text();
                    // Check if it's actually JSON
                    if (text.trim().startsWith('{') || text.trim().startsWith('[')) {
                        data = JSON.parse(text);
                    } else {
                        // If not JSON, it might be a redirect URL
                        if (response.url && response.url.includes('/stream/')) {
                            audio.src = response.url;
                            document.getElementById('player-title').textContent = title;
                            document.getElementById('player-artist').textContent = artist;
                            document.getElementById('player-cover').src = cover || '/placeholder-cover.jpg';
                            player.classList.remove('hidden');
                            await audio.play();
                            playPauseBtn.innerHTML = '⏸';
                            playPauseBtn.disabled = false;
                            return;
                        }
                        throw new Error('Invalid response format: Expected JSON but got ' + contentType);
                    }
                } catch (parseError) {
                    console.error('JSON parse error:', parseError);
                    // If redirect was followed, use the URL
                    if (response.url && response.url.includes('/stream/')) {
                        audio.src = response.url;
                        document.getElementById('player-title').textContent = title;
                        document.getElementById('player-artist').textContent = artist;
                        document.getElementById('player-cover').src = cover || '/placeholder-cover.jpg';
                        player.classList.remove('hidden');
                        await audio.play();
                        playPauseBtn.innerHTML = '⏸';
                        playPauseBtn.disabled = false;
                        return;
                    }
                    throw new Error('Failed to parse response: ' + parseError.message);
                }
                
                if (!data.success || !data.stream_url) {
                    throw new Error('Invalid response data');
                }
                const secureUrl = data.stream_url;
                const format = data.format || 'mp3';
                
                document.getElementById('player-title').textContent = title;
                document.getElementById('player-artist').textContent = artist;
                document.getElementById('player-cover').src = cover || '/placeholder-cover.jpg';
                player.classList.remove('hidden');
                
                // Check if URL is HLS (m3u8) format for secure streaming
                if (format === 'hls' || secureUrl.includes('.m3u8') || secureUrl.includes('format=hls')) {
                    // Use HLS.js for HLS streaming (more secure, harder to download)
                    if (typeof Hls !== 'undefined' && Hls.isSupported()) {
                        // Clean up previous HLS instance
                        if (window.hlsInstance) {
                            window.hlsInstance.destroy();
                        }
                        window.hlsInstance = new Hls({
                            enableWorker: true,
                            lowLatencyMode: false,
                            xhrSetup: function(xhr, url) {
                                xhr.withCredentials = true;
                            }
                        });
                        window.hlsInstance.loadSource(secureUrl);
                        window.hlsInstance.attachMedia(audio);
                        window.hlsInstance.on(Hls.Events.MANIFEST_PARSED, function() {
                            audio.play().catch(err => {
                                console.error('Play error:', err);
                            });
                        });
                    } else if (audio.canPlayType('application/vnd.apple.mpegurl')) {
                        // Native HLS support (Safari/iOS)
                        audio.src = secureUrl;
                        audio.play().catch(err => {
                            console.error('Play error:', err);
                        });
                    } else {
                        // Fallback to regular streaming
                        audio.src = secureUrl;
                        audio.play().catch(err => {
                            console.error('Play error:', err);
                        });
                    }
                } else {
                    // Regular MP3 streaming (fallback)
                    audio.src = secureUrl;
                    audio.play().catch(err => {
                        console.error('Play error:', err);
                    });
                }
                
                // Prevent right-click context menu on audio element
                audio.addEventListener('contextmenu', function(e) {
                    e.preventDefault();
                    return false;
                });
                
                // Prevent drag and drop
                audio.addEventListener('dragstart', function(e) {
                    e.preventDefault();
                    return false;
                });
                
                // Handle subscription check errors
                audio.onerror = function() {
                    if (audio.error && audio.error.code === 4) {
                        alert('You need an active subscription to play songs. Please subscribe to continue.');
                        window.location.href = '/subscriptions';
                    }
                };
                
                playPauseBtn.innerHTML = '⏸';
            } catch (error) {
                console.error('Error playing audio:', error);
                alert('Error playing song. Please check your subscription.');
                playPauseBtn.innerHTML = '▶';
            } finally {
                playPauseBtn.disabled = false;
            }
        }

        playPauseBtn.addEventListener('click', () => {
            if (audio.paused) {
                audio.play();
                playPauseBtn.innerHTML = '⏸';
            } else {
                audio.pause();
                playPauseBtn.innerHTML = '▶';
            }
        });

        audio.addEventListener('timeupdate', () => {
            const progress = (audio.currentTime / audio.duration) * 100;
            progressBar.value = progress || 0;
            currentTimeEl.textContent = formatTime(audio.currentTime);
        });

        audio.addEventListener('loadedmetadata', () => {
            durationEl.textContent = formatTime(audio.duration);
        });

        progressBar.addEventListener('input', (e) => {
            const time = (e.target.value / 100) * audio.duration;
            audio.currentTime = time;
        });

        volumeBar.addEventListener('input', (e) => {
            audio.volume = e.target.value / 100;
        });

               // Make functions globally available
               window.playSong = playSong;
               window.addToPlaylist = addToPlaylist;
               window.handlePlaylistAction = handlePlaylistAction;
               window.removeFromPlaylist = removeFromPlaylist;

               // Add to Playlist function
               function addToPlaylist(songId, playlistId) {
                   if (!playlistId) return;
                   
                   // Create form data
                   const formData = new FormData();
                   formData.append('song_id', songId);
                   formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');
                   
                   fetch(`/playlists/${playlistId}/add-song`, {
                       method: 'POST',
                       headers: {
                           'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                           'Accept': 'application/json',
                       },
                       body: formData
                   })
                   .then(response => {
                       if (!response.ok) {
                           return response.json().then(data => Promise.reject(data));
                       }
                       return response.json();
                   })
                   .then(data => {
                       if (data.success) {
                           alert('Song added to playlist!');
                           // Optionally reload the page to show the new song
                           if (window.location.pathname.includes('/playlists/')) {
                               window.location.reload();
                           } else {
                               window.location.reload();
                           }
                       } else {
                           alert(data.message || 'Error adding song to playlist');
                       }
                   })
                   .catch(error => {
                       console.error('Error:', error);
                       if (error.message) {
                           alert(error.message || 'Error adding song to playlist');
                       } else {
                           alert('Error adding song to playlist');
                       }
                   });
               }

               // Handle playlist action (add or remove)
               function handlePlaylistAction(songId, actionValue, selectElement) {
                   if (!actionValue) {
                       selectElement.value = '';
                       return;
                   }
                   
                   const [action, playlistId] = actionValue.split('_');
                   
                   if (action === 'add') {
                       addToPlaylist(songId, playlistId);
                   } else if (action === 'remove') {
                       removeFromPlaylist(songId, playlistId, selectElement);
                   }
                   
                   // Reset select to default
                   setTimeout(() => {
                       selectElement.value = '';
                   }, 100);
               }

               // Remove from Playlist function
               function removeFromPlaylist(songId, playlistId, selectElement) {
                   if (!playlistId) return;
                   
                   if (!confirm('Remove this song from the playlist?')) {
                       return;
                   }
                   
                   fetch(`/playlists/${playlistId}/songs/${songId}`, {
                       method: 'DELETE',
                       headers: {
                           'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                           'Accept': 'application/json',
                       }
                   })
                   .then(response => {
                       if (!response.ok) {
                           return response.json().then(data => Promise.reject(data));
                       }
                       return response.json();
                   })
                   .then(data => {
                       if (data.success) {
                           alert('Song removed from playlist!');
                           // Reload the page to update the UI
                           window.location.reload();
                       } else {
                           alert(data.message || 'Error removing song from playlist');
                       }
                   })
                   .catch(error => {
                       console.error('Error:', error);
                       if (error.message) {
                           alert(error.message || 'Error removing song from playlist');
                       } else {
                           alert('Error removing song from playlist');
                       }
                   });
               }
           </script>

    <!-- Footer -->
    <footer class="bg-black border-t border-gray-800 mt-auto">
        <div class="max-w-screen-xl mx-auto px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- App Info -->
                <div>
                    @php
                        $appName = \App\Models\SiteSetting::getAppName();
                        $appLogo = \App\Models\SiteSetting::getAppLogo();
                        $footerText = \App\Models\SiteSetting::getFooterText();
                    @endphp
                    @if($appLogo)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($appLogo) }}" alt="{{ $appName }}" class="h-10 mb-4">
                    @else
                        <h3 class="text-xl font-bold text-green-500 mb-4">{{ $appName }}</h3>
                    @endif
                    @if($footerText)
                        <p class="text-gray-400 text-sm">{{ $footerText }}</p>
                    @endif
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        @php
                            $contactEmail = \App\Models\SiteSetting::getContactEmail();
                            $contactPhone = \App\Models\SiteSetting::getContactPhone();
                            $contactAddress = \App\Models\SiteSetting::getContactAddress();
                        @endphp
                        @if($contactEmail)
                            <li>
                                <a href="mailto:{{ $contactEmail }}" class="hover:text-white transition">
                                    {{ $contactEmail }}
                                </a>
                            </li>
                        @endif
                        @if($contactPhone)
                            <li>
                                <a href="tel:{{ $contactPhone }}" class="hover:text-white transition">
                                    {{ $contactPhone }}
                                </a>
                            </li>
                        @endif
                        @if($contactAddress)
                            <li class="text-gray-400">{{ $contactAddress }}</li>
                        @endif
                    </ul>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('artists.index') }}" class="hover:text-white transition">Artists</a></li>
                        <li><a href="{{ route('playlists.index') }}" class="hover:text-white transition">Playlists</a></li>
                        @auth
                            <li><a href="{{ route('subscriptions.index') }}" class="hover:text-white transition">Subscriptions</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Social Media -->
                @php
                    $socialMedia = \App\Models\SiteSetting::getSocialMediaUrls();
                @endphp
                @if($socialMedia['facebook'] || $socialMedia['twitter'] || $socialMedia['instagram'] || $socialMedia['youtube'])
                <div>
                    <h4 class="text-white font-semibold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        @if($socialMedia['facebook'])
                            <a href="{{ $socialMedia['facebook'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                        @endif
                        @if($socialMedia['twitter'])
                            <a href="{{ $socialMedia['twitter'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                        @endif
                        @if($socialMedia['instagram'])
                            <a href="{{ $socialMedia['instagram'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        @endif
                        @if($socialMedia['youtube'])
                            <a href="{{ $socialMedia['youtube'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
