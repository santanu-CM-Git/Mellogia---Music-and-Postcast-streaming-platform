@extends('frontend.layouts.app')

@section('title', 'Playlists | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__one">
         <div class="heading__wrap justify__content__space">
            <h2 class="f__h2__large f__capitalize">Playlist</h2>
            <p class="mr__top__12">Recent episode purchases and earnings</p>
         </div>
         <div class="pagination__section mr__top__20" id="playlistsContainer">
            <!-- Professional Skeleton Loading -->
            <a href="#">
               <div class="item__card">
                  <div class="image__box">
                     <div class="skeleton skeleton-image" style="height: 100%; width: 100%;"></div>
                  </div>
                  <div class="card__footer">
                     <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-top: 12px;"></div>
                     <div class="skeleton skeleton-text-small" style="height: 16px; width: 80px; margin-top: 8px;"></div>
                  </div>
               </div>
            </a>
            <a href="#">
               <div class="item__card">
                  <div class="image__box">
                     <div class="skeleton skeleton-image" style="height: 100%; width: 100%;"></div>
                  </div>
                  <div class="card__footer">
                     <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-top: 12px;"></div>
                     <div class="skeleton skeleton-text-small" style="height: 16px; width: 80px; margin-top: 8px;"></div>
                  </div>
               </div>
            </a>
            <a href="#">
               <div class="item__card">
                  <div class="image__box">
                     <div class="skeleton skeleton-image" style="height: 100%; width: 100%;"></div>
                  </div>
                  <div class="card__footer">
                     <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-top: 12px;"></div>
                     <div class="skeleton skeleton-text-small" style="height: 16px; width: 80px; margin-top: 8px;"></div>
                  </div>
               </div>
            </a>
            <!-- Playlists will be loaded here via API -->
         </div>
      </div>
   </div>

   <script>
      (function() {
         const playlistsContainer = document.getElementById('playlistsContainer');
         const token = localStorage.getItem('auth_token');

         const headers = {
            'Accept': 'application/json'
         };
         if (token) {
            headers['Authorization'] = 'Bearer ' + token;
         }

         // Use my-playlists API
         fetch('/api/my-playlists', {
            method: 'GET',
            headers: headers
         })
         .then(response => {
            if (!response.ok) {
               if (response.status === 401) {
                  throw new Error('Please login to view your playlists.');
               }
               throw new Error('Failed to fetch playlists');
            }
            return response.json();
         })
         .then(data => {
            console.log('Playlists API Response:', data);

            let playlists = [];
            if (data.success && data.data) {
               if (data.data.playlists) {
                  // My playlists response
                  playlists = data.data.playlists;
               } else if (Array.isArray(data.data)) {
                  // Direct array response
                  playlists = data.data;
               }
            }

            if (playlists.length > 0) {
               let playlistsHTML = '';
               const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';

               playlists.forEach(playlist => {
                  const playlistImage = playlist.cover_image
                     ? (playlist.cover_image.startsWith('http') ? playlist.cover_image : '{{ asset("storage") }}/' + playlist.cover_image)
                     : fallbackImage;
                  const playlistName = playlist.name || 'Unknown Playlist';
                  const songsCount = playlist.songs_count || playlist.songs?.length || 0;
                  const playlistId = playlist.id;

                  playlistsHTML += `
                     <a href="/playlists/${playlistId}">
                        <div class="item__card">
                           <div class="image__box">
                              <img src="${playlistImage}" alt="${playlistName}" onerror="this.onerror=null; this.src='${fallbackImage}';"/>
                           </div>
                           <div class="card__footer">
                              <h3 class="mr__top__12 f__capitalize">${playlistName}</h3>
                              <p class="mr__top__08 f__capitalize">${songsCount} ${songsCount === 1 ? 'song' : 'songs'}</p>
                           </div>
                        </div>
                     </a>
                  `;
               });

               playlistsContainer.innerHTML = playlistsHTML;
            } else {
               playlistsContainer.innerHTML = '<div style="text-align: center; padding: 2rem; color: #999; width: 100%;"><p>No playlists available.</p></div>';
            }
         })
         .catch(error => {
            console.error('Error loading playlists:', error);
            playlistsContainer.innerHTML = '<div style="text-align: center; padding: 2rem; color: #999; width: 100%;"><p>Error loading playlists. Please try again later.</p></div>';
         });
      })();
   </script>
@endsection
