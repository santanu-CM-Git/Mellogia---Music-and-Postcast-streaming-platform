@extends('frontend.layouts.app')

@section('title', 'Album Details | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__two" id="albumDetailsContainer">
         <!-- Loading state -->
         <div style="text-align: center; padding: 4rem; color: #999;">
            <p>Loading album details...</p>
         </div>
      </div>

      <div class="content__three" id="albumSongsContainer" style="display: none;">
         <div class="list__table mr__top__48">
            <table class="table responsive">
               <thead>
                  <tr>
                     <th>#</th>
                     <th>TITLE</th>
                     <th>Artist</th>
                     <th>Album</th>
                     <th>duration</th>
                  </tr>
               </thead>
               <tbody id="albumSongsTableBody">
                  <!-- Songs will be loaded here -->
               </tbody>
            </table>
         </div>
      </div>
   </div>

   <script>
      (function() {
         const albumDetailsContainer = document.getElementById('albumDetailsContainer');
         const albumSongsContainer = document.getElementById('albumSongsContainer');
         const albumSongsTableBody = document.getElementById('albumSongsTableBody');
         const token = localStorage.getItem('auth_token');

         // Get album ID from URL (format: /albums/{id}/{slug})
         const pathParts = window.location.pathname.split('/').filter(part => part !== '');
         
         // Find the index of 'albums' in the path
         const albumsIndex = pathParts.indexOf('albums');
         
         if (albumsIndex === -1 || albumsIndex === pathParts.length - 1) {
            albumDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Album not found.</p></div>';
            return;
         }

         // Get album ID (should be the next part after 'albums')
         const albumId = pathParts[albumsIndex + 1];

         if (!albumId || isNaN(albumId)) {
            albumDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Invalid album ID.</p></div>';
            return;
         }

         const headers = {
            'Accept': 'application/json'
         };
         if (token) {
            headers['Authorization'] = 'Bearer ' + token;
         }

         // Fetch album details using ID
         fetchAlbumDetails(albumId);

         function fetchAlbumDetails(albumId) {
            fetch(`/api/albums/details/${albumId}`, {
               method: 'GET',
               headers: headers
            })
            .then(response => {
               if (!response.ok) {
                  if (response.status === 401) {
                     return response.json().catch(() => {
                        throw new Error('Unauthorized');
                     });
                  }
                  throw new Error('Failed to fetch album details');
               }
               return response.json();
            })
            .then(data => {
               console.log('Album Details API Response:', data);

               if (data.success && data.data && data.data.album) {
                  const album = data.data.album;
                  const songs = data.data.songs || [];
                  
                  console.log('Album loaded:', album);
                  console.log('Songs loaded:', songs);
                  console.log('Number of songs:', songs.length);
                  
                  if (songs.length === 0) {
                     console.warn('No songs found in album');
                  }
                  
                  const isLiked = data.data.is_liked || false;
                  const likesCount = data.data.likes_count || 0;
                  const statistics = data.data.statistics || {};

                  const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';
                  const favPlaylistActive = '{{ asset("frontend/assets/images/general__heart-active.svg") }}';
                  const favPlaylist = '{{ asset("frontend/assets/images/general__heart.svg") }}';
                  const heartActive = '{{ asset("frontend/assets/images/general__heart-active.svg") }}';
                  const heart = '{{ asset("frontend/assets/images/general__heart.svg") }}';
                  const playButton = '{{ asset("frontend/assets/images/play-button.svg") }}';
                  const playBtn = '{{ asset("frontend/assets/images/play-btn.svg") }}';
                  const plusIcon = '{{ asset("frontend/assets/images/Plus (2).svg") }}';
                  const shareBtn = '{{ asset("frontend/assets/images/share-btn.svg") }}';
                  const moreIcon = '{{ asset("frontend/assets/images/Frame1707480244.svg") }}';

                  const albumImage = album.cover_image
                     ? (album.cover_image.startsWith('http') ? album.cover_image : '{{ asset("storage") }}/' + album.cover_image)
                     : fallbackImage;

                  const albumTitle = album.title || 'Unknown Album';
                  const artistName = album.artist ? (album.artist.artist_name || album.artist.name || 'Unknown Artist') : 'Unknown Artist';
                  const artistId = album.artist ? album.artist.id : null;
                  const artistSlug = artistId ? (album.artist.artist_name ? album.artist.artist_name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '') : artistId) : null;
                  const artistProfileUrl = artistSlug ? '/artists/' + artistSlug : null;
                  const songsCount = statistics.total_songs || songs.length || 0;

                  // Parse H:i:s or numeric duration to seconds
                  function parseDurationToSeconds(d) {
                     if (!d) return 0;
                     if (typeof d === 'string' && d.includes(':')) {
                        var p = d.split(':').map(Number);
                        if (p.length === 3) return p[0] * 3600 + p[1] * 60 + p[2];
                        if (p.length === 2) return p[0] * 60 + p[1];
                     }
                     var n = parseInt(d);
                     return isNaN(n) ? 0 : n;
                  }

                  // Format duration for individual songs (M:SS or H:MM:SS)
                  function formatSongDuration(d) {
                     if (!d) return '0:00';
                     if (typeof d === 'string' && d.includes(':')) {
                        var p = d.split(':').map(Number);
                        if (p.length === 3) {
                           var totalMin = p[0] * 60 + p[1];
                           return (totalMin > 0 ? totalMin : p[1]) + ':' + String(p[2]).padStart(2, '0');
                        }
                        if (p.length === 2) return p[0] + ':' + String(p[1]).padStart(2, '0');
                     }
                     var n = parseInt(d);
                     if (isNaN(n) || n <= 0) return '0:00';
                     return Math.floor(n / 60) + ':' + String(n % 60).padStart(2, '0');
                  }

                  // Calculate total duration
                  var totalDurationStat = statistics.total_duration || null;
                  var totalDurationSeconds = 0;
                  if (totalDurationStat) {
                     totalDurationSeconds = parseDurationToSeconds(totalDurationStat);
                  } else {
                     totalDurationSeconds = songs.reduce(function(sum, song) { return sum + parseDurationToSeconds(song.duration); }, 0);
                  }
                  const hours = Math.floor(totalDurationSeconds / 3600);
                  const minutes = Math.floor((totalDurationSeconds % 3600) / 60);
                  const seconds = totalDurationSeconds % 60;
                  const durationText = hours > 0
                     ? `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`
                     : `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

                  // Build album header HTML
                  const albumHeaderHTML = `
                     <div class="slider__card__header">
                        <div class="card__img__box">
                           <img src="${albumImage}" alt="${albumTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';"/>
                           <div class="card__title__wrap">
                              <div class="card__title">
                                 <h3 class="f__uppercase">${albumTitle}</h3>
                              </div>
                           </div>
                        </div>
                        <div class="img__footer">
                           <span>
                              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M12 6C8.21917 7.22562 7.22562 8.21917 6 12C4.77437 8.2192 3.78083 7.22562 0 6C3.7808 4.77437 4.77437 3.78083 6 0C7.22562 3.78083 8.21917 4.77441 12 6Z" fill="#66146D"/>
                              </svg>
                           </span>
                           <span>
                              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M12 6C8.21917 7.22562 7.22562 8.21917 6 12C4.77437 8.2192 3.78083 7.22562 0 6C3.7808 4.77437 4.77437 3.78083 6 0C7.22562 3.78083 8.21917 4.77441 12 6Z" fill="#66146D"/>
                              </svg>
                           </span>
                           <span>
                              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M12 6C8.21917 7.22562 7.22562 8.21917 6 12C4.77437 8.2192 3.78083 7.22562 0 6C3.7808 4.77437 4.77437 3.78083 6 0C7.22562 3.78083 8.21917 4.77441 12 6Z" fill="#66146D"/>
                              </svg>
                           </span>
                           <svg width="190" height="1" viewBox="0 0 190 1" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <rect width="190" height="1" fill="#66146D"/>
                           </svg>
                        </div>
                     </div>
                     <div class="profile__detail">
                        <div class="content__detail">
                           <h2 class="f__h1">${albumTitle}</h2>
                           <p class="mr__top__08">${artistProfileUrl ? '<a href="' + artistProfileUrl + '" style="color:#c471ed; text-decoration:none;">' + artistName + '</a>' : artistName}</p>
                           <h4 class="mr__top__16"><span>${songsCount} SONGS</span> (${durationText})</h4>
                           ${album.description ? '<p class="mr__top__08" style="color:#b3b3b3; font-size:14px; line-height:1.5; max-width:600px;">' + album.description + '</p>' : ''}
                        </div>
                        <div class="profile__links mr__top__56">
                           <div class="links__wrap">
                              <a href="#" class="btn__wrap btn__white" id="playAllBtn">
                                 <i class="icon__box">
                                    <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M0 0.693123V13.3071C0 13.8613 0.590005 14.2078 1.01667 13.8613L9.70508 7.55486C9.79564 7.49284 9.87004 7.40809 9.92153 7.30827C9.97303 7.20845 10 7.09672 10 6.98319C10 6.86967 9.97303 6.75794 9.92153 6.65812C9.87004 6.5583 9.79564 6.47354 9.70508 6.41153L1.01612 0.138374C0.59056 -0.207542 0 0.138958 0 0.693123Z" fill="black"/>
                                    </svg>
                                 </i>
                                 Play All
                              </a>
                              <a href="#" class="toggle-like-btn" data-album-id="${album.id}" data-is-liked="${isLiked}">
                                 <i class="ico__box">
                                    <img src="${isLiked ? heartActive : heart}">
                                 </i>
                              </a>
                           </div>
                           <div class="links__wrap">
                              <div class="btn__link__wrap">
                                 <a href="#" class="share-album-btn" data-album-id="${album.id}"><i class="icon__box"><img src="${shareBtn}"></i>Share</a>
                              </div>
                           </div>
                        </div>
                     </div>
                  `;

                  albumDetailsContainer.innerHTML = albumHeaderHTML;

                  // Store album data for play/pause functionality
                  const albumData = {
                     id: album.id,
                     songs: songs
                  };

                  // Store album song IDs for checking
                  const albumSongIds = songs.map(song => song.id);

                  // Function to update play/pause button state
                  function updatePlayAllButton() {
                     const playAllBtn = document.getElementById('playAllBtn');
                     if (!playAllBtn) return;

                     // Check if audio element exists
                     const audio = document.getElementById('audio');
                     if (!audio) {
                        // Show play state if no audio element
                        playAllBtn.innerHTML = `
                           <i class="icon__box">
                              <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M0 0.693123V13.3071C0 13.8613 0.590005 14.2078 1.01667 13.8613L9.70508 7.55486C9.79564 7.49284 9.87004 7.40809 9.92153 7.30827C9.97303 7.20845 10 7.09672 10 6.98319C10 6.86967 9.97303 6.75794 9.92153 6.65812C9.87004 6.5583 9.79564 6.47354 9.70508 6.41153L1.01612 0.138374C0.59056 -0.207542 0 0.138958 0 0.693123Z" fill="black"/>
                              </svg>
                           </i>
                           Play All
                        `;
                        return;
                     }

                     // Get current song info from player
                     const playerTitle = document.querySelector('#player-title');
                     let currentSongId = null;
                     
                     // Try to get song ID from data attribute on audio element or player
                     if (audio.dataset.songId) {
                        currentSongId = parseInt(audio.dataset.songId);
                     } else if (playerTitle && playerTitle.dataset.songId) {
                        currentSongId = parseInt(playerTitle.dataset.songId);
                     } else if (playerTitle && playerTitle.textContent) {
                        // Try to match by title - find song in album with matching title
                        const currentTitle = playerTitle.textContent.trim();
                        const matchingSong = songs.find(song => song.title === currentTitle);
                        if (matchingSong) {
                           currentSongId = matchingSong.id;
                        }
                     }

                     const isPlaying = !audio.paused;
                     const isCurrentAlbum = currentSongId && albumSongIds.includes(currentSongId);

                     if (isPlaying && isCurrentAlbum) {
                        // Show pause icon and text
                        playAllBtn.innerHTML = `
                           <i class="icon__box">
                              <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                                 <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                                 <g id="SVGRepo_iconCarrier"> 
                                    <path d="M8 5V19M16 5V19" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/> 
                                 </g>
                              </svg>
                           </i>
                           Pause
                        `;
                     } else {
                        // Show play icon and text
                        playAllBtn.innerHTML = `
                           <i class="icon__box">
                              <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M0 0.693123V13.3071C0 13.8613 0.590005 14.2078 1.01667 13.8613L9.70508 7.55486C9.79564 7.49284 9.87004 7.40809 9.92153 7.30827C9.97303 7.20845 10 7.09672 10 6.98319C10 6.86967 9.97303 6.75794 9.92153 6.65812C9.87004 6.5583 9.79564 6.47354 9.70508 6.41153L1.01612 0.138374C0.59056 -0.207542 0 0.138958 0 0.693123Z" fill="black"/>
                              </svg>
                           </i>
                           Play All
                        `;
                     }
                  }

                  // Build songs table
                  if (songs.length > 0) {
                     let songsHTML = '';
                     songs.forEach((song, index) => {
                        const songImage = song.cover_image
                           ? (song.cover_image.startsWith('http') ? song.cover_image : '{{ asset("storage") }}/' + song.cover_image)
                           : fallbackImage;
                        const songTitle = song.title || 'Unknown Title';
                        const songArtist = song.artist ? (song.artist.artist_name || song.artist.name || 'Unknown Artist') : 'Unknown Artist';
                        const songArtistId = song.artist ? song.artist.id : null;
                        const songArtistSlug = songArtistId ? (song.artist.artist_name ? song.artist.artist_name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '') : songArtistId) : null;
                        const songArtistUrl = songArtistSlug ? '/artists/' + songArtistSlug : null;
                        const songAlbum = song.album ? song.album.title : albumTitle;
                        const songDuration = formatSongDuration(song.duration);
                        const songId = song.id;
                        const isSongLiked = song.is_liked || false;

                        songsHTML += `
                           <tr>
                              <td>${index + 1}</td>
                              <td class="flex__data">
                                 <div class="thumnail__box">
                                    <img src="${songImage}" alt="${songTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';">
                                    <a href="#" class="play-song-btn" data-song-id="${songId}" data-song-title="${songTitle}" data-song-artist="${songArtist}" data-song-cover="${songImage}">
                                       <i class="icon__box">
                                          <img src="${playBtn}" alt="">
                                       </i>
                                    </a>
                                 </div>
                                 <a href="/songs/${songId}/${songTitle.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '')}" class="song-title-link">${songTitle}</a>
                              </td>
                              <td>${songArtistUrl ? '<a href="' + songArtistUrl + '" style="color:#c471ed; text-decoration:none;">' + songArtist + '</a>' : songArtist}</td>
                              <td>${songAlbum}</td>
                              <td class="flex__data">
                                 <span class="song-duration-cell" data-song-id="${songId}">${songDuration}</span>
                                 <a href="#" class="add-to-playlist-btn" data-song-id="${songId}">
                                    <i class="icon__box">
                                       <img src="${plusIcon}" alt="">
                                    </i>
                                 </a>
                                 <a href="#" class="toggle-song-like-btn" data-song-id="${songId}" data-is-liked="${isSongLiked}">
                                    <i class="icon__box">
                                       <img src="${isSongLiked ? heartActive : heart}" alt="">
                                    </i>
                                 </a>
                              </td>
                           </tr>
                        `;
                     });

                     albumSongsTableBody.innerHTML = songsHTML;
                     albumSongsContainer.style.display = 'block';

                     // Wait for playSong to be available, then add event listeners
                     function waitForPlaySong(callback, maxAttempts = 50) {
                        if (typeof window.playSong === 'function') {
                           callback();
                        } else if (maxAttempts > 0) {
                           setTimeout(() => waitForPlaySong(callback, maxAttempts - 1), 100);
                        } else {
                           console.error('playSong function not available after waiting');
                        }
                     }

                     waitForPlaySong(() => {
                        // Add event listeners for play buttons
                        document.querySelectorAll('.play-song-btn').forEach(btn => {
                           btn.addEventListener('click', function(e) {
                              e.preventDefault();
                              const songId = parseInt(this.getAttribute('data-song-id'));
                              const songTitle = this.getAttribute('data-song-title');
                              const songArtist = this.getAttribute('data-song-artist');
                              const songCover = this.getAttribute('data-song-cover');

                              console.log('Play button clicked:', { songId, songTitle, songArtist, songCover });

                              if (!songId || isNaN(songId)) {
                                 console.error('Invalid song ID:', this.getAttribute('data-song-id'));
                                 return;
                              }

                              if (typeof window.playSong === 'function') {
                                 try {
                                    // Set playlist with all album songs when playing from album
                                    if (typeof window.setPlaylist === 'function' && songs.length > 0) {
                                       window.setPlaylist(songs);
                                    }
                                    window.playSong(songId, songTitle, songArtist, songCover);
                                    // Update play all button state after a delay
                                    setTimeout(updatePlayAllButton, 200);
                                 } catch (error) {
                                    console.error('Error calling playSong:', error);
                                 }
                              } else {
                                 console.error('playSong function not available');
                              }
                           });
                        });
                     });

                     // Add event listener for play all button
                     const playAllBtn = document.getElementById('playAllBtn');
                     if (playAllBtn && songs.length > 0) {
                        // Initial button state
                        updatePlayAllButton();

                        playAllBtn.addEventListener('click', function(e) {
                           e.preventDefault();
                           
                           if (typeof window.playSong !== 'function') {
                              console.error('playSong function not available');
                              return;
                           }
                           
                           const audio = document.getElementById('audio');
                           if (!audio) {
                              // If no audio element, just play first song
                              const firstSong = songs[0];
                              if (!firstSong) {
                                 console.error('No songs available');
                                 return;
                              }
                              
                              console.log('Playing first song:', firstSong);
                              
                              const songId = parseInt(firstSong.id);
                              if (!songId || isNaN(songId)) {
                                 console.error('Invalid song ID:', firstSong.id);
                                 return;
                              }
                              
                              const songArtist = firstSong.artist ? (firstSong.artist.artist_name || firstSong.artist.name || 'Unknown') : 'Unknown';
                              const songCover = firstSong.cover_image 
                                 ? (firstSong.cover_image.startsWith('http') ? firstSong.cover_image : '{{ asset("storage") }}/' + firstSong.cover_image)
                                 : fallbackImage;
                              
                              console.log('Playing song with:', { songId, title: firstSong.title, songArtist, songCover });
                              
                              try {
                                 window.playSong(songId, firstSong.title, songArtist, songCover);
                              } catch (error) {
                                 console.error('Error playing first song:', error);
                              }
                              setTimeout(updatePlayAllButton, 300);
                              return;
                           }

                           // Get current song ID
                           let currentSongId = null;
                           if (audio.dataset.songId) {
                              currentSongId = parseInt(audio.dataset.songId);
                           }
                           
                           // Check if current song is from this album
                           const isCurrentAlbum = currentSongId && albumSongIds.includes(currentSongId);
                           const isPlaying = !audio.paused && isCurrentAlbum;

                           if (isPlaying) {
                              // Pause if playing – only pause, do not click global button
                              audio.pause();
                              const globalPlayPauseBtn = document.getElementById('play-pause-btn');
                              if (globalPlayPauseBtn) {
                                 globalPlayPauseBtn.innerHTML = '▶';
                              }
                           } else {
                              // Play first song
                              const firstSong = songs[0];
                              if (!firstSong) {
                                 console.error('No songs available');
                                 return;
                              }
                              
                              if (typeof window.playSong !== 'function') {
                                 console.error('playSong function not available');
                                 return;
                              }
                              
                              const songId = parseInt(firstSong.id);
                              if (!songId || isNaN(songId)) {
                                 console.error('Invalid song ID:', firstSong.id);
                                 return;
                              }
                              
                              const songArtist = firstSong.artist ? (firstSong.artist.artist_name || firstSong.artist.name || 'Unknown') : 'Unknown';
                              const songCover = firstSong.cover_image 
                                 ? (firstSong.cover_image.startsWith('http') ? firstSong.cover_image : '{{ asset("storage") }}/' + firstSong.cover_image)
                                 : fallbackImage;
                              
                              console.log('Playing song with:', { songId, title: firstSong.title, songArtist, songCover });
                              
                              try {
                                 window.playSong(songId, firstSong.title, songArtist, songCover);
                              } catch (error) {
                                 console.error('Error playing first song:', error);
                              }
                           }
                           
                           // Update button state after a short delay
                           setTimeout(updatePlayAllButton, 300);
                        });

                        // Listen to audio events to update button state
                        const audio = document.getElementById('audio');
                        if (audio) {
                           audio.addEventListener('play', function() {
                              setTimeout(updatePlayAllButton, 100);
                           });
                           audio.addEventListener('pause', function() {
                              setTimeout(updatePlayAllButton, 100);
                           });
                           audio.addEventListener('ended', function() {
                              setTimeout(updatePlayAllButton, 100);
                           });
                        }

                        // Listen to play-pause button clicks to update state
                        const globalPlayPauseBtn = document.getElementById('play-pause-btn');
                        if (globalPlayPauseBtn) {
                           globalPlayPauseBtn.addEventListener('click', function() {
                              setTimeout(updatePlayAllButton, 200);
                           });
                        }

                        // Check periodically for state changes (fallback)
                        setInterval(updatePlayAllButton, 1000);
                     }

                     // Add event listener for album like button
                     document.querySelectorAll('.toggle-like-btn').forEach(btn => {
                        btn.addEventListener('click', function(e) {
                           e.preventDefault();
                           const albumId = this.getAttribute('data-album-id');
                           const currentIsLiked = this.getAttribute('data-is-liked') === 'true';
                           const token = localStorage.getItem('auth_token');

                           if (!token) {
                              showToast('Please login to like albums.', 'warning');
                              return;
                           }

                           // Disable button during request
                           const originalIcon = this.querySelector('img');
                           const originalSrc = originalIcon ? originalIcon.src : null;
                           this.style.pointerEvents = 'none';
                           this.style.opacity = '0.6';

                           fetch(`/api/albums/${albumId}/toggle-like`, {
                              method: 'POST',
                              headers: {
                                 'Authorization': 'Bearer ' + token,
                                 'Accept': 'application/json',
                                 'Content-Type': 'application/json'
                              }
                           })
                           .then(response => {
                              if (!response.ok) {
                                 if (response.status === 401) {
                                    throw new Error('Unauthorized. Please login again.');
                                 } else if (response.status === 404) {
                                    throw new Error('Album not found.');
                                 } else {
                                    throw new Error('Failed to toggle like status.');
                                 }
                              }
                              return response.json();
                           })
                           .then(data => {
                              if (data.success) {
                                 const isLiked = data.data.is_liked;
                                 const likesCount = data.data.likes_count;

                                 // Update button state
                                 this.setAttribute('data-is-liked', isLiked);
                                 const icon = this.querySelector('img');
                                 if (icon) {
                                    icon.src = isLiked ? favPlaylistActive : favPlaylist;
                                 }

                                 // Show success message (optional - you can replace with toast notification)
                                 console.log(isLiked ? 'Album liked successfully' : 'Album unliked successfully');

                                 // Update likes count if displayed elsewhere on the page
                                 // You can add this if you display likes count
                              } else {
                                 throw new Error(data.message || 'Failed to toggle like status.');
                              }
                           })
                           .catch(error => {
                              console.error('Error toggling like:', error);
                              showToast(error.message || 'An error occurred. Please try again.', 'error');

                              // Revert icon on error
                              if (originalIcon && originalSrc) {
                                 originalIcon.src = originalSrc;
                              }
                           })
                           .finally(() => {
                              // Re-enable button
                              this.style.pointerEvents = '';
                              this.style.opacity = '';
                           });
                        });
                     });

                     // Add event listeners for song like buttons
                     document.querySelectorAll('.toggle-song-like-btn').forEach(btn => {
                        btn.addEventListener('click', function(e) {
                           e.preventDefault();
                           const songId = this.getAttribute('data-song-id');
                           const currentIsLiked = this.getAttribute('data-is-liked') === 'true';
                           const token = localStorage.getItem('auth_token');

                           if (!token) {
                              showToast('Please login to like songs.', 'warning');
                              return;
                           }

                           // Disable button during request
                           const originalIcon = this.querySelector('img');
                           const originalSrc = originalIcon ? originalIcon.src : null;
                           this.style.pointerEvents = 'none';
                           this.style.opacity = '0.6';

                           fetch(`/api/songs/${songId}/toggle-like`, {
                              method: 'POST',
                              headers: {
                                 'Authorization': 'Bearer ' + token,
                                 'Accept': 'application/json',
                                 'Content-Type': 'application/json'
                              }
                           })
                           .then(response => {
                              if (!response.ok) {
                                 if (response.status === 401) {
                                    throw new Error('Unauthorized. Please login again.');
                                 } else if (response.status === 404) {
                                    throw new Error('Song not found.');
                                 } else {
                                    throw new Error('Failed to toggle like status.');
                                 }
                              }
                              return response.json();
                           })
                           .then(data => {
                              if (data.success) {
                                 const isLiked = data.data.is_liked;
                                 const likesCount = data.data.likes_count;

                                 // Update button state
                                 this.setAttribute('data-is-liked', isLiked);
                                 const icon = this.querySelector('img');
                                 if (icon) {
                                    icon.src = isLiked ? heartActive : heart;
                                 }

                                 // Show success message (optional - you can replace with toast notification)
                                 console.log(isLiked ? 'Song liked successfully' : 'Song unliked successfully');

                                 // Update likes count if displayed elsewhere on the page
                                 // You can add this if you display likes count
                              } else {
                                 throw new Error(data.message || 'Failed to toggle like status.');
                              }
                           })
                           .catch(error => {
                              console.error('Error toggling like:', error);
                              showToast(error.message || 'An error occurred. Please try again.', 'error');

                              // Revert icon on error
                              if (originalIcon && originalSrc) {
                                 originalIcon.src = originalSrc;
                              }
                           })
                           .finally(() => {
                              // Re-enable button
                              this.style.pointerEvents = '';
                              this.style.opacity = '';
                           });
                        });
                     });

                     // Add event listener for album share button
                     document.querySelectorAll('.share-album-btn').forEach(btn => {
                        btn.addEventListener('click', function(e) {
                           e.preventDefault();
                           const albumId = this.getAttribute('data-album-id');
                           const token = localStorage.getItem('auth_token');

                           // Disable button during request
                           this.style.pointerEvents = 'none';
                           this.style.opacity = '0.6';

                           const headers = {
                              'Accept': 'application/json',
                              'Content-Type': 'application/json'
                           };
                           if (token) {
                              headers['Authorization'] = 'Bearer ' + token;
                           }

                           fetch(`/api/albums/${albumId}/share`, {
                              method: 'POST',
                              headers: headers
                           })
                           .then(response => {
                              if (!response.ok) {
                                 if (response.status === 401) {
                                    throw new Error('Unauthorized. Please login again.');
                                 } else if (response.status === 404) {
                                    throw new Error('Album not found.');
                                 } else {
                                    throw new Error('Failed to generate share link.');
                                 }
                              }
                              return response.json();
                           })
                           .then(data => {
                              if (data.success && data.data && data.data.share_url) {
                                 const shareUrl = data.data.share_url;
                                 
                                 // Copy to clipboard
                                 if (navigator.clipboard && navigator.clipboard.writeText) {
                                    navigator.clipboard.writeText(shareUrl).then(() => {
                                       showToast('Share link copied to clipboard!', 'success');
                                    }).catch(() => {
                                       // Fallback if clipboard API fails
                                       copyToClipboardFallback(shareUrl);
                                    });
                                 } else {
                                    // Fallback for older browsers
                                    copyToClipboardFallback(shareUrl);
                                 }
                              } else {
                                 throw new Error(data.message || 'Failed to generate share link.');
                              }
                           })
                           .catch(error => {
                              console.error('Error sharing album:', error);
                              showToast(error.message || 'An error occurred. Please try again.', 'error');
                           })
                           .finally(() => {
                              // Re-enable button
                              this.style.pointerEvents = '';
                              this.style.opacity = '';
                           });
                        });
                     });

                     // Fallback function to copy to clipboard
                     function copyToClipboardFallback(text) {
                        const textArea = document.createElement('textarea');
                        textArea.value = text;
                        textArea.style.position = 'fixed';
                        textArea.style.left = '-999999px';
                        textArea.style.top = '-999999px';
                        document.body.appendChild(textArea);
                        textArea.focus();
                        textArea.select();
                        try {
                           document.execCommand('copy');
                           showToast('Share link copied to clipboard!', 'success');
                        } catch (err) {
                           console.error('Failed to copy:', err);
                           // Show share URL in a prompt if copy fails
                           prompt('Copy this share link:', text);
                        }
                        document.body.removeChild(textArea);
                     }
                  } else {
                     albumSongsContainer.style.display = 'none';
                  }
               } else {
                  albumDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Album not found.</p></div>';
               }
            })
            .catch(error => {
               console.error('Error loading album details:', error);
               albumDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading album details. Please try again later.</p></div>';
            });
         }
      })();
   </script>

   @push('scripts')
   <script>
      // Override layout's showToast with pure inline-style version (runs AFTER layout script)
      function showToast(message, type) {
         var bg = (type === 'error') ? '#ef4444' : (type === 'warning') ? '#f59e0b' : (type === 'info') ? '#3b82f6' : '#10b981';
         var el = document.createElement('div');
         el.innerHTML = '<span style="flex:1;">' + message + '</span><span style="cursor:pointer;opacity:0.7;margin-left:12px;" onclick="this.parentElement.remove()">&times;</span>';
         el.style.cssText = 'position:fixed;top:20px;right:20px;z-index:999999;background:' + bg + ';color:#fff;padding:16px 20px;border-radius:8px;font-size:14px;display:flex;align-items:center;min-width:300px;max-width:400px;box-shadow:0 4px 12px rgba(0,0,0,0.3);opacity:1;transition:opacity 0.3s;';
         document.body.appendChild(el);
         setTimeout(function() { el.style.opacity = '0'; setTimeout(function() { el.remove(); }, 300); }, 3000);
      }
   </script>
   @endpush
@endsection
