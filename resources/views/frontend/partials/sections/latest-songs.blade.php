                  <div class="content__one mr__top__30">
                     <div class="heading__section justify__content__space">
                        <h2 class="f__h2 f__capitalize">Biggest Hit Album</h2>
                        <a href="{{ route('albums.index') }}" class="view__all__btn">View all</a>
                     </div>

                     <div class="silder__section mr__top__20">
                        <div class="slide-container slide__container swiper">
                           <div class="slide-content slide__content">
                              <div class="card-wrapper swiper-wrapper" id="biggestHitsAlbumsContainer">
                                 <!-- Professional Skeleton Loading -->
                                 <div class="card swiper-slide slider__slide skeleton-album-card">
                                    <div class="slider__card__header">
                                       <div class="card__img__box">
                                          <div class="skeleton skeleton-image" style="height: 220px;"></div>
                                       </div>
                                       <div class="img__footer">
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <div class="skeleton" style="width: 190px; height: 1px; margin-left: 8px;"></div>
                                       </div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 16px; width: 100px;"></div>
                                    </div>
                                 </div>
                                 <div class="card swiper-slide slider__slide skeleton-album-card">
                                    <div class="slider__card__header">
                                       <div class="card__img__box">
                                          <div class="skeleton skeleton-image" style="height: 220px;"></div>
                                       </div>
                                       <div class="img__footer">
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <div class="skeleton" style="width: 190px; height: 1px; margin-left: 8px;"></div>
                                       </div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 16px; width: 100px;"></div>
                                    </div>
                                 </div>
                                 <div class="card swiper-slide slider__slide skeleton-album-card">
                                    <div class="slider__card__header">
                                       <div class="card__img__box">
                                          <div class="skeleton skeleton-image" style="height: 220px;"></div>
                                       </div>
                                       <div class="img__footer">
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <div class="skeleton" style="width: 190px; height: 1px; margin-left: 8px;"></div>
                                       </div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 16px; width: 100px;"></div>
                                    </div>
                                 </div>
                                 <div class="card swiper-slide slider__slide skeleton-album-card">
                                    <div class="slider__card__header">
                                       <div class="card__img__box">
                                          <div class="skeleton skeleton-image" style="height: 220px;"></div>
                                       </div>
                                       <div class="img__footer">
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <span><div class="skeleton" style="width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></div></span>
                                          <div class="skeleton" style="width: 190px; height: 1px; margin-left: 8px;"></div>
                                       </div>
                                    </div>
                                    <div class="card__footer">
                                       <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-bottom: 8px;"></div>
                                       <div class="skeleton skeleton-text-small" style="height: 16px; width: 100px;"></div>
                                    </div>
                                 </div>
                                 <!-- Albums will be loaded here via API -->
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
                           const container = document.getElementById('biggestHitsAlbumsContainer');
                           const token = localStorage.getItem('auth_token');

                           const headers = {
                              'Accept': 'application/json'
                           };
                           if (token) {
                              headers['Authorization'] = 'Bearer ' + token;
                           }

                           fetch('/api/albums/biggest-hits?per_page=12', {
                              method: 'GET',
                              headers: headers
                           })
                           .then(response => {
                              if (!response.ok) {
                                 if (response.status === 401) {
                                    // User not authenticated, still try to show albums if API allows
                                    return response.json().catch(() => {
                                       throw new Error('Unauthorized');
                                    });
                                 }
                                 throw new Error('Failed to fetch albums');
                              }
                              return response.json();
                           })
                           .then(data => {
                              console.log('Biggest Hits Albums API Response:', data);

                              if (data.success && data.data && data.data.data && data.data.data.length > 0) {
                                 const albums = data.data.data;
                                 let albumsHTML = '';

                                 const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';

                                 albums.forEach(album => {
                                    const image = album.cover_image
                                       ? (album.cover_image.startsWith('http') ? album.cover_image : '{{ asset("storage") }}/' + album.cover_image)
                                       : fallbackImage;
                                    const albumTitle = album.title || 'Unknown Album';
                                    const artistName = album.artist ? (album.artist.artist_name || 'Unknown Artist') : 'Unknown Artist';
                                    const artistSlug = artistName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
                                    const albumId = album.id;
                                    const albumSlug = albumTitle.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');

                                    albumsHTML += `
                                       <div class="card swiper-slide slider__slide">
                                          <a href="/albums/${albumId}/${albumSlug}">
                                             <div class="slider__card__header">
                                                <div class="card__img__box">
                                                   <img src="${image}" alt="${albumTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';"/>
                                                   <div class="card__title__wrap">
                                                     <div class="card__title">
                                                      <h3 class="f__uppercase">${albumTitle}</h3>
                                                     </div>
                                                   </div>
                                                </div>
                                                <div class="img__footer">
                                                   <span>
                                                      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                         <path d="M12 6C8.21917 7.22562 7.22562 8.21917 6 12C4.77437 8.2192 3.78083 7.22562 0 6C3.7808 4.77437 4.77437 3.78083 6 0C7.22562 3.78083 8.21917 4.77441 12 6Z" fill="#66146D"/>
                                                      </svg>
                                                   </span>
                                                   <span>
                                                      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                         <path d="M12 6C8.21917 7.22562 7.22562 8.21917 6 12C4.77437 8.2192 3.78083 7.22562 0 6C3.7808 4.77437 4.77437 3.78083 6 0C7.22562 3.78083 8.21917 4.77441 12 6Z" fill="#66146D"/>
                                                      </svg>
                                                   </span>
                                                   <span>
                                                      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                         <path d="M12 6C8.21917 7.22562 7.22562 8.21917 6 12C4.77437 8.2192 3.78083 7.22562 0 6C3.7808 4.77437 4.77437 3.78083 6 0C7.22562 3.78083 8.21917 4.77441 12 6Z" fill="#66146D"/>
                                                      </svg>
                                                   </span>
                                                   <svg width="190" height="1" viewBox="0 0 190 1" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <rect width="190" height="1" fill="#66146D"/>
                                                   </svg>
                                                </div>
                                             </div>
                                             <div class="card__footer">
                                                <h3 class="f__h3__medium mr__top__12 f__capitalize">${albumTitle}</h3>
                                                <p class="f__sml mr__top__08 f__capitalize"><a href="/artists/${artistSlug}" style="color: inherit; text-decoration: none;">${artistName}</a></p>
                                             </div>
                                          </a>
                                       </div>
                                    `;
                                 });

                                 container.innerHTML = albumsHTML;

                                 // Reinitialize Swiper after content is loaded
                                 if (typeof Swiper !== 'undefined') {
                                    new Swiper('.slide-container.slide__container', {
                                       slidesPerView: 1,
                                       spaceBetween: 10,
                                       navigation: {
                                          nextEl: '.swiper-button-next',
                                          prevEl: '.swiper-button-prev',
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
                                 container.innerHTML = '<div style="text-align: center; padding: 2rem; color: #999; width: 100%;"><p>No biggest hit albums available.</p></div>';
                              }
                           })
                           .catch(error => {
                              console.error('Error loading biggest hit albums:', error);
                              container.innerHTML = '<div style="text-align: center; padding: 2rem; color: #999; width: 100%;"><p>Error loading biggest hit albums. Please try again later.</p></div>';
                           });
                        })();
                     </script>
                  </div>

