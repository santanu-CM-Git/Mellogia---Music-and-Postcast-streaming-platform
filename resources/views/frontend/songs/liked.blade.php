@extends('frontend.layouts.app')

@section('title', 'Liked Songs | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__three">
         <div class="heading__section justify__content__space">
            <div class="heading__wrap">
               <h2>Liked Songs</h2>
               <p class="mr__top__12">Recent episode purchases and earnings</p>
            </div>
         </div>
         <div class="list__table mr__top__16" id="songsTableContainer">
            <!-- Loading state -->
            <div style="text-align: center; padding: 4rem; color: #999;">
               <p>Loading liked songs...</p>
            </div>
         </div>
         <!-- Pagination will be added here -->
         <div id="paginationContainer" class="mr__top__30" style="gap: var(--spacing-10);"></div>
      </div>
   </div>

   <script>
      (function() {
         const songsTableContainer = document.getElementById('songsTableContainer');
         const paginationContainer = document.getElementById('paginationContainer');
         const token = localStorage.getItem('auth_token');

         let currentPage = 1;
         let totalPages = 1;
         let currentSearch = '';

         const headers = {
            'Accept': 'application/json'
         };
         if (token) {
            headers['Authorization'] = 'Bearer ' + token;
         }

         // Get URL parameters
         const urlParams = new URLSearchParams(window.location.search);
         currentPage = parseInt(urlParams.get('page')) || 1;
         currentSearch = urlParams.get('search') || '';

         // Check if user is logged in
         if (!token) {
            songsTableContainer.innerHTML = `
               <div style="text-align: center; padding: 4rem; color: #999;">
                  <p>Please login to view your liked songs.</p>
                  <a href="{{ route('login') }}" style="color: #D34AB9; text-decoration: none; margin-top: 1rem; display: inline-block;">Login</a>
               </div>
            `;
            return;
         }

         function formatDuration(duration) {
            if (!duration) return '0:00';
            // Handle H:i:s string format (e.g. "00:03:45")
            if (typeof duration === 'string' && duration.includes(':')) {
               var parts = duration.split(':').map(Number);
               if (parts.length === 3) {
                  var totalMin = parts[0] * 60 + parts[1];
                  var sec = parts[2];
                  return (totalMin > 0 ? totalMin : parts[1]) + ':' + String(sec).padStart(2, '0');
               } else if (parts.length === 2) {
                  return parts[0] + ':' + String(parts[1]).padStart(2, '0');
               }
            }
            // Fallback: numeric seconds
            var dur = parseInt(duration);
            if (isNaN(dur) || dur <= 0) return '0:00';
            return Math.floor(dur / 60) + ':' + String(dur % 60).padStart(2, '0');
         }

         function loadLikedSongs(page = 1) {
            const params = new URLSearchParams({
               page: page,
               per_page: 10
            });
            if (currentSearch) {
               params.append('search', currentSearch);
            }

            fetch(`/api/songs/liked?${params.toString()}`, {
               method: 'GET',
               headers: headers
            })
            .then(response => {
               if (response.status === 401) {
                  songsTableContainer.innerHTML = `
                     <div style="text-align: center; padding: 4rem; color: #999;">
                        <p>Please login to view your liked songs.</p>
                        <a href="{{ route('login') }}" style="color: #D34AB9; text-decoration: none; margin-top: 1rem; display: inline-block;">Login</a>
                     </div>
                  `;
                  return null;
               }
               return response.json();
            })
            .then(data => {
               if (!data) return;

               if (!data.success) {
                  songsTableContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>' + (data.message || 'Error loading liked songs.') + '</p></div>';
                  return;
               }

               const songs = data.data.data || [];
               totalPages = data.data.last_page || 1;
               currentPage = data.data.current_page || 1;

               if (songs.length === 0) {
                  songsTableContainer.innerHTML = `
                     <div style="text-align: center; padding:20rem 4rem 4rem; color: #999;">

                        <p>No liked songs found.</p>
                        ${currentSearch ? '<p style="margin-top: 1rem;">Try adjusting your search.</p>' : '<p style="margin-top: 10rem;">Start liking songs to see them here!</p>'}
                     </div>
                  `;
                  paginationContainer.innerHTML = '';
                  return;
               }

               // Fallback image
               const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';
               const playButton = '{{ asset("frontend/assets/images/play-btn.svg") }}';
               const heart = '{{ asset("frontend/assets/images/general__heart.svg") }}';
               const heartActive = '{{ asset("frontend/assets/images/general__heart-active.svg") }}';
               const plusIcon = '{{ asset("frontend/assets/images/Plus (2).svg") }}';

               let songsHTML = `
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
                  const songImage = song.cover_image || fallbackImage;
                  const songSlug = song.title ? song.title.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '') : '#';
                  const albumSlug = song.album && song.album.title ? song.album.title.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '') : '#';
                  const artistSlug = song.artist && song.artist.artist_name ? song.artist.artist_name.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '') : '#';
                  const isLiked = song.is_liked !== undefined ? song.is_liked : true; // All songs in liked list are liked
                  const duration = song.duration ? formatDuration(song.duration) : '0:00';
                  const artistName = song.artist ? (song.artist.artist_name || song.artist.name || 'Unknown') : 'Unknown';
                  const albumName = song.album ? song.album.title : 'Single';
                  const globalIndex = ((currentPage - 1) * 10) + index + 1;

                  songsHTML += `
                     <tr>
                        <td>${globalIndex}</td>
                        <td class="flex__data">
                           <div class="thumnail__box">
                              <img src="${songImage}" alt="${song.title}" onerror="this.onerror=null; this.src='${fallbackImage}';">
                              <a href="#" class="playSongBtn" data-song-id="${song.id}" data-song-title="${song.title || 'Unknown'}" data-artist="${artistName}" data-cover="${songImage}">
                                 <i class="icon__box">
                                    <img src="${playButton}" alt="Play">
                                 </i>
                              </a>
                           </div>
                           <a href="/songs/${song.id}/${(song.title || 'Unknown Song').toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '')}" style="color: inherit; text-decoration: none;">${song.title || 'Unknown Song'}</a>
                        </td>
                        <td><a href="/artists/${artistSlug}" style="color: inherit; text-decoration: none;">${artistName}</a></td>
                        <td>${song.album ? `<a href="/albums/${song.album.id}/${albumSlug}" style="color: inherit; text-decoration: none;">${albumName}</a>` : albumName}</td>
                        <td class="flex__data">
                           <span class="song-duration-cell" data-song-id="${song.id}">${duration}</span>
                           <a href="#" class="add-to-playlist-btn" data-song-id="${song.id}" data-song-title="${song.title || 'Unknown'}">
                              <i class="icon__box">
                                 <img src="${plusIcon}" alt="Add to playlist">
                              </i>
                           </a>
                           <a href="#" class="likeSongBtn" data-song-id="${song.id}" data-is-liked="${isLiked}">
                              <i class="icon__box">
                                 <img src="${isLiked ? heartActive : heart}" alt="Like">
                              </i>
                           </a>
                        </td>
                     </tr>
                  `;
               });

               songsHTML += `
                     </tbody>
                  </table>
               `;

               songsTableContainer.innerHTML = songsHTML;

               // Build playlist from all liked songs so next/prev works
               if (songs.length > 0 && typeof setPlaylist === 'function') {
                  const playlistSongs = songs.map(song => ({
                     id: String(song.id),
                     title: song.title || 'Unknown',
                     artist: song.artist ? (song.artist.artist_name || song.artist.name || 'Unknown') : 'Unknown',
                     cover_image: song.cover_image || ''
                  }));
                  setPlaylist(playlistSongs);
               }

               // Add event listeners for play buttons
               document.querySelectorAll('.playSongBtn').forEach(btn => {
                  btn.addEventListener('click', function(e) {
                     e.preventDefault();
                     const songId = this.getAttribute('data-song-id');
                     const title = this.getAttribute('data-song-title');
                     const artist = this.getAttribute('data-artist');
                     const cover = this.getAttribute('data-cover');
                     if (typeof playSong === 'function') {
                        playSong(songId, title, artist, cover);
                     }
                  });
               });

               // Add event listeners for like buttons
               document.querySelectorAll('.likeSongBtn').forEach(btn => {
                  btn.addEventListener('click', function(e) {
                     e.preventDefault();
                     const btn = this;
                     const songId = btn.getAttribute('data-song-id');
                     const isLiked = btn.getAttribute('data-is-liked') === 'true';

                     if (!token) {
                        alert('Please login to like songs');
                        return;
                     }

                     fetch(`/api/songs/${songId}/toggle-like`, {
                        method: 'POST',
                        headers: {
                           'Accept': 'application/json',
                           'Authorization': 'Bearer ' + token,
                           'Content-Type': 'application/json'
                        }
                     })
                     .then(response => response.json())
                     .then(data => {
                        if (data.success) {
                           btn.setAttribute('data-is-liked', data.data.is_liked);
                           const icon = btn.querySelector('img');
                           icon.src = data.data.is_liked ? heartActive : heart;
                           // If unliked, reload the page to remove from list
                           if (!data.data.is_liked) {
                              loadLikedSongs(currentPage);
                           }
                        } else {
                           alert(data.message || 'Failed to update like status');
                        }
                     })
                     .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to update like status');
                     });
                  });
               });

               // Add to playlist functionality is handled globally in app.blade.php

               // Render pagination
               renderPagination();
            })
            .catch(error => {
               console.error('Error loading liked songs:', error);
               songsTableContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading liked songs. Please try again.</p></div>';
            });
         }

         function renderPagination() {
            if (totalPages <= 1) {
               paginationContainer.innerHTML = '';
               return;
            }

            let paginationHTML = '<div style="display: flex; justify-content: center; align-items: center; gap: 10rem;">';

            // Previous button
            if (currentPage > 1) {
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${currentPage - 1}" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">Previous</a>`;
            }

            // Page numbers
            const maxPagesToShow = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxPagesToShow / 2));
            let endPage = Math.min(totalPages, startPage + maxPagesToShow - 1);

            if (endPage - startPage < maxPagesToShow - 1) {
               startPage = Math.max(1, endPage - maxPagesToShow + 1);
            }

            if (startPage > 1) {
               paginationHTML += `<a href="#" class="pagination-btn" data-page="1" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">1</a>`;
               if (startPage > 2) {
                  paginationHTML += `<span style="padding: 0.5rem; color: #999;">...</span>`;
               }
            }

            for (let i = startPage; i <= endPage; i++) {
               const activeClass = i === currentPage ? 'background: #66146D; border-color: #66146D;' : '';
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${i}" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px; ${activeClass}">${i}</a>`;
            }

            if (endPage < totalPages) {
               if (endPage < totalPages - 1) {
                  paginationHTML += `<span style="padding: 0.5rem; color: #999;">...</span>`;
               }
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${totalPages}" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">${totalPages}</a>`;
            }

            // Next button
            if (currentPage < totalPages) {
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${currentPage + 1}" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">Next</a>`;
            }

            paginationHTML += '</div>';
            paginationContainer.innerHTML = paginationHTML;

            // Add pagination event listeners
            document.querySelectorAll('.pagination-btn').forEach(btn => {
               btn.addEventListener('click', function(e) {
                  e.preventDefault();
                  const page = parseInt(this.getAttribute('data-page'));
                  if (page && page !== currentPage) {
                     currentPage = page;
                     loadLikedSongs(page);
                     // Update URL without reload
                     const params = new URLSearchParams(window.location.search);
                     params.set('page', page);
                     window.history.pushState({}, '', `${window.location.pathname}?${params.toString()}`);
                     // Scroll to top
                     window.scrollTo({ top: 0, behavior: 'smooth' });
                  }
               });
            });
         }

         // Initial load
         loadLikedSongs(currentPage);
      })();
   </script>
@endsection
