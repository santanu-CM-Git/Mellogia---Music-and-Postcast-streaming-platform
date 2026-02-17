@extends('frontend.layouts.app')

@section('title', 'Artist Details | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__two align__item__center" id="artistDetailsContainer">
         <!-- Loading state -->
         <div style="text-align: center; padding: 4rem; color: #999;">
            <p>Loading artist details...</p>
         </div>
      </div>

      <div class="content__three mr__top__48" id="songsTableContainer" style="display: none;">
         <!-- Songs table will be loaded here -->
      </div>

      <div class="content__one mr__top__48" id="albumsSliderContainer" style="display: none;">
         <!-- Albums slider will be loaded here -->
      </div>

      <div class="content__one mr__top__30" id="podcastsSliderContainer" style="display: none;">
         <!-- Podcasts slider will be loaded here -->
      </div>
   </div>

   <script>
      (function() {
         const artistDetailsContainer = document.getElementById('artistDetailsContainer');
         const songsTableContainer = document.getElementById('songsTableContainer');
         const albumsSliderContainer = document.getElementById('albumsSliderContainer');
         const podcastsSliderContainer = document.getElementById('podcastsSliderContainer');
         const token = localStorage.getItem('auth_token');

         // Get artist ID from server-side
         const artistId = {{ $artistId ?? 'null' }};

         if (!artistId) {
            artistDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Artist not found.</p></div>';
            return;
         }

         const headers = {
            'Accept': 'application/json'
         };
         if (token) {
            headers['Authorization'] = 'Bearer ' + token;
         }

         // Fetch artist details
         fetch(`/api/artists/${artistId}/details`, {
            method: 'GET',
            headers: headers
         })
         .then(response => response.json())
         .then(data => {
            if (!data.success) {
               artistDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>' + (data.message || 'Artist not found.') + '</p></div>';
               return;
            }

            const artist = data.data.artist;
            const songs = data.data.songs.data || [];
            const albums = data.data.albums.data || [];
            const podcasts = []; // Podcasts not available in API response yet
            const isFollowing = data.data.is_following || false;

            // Fallback image
            const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';

            // Handle artist image - API returns full URL from accessor, use directly
            let artistImage = fallbackImage;
            if (artist.image) {
               // API already returns full URL from ArtistProfile accessor
               artistImage = artist.image;
            }

            // Format numbers
            const followersCount = (data.data.statistics?.total_followers || 0).toLocaleString();
            const songsCount = data.data.statistics?.total_songs || songs.length;
            const albumsCount = data.data.statistics?.total_albums || albums.length;

            // Render artist header
            const followButton = isFollowing
               ? `<a href="#" class="btn__wrap toggle-follow-btn" data-artist-id="${artist.id}" data-is-following="true">
                     <i class="icon__box"><img src="{{ asset('frontend/assets/images/Follow.svg') }}"></i>Following
                  </a>`
               : `<a href="#" class="btn__wrap toggle-follow-btn" data-artist-id="${artist.id}" data-is-following="false">
                     <i class="icon__box"><img src="{{ asset('frontend/assets/images/Follow.svg') }}"></i>Follow
                  </a>`;

            const playButton = '{{ asset("frontend/assets/images/play-btn.svg") }}';
            const heart = '{{ asset("frontend/assets/images/general__heart.svg") }}';
            const heartActive = '{{ asset("frontend/assets/images/general__heart-active.svg") }}';
            const plusIcon = '{{ asset("frontend/assets/images/Plus (2).svg") }}';

            artistDetailsContainer.innerHTML = `
               <div class="slider__card">
                  <img src="${artistImage}" alt="${artist.artist_name}" onerror="this.onerror=null; this.src='${fallbackImage}';">
               </div>
               <div class="profile__detail">
                  <div class="content__detail">
                     <h2 class="f__h1">${artist.artist_name || 'Unknown Artist'}</h2>
                     <h4 class="mr__top__16">${followersCount} Followers • ${songsCount} Songs • ${albumsCount} Albums</h4>
                  </div>
                  <div class="profile__links mr__top__30">
                     <div class="links__wrap">
                        ${followButton}
                        <a href="#" class="btn__wrap btn__white" id="playAllBtn">
                           <i class="icon__box">
                              <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M0 0.693123V13.3071C0 13.8613 0.590005 14.2078 1.01667 13.8613L9.70508 7.55486C9.79564 7.49284 9.87004 7.40809 9.92153 7.30827C9.97303 7.20845 10 7.09672 10 6.98319C10 6.86967 9.97303 6.75794 9.92153 6.65812C9.87004 6.5583 9.79564 6.47354 9.70508 6.41153L1.01612 0.138374C0.59056 -0.207542 0 0.138958 0 0.693123Z" fill="black"/>
                              </svg>
                           </i>Play All
                        </a>
                     </div>
                     <div class="links__wrap">
                        <div class="btn__link__wrap">
                           <a href="#"><i class="icon__box"><img src="{{ asset('frontend/assets/images/share-btn.svg') }}"></i>Share</a>
                        </div>
                     </div>
                  </div>
               </div>
            `;

            // Render songs table
            if (songs.length > 0) {
               let songsHTML = `
                  <h2 class="">More from ${artist.artist_name}</h2>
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
                  // Handle song image - API returns full URL from Song accessor, use directly
                  let songImage = fallbackImage;
                  if (song.cover_image) {
                     // API already returns full URL from Song::getCoverImageAttribute accessor
                     songImage = song.cover_image;
                  }
                  const albumSlug = song.album && song.album.title ? song.album.title.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '') : '';
                  const isLiked = song.is_liked || false;
                  const duration = song.duration ? formatDuration(song.duration) : '0:00';
                  const artistName = song.artist ? (song.artist.artist_name || song.artist.name || 'Unknown') : artist.artist_name;
                  const albumName = song.album ? song.album.title : 'Single';

                  songsHTML += `
                     <tr>
                        <td>${index + 1}</td>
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
                        <td>${artistName}</td>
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
                  </div>
               `;
               songsTableContainer.innerHTML = songsHTML;
               songsTableContainer.style.display = 'block';
            }

            // Render albums slider
            if (albums.length > 0) {
               let albumsHTML = `
                  <div class="heading__section justify__content__space">
                     <h2 class="f__h2 f__capitalize">More from ${artist.artist_name}</h2>
                     <a href="#" class="view__all__btn">View all</a>
                  </div>
                  <div class="silder__section mr__top__20">
                     <div class="slide-container slide__container swiper" id="albumsSwiper">
                        <div class="slide-content slide__content__two">
                           <div class="card-wrapper swiper-wrapper">
               `;

               albums.forEach(album => {
                  // Handle album image - API returns full URL from Album accessor, use directly
                  let albumImage = fallbackImage;
                  if (album.cover_image) {
                     // API already returns full URL from Album::getCoverImageAttribute accessor
                     albumImage = album.cover_image;
                  }
                  const albumSlug = album.title ? album.title.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '') : '';

                  albumsHTML += `
                     <div class="card swiper-slide slider__slide__two">
                        <a href="/albums/${album.id}/${albumSlug}">
                           <div class="slider__card__two">
                              <img src="${albumImage}" alt="${album.title}" onerror="this.onerror=null; this.src='${fallbackImage}';">
                           </div>
                           <div class="card__footer">
                              <h3 class="f__h3__medium mr__top__12 f__capitalize">${album.title || 'Unknown Album'}</h3>
                              <p class="f__sml mr__top__08 f__capitalize">${artist.artist_name}</p>
                           </div>
                        </a>
                     </div>
                  `;
               });

               albumsHTML += `
                           </div>
                        </div>
                        <div class="swiper-navBtn swiper__nav__btn">
                           <div class="swiper-button-next swiper__button__next"></div>
                           <div class="swiper-button-prev swiper__button__prev"></div>
                        </div>
                     </div>
                  </div>
               `;
               albumsSliderContainer.innerHTML = albumsHTML;
               albumsSliderContainer.style.display = 'block';

               // Initialize Swiper for albums
               setTimeout(() => {
                  if (document.getElementById('albumsSwiper')) {
                     new Swiper('#albumsSwiper', {
                        slidesPerView: 2,
                        spaceBetween: 20,
                        navigation: {
                           nextEl: '#albumsSwiper .swiper-button-next',
                           prevEl: '#albumsSwiper .swiper-button-prev',
                        },
                        breakpoints: {
                           640: { slidesPerView: 3 },
                           768: { slidesPerView: 4 },
                           1024: { slidesPerView: 5 },
                           1280: { slidesPerView: 6 }
                        }
                     });
                  }
               }, 100);
            }

            // Render podcasts slider (if available)
            if (podcasts.length > 0) {
               let podcastsHTML = `
                  <div class="heading__section justify__content__space">
                     <p>Podcast from ${artist.artist_name}</p>
                     <a href="#" class="view__all__btn">View all</a>
                  </div>
                  <div class="silder__section mr__top__20">
                     <div class="slide-container slide__container swiper" id="podcastsSwiper">
                        <div class="slide-content slide__content__three">
                           <div class="card-wrapper swiper-wrapper">
               `;

               podcasts.forEach(podcast => {
                  const podcastImage = podcast.image ? `{{ asset('storage') }}/${podcast.image}` : fallbackImage;

                  podcastsHTML += `
                     <div class="card swiper-slide slider__slide__two">
                        <a href="#">
                           <div class="slider__card__two">
                              <img src="${podcastImage}" alt="${podcast.title}" onerror="this.onerror=null; this.src='${fallbackImage}';">
                              ${podcast.price ? `<div class="price__tag">$ ${podcast.price}</div>` : ''}
                           </div>
                           <div class="card__footer">
                              <h3 class="f__h3__medium mr__top__12 f__capitalize">${podcast.title || 'Podcast'}</h3>
                              <p class="f__sml mr__top__08 f__capitalize">${artist.artist_name}</p>
                           </div>
                        </a>
                     </div>
                  `;
               });

               podcastsHTML += `
                           </div>
                        </div>
                        <div class="swiper-navBtn swiper__nav__btn">
                           <div class="swiper-button-next swiper__button__next"></div>
                           <div class="swiper-button-prev swiper__button__prev"></div>
                        </div>
                     </div>
                  </div>
               `;
               podcastsSliderContainer.innerHTML = podcastsHTML;
               podcastsSliderContainer.style.display = 'block';

               // Initialize Swiper for podcasts
               setTimeout(() => {
                  if (document.getElementById('podcastsSwiper')) {
                     new Swiper('#podcastsSwiper', {
                        slidesPerView: 2,
                        spaceBetween: 20,
                        navigation: {
                           nextEl: '#podcastsSwiper .swiper-button-next',
                           prevEl: '#podcastsSwiper .swiper-button-prev',
                        },
                        breakpoints: {
                           640: { slidesPerView: 3 },
                           768: { slidesPerView: 4 },
                           1024: { slidesPerView: 5 },
                           1280: { slidesPerView: 6 }
                        }
                     });
                  }
               }, 100);
            }

            // Add event listeners
            setupEventListeners(artist, songs);
         })
         .catch(error => {
            console.error('Error fetching artist details:', error);
            artistDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading artist details. Please try again.</p></div>';
         });

         function formatDuration(seconds) {
            if (!seconds) return '0:00';
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
         }

         function setupEventListeners(artist, songs) {
            // Build playlist from all artist songs so next/prev works
            if (songs.length > 0 && typeof setPlaylist === 'function') {
               const playlistSongs = songs.map(song => ({
                  id: String(song.id),
                  title: song.title || 'Unknown',
                  artist: artist.artist_name || 'Unknown',
                  cover_image: song.cover_image || ''
               }));
               setPlaylist(playlistSongs);
            }

            // Play All button
            const playAllBtn = document.getElementById('playAllBtn');
            if (playAllBtn && songs.length > 0) {
               playAllBtn.addEventListener('click', function(e) {
                  e.preventDefault();
                  if (songs.length > 0 && typeof playSong === 'function') {
                     const firstSong = songs[0];
                     // API already returns full URL from Song::getCoverImageAttribute accessor
                     const songImage = firstSong.cover_image || '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';
                     playSong(firstSong.id, firstSong.title, artist.artist_name, songImage);
                  }
               });
            }

            // Follow/Unfollow button
            document.querySelectorAll('.toggle-follow-btn').forEach(btn => {
               btn.addEventListener('click', function(e) {
                  e.preventDefault();
                  const artistId = this.getAttribute('data-artist-id');
                  const isFollowing = this.getAttribute('data-is-following') === 'true';

                  if (!token) {
                     alert('Please login to follow artists.');
                     return;
                  }

                  fetch(`/api/artists/${artistId}/toggle-follow`, {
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
                        const newIsFollowing = data.data.is_following;
                        this.setAttribute('data-is-following', newIsFollowing);
                        this.innerHTML = newIsFollowing
                           ? `<i class="icon__box"><img src="{{ asset('frontend/assets/images/Follow.svg') }}"></i>Following`
                           : `<i class="icon__box"><img src="{{ asset('frontend/assets/images/Follow.svg') }}"></i>Follow`;
                     }
                  })
                  .catch(error => {
                     console.error('Error toggling follow:', error);
                     alert('Error updating follow status.');
                  });
               });
            });

            // Play song buttons
            document.querySelectorAll('.play-song-btn').forEach(btn => {
               btn.addEventListener('click', function(e) {
                  e.preventDefault();
                  const songId = this.getAttribute('data-song-id');
                  const row = this.closest('tr');
                  const titleLink = row.querySelector('td.flex__data > a');
                  const songTitle = titleLink ? titleLink.textContent.trim() : 'Unknown';
                  const songImage = row.querySelector('.thumnail__box img')?.src || '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';

                  if (typeof playSong === 'function') {
                     playSong(songId, songTitle, artist.artist_name, songImage);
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
      })();
   </script>
@endsection
