@extends('frontend.layouts.app')

@section('title', 'Playlist Details | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__two align__item__center" id="playlistDetailsContainer">
         <!-- Loading state -->
         <div style="text-align: center; padding: 4rem; color: #999;">
            <p>Loading playlist details...</p>
         </div>
      </div>
      <div class="content__three mr__top__48" id="playlistSongsTable" style="display: none;">
         <!-- Songs table will be loaded here -->
      </div>
   </div>

   <script>
      (function() {
         const playlistDetailsContainer = document.getElementById('playlistDetailsContainer');
         const playlistSongsTable = document.getElementById('playlistSongsTable');
         const token = localStorage.getItem('auth_token');

         // Get playlist ID from URL
         const pathParts = window.location.pathname.split('/');
         const playlistId = pathParts[pathParts.length - 1];

         if (!playlistId || isNaN(playlistId)) {
            playlistDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Invalid playlist ID.</p></div>';
            return;
         }

         const headers = {
            'Accept': 'application/json'
         };
         if (token) {
            headers['Authorization'] = 'Bearer ' + token;
         }

         fetch(`/api/playlists/${playlistId}/details`, {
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
               throw new Error('Failed to fetch playlist details');
            }
            return response.json();
         })
         .then(data => {
            console.log('Playlist Details API Response:', data);

            if (data.success && data.data) {
               const playlist = data.data;
               const songs = playlist.songs || [];
               const isOwner = playlist.is_owner || false;

               const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';
               const playBtn = '{{ asset("frontend/assets/images/play-btn.svg") }}';
               const plusIcon = '{{ asset("frontend/assets/images/Plus (2).svg") }}';
               const heartActive = '{{ asset("frontend/assets/images/general__heart-active.svg") }}';
               const heart = '{{ asset("frontend/assets/images/general__heart.svg") }}';
               const editIcon = '{{ asset("frontend/assets/images/edit.svg") }}';
               const shareBtn = '{{ asset("frontend/assets/images/share-btn.svg") }}';

               const playlistImage = playlist.cover_image
                  ? (playlist.cover_image.startsWith('http') ? playlist.cover_image : '{{ asset("storage") }}/' + playlist.cover_image)
                  : fallbackImage;
               const playlistName = playlist.name || 'Unknown Playlist';
               const songsCount = playlist.songs_count || songs.length || 0;

               // Calculate total duration
               const totalDurationSeconds = songs.reduce((sum, song) => sum + (song.duration || 0), 0);
               const hours = Math.floor(totalDurationSeconds / 3600);
               const minutes = Math.floor((totalDurationSeconds % 3600) / 60);
               const seconds = totalDurationSeconds % 60;
               const durationText = hours > 0
                  ? `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`
                  : `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

               // Build playlist header HTML
               const playlistHeaderHTML = `
                  <div class="slider__card">
                     <img src="${playlistImage}" alt="${playlistName}" onerror="this.onerror=null; this.src='${fallbackImage}';"/>
                  </div>
                  <div class="profile__detail">
                     <div class="content__detail">
                        <h2 class="f__h1">${playlistName}</h2>
                        <h4 class="mr__top__16"><span>${songsCount} ${songsCount === 1 ? 'SONG' : 'SONGS'}</span> (${durationText})</h4>
                     </div>
                     <div class="profile__links mr__top__30">
                        <div class="links__wrap">
                           <a href="#" class="btn__wrap btn__white" id="playAllBtn" data-playlist-id="${playlist.id}">
                              <i class="icon__box">
                                 <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 0.693123V13.3071C0 13.8613 0.590005 14.2078 1.01667 13.8613L9.70508 7.55486C9.79564 7.49284 9.87004 7.40809 9.92153 7.30827C9.97303 7.20845 10 7.09672 10 6.98319C10 6.86967 9.97303 6.75794 9.92153 6.65812C9.87004 6.5583 9.79564 6.47354 9.70508 6.41153L1.01612 0.138374C0.59056 -0.207542 0 0.138958 0 0.693123Z" fill="black"/>
                                 </svg>
                              </i>
                              Play All
                           </a>
                        </div>
                        ${isOwner ? `
                        <div class="links__wrap">
                           <div class="btn__link__wrap">
                              <a href="#"><i class="icon__box"><img src="${editIcon}"></i>Edit</a>
                           </div>
                           <div class="btn__link__wrap">
                              <a href="#"><i class="icon__box"><img src="${shareBtn}"></i>Share</a>
                           </div>
                        </div>
                        ` : ''}
                     </div>
                  </div>
               `;

               playlistDetailsContainer.innerHTML = playlistHeaderHTML;

               // Build songs table
               if (songs.length > 0) {
                  let tableHTML = `
                     <div class="heading__section justify__content__space">
                        <h2 class="f__capitalize">Top Songs</h2>
                        <a href="#" class="view__all__btn">View all</a>
                     </div>
                     <div class="list__table mr__top__16">
                        <table class="table">
                           <thead>
                              <tr>
                                 <th>#</th>
                                 <th>TITLE</th>
                                 <th>Artist</th>
                                 <th>Album</th>
                                 <th>duration</th>
                              </tr>
                           </thead>
                           <tbody>
                  `;

                  songs.forEach((song, index) => {
                     const songImage = song.cover_image
                        ? (song.cover_image.startsWith('http') ? song.cover_image : '{{ asset("storage") }}/' + song.cover_image)
                        : fallbackImage;
                     const songTitle = song.title || 'Unknown Song';
                     const songSlug = songTitle.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
                     const songArtist = song.artist ? (song.artist.artist_name || song.artist.name || 'Unknown Artist') : 'Unknown Artist';
                     const songAlbum = song.album ? song.album.title : 'Unknown Album';
                     const songDuration = song.duration
                        ? `${Math.floor(song.duration / 60)}:${String(song.duration % 60).padStart(2, '0')}`
                        : '0:00';
                     const isSongLiked = song.is_liked || false;

                     tableHTML += `
                        <tr>
                           <td>${index + 1}</td>
                           <td class="flex__data">
                              <div class="thumnail__box">
                                 <img src="${songImage}" alt="${songTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';">
                                 <a href="#" class="play-song-btn" data-song-id="${song.id}" data-song-title="${songTitle}" data-song-artist="${songArtist}" data-song-cover="${songImage}">
                                    <i class="icon__box">
                                       <img src="${playBtn}" alt="">
                                    </i>
                                 </a>
                              </div>
                              <a href="/songs/${song.id}/${songSlug}" class="song-title-link">${songTitle}</a>
                           </td>
                           <td>${songArtist}</td>
                           <td>${songAlbum}</td>
                           <td class="flex__data">
                              <span class="song-duration-cell" data-song-id="${song.id}">${songDuration}</span>
                              <a href="#" class="add-to-playlist-btn" data-song-id="${song.id}">
                                 <i class="icon__box">
                                    <img src="${plusIcon}" alt="">
                                 </i>
                              </a>
                              <a href="#" class="toggle-song-like-btn" data-song-id="${song.id}" data-is-liked="${isSongLiked}">
                                 <i class="icon__box">
                                    <img src="${isSongLiked ? heartActive : heart}" alt="">
                                 </i>
                              </a>
                           </td>
                        </tr>
                     `;
                  });

                  tableHTML += `
                           </tbody>
                        </table>
                     </div>
                  `;

                  playlistSongsTable.innerHTML = tableHTML;
                  playlistSongsTable.style.display = 'block';
               }

               // Add event listeners
               // Play All button
               const playAllBtn = document.getElementById('playAllBtn');
               if (playAllBtn && typeof window.playSong === 'function' && typeof window.setPlaylist === 'function') {
                  playAllBtn.addEventListener('click', function(e) {
                     e.preventDefault();
                     if (songs.length > 0) {
                        window.setPlaylist(songs);
                        window.playSong(songs[0].id, songs[0].title, songs[0].artist?.artist_name || songs[0].artist?.name || 'Unknown Artist', songs[0].cover_image || fallbackImage);
                     }
                  });
               }

               // Play song buttons
               document.querySelectorAll('.play-song-btn').forEach(btn => {
                  btn.addEventListener('click', function(e) {
                     e.preventDefault();
                     const songId = this.getAttribute('data-song-id');
                     const songTitle = this.getAttribute('data-song-title');
                     const songArtist = this.getAttribute('data-song-artist');
                     const songCover = this.getAttribute('data-song-cover');

                     if (typeof window.playSong === 'function') {
                        if (typeof window.setPlaylist === 'function') {
                           window.setPlaylist(songs);
                        }
                        window.playSong(songId, songTitle, songArtist, songCover);
                     }
                  });
               });

               // Like button handlers
               document.querySelectorAll('.toggle-song-like-btn').forEach(btn => {
                  btn.addEventListener('click', function(e) {
                     e.preventDefault();
                     const songId = this.getAttribute('data-song-id');
                     const currentIsLiked = this.getAttribute('data-is-liked') === 'true';
                     const token = localStorage.getItem('auth_token');

                     if (!token) {
                        alert('Please login to like songs.');
                        return;
                     }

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
                           this.setAttribute('data-is-liked', isLiked);
                           const icon = this.querySelector('img');
                           if (icon) {
                              icon.src = isLiked ? heartActive : heart;
                           }
                        } else {
                           throw new Error(data.message || 'Failed to toggle like status.');
                        }
                     })
                     .catch(error => {
                        console.error('Error toggling like:', error);
                        alert(error.message || 'An error occurred. Please try again.');
                        if (originalIcon && originalSrc) {
                           originalIcon.src = originalSrc;
                        }
                     })
                     .finally(() => {
                        this.style.pointerEvents = '';
                        this.style.opacity = '';
                     });
                  });
               });
            } else {
               playlistDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Playlist not found.</p></div>';
            }
         })
         .catch(error => {
            console.error('Error loading playlist details:', error);
            playlistDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading playlist details. Please try again later.</p></div>';
         });
      })();
   </script>
@endsection
