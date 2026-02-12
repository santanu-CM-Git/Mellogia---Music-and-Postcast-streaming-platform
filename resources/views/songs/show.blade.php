@extends('frontend.layouts.app')

@section('title', 'Song Details | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__two" id="songDetailsContainer">
         <!-- Loading state -->
         <div style="text-align: center; padding: 4rem; color: #999;">
            <p>Loading song details...</p>
         </div>
      </div>

      <div class="content__four mr__top__48" id="recommendedSection" style="display: none;">
         <!-- Recommended section will be loaded here -->
      </div>

      <div class="content__one mr__top__48" id="moreFromArtistSlider" style="display: none;">
         <!-- More from Artist slider will be loaded here -->
      </div>

      {{-- <div class="content__three mr__top__48" id="moreFromArtistTable" style="display: none;">
         <!-- More from Artist table will be loaded here -->
      </div> --}}
   </div>

   @if(!empty($restricted))
   {{-- Restriction Popup --}}
   <style>
      .restricted-overlay {
         position: fixed; top: 0; left: 0; width: 100%; height: 100%;
         background: rgba(0, 0, 0, 0.7); z-index: 99999;
         display: flex; align-items: center; justify-content: center;
         backdrop-filter: blur(4px);
      }
      .restricted-popup {
         background: #1e1e2e; border-radius: 16px; padding: 40px;
         max-width: 420px; width: 90%; text-align: center;
         box-shadow: 0 20px 60px rgba(0,0,0,0.5);
         animation: popIn 0.3s ease-out;
      }
      @keyframes popIn {
         from { transform: scale(0.8); opacity: 0; }
         to { transform: scale(1); opacity: 1; }
      }
      .restricted-popup .icon-circle {
         width: 72px; height: 72px; border-radius: 50%;
         background: rgba(239, 68, 68, 0.15); margin: 0 auto 20px;
         display: flex; align-items: center; justify-content: center;
      }
      .restricted-popup h2 { color: #fff; font-size: 20px; margin-bottom: 12px; }
      .restricted-popup p { color: #a0a0b0; font-size: 14px; line-height: 1.6; margin-bottom: 24px; }
      .restricted-popup .btn-back {
         display: inline-block; padding: 12px 32px; border-radius: 50px;
         background: linear-gradient(135deg, #7c3aed, #a855f7); color: #fff;
         text-decoration: none; font-weight: 600; font-size: 14px;
         transition: transform 0.2s, box-shadow 0.2s;
      }
      .restricted-popup .btn-back:hover {
         transform: translateY(-2px);
         box-shadow: 0 8px 24px rgba(124, 58, 237, 0.4);
      }
   </style>
   <div class="restricted-overlay" id="restrictedOverlay">
      <div class="restricted-popup">
         <div class="icon-circle">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
               <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#ef4444" stroke-width="2"/>
               <path d="M8 12H16" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
            </svg>
         </div>
         <h2>Access Restricted</h2>
         <p>This song is not available for public viewing. Only the artist who uploaded this content can access it.</p>
         <a href="{{ url()->previous() }}" class="btn-back">Go Back</a>
      </div>
   </div>
   <script>
      document.getElementById('songDetailsContainer').innerHTML = '';
   </script>
   @else
   <script>
      (function() {
         const songDetailsContainer = document.getElementById('songDetailsContainer');
         const recommendedSection = document.getElementById('recommendedSection');
         const moreFromArtistSlider = document.getElementById('moreFromArtistSlider');
        //  const moreFromArtistTable = document.getElementById('moreFromArtistTable');
         const token = localStorage.getItem('auth_token');

         // Use song ID from server-side (always use ID for API calls)
         const songId = {{ $songId ?? 'null' }};

         if (!songId) {
            songDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Song not found.</p></div>';
            return;
         }

         const headers = {
            'Accept': 'application/json'
         };
         if (token) {
            headers['Authorization'] = 'Bearer ' + token;
         }

         // Always use ID for API calls
         fetch(`/api/songs/details/${songId}`, {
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
               throw new Error('Failed to fetch song details');
            }
            return response.json();
         })
         .then(data => {
            console.log('Song Details API Response:', data);

            if (data.success && data.data && data.data.song) {
               const song = data.data.song;
               const relatedSongs = data.data.related_songs || [];
               const isLiked = data.data.is_liked || false;
               const likesCount = data.data.likes_count || 0;
               const statistics = data.data.statistics || {};

               const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';
               const favPlaylistActive = '{{ asset("frontend/assets/images/fav-playlist-active.svg") }}';
               const favPlaylist = '{{ asset("frontend/assets/images/fav-playlist.svg") }}';
               const heartActive = '{{ asset("frontend/assets/images/general__heart-active.svg") }}';
               const heart = '{{ asset("frontend/assets/images/general__heart.svg") }}';
               const playButton = '{{ asset("frontend/assets/images/play-button.svg") }}';
               const playBtn = '{{ asset("frontend/assets/images/play-btn.svg") }}';
               const plusIcon = '{{ asset("frontend/assets/images/Plus (2).svg") }}';
               const shareBtn = '{{ asset("frontend/assets/images/share-btn.svg") }}';
               const moreIcon = '{{ asset("frontend/assets/images/Frame1707480244.svg") }}';

               const songImage = song.cover_image
                  ? (song.cover_image.startsWith('http') ? song.cover_image : '{{ asset("storage") }}/' + song.cover_image)
                  : fallbackImage;

               const songTitle = song.title || 'Unknown Song';
               const artistName = song.artist ? (song.artist.artist_name || song.artist.name || 'Unknown Artist') : 'Unknown Artist';
               const artistId = song.artist ? song.artist.id : null;
               const artistSlug = artistId ? (song.artist.artist_name ? song.artist.artist_name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '') : artistId) : null;
               const artistProfileUrl = artistSlug ? '/artists/' + artistSlug : '#';
               const releaseYear = song.release_date ? new Date(song.release_date).getFullYear() : new Date().getFullYear();

               // Duration is stored as H:i:s string (e.g. "00:03:45")
               let songDuration = '0:00';
               if (song.duration) {
                  if (typeof song.duration === 'string' && song.duration.includes(':')) {
                     // Parse H:i:s or M:s format
                     const parts = song.duration.split(':').map(Number);
                     if (parts.length === 3) {
                        // H:i:s format
                        const totalMin = parts[0] * 60 + parts[1];
                        const sec = parts[2];
                        songDuration = totalMin > 0 ? totalMin + ':' + String(sec).padStart(2, '0') : parts[1] + ':' + String(sec).padStart(2, '0');
                     } else if (parts.length === 2) {
                        songDuration = parts[0] + ':' + String(parts[1]).padStart(2, '0');
                     }
                  } else {
                     // Numeric seconds fallback
                     const dur = parseInt(song.duration);
                     if (dur > 0) {
                        songDuration = Math.floor(dur / 60) + ':' + String(dur % 60).padStart(2, '0');
                     }
                  }
               }

               const playSvg = '<svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 0.693123V13.3071C0 13.8613 0.590005 14.2078 1.01667 13.8613L9.70508 7.55486C9.79564 7.49284 9.87004 7.40809 9.92153 7.30827C9.97303 7.20845 10 7.09672 10 6.98319C10 6.86967 9.97303 6.75794 9.92153 6.65812C9.87004 6.5583 9.79564 6.47354 9.70508 6.41153L1.01612 0.138374C0.59056 -0.207542 0 0.138958 0 0.693123Z" fill="black"/></svg>';
               const pauseSvg = '<svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"/><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/><g id="SVGRepo_iconCarrier"><path d="M8 5V19M16 5V19" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g></svg>';

               // Build song header HTML
               const songHeaderHTML = `
                  <div class="slider__card">
                     <img src="${songImage}" alt="${songTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';"/>
                  </div>
                  <div class="profile__detail">
                     <div class="content__detail">
                        <h2 class="f__h1">${songTitle}</h2>
                        <div class="img__wrap mr__top__08">
                           <a href="${artistProfileUrl}" style="color:#c471ed; text-decoration:none;">${artistName}</a>
                        </div>
                        <div class="flex__data mr__top__16">${releaseYear}<span>${songDuration}</span></div>
                     </div>
                     <div class="profile__links mr__top__56">
                        <div class="links__wrap">
                           <a href="#" class="btn__wrap btn__white" id="playSongBtn" data-song-id="${song.id}">
                              <i class="icon__box">
                                 ${playSvg}
                              </i>
                              <span class="playSongBtnText">Play</span>
                           </a>
                           <a href="#" class="toggle-song-like-btn" data-song-id="${song.id}" data-is-liked="${isLiked}">
                              <i class="ico__box">
                                 <img src="${isLiked ? heartActive : heart}" alt="">
                              </i>
                           </a>
                        </div>
                        <div class="links__wrap">
                           <div class="btn__link__wrap">
                              <a href="#" id="shareSongBtn"><i class="icon__box"><img src="${shareBtn}"></i>Share</a>
                           </div>
                        </div>
                     </div>
                  </div>
               `;

               songDetailsContainer.innerHTML = songHeaderHTML;

               // Build Recommended section (Singer, Lyricist, Production)
               if (song.contributors || song.song_writers || song.musicians) {
                  let recommendedHTML = `
                     <div class="song__detail__wrap">
                        <h2>Recommended for You</h2>
                        <div class="song__detail mr__top__24">
                           <table class="table">
                              <tbody>
                  `;

                  // Add Singer
                  if (song.artist) {
                     recommendedHTML += `
                        <tr>
                           <td>Singer</td>
                           <td class="flex__data">
                              <p>${artistName}<span>Artists</span></p>
                           </td>
                           <td></td>
                        </tr>
                     `;
                  }

                  // Add Lyricist (song writers)
                  if (song.song_writers && Array.isArray(song.song_writers) && song.song_writers.length > 0) {
                     song.song_writers.forEach((writer, index) => {
                        if (index % 2 === 0) {
                           recommendedHTML += '<tr><td>' + (index === 0 ? 'Lyricist' : '') + '</td>';
                        }
                        recommendedHTML += `
                           <td class="flex__data">
                              <p>${writer || 'Unknown'}<span>Song Writer</span></p>
                           </td>
                        `;
                        if (index % 2 === 1 || index === song.song_writers.length - 1) {
                           recommendedHTML += '</tr>';
                        }
                     });
                  }

                  // Add Production (musicians)
                  if (song.musicians && Array.isArray(song.musicians) && song.musicians.length > 0) {
                     song.musicians.forEach((musician, index) => {
                        if (index % 2 === 0) {
                           recommendedHTML += '<tr><td>' + (index === 0 ? 'Production' : '') + '</td>';
                        }
                        recommendedHTML += `
                           <td class="flex__data">
                              <p>${musician || 'Unknown'}<span>Song Writer</span></p>
                           </td>
                        `;
                        if (index % 2 === 1 || index === song.musicians.length - 1) {
                           recommendedHTML += '</tr>';
                        }
                     });
                  }

                  recommendedHTML += `
                              </tbody>
                           </table>
                        </div>
                     </div>
                  `;

                  recommendedSection.innerHTML = recommendedHTML;
                  recommendedSection.style.display = 'flex';
               }

               // Build Lyrics section
               if (song.lyrics) {
                  const lyricsHTML = `
                     <div class="lyrics__detail__wrap">
                        <h2>Lyrics</h2>
                        <div class="lyrics__detail mr__top__24">
                           <div class="side__nav">${song.lyrics}</div>
                        </div>
                     </div>
                  `;
                  recommendedSection.innerHTML += lyricsHTML;
               }

               // Build More from Artist slider
               if (relatedSongs.length > 0) {
                  let sliderHTML = `
                     <div class="heading__section justify__content__space">
                        <h2 class="f__h2 f__capitalize">More from ${artistName}</h2>
                        <a href="#">View all</a>
                     </div>
                     <div class="silder__section mr__top__20">
                        <div class="slide-container slide__container swiper" id="moreFromArtistSwiper">
                           <div class="slide-content slide__content__two">
                              <div class="card-wrapper swiper-wrapper">
                  `;

                  relatedSongs.slice(0, 7).forEach(relatedSong => {
                     const relatedSongImage = relatedSong.cover_image
                        ? (relatedSong.cover_image.startsWith('http') ? relatedSong.cover_image : '{{ asset("storage") }}/' + relatedSong.cover_image)
                        : fallbackImage;
                     const relatedSongTitle = relatedSong.title || 'Unknown Song';
                     const relatedSongSlug = relatedSongTitle.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
                     const relatedSongArtist = relatedSong.artist ? (relatedSong.artist.artist_name || relatedSong.artist.name || 'Unknown Artist') : 'Unknown Artist';

                     sliderHTML += `
                        <div class="card swiper-slide slider__slide__two">
                           <a href="/songs/${relatedSong.id}/${relatedSongSlug}">
                              <div class="slider__card__two">
                                 <img src="${relatedSongImage}" alt="${relatedSongTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';"/>
                              </div>
                              <div class="card__footer">
                                 <h3 class="f__h3__medium mr__top__12 f__capitalize">${relatedSongTitle}</h3>
                                 <p class="f__sml mr__top__08 f__capitalize">${relatedSongArtist}</p>
                              </div>
                           </a>
                        </div>
                     `;
                  });

                  sliderHTML += `
                              </div>
                           </div>
                           <div class="swiper-navBtn swiper__nav__btn">
                              <div class="swiper-button-next swiper__button__next"></div>
                              <div class="swiper-button-prev swiper__button__prev"></div>
                           </div>
                        </div>
                     </div>
                  `;

                  moreFromArtistSlider.innerHTML = sliderHTML;
                  moreFromArtistSlider.style.display = 'block';

                  // Initialize Swiper
                  setTimeout(() => {
                     if (typeof Swiper !== 'undefined') {
                        new Swiper('#moreFromArtistSwiper', {
                           slidesPerView: 1,
                           spaceBetween: 20,
                           loop: false,
                           navigation: {
                              nextEl: '#moreFromArtistSwiper .swiper-button-next',
                              prevEl: '#moreFromArtistSwiper .swiper-button-prev',
                           },
                           breakpoints: {
                              640: { slidesPerView: 2, spaceBetween: 20 },
                              768: { slidesPerView: 3, spaceBetween: 20 },
                              1024: { slidesPerView: 4, spaceBetween: 20 },
                              1280: { slidesPerView: 5, spaceBetween: 20 },
                           },
                        });
                     }
                  }, 100);
               }

               // Build More from Artist table
            //    if (relatedSongs.length > 0) {
            //       let tableHTML = `
            //          <h2 class="">More from ${artistName}</h2>
            //          <div class="list__table mr__top__16">
            //             <table class="table">
            //                <thead>
            //                   <tr>
            //                      <th>#</th>
            //                      <th>TITLE</th>
            //                      <th>Artist</th>
            //                      <th>Album</th>
            //                      <th>duration</th>
            //                   </tr>
            //                </thead>
            //                <tbody>
            //       `;

            //       relatedSongs.forEach((relatedSong, index) => {
            //          const relatedSongImage = relatedSong.cover_image
            //             ? (relatedSong.cover_image.startsWith('http') ? relatedSong.cover_image : '{{ asset("storage") }}/' + relatedSong.cover_image)
            //             : fallbackImage;
            //          const relatedSongTitle = relatedSong.title || 'Unknown Song';
            //          const relatedSongSlug = relatedSongTitle.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
            //          const relatedSongArtist = relatedSong.artist ? (relatedSong.artist.artist_name || relatedSong.artist.name || 'Unknown Artist') : 'Unknown Artist';
            //          const relatedSongAlbum = relatedSong.album ? relatedSong.album.title : 'Unknown Album';
            //          const relatedSongDuration = relatedSong.duration
            //             ? `${Math.floor(relatedSong.duration / 60)}:${String(relatedSong.duration % 60).padStart(2, '0')}`
            //             : '0:00';
            //          const isRelatedSongLiked = relatedSong.is_liked || false;

            //          tableHTML += `
            //             <tr>
            //                <td>${index + 1}</td>
            //                <td class="flex__data">
            //                   <div class="thumnail__box">
            //                      <img src="${relatedSongImage}" alt="${relatedSongTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';">
            //                      <a href="#" class="play-song-btn" data-song-id="${relatedSong.id}" data-song-title="${relatedSongTitle}" data-song-artist="${relatedSongArtist}" data-song-cover="${relatedSongImage}">
            //                         <i class="icon__box">
            //                            <img src="${playBtn}" alt="">
            //                         </i>
            //                      </a>
            //                   </div>
            //                   <a href="/songs/${relatedSong.id}/${relatedSongSlug}" class="song-title-link">${relatedSongTitle}</a>
            //                </td>
            //                <td>${relatedSongArtist}</td>
            //                <td>${relatedSongAlbum}</td>
            //                <td class="flex__data">
            //                   <span class="song-duration-cell" data-song-id="${relatedSong.id}">${relatedSongDuration}</span>
            //                   <a href="#" class="add-to-playlist-btn" data-song-id="${relatedSong.id}">
            //                      <i class="icon__box">
            //                         <img src="${plusIcon}" alt="">
            //                      </i>
            //                   </a>
            //                   <a href="#" class="toggle-song-like-btn" data-song-id="${relatedSong.id}" data-is-liked="${isRelatedSongLiked}">
            //                      <i class="icon__box">
            //                         <img src="${isRelatedSongLiked ? heartActive : heart}" alt="">
            //                      </i>
            //                   </a>
            //                </td>
            //             </tr>
            //          `;
            //       });

            //       tableHTML += `
            //                </tbody>
            //             </table>
            //          </div>
            //       `;

            //       moreFromArtistTable.innerHTML = tableHTML;
            //       moreFromArtistTable.style.display = 'block';
            //    }

               // Add event listeners
               // Play / Pause song button – toggle and control global player
               const playSongBtn = document.getElementById('playSongBtn');
               const btnTextEl = document.querySelector('#playSongBtn .playSongBtnText');
               const btnIconEl = document.querySelector('#playSongBtn .icon__box');

               function updatePlaySongButton() {
                  if (!playSongBtn || !btnTextEl || !btnIconEl) return;
                  const audio = document.getElementById('audio');
                  if (!audio) return;

                  const currentSongId = audio.dataset.songId ? parseInt(audio.dataset.songId) : null;
                  const isThisSong = currentSongId === song.id;
                  const isPlaying = !audio.paused && isThisSong;

                  if (isPlaying) {
                     btnTextEl.textContent = 'Pause';
                     btnIconEl.innerHTML = pauseSvg;
                  } else {
                     btnTextEl.textContent = 'Play';
                     btnIconEl.innerHTML = playSvg;
                  }
               }

               if (playSongBtn) {
                  playSongBtn.addEventListener('click', function(e) {
                     e.preventDefault();
                     const audio = document.getElementById('audio');
                     if (!audio) return;

                     const currentSongId = audio.dataset.songId ? parseInt(audio.dataset.songId) : null;
                     const isThisSong = currentSongId === song.id;
                     const isPlaying = !audio.paused && isThisSong;

                     if (isPlaying) {
                        audio.pause();
                        const globalBtn = document.getElementById('play-pause-btn');
                        if (globalBtn) globalBtn.innerHTML = '▶';
                        updatePlaySongButton();
                     } else {
                        if (typeof window.playSong === 'function') {
                           window.playSong(song.id, songTitle, artistName, songImage);
                        }
                        updatePlaySongButton();
                     }
                  });
               }

               if (typeof window.playSong === 'function') {
                  const audio = document.getElementById('audio');
                  if (audio) {
                     audio.addEventListener('play', updatePlaySongButton);
                     audio.addEventListener('pause', updatePlaySongButton);
                     audio.addEventListener('ended', updatePlaySongButton);
                  }
                  const globalPlayPause = document.getElementById('play-pause-btn');
                  if (globalPlayPause) {
                     globalPlayPause.addEventListener('click', function() {
                        setTimeout(updatePlaySongButton, 100);
                     });
                  }
               }
               updatePlaySongButton();

               // Song like button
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

               // Play song buttons in table
               document.querySelectorAll('.play-song-btn').forEach(btn => {
                  btn.addEventListener('click', function(e) {
                     e.preventDefault();
                     const songId = this.getAttribute('data-song-id');
                     const songTitle = this.getAttribute('data-song-title');
                     const songArtist = this.getAttribute('data-song-artist');
                     const songCover = this.getAttribute('data-song-cover');

                     if (typeof window.playSong === 'function') {
                        window.playSong(songId, songTitle, songArtist, songCover);
                     } else {
                        console.log('Play song:', songId, songTitle);
                     }
                  });
               });

               // Share song button
               function songShareAlert(message, type) {
                  var bg = type === 'error' ? '#ef4444' : '#10b981';
                  var el = document.createElement('div');
                  el.innerHTML = '<span style="flex:1;">' + message + '</span><span style="cursor:pointer;opacity:0.7;margin-left:12px;" onclick="this.parentElement.remove()">&times;</span>';
                  el.style.cssText = 'position:fixed;top:20px;right:20px;z-index:999999;background:' + bg + ';color:#fff;padding:16px 20px;border-radius:8px;font-size:14px;display:flex !important;align-items:center;min-width:300px;max-width:400px;box-shadow:0 4px 12px rgba(0,0,0,0.3);transform:translateX(0);opacity:1;transition:opacity 0.3s;';
                  document.body.appendChild(el);
                  setTimeout(function() { el.style.opacity = '0'; setTimeout(function() { el.remove(); }, 300); }, 3000);
               }

               var shareSongBtn = document.getElementById('shareSongBtn');
               if (shareSongBtn) {
                  shareSongBtn.addEventListener('click', function(e) {
                     e.preventDefault();
                     var shareUrl = window.location.href;

                     // Try native Web Share API first (mobile & modern browsers)
                     if (navigator.share) {
                        navigator.share({
                           title: songTitle + ' - ' + artistName + ' | Mellogia',
                           text: 'Listen to ' + songTitle + ' by ' + artistName + ' on Mellogia',
                           url: shareUrl
                        }).catch(function(err) {
                           if (err.name !== 'AbortError') {
                              doCopyLink(shareUrl);
                           }
                        });
                     } else {
                        doCopyLink(shareUrl);
                     }
                  });
               }

               function doCopyLink(text) {
                  if (navigator.clipboard && navigator.clipboard.writeText) {
                     navigator.clipboard.writeText(text).then(function() {
                        songShareAlert('Song link copied to clipboard!', 'success');
                     }).catch(function() {
                        fallbackCopyLink(text);
                     });
                  } else {
                     fallbackCopyLink(text);
                  }
               }

               function fallbackCopyLink(text) {
                  var ta = document.createElement('textarea');
                  ta.value = text;
                  ta.style.cssText = 'position:fixed;opacity:0;';
                  document.body.appendChild(ta);
                  ta.select();
                  try {
                     document.execCommand('copy');
                     songShareAlert('Song link copied to clipboard!', 'success');
                  } catch (err) {
                     songShareAlert('Failed to copy. Link: ' + text, 'error');
                  }
                  document.body.removeChild(ta);
               }
            } else {
               songDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Song not found.</p></div>';
            }
         })
         .catch(error => {
            console.error('Error loading song details:', error);
            songDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading song details. Please try again later.</p></div>';
         });
      })();
   </script>
   @endif
@endsection
