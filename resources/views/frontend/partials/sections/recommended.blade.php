<div class="content__one mr__top__30">
                     <div class="heading__section">
                        <p>Recommended for You <br><span> Based on your listening history</span></p>
                        <a class="btn__wrap" href="#">Song</a>
                        <a class="btn__wrap trans__bg__btn" href="#">Podcast</a>
                        <a href="#">View all</a>
                     </div>
                     <div class="item__list__wrap mr__top__20" id="recommendedSongsContainer">
                        <!-- Loading state -->
                        <div id="recommendedLoading" style="text-align: center; padding: 2rem; color: #999;">
                           <p>Loading recommended songs...</p>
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

                              loadingDiv.style.display = 'none';

                              if (data.success && data.data && data.data.data && data.data.data.length > 0) {
                                 const songs = data.data.data;
                                 let songsHTML = '';

                                 songs.forEach(song => {
                                    const thumbnail = song.cover_image || song.album?.cover_image || '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';
                                    const title = song.title || 'Unknown Title';
                                    const artistName = song.artist?.name || 'Unknown Artist';
                                    const explicitBadge = song.is_explicit ? '<i class="icon__box"><img src="{{ asset("frontend/assets/images/explicit-badge.svg") }}" alt=""/></i>' : '';

                                    songsHTML += `
                                       <div class="item__card">
                                          <a href="#">
                                             <div class="thumnail__box">
                                                <img src="${thumbnail}" alt="${title}"/>
                                                <i class="icon__box">
                                                   <img src="{{ asset('frontend/assets/images/play-btn.svg') }}" alt=""/>
                                                </i>
                                             </div>
                                             <div class="content__box">
                                                <h3>${title}</h3>
                                                <p>${artistName}</p>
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
