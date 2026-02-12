<div class="content__one mr__top__30">
                     <div class="heading__section justify__content__space">
                        <p>Podcasts<br><span>Based on your listening history</span></p>
                        <a class="view__all__btn" href="{{ route('podcasts.index') }}">View all</a>
                     </div>
                     <div class="silder__section mr__top__20">
                        <div class="slide-container slide__container swiper" id="podcastsSwiper">
                           <div class="slide-content slide__content__three">
                              <div class="card-wrapper swiper-wrapper" id="podcastsContainer">
                                 <!-- Professional Skeleton Loading -->
                                 <div class="card swiper-slide slider__slide__two skeleton-podcast-card">
                                    <div class="slider__card__two">
                                       <div class="skeleton skeleton-image" style="height: 300px; border-radius: var(--corner-radious-12);"></div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 20px; width: 140px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 16px; width: 120px;"></div>
                                    </div>
                                 </div>
                                 <div class="card swiper-slide slider__slide__two skeleton-podcast-card">
                                    <div class="slider__card__two">
                                       <div class="skeleton skeleton-image" style="height: 300px; border-radius: var(--corner-radious-12);"></div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 20px; width: 140px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 16px; width: 120px;"></div>
                                    </div>
                                 </div>
                                 <div class="card swiper-slide slider__slide__two skeleton-podcast-card">
                                    <div class="slider__card__two">
                                       <div class="skeleton skeleton-image" style="height: 300px; border-radius: var(--corner-radious-12);"></div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 20px; width: 140px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 16px; width: 120px;"></div>
                                    </div>
                                 </div>
                                 <div class="card swiper-slide slider__slide__two skeleton-podcast-card">
                                    <div class="slider__card__two">
                                       <div class="skeleton skeleton-image" style="height: 300px; border-radius: var(--corner-radious-12);"></div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 20px; width: 140px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 16px; width: 120px;"></div>
                                    </div>
                                 </div>
                                 <!-- Podcasts will be loaded here via API -->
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
                           const container = document.getElementById('podcastsContainer');
                           const token = localStorage.getItem('auth_token');

                           const headers = {
                              'Accept': 'application/json'
                           };
                           if (token) {
                              headers['Authorization'] = 'Bearer ' + token;
                           }

                           fetch('/api/podcasts?per_page=12', {
                              method: 'GET',
                              headers: headers
                           })
                           .then(response => {
                              if (!response.ok) {
                                 if (response.status === 401) {
                                    // User not authenticated, still try to show podcasts if API allows
                                    return response.json().catch(() => {
                                       throw new Error('Unauthorized');
                                    });
                                 }
                                 throw new Error('Failed to fetch podcasts');
                              }
                              return response.json();
                           })
                           .then(data => {
                              console.log('Podcasts API Response:', data);

                              if (data.success && data.data && data.data.data && data.data.data.length > 0) {
                                 const podcasts = data.data.data;
                                 let podcastsHTML = '';

                                 const fallbackImage = '{{ asset("frontend/assets/images/img-6.webp") }}';

                                 podcasts.forEach(podcast => {
                                    const image = podcast.image
                                       ? (podcast.image.startsWith('http') ? podcast.image : '{{ asset("storage") }}/' + podcast.image)
                                       : fallbackImage;
                                    const podcastTitle = podcast.title || 'Unknown Podcast';
                                    const artistName = podcast.artist ? (podcast.artist.artist_name || 'Unknown Artist') : 'Unknown Artist';
                                    const artistSlug = artistName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
                                    const podcastId = podcast.id;
                                    const price = podcast.price && parseFloat(podcast.price) > 0 ? '$' + parseFloat(podcast.price).toFixed(2) : 'Free';
                                    
                                    podcastsHTML += `
                                       <div class="card swiper-slide slider__slide__two">
                                          <a href="/podcasts/${podcastId}">
                                             <div class="slider__card__two">
                                                <img src="${image}" alt="${podcastTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';"/>
                                                <div class="price__tag">
                                                        ${price}
                                                    </div>
                                             </div>
                                             <div class="card__footer">
                                                <h3 class="f__h3__medium mr__top__12 f__capitalize">${podcastTitle}</h3>
                                                <p class="f__sml mr__top__08 f__capitalize"><a href="/artists/${artistSlug}" style="color: inherit; text-decoration: none;" onclick="event.stopPropagation();">${artistName}</a></p>
                                             </div>
                                          </a>
                                       </div>
                                    `;
                                 });

                                 container.innerHTML = podcastsHTML;

                                 // Reinitialize Swiper after content is loaded
                                 if (typeof Swiper !== 'undefined') {
                                    // Destroy existing Swiper instance if it exists
                                    const swiperElement = document.getElementById('podcastsSwiper');
                                    if (swiperElement && swiperElement.swiper) {
                                       swiperElement.swiper.destroy(true, true);
                                    }

                                    new Swiper('#podcastsSwiper', {
                                       slidesPerView: 1,
                                       spaceBetween: 10,
                                       initialSlide: 0,
                                       loop: false,
                                       navigation: {
                                          nextEl: '#podcastsSwiper .swiper-button-next',
                                          prevEl: '#podcastsSwiper .swiper-button-prev',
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
                                 container.innerHTML = '<div style="text-align: center; padding: 2rem; color: #999; width: 100%;"><p>No podcasts available.</p></div>';
                              }
                           })
                           .catch(error => {
                              console.error('Error loading podcasts:', error);
                              container.innerHTML = '<div style="text-align: center; padding: 2rem; color: #999; width: 100%;"><p>Error loading podcasts. Please try again later.</p></div>';
                           });
                        })();
                     </script>
                  </div>
