<div class="content__one mr__top__48">
                     <div class="heading__section justify__content__space">
                        <h2 class="f__h2 f__capitalize">Popular Artists</h2>
                        <a href="{{ route('artists.index') }}" class="view__all__btn">View all</a>
                     </div>
                     <div class="silder__section mr__top__20">
                        <div class="slide-container slide__container__two swiper" id="popularArtistsSwiper">
                           <div class="slide-content slide__content">
                              <div class="card-wrapper swiper-wrapper" id="popularArtistsContainer">
                                 <!-- Professional Skeleton Loading -->
                                 <div class="card swiper-slide swiper__slide" style="min-width: 150px;">
                                    <div class="slider__card">
                                       <div class="card__image">
                                          <div class="skeleton skeleton-artist-circle"></div>
                                       </div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 18px; width: 100px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 14px; width: 80px; margin-bottom: 8px;"></div>
                                       <div class="skeleton" style="height: 32px; width: 90px; border-radius: 36px;"></div>
                                    </div>
                                 </div>
                                 <div class="card swiper-slide swiper__slide" style="min-width: 150px;">
                                    <div class="slider__card">
                                       <div class="card__image">
                                          <div class="skeleton skeleton-artist-circle"></div>
                                       </div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 18px; width: 100px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 14px; width: 80px; margin-bottom: 8px;"></div>
                                       <div class="skeleton" style="height: 32px; width: 90px; border-radius: 36px;"></div>
                                    </div>
                                 </div>
                                 <div class="card swiper-slide swiper__slide" style="min-width: 150px;">
                                    <div class="slider__card">
                                       <div class="card__image">
                                          <div class="skeleton skeleton-artist-circle"></div>
                                       </div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 18px; width: 100px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 14px; width: 80px; margin-bottom: 8px;"></div>
                                       <div class="skeleton" style="height: 32px; width: 90px; border-radius: 36px;"></div>
                                    </div>
                                 </div>
                                 <div class="card swiper-slide swiper__slide" style="min-width: 150px;">
                                    <div class="slider__card">
                                       <div class="card__image">
                                          <div class="skeleton skeleton-artist-circle"></div>
                                       </div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 18px; width: 100px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 14px; width: 80px; margin-bottom: 8px;"></div>
                                       <div class="skeleton" style="height: 32px; width: 90px; border-radius: 36px;"></div>
                                    </div>
                                 </div>
                                 <!-- Artists will be loaded here via API -->
                              </div>
                           </div>
                           <div class="swiper-navBtn swiper__nav__btn">
                              <div class="swiper-button-next swiper__button__next"></div>
                              <div class="swiper-button-prev swiper__button__prev"></div>
                           </div>
                        </div>
                     </div>
                     <script>
                        (function() {
                           const container = document.getElementById('popularArtistsContainer');
                           const token = localStorage.getItem('auth_token');

                           const headers = {
                              'Accept': 'application/json'
                           };
                           if (token) {
                              headers['Authorization'] = 'Bearer ' + token;
                           }

                           fetch('/api/artists/popular?per_page=12', {
                              method: 'GET',
                              headers: headers
                           })
                           .then(response => response.json())
                           .then(data => {
                              console.log('Popular Artists API Response:', data);
                              
                              //if (data.success && data.data && data.data.data && data.data.data.length > 0) {
                              //   const artists = data.data.data;

                                 const artists = (data.data && data.data.data) ? data.data.data : (Array.isArray(data.data) ? data.data : []);

                              if (data.success && artists.length > 0) {
                                 let artistsHTML = '';

                                 const fallbackImage = '{{ asset("frontend/assets/images/arijit.webp") }}';

                                 artists.forEach(artist => {
                                    const image = artist.image || fallbackImage;
                                    const artistName = artist.artist_name || 'Unknown Artist';
                                    const artistSlug = artistName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
                                    const followersCount = artist.followers_count || 0;
                                    const followersText = followersCount >= 1000000
                                       ? (followersCount / 1000000).toFixed(1) + 'M followers'
                                       : followersCount >= 1000
                                       ? (followersCount / 1000).toFixed(1) + 'K followers'
                                       : followersCount + ' followers';
                                    const isFollowing = artist.is_following || false;
                                    const followBtnClass = isFollowing ? 'btn__wrap trans__bg__btn' : 'btn__wrap';
                                    const followBtnText = isFollowing ? 'Following' : 'Follow';
                                    const followBtnIcon = isFollowing ? '{{ asset("frontend/assets/images/Following.svg") }}' : '{{ asset("frontend/assets/images/Follow.svg") }}';

                                    artistsHTML += `
                                       <div class="card swiper-slide swiper__slide">
                                          <a href="/artists/${artistSlug}" style="text-decoration: none; color: inherit;">
                                             <div class="slider__card">
                                                <div class="card__image">
                                                   <img src="${image}" alt="${artistName}" onerror="this.onerror=null; this.src='${fallbackImage}';"/>
                                                </div>
                                             </div>
                                             <div class="card__footer">
                                                <h3 class="f__h3__medium mr__top__12 f__capitalize">${artistName}</h3>
                                                <p class="f__sml mr__top__08 f__capitalize">${followersText}</p>
                                                <a class="${followBtnClass}" data-artist-id="${artist.id}" data-is-following="${isFollowing}" onclick="event.preventDefault(); event.stopPropagation();">
                                                   <i class="icon__box"><img src="${followBtnIcon}"></i>
                                                   ${followBtnText}</a>
                                             </div>
                                          </a>
                                       </div>
                                    `;
                                 });

                                 // Clear container and reset
                                 container.innerHTML = '';
                                 container.innerHTML = artistsHTML;

                                 // Add click event listeners to follow buttons
                                 container.querySelectorAll('[data-artist-id]').forEach(btn => {
                                    btn.addEventListener('click', function(e) {
                                       e.preventDefault();
                                       e.stopPropagation();

                                       const artistId = this.getAttribute('data-artist-id');
                                       const currentIsFollowing = this.getAttribute('data-is-following') === 'true';
                                       const token = localStorage.getItem('auth_token');

                                       if (!token) {
                                          alert('Please login to follow artists.');
                                          return;
                                       }

                                       // Disable button during request
                                       this.style.pointerEvents = 'none';
                                       const originalText = this.innerHTML;
                                       this.innerHTML = '<i class="icon__box"><img src="{{ asset("frontend/assets/images/Follow.svg") }}"></i> Loading...';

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
                                             const isFollowing = data.data.is_following;
                                             const followersCount = data.data.followers_count || 0;

                                             // Update button state
                                             this.setAttribute('data-is-following', isFollowing);
                                             const followBtnClass = isFollowing ? 'btn__wrap trans__bg__btn' : 'btn__wrap';
                                             const followBtnText = isFollowing ? 'Following' : 'Follow';
                                             const followBtnIcon = isFollowing ? '{{ asset("frontend/assets/images/Following.svg") }}' : '{{ asset("frontend/assets/images/Follow.svg") }}';

                                             this.className = followBtnClass;
                                             this.innerHTML = `<i class="icon__box"><img src="${followBtnIcon}"></i> ${followBtnText}`;

                                             // Update followers count in the same card
                                             const card = this.closest('.card');
                                             if (card) {
                                                const followersText = followersCount >= 1000000
                                                   ? (followersCount / 1000000).toFixed(1) + 'M followers'
                                                   : followersCount >= 1000
                                                   ? (followersCount / 1000).toFixed(1) + 'K followers'
                                                   : followersCount + ' followers';
                                                const followersElement = card.querySelector('.f__sml');
                                                if (followersElement) {
                                                   followersElement.textContent = followersText;
                                                }
                                             }
                                          } else {
                                             alert(data.message || 'Failed to toggle follow status.');
                                             this.innerHTML = originalText;
                                          }

                                          this.style.pointerEvents = 'auto';
                                       })
                                       .catch(error => {
                                          console.error('Error toggling follow:', error);
                                          alert('An error occurred. Please try again.');
                                          this.innerHTML = originalText;
                                          this.style.pointerEvents = 'auto';
                                       });
                                    });
                                 });

                                 // Reinitialize Swiper after content is loaded
                                 if (typeof Swiper !== 'undefined') {
                                    // Destroy existing Swiper instance if it exists
                                    const swiperElement = document.getElementById('popularArtistsSwiper');
                                    if (swiperElement && swiperElement.swiper) {
                                       swiperElement.swiper.destroy(true, true);
                                    }

                                    new Swiper('#popularArtistsSwiper', {
                                       slidesPerView: 1,
                                       spaceBetween: 10,
                                       initialSlide: 0,
                                       loop: false,
                                       navigation: {
                                          nextEl: '#popularArtistsSwiper .swiper-button-next',
                                          prevEl: '#popularArtistsSwiper .swiper-button-prev',
                                       },
                                       breakpoints: {
                                          640: {
                                             slidesPerView: 2,
                                             spaceBetween: 20,
                                          },
                                          768: {
                                             slidesPerView: 3,
                                             spaceBetween: 30,
                                          },
                                          1024: {
                                             slidesPerView: 4,
                                             spaceBetween: 40,
                                          },
                                       },
                                    });
                                 }
                              } else {
                                 container.innerHTML = '<div style="text-align: center; padding: 2rem; color: #999; width: 100%;"><p>No popular artists available.</p></div>';
                              }
                           })
                           .catch(error => {
                              console.error('Error loading popular artists:', error);
                              container.innerHTML = '<div style="text-align: center; padding: 2rem; color: #999; width: 100%;"><p>Error loading popular artists. Please try again later.</p></div>';
                           });
                        })();
                     </script>
                  </div>
