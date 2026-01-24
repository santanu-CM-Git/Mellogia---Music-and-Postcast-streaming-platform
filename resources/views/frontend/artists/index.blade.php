@extends('frontend.layouts.app')

@section('title', 'Artists | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__one">
         <div class="heading__wrap justify__content__space">
            <h2 class="f__h2__large f__capitalize">Artists</h2>
            <p class="mr__top__12">Recent episode purchases and earnings</p>
         </div>
         <div class="pagination__section pagination__section__round mr__top__20" id="artistsContainer">
            <!-- Professional Skeleton Loading -->
            <div class="round__item__card">
               <a href="#">
                  <div class="image__box">
                     <div class="skeleton skeleton-artist-circle"></div>
                  </div>
               </a>
               <div class="card__footer">
                  <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-top: 12px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 16px; width: 80px; margin-top: 8px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 36px; width: 100px; margin-top: 12px;"></div>
               </div>
            </div>
            <div class="round__item__card">
               <a href="#">
                  <div class="image__box">
                     <div class="skeleton skeleton-artist-circle"></div>
                  </div>
               </a>
               <div class="card__footer">
                  <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-top: 12px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 16px; width: 80px; margin-top: 8px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 36px; width: 100px; margin-top: 12px;"></div>
               </div>
            </div>
            <div class="round__item__card">
               <a href="#">
                  <div class="image__box">
                     <div class="skeleton skeleton-artist-circle"></div>
                  </div>
               </a>
               <div class="card__footer">
                  <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-top: 12px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 16px; width: 80px; margin-top: 8px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 36px; width: 100px; margin-top: 12px;"></div>
               </div>
            </div>
            <div class="round__item__card">
               <a href="#">
                  <div class="image__box">
                     <div class="skeleton skeleton-artist-circle"></div>
                  </div>
               </a>
               <div class="card__footer">
                  <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-top: 12px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 16px; width: 80px; margin-top: 8px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 36px; width: 100px; margin-top: 12px;"></div>
               </div>
            </div>
            <div class="round__item__card">
               <a href="#">
                  <div class="image__box">
                     <div class="skeleton skeleton-artist-circle"></div>
                  </div>
               </a>
               <div class="card__footer">
                  <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-top: 12px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 16px; width: 80px; margin-top: 8px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 36px; width: 100px; margin-top: 12px;"></div>
               </div>
            </div>
            <div class="round__item__card">
               <a href="#">
                  <div class="image__box">
                     <div class="skeleton skeleton-artist-circle"></div>
                  </div>
               </a>
               <div class="card__footer">
                  <div class="skeleton skeleton-text" style="height: 20px; width: 120px; margin-top: 12px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 16px; width: 80px; margin-top: 8px;"></div>
                  <div class="skeleton skeleton-text-small" style="height: 36px; width: 100px; margin-top: 12px;"></div>
               </div>
            </div>
            <!-- Artists will be loaded here via API -->
         </div>
      </div>
   </div>

   <script>
      (function() {
         const artistsContainer = document.getElementById('artistsContainer');
         const token = localStorage.getItem('auth_token');
         let currentPage = 1;
         const perPage = 10;
         let isLoading = false;
         let hasMore = true;

         // Load artists
         async function loadArtists(page = 1) {
            if (isLoading || !hasMore) return;
            
            isLoading = true;
            const url = `/api/artists/popular?page=${page}&per_page=${perPage}`;
            
            const headers = {
               'Accept': 'application/json'
            };
            
            if (token) {
               headers['Authorization'] = 'Bearer ' + token;
            }

            try {
               const response = await fetch(url, { headers });
               
               if (!response.ok) {
                  throw new Error('Failed to load artists');
               }

               const result = await response.json();
               
               // Handle paginated response: { success: true, data: { data: [...], current_page: 1, ... } }
               let artists = [];
               let pagination = {};
               
               if (result.success && result.data) {
                  if (Array.isArray(result.data.data)) {
                     // Paginated response
                     artists = result.data.data;
                     pagination = result.data;
                  } else if (Array.isArray(result.data)) {
                     // Direct array
                     artists = result.data;
                  }
               } else if (Array.isArray(result)) {
                  artists = result;
               }

               if (page === 1) {
                  // Clear skeleton on first load
                  artistsContainer.innerHTML = '';
               }

               if (!artists || artists.length === 0) {
                  hasMore = false;
                  if (page === 1) {
                     artistsContainer.innerHTML = '<p style="text-align: center; padding: 2rem; color: #999;">No artists found.</p>';
                  }
                  return;
               }

               // Render artists
               renderArtists(artists);

               // Check if there are more pages
               if (pagination.current_page && pagination.last_page) {
                  if (pagination.current_page >= pagination.last_page) {
                     hasMore = false;
                  } else {
                     currentPage = pagination.current_page;
                  }
               } else {
                  // If no pagination info, assume no more if we got less than perPage
                  if (artists.length < perPage) {
                     hasMore = false;
                  } else {
                     currentPage = page;
                  }
               }

            } catch (error) {
               console.error('Error loading artists:', error);
               if (page === 1) {
                  artistsContainer.innerHTML = '<p style="text-align: center; padding: 2rem; color: #999;">Error loading artists. Please try again.</p>';
               }
            } finally {
               isLoading = false;
            }
         }

         // Render artists
         function renderArtists(artists) {
            const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';
            const followIcon = '{{ asset("frontend/assets/images/Follow.svg") }}';

            artists.forEach(artist => {
               // Try multiple possible image field names
               const imageField = artist.profile_image || artist.image || null;
               const artistImage = imageField
                  ? (imageField.startsWith('http') ? imageField : '{{ asset("storage") }}/' + imageField)
                  : fallbackImage;
               
               const artistName = artist.artist_name || artist.name || 'Unknown Artist';
               const artistSlug = artist.slug || (artistName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, ''));
               const isFollowing = artist.is_following || false;
               const songsCount = artist.songs_count || 0;

               const artistCard = document.createElement('div');
               artistCard.className = 'round__item__card';
               
               artistCard.innerHTML = `
                  <a href="/artists/${artistSlug}">
                     <div class="image__box">
                        <img src="${artistImage}" alt="${artistName}" onerror="this.onerror=null; this.src='${fallbackImage}';" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                     </div>
                  </a>
                  <div class="card__footer">
                     <h3 class="mr__top__12 f__capitalize">${artistName}</h3>
                     <p class="mr__top__08 f__capitalize">Artist</p>
                     <a href="#" class="btn__wrap trans__bg__btn mr__top__12 toggle-follow-btn" data-artist-id="${artist.id}" data-is-following="${isFollowing}">
                        <i class="icon__box"><img src="${followIcon}" alt=""></i>
                        <span>${isFollowing ? 'Following' : 'Follow'}</span>
                     </a>
                  </div>
               `;

               artistsContainer.appendChild(artistCard);
            });

            // Add follow/unfollow functionality
            artistsContainer.querySelectorAll('.toggle-follow-btn').forEach(btn => {
               btn.addEventListener('click', async function(e) {
                  e.preventDefault();
                  const artistId = this.getAttribute('data-artist-id');
                  const isFollowing = this.getAttribute('data-is-following') === 'true';
                  
                  if (!token) {
                     showToast('Please log in to follow artists.', 'warning');
                     return;
                  }

                  try {
                     const response = await fetch(`/api/artists/${artistId}/toggle-follow`, {
                        method: 'POST',
                        headers: {
                           'Authorization': 'Bearer ' + token,
                           'Accept': 'application/json',
                           'Content-Type': 'application/json'
                        }
                     });

                     const result = await response.json();
                     
                     if (result.success) {
                        const newFollowingState = !isFollowing;
                        this.setAttribute('data-is-following', newFollowingState);
                        const span = this.querySelector('span');
                        if (span) {
                           span.textContent = newFollowingState ? 'Following' : 'Follow';
                        }
                        showToast(result.message || (newFollowingState ? 'Now following artist' : 'Unfollowed artist'), 'success');
                     } else {
                        showToast(result.message || 'Failed to update follow status', 'error');
                     }
                  } catch (error) {
                     console.error('Error toggling follow:', error);
                     showToast('An error occurred. Please try again.', 'error');
                  }
               });
            });
         }

         // Initial load
         loadArtists(1);

         // Load more on scroll (optional - can be removed if pagination is handled differently)
         let scrollTimeout;
         window.addEventListener('scroll', function() {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(function() {
               if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 1000) {
                  if (hasMore && !isLoading) {
                     loadArtists(currentPage + 1);
                  }
               }
            }, 200);
         });
      })();
   </script>
@endsection
