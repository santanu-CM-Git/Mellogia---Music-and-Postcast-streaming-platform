<div class="content__one mr__top__30">
                     <div class="heading__section">
                        <p>Recommended for You <br><span> Based on your listening history</span></p>
                        {{-- <a class="btn__wrap" href="#">Song</a>
                        <a class="btn__wrap trans__bg__btn" href="#">Podcast</a> --}}
                        <a class="view__all__btn" href="{{ route('songs.index') }}">View all</a>
                     </div>
                     <div class="item__list__wrap mr__top__20" id="recommendedSongsContainer">
                        <!-- Professional Skeleton Loading -->
                        <div class="item__card skeleton-card">
                           <div class="thumnail__box">
                              <div class="skeleton skeleton-thumbnail"></div>
                           </div>
                           <div class="content__box">
                              <div class="skeleton skeleton-text"></div>
                              <div class="skeleton skeleton-text-small"></div>
                           </div>
                           <div style="margin-left: auto; width: 24px; height: 24px;" class="skeleton"></div>
                        </div>
                        <div class="item__card skeleton-card">
                           <div class="thumnail__box">
                              <div class="skeleton skeleton-thumbnail"></div>
                           </div>
                           <div class="content__box">
                              <div class="skeleton skeleton-text"></div>
                              <div class="skeleton skeleton-text-small"></div>
                           </div>
                           <div style="margin-left: auto; width: 24px; height: 24px;" class="skeleton"></div>
                        </div>
                        <div class="item__card skeleton-card">
                           <div class="thumnail__box">
                              <div class="skeleton skeleton-thumbnail"></div>
                           </div>
                           <div class="content__box">
                              <div class="skeleton skeleton-text"></div>
                              <div class="skeleton skeleton-text-small"></div>
                           </div>
                           <div style="margin-left: auto; width: 24px; height: 24px;" class="skeleton"></div>
                        </div>
                        <div class="item__card skeleton-card">
                           <div class="thumnail__box">
                              <div class="skeleton skeleton-thumbnail"></div>
                           </div>
                           <div class="content__box">
                              <div class="skeleton skeleton-text"></div>
                              <div class="skeleton skeleton-text-small"></div>
                           </div>
                           <div style="margin-left: auto; width: 24px; height: 24px;" class="skeleton"></div>
                        </div>
                        <div class="item__card skeleton-card">
                           <div class="thumnail__box">
                              <div class="skeleton skeleton-thumbnail"></div>
                           </div>
                           <div class="content__box">
                              <div class="skeleton skeleton-text"></div>
                              <div class="skeleton skeleton-text-small"></div>
                           </div>
                           <div style="margin-left: auto; width: 24px; height: 24px;" class="skeleton"></div>
                        </div>
                        <div class="item__card skeleton-card">
                           <div class="thumnail__box">
                              <div class="skeleton skeleton-thumbnail"></div>
                           </div>
                           <div class="content__box">
                              <div class="skeleton skeleton-text"></div>
                              <div class="skeleton skeleton-text-small"></div>
                           </div>
                           <div style="margin-left: auto; width: 24px; height: 24px;" class="skeleton"></div>
                        </div>
                        <!-- Songs will be loaded here via API -->
                     </div>
                     <script>
                        (function() {
                           const container = document.getElementById('recommendedSongsContainer');
                           const loadingDiv = document.getElementById('recommendedLoading');
                           const token = localStorage.getItem('auth_token');

                           if (!token) {
                              loadingDiv.innerHTML = '<p>Please login to see recommended songs.</p>';
                              return;
                           }

                           fetch('/api/songs/recommended?per_page=12', {
                              method: 'GET',
                              headers: {
                                 'Authorization': 'Bearer ' + token,
                                 'Accept': 'application/json'
                              }
                           })
                           .then(response => response.json())
                           .then(data => {
                              console.log('Recommended Songs API Response:', data);

                              if (data.success && data.data && data.data.data && data.data.data.length > 0) {
                                 const songs = data.data.data;
                                 let songsHTML = '';

                                 const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';

                                 songs.forEach(song => {
                                    const thumbnail = song.cover_image || song.album?.cover_image || fallbackImage;
                                    const title = song.title || 'Unknown Title';
                                    const artistName = song.artist?.artist_name || song.artist?.name || 'Unknown Artist';
                                    const songId = song.id;
                                    const explicitBadge = song.is_explicit ? '<i class="icon__box"><img src="{{ asset("frontend/assets/images/explicit-badge.svg") }}" alt=""/></i>' : '';

                                    const artistSlug = artistName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
                                    const songSlug = title.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');

                                    songsHTML += `
                                       <div class="item__card">
                                          <a href="/songs/${song.id}/${songSlug}">
                                             <div class="thumnail__box">
                                                <img src="${thumbnail}" alt="${title}" onerror="this.onerror=null; this.src='${fallbackImage}';"/>
                                                <i class="icon__box">
                                                   <img src="{{ asset('frontend/assets/images/play-btn.svg') }}" alt=""/>
                                                </i>
                                             </div>
                                             <div class="content__box">
                                                <h3>${title}</h3>
                                                <p><a href="/artists/${artistSlug}" style="color: inherit; text-decoration: none;" onclick="event.stopPropagation();">${artistName}</a></p>
                                             </div>
                                          </a>
                                          ${explicitBadge}
                                          <a href="#" class="item__details">
                                             <i class="icon__box">
                                                <img src="{{ asset('frontend/assets/images/Frame1707480244.svg') }}" alt=""/>
                                             </i>
                                          </a>
                                       </div>
                                    `;
                                 });

                                 container.innerHTML = songsHTML;
                              } else {
                                 container.innerHTML = '<div style="text-align: center; padding: 2rem; color: #999;"><p>' + (data.message || 'No recommended songs available. Follow some artists to get personalized recommendations.') + '</p></div>';
                              }
                           })
                           .catch(error => {
                              console.error('Error loading recommended songs:', error);
                              loadingDiv.innerHTML = '<p style="color: #999;">Error loading recommended songs. Please try again later.</p>';
                           });
                        })();
                     </script>
                  </div>
