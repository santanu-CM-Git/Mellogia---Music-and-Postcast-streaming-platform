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
                              <a href="#" class="edit-playlist-btn" data-playlist-id="${playlist.id}"><i class="icon__box"><img src="${editIcon}"></i>Edit</a>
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
                        showToast('Please login to like songs.', 'warning');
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
                        showToast(error.message || 'An error occurred. Please try again.', 'error');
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

               // Edit playlist button handler
               if (isOwner) {
                  document.querySelectorAll('.edit-playlist-btn').forEach(btn => {
                     btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        const playlistId = this.getAttribute('data-playlist-id');
                        // Store playlist data for edit modal
                        window.currentPlaylistData = playlist;
                        openEditPlaylistModal(playlist, playlistId);
                     });
                  });
               }
            } else {
               playlistDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Playlist not found.</p></div>';
            }
         })
         .catch(error => {
            console.error('Error loading playlist details:', error);
            playlistDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading playlist details. Please try again later.</p></div>';
         });
      })();

      // Edit Playlist Modal Functions
      function openEditPlaylistModal(playlist, playlistId) {
         // Escape HTML to prevent XSS
         const escapeHtml = (text) => {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
         };

         const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';
         const currentCoverImage = playlist.cover_image
            ? (playlist.cover_image.startsWith('http') ? playlist.cover_image : '{{ asset("storage") }}/' + playlist.cover_image)
            : fallbackImage;

         // Create modal overlay using Bootstrap modal structure
         const modalOverlay = document.createElement('div');
         modalOverlay.id = 'editPlaylistModal';
         modalOverlay.className = 'modal modal__warp fade show';
         modalOverlay.style.cssText = 'display: block;';

         modalOverlay.innerHTML = `
            <div class="modal-dialog modal__dialog">
               <div class="modal-content modal__content">
                  <button type="button" class="btn-close btn__close" id="closeEditModal" aria-label="Close"></button>
                  <div class="modal-body modal__body">
                     <div class="modal__form">
                        <h3 class="f__h2 mr__bottom__24" style="color: #fff;">Edit Playlist</h3>
                        <form id="editPlaylistForm">
                           <div class="control-group control__group file-upload file__upload" id="file-upload-edit">
                              <div class="image-box image__box" id="editImageBox">
                                 <i class="icon__box" style="display: ${playlist.cover_image ? 'none' : 'flex'};"><img src="{{ asset('frontend/assets/images/Image-demo.svg') }}" alt=""></i>
                                 <p>${playlist.cover_image ? 'Change Cover' : 'Add Cover'}</p>
                                 <img src="${currentCoverImage}" alt="" style="display: ${playlist.cover_image ? 'block' : 'none'};">
                              </div>
                              <div class="controls" style="display: none;">
                                 <input type="file" name="cover_image" id="editPlaylistCover" accept="image/*"/>
                              </div>
                              
                              <div class="form__group">
                                 <label for="editPlaylistName">Playlist Name</label>
                                 <input class="form-control form__control" id="editPlaylistName" name="name" type="text" value="${escapeHtml(playlist.name || '')}" placeholder="e.g. My Awesome Playlist" required />
                              </div>
                              <div class="links__wrap justify__content__end mr__top__24" style="display: flex; gap: 12px; align-items: center;">
                                 <a class="btn__wrap trans__bg__btn" href="javascript:void(0)" id="cancelEditPlaylist" style="margin: 0;">Cancel</a>
                                 <button type="submit" class="btn btn__wrap" style="margin: 0;">Update</button>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         `;

         document.body.appendChild(modalOverlay);

         // Image upload functionality (similar to create playlist modal)
         const imageBox = document.querySelector('#editPlaylistModal .image-box');
         const fileInput = document.getElementById('editPlaylistCover');
         const controls = document.querySelector('#editPlaylistModal .controls');

         if (imageBox && fileInput) {
            imageBox.addEventListener('click', function() {
               fileInput.click();
            });

            fileInput.addEventListener('change', function(e) {
               const file = e.target.files[0];
               if (file) {
                  const reader = new FileReader();
                  reader.onload = function(e) {
                     const img = imageBox.querySelector('img:not(.icon__box img)');
                     const iconBox = imageBox.querySelector('.icon__box');
                     if (img) {
                        img.src = e.target.result;
                        img.style.display = 'block';
                     }
                     if (iconBox) {
                        iconBox.style.display = 'none';
                     }
                  };
                  reader.readAsDataURL(file);
               }
            });
         }

         // Close modal handlers
         document.getElementById('closeEditModal').addEventListener('click', closeEditModal);
         document.getElementById('cancelEditPlaylist').addEventListener('click', closeEditModal);
         modalOverlay.addEventListener('click', function(e) {
            if (e.target === modalOverlay) {
               closeEditModal();
            }
         });

         // Form submit handler
         document.getElementById('editPlaylistForm').addEventListener('submit', function(e) {
            e.preventDefault();
            updatePlaylist(playlistId);
         });

         function closeEditModal() {
            const modal = document.getElementById('editPlaylistModal');
            if (modal) {
               modal.classList.remove('show');
               modal.style.display = 'none';
               setTimeout(() => {
                  if (modal.parentElement) {
                     modal.parentElement.removeChild(modal);
                  }
               }, 300);
            }
         }
      }

      function updatePlaylist(playlistId) {
         const token = localStorage.getItem('auth_token');
         if (!token) {
            showToast('Please login to edit playlists.', 'warning');
            return;
         }

         const playlistName = document.getElementById('editPlaylistName').value.trim();
         if (!playlistName) {
            showToast('Playlist name is required.', 'error');
            return;
         }

         const formData = new FormData();
         formData.append('name', playlistName);
         
         const coverImage = document.getElementById('editPlaylistCover').files[0];
         if (coverImage) {
            formData.append('cover_image', coverImage);
         }

         const submitBtn = document.querySelector('#editPlaylistForm button[type="submit"]');
         const originalText = submitBtn.textContent;
         submitBtn.disabled = true;
         submitBtn.textContent = 'Updating...';
         submitBtn.style.opacity = '0.6';

         fetch(`/api/playlists/${playlistId}`, {
            method: 'POST',
            headers: {
               'Authorization': 'Bearer ' + token,
               'Accept': 'application/json'
            },
            body: formData
         })
         .then(async response => {
            const responseData = await response.json().catch(() => ({}));
            
            if (!response.ok) {
               if (response.status === 401) {
                  throw new Error('Unauthorized. Please login again.');
               } else if (response.status === 403) {
                  throw new Error('You do not have permission to edit this playlist.');
               } else if (response.status === 422) {
                  const errors = responseData.errors || {};
                  const errorMessages = Object.values(errors).flat().join(', ');
                  throw new Error(errorMessages || 'Validation failed.');
               } else {
                  throw new Error(responseData.message || 'Failed to update playlist.');
               }
            }
            
            return responseData;
         })
         .then(data => {
            if (data.success) {
               showToast(data.message || 'Playlist updated successfully!', 'success');
               // Close modal
               const modal = document.getElementById('editPlaylistModal');
               if (modal) {
                  modal.classList.remove('show');
                  modal.style.display = 'none';
                  setTimeout(() => {
                     if (modal.parentElement) {
                        modal.parentElement.removeChild(modal);
                     }
                  }, 300);
               }
               // Reload page to show updated playlist
               setTimeout(() => {
                  window.location.reload();
               }, 1000);
            } else {
               throw new Error(data.message || 'Failed to update playlist.');
            }
         })
         .catch(error => {
            console.error('Error updating playlist:', error);
            showToast(error.message || 'An error occurred. Please try again.', 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
            submitBtn.style.opacity = '1';
         });
      }
   </script>
@endsection
