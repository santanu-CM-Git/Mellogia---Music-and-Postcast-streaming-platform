@extends('frontend.layouts.app')

@section('title', 'All Songs | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__three">
         <div class="heading__section justify__content__space">
            <div class="heading__wrap">
               <h2>Songs</h2>
               <p class="mr__top__12">Browse all available songs</p>
            </div>
            <div class="date__picker__wrap" style="display: none;">
               <input type="text" id="dateFilter" name="datefilter" value="" />
               <span class="clear_btn">Clear</span>
            </div>
         </div>
         <div class="list__table mr__top__16" id="songsTableContainer">
            <!-- Loading state -->
            <div style="text-align: center; padding: 4rem; color: #999;">
               <p>Loading songs...</p>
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
         let currentSortBy = 'created_at';
         let currentSortOrder = 'desc';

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

         function loadSongs(page = 1) {
            const params = new URLSearchParams({
               page: page,
               per_page: 10
            });
            if (currentSearch) {
               params.append('search', currentSearch);
            }

            fetch(`/api/songs/latest?${params.toString()}`, {
               method: 'GET',
               headers: headers
            })
            .then(response => response.json())
            .then(data => {
               if (!data.success) {
                  songsTableContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>' + (data.message || 'Error loading songs.') + '</p></div>';
                  return;
               }

               const songs = data.data.data || [];
               totalPages = data.data.last_page || 1;
               currentPage = data.data.current_page || 1;

               if (songs.length === 0) {
                  songsTableContainer.innerHTML = `
                     <div style="text-align: center; padding: 4rem; color: #999;">
                        <p>No songs found.</p>
                        ${currentSearch ? '<p style="margin-top: 1rem;">Try adjusting your search.</p>' : ''}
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
                  const albumSlug = song.album && song.album.title ? song.album.title.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '') : '';
                  const artistSlug = song.artist && song.artist.artist_name ? song.artist.artist_name.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '') : '#';
                  const isLiked = song.is_liked || false;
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
                              <a href="#" class="play-song-btn" data-song-id="${song.id}">
                                 <i class="icon__box">
                                    <img src="${playButton}" alt="">
                                 </i>
                              </a>
                           </div>
                           <a href="/songs/${song.id}/${(song.title || 'Unknown Song').toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '')}" style="color: inherit; text-decoration: none;">${song.title || 'Unknown Song'}</a>
                        </td>
                        <td><a href="/artists/${artistSlug}" style="color: inherit; text-decoration: none;">${artistName}</a></td>
                        <td>${song.album ? `<a href="/albums/${song.album.id}/${albumSlug}" style="color: inherit; text-decoration: none;">${albumName}</a>` : albumName}</td>
                        <td class="flex__data">
                           <span class="song-duration-cell" data-song-id="${song.id}">${duration}</span>
                           <a href="#" class="add-to-playlist-btn" data-song-id="${song.id}" title="Add to playlist">
                              <i class="icon__box">
                                 <img src="${plusIcon}" alt="">
                              </i>
                           </a>
                           <a href="#" class="toggle-song-like-btn" data-song-id="${song.id}" data-is-liked="${isLiked}">
                              <i class="icon__box">
                                 <img src="${isLiked ? heartActive : heart}" alt="">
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

               // Render pagination
               renderPagination();

               // Add event listeners
               setupEventListeners();
            })
            .catch(error => {
               console.error('Error loading songs:', error);
               songsTableContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading songs. Please try again.</p></div>';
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
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${currentPage - 1}" style="padding: 10rem 1rem; color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">Previous</a>`;
            }

            // Page numbers
            const maxPagesToShow = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxPagesToShow / 2));
            let endPage = Math.min(totalPages, startPage + maxPagesToShow - 1);

            if (endPage - startPage < maxPagesToShow - 1) {
               startPage = Math.max(1, endPage - maxPagesToShow + 1);
            }

            if (startPage > 1) {
               paginationHTML += `<a href="#" class="pagination-btn" data-page="1" style="padding: 10rem 1rem; color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">1</a>`;
               if (startPage > 2) {
                  paginationHTML += `<span style="padding: 10rem; color: #999;">...</span>`;
               }
            }

            for (let i = startPage; i <= endPage; i++) {
               const activeClass = i === currentPage ? 'background: #66146D; border-color: #66146D;' : '';
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${i}" style="padding: 10rem 1rem; color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px; ${activeClass}">${i}</a>`;
            }

            if (endPage < totalPages) {
               if (endPage < totalPages - 1) {
                  paginationHTML += `<span style="padding: 10rem; color: #999;">...</span>`;
               }
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${totalPages}" style="padding: 10rem 1rem; color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">${totalPages}</a>`;
            }

            // Next button
            if (currentPage < totalPages) {
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${currentPage + 1}" style="padding: 10rem 1rem; color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">Next</a>`;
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
                     loadSongs(page);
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

         function buildPlaylistFromPage() {
            // Build playlist from all visible songs so next/prev works
            const rows = document.querySelectorAll('#songsTableContainer table tbody tr');
            if (rows.length > 0 && typeof setPlaylist === 'function') {
               const songs = [];
               rows.forEach(row => {
                  const playBtn = row.querySelector('.play-song-btn');
                  if (!playBtn) return;
                  const id = playBtn.getAttribute('data-song-id');
                  // Get the title link (the <a> directly inside td, not inside .thumnail__box)
                  const titleLink = row.querySelector('td.flex__data > a');
                  const title = titleLink ? titleLink.textContent.trim() : 'Unknown';
                  const artistEl = row.querySelector('td:nth-child(3) a') || row.querySelector('td:nth-child(3)');
                  const artist = artistEl ? artistEl.textContent.trim() : 'Unknown';
                  const imgEl = row.querySelector('.thumnail__box img');
                  const cover = imgEl ? imgEl.src : '';
                  songs.push({ id: String(id), title, artist, cover_image: cover });
               });
               if (songs.length > 0) {
                  setPlaylist(songs);
               }
            }
         }

         function setupEventListeners() {
            // Build playlist queue from all loaded songs
            buildPlaylistFromPage();

            // Play song buttons
            document.querySelectorAll('.play-song-btn').forEach(btn => {
               btn.addEventListener('click', function(e) {
                  e.preventDefault();
                  const songId = this.getAttribute('data-song-id');
                  const row = this.closest('tr');
                  // Get the song title link (the <a> directly inside the td, not the play button <a> inside .thumnail__box)
                  const titleLink = row.querySelector('td.flex__data > a');
                  const songTitle = titleLink ? titleLink.textContent.trim() : 'Unknown';
                  const artistEl = row.querySelector('td:nth-child(3) a') || row.querySelector('td:nth-child(3)');
                  const artistName = artistEl ? artistEl.textContent.trim() : 'Unknown';
                  const songImage = row.querySelector('.thumnail__box img')?.src || '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';

                  if (typeof playSong === 'function') {
                     playSong(songId, songTitle, artistName, songImage);
                  }
               });
            });

            // Toggle song like
            document.querySelectorAll('.toggle-song-like-btn').forEach(btn => {
               btn.addEventListener('click', function(e) {
                  e.preventDefault();
                  const songId = this.getAttribute('data-song-id');
                  const isLiked = this.getAttribute('data-is-liked') === 'true';

                  if (!token) {
                     alert('Please login to like songs.');
                     return;
                  }

                  fetch(`/api/songs/${songId}/toggle-like`, {
                     method: 'POST',
                     headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                     }
                  })
                  .then(response => response.json())
                  .then(data => {
                     if (data.success) {
                        const newIsLiked = data.data.is_liked;
                        this.setAttribute('data-is-liked', newIsLiked);
                        const icon = this.querySelector('img');
                        if (icon) {
                           icon.src = newIsLiked ? '{{ asset("frontend/assets/images/general__heart-active.svg") }}' : '{{ asset("frontend/assets/images/general__heart.svg") }}';
                        }
                     }
                  })
                  .catch(error => {
                     console.error('Error toggling like:', error);
                  });
               });
            });
         }

         // Initial load
         loadSongs(currentPage);
      })();
   </script>
@endsection
