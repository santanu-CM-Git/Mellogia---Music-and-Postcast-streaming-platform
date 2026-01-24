@extends('frontend.layouts.app')

@section('title', 'All Podcasts | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__one">
         <div class="heading__wrap justify__content__space">
            <h2 class="f__h2__large f__capitalize">Podcasts</h2>
            <p class="mr__top__12">Recent episode purchases and earnings</p>
         </div>
         <div class="pagination__section mr__top__20" id="podcastsContainer">
            <!-- Loading state -->
            <div style="text-align: center; padding: 4rem; color: #999;">
               <p>Loading podcasts...</p>
            </div>
         </div>
         <!-- Pagination will be added here -->
         <div id="paginationContainer" class="mr__top__30 gap__10"></div>
      </div>
   </div>

   <script>
      (function() {
         const podcastsContainer = document.getElementById('podcastsContainer');
         const paginationContainer = document.getElementById('paginationContainer');
         const token = localStorage.getItem('auth_token');

         let currentPage = 1;
         let totalPages = 1;
         let currentSearch = '';

         const headers = {
            'Accept': 'application/json'
         };
         if (token) {
            headers['Authorization'] = 'Bearer ' + token;
         }

         // Get URL parameters
         const urlParams = new URLSearchParams(window.location.search);
         currentPage = parseInt(urlParams.get('page')) || 1;
         currentSearch = urlParams.get('search') || '';

         function loadPodcasts(page = 1) {
            const params = new URLSearchParams({
               page: page,
               per_page: 12
            });
            if (currentSearch) {
               params.append('search', currentSearch);
            }

            fetch(`/api/podcasts?${params.toString()}`, {
               method: 'GET',
               headers: headers
            })
            .then(response => response.json())
            .then(data => {
               if (!data.success) {
                  podcastsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>' + (data.message || 'Error loading podcasts.') + '</p></div>';
                  return;
               }

               const podcasts = data.data.data || [];
               totalPages = data.data.last_page || 1;
               currentPage = data.data.current_page || 1;

               if (podcasts.length === 0) {
                  podcastsContainer.innerHTML = `
                     <div style="text-align: center; padding: 4rem; color: #999;">
                        <p>No podcasts found.</p>
                        ${currentSearch ? '<p style="margin-top: 1rem;">Try adjusting your search.</p>' : ''}
                     </div>
                  `;
                  paginationContainer.innerHTML = '';
                  return;
               }

               // Fallback image
               const fallbackImage = '{{ asset("frontend/assets/images/img-6.webp") }}';

               let podcastsHTML = '';

               podcasts.forEach(podcast => {
                  const podcastImage = podcast.image || fallbackImage;
                  const podcastId = podcast.id;
                  const podcastTitle = podcast.title || 'Unknown Podcast';
                  const artistName = podcast.artist ? (podcast.artist.artist_name || podcast.artist.name || 'Unknown') : 'Unknown';
                  const artistSlug = artistName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
                  const price = podcast.price ? `$ ${podcast.price}` : 'Free';

                  podcastsHTML += `

                        <div class="item__card">
                            <a href="{{ env('APP_URL')}}/podcasts/${podcastId}" style="text-decoration: none; color: inherit;">
                            <div class="image__box">
                                <img src="${podcastImage}" alt="${podcastTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';">
                                <div class="price__tag">
                                    ${price}
                                </div>
                            </div>
                            <div class="card__footer">
                                <h3 class="mr__top__12 f__capitalize">${podcastTitle}</h3>
                                <p class="mr__top__08 f__capitalize"><a href="/artists/${artistSlug}" style="color: inherit; text-decoration: none;" onclick="event.stopPropagation();">${artistName}</a></p>
                            </div>
                           </a>
                        </div>

                  `;
               });

               podcastsContainer.innerHTML = podcastsHTML;

               // Render pagination
               renderPagination();
            })
            .catch(error => {
               console.error('Error loading podcasts:', error);
               podcastsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading podcasts. Please try again.</p></div>';
            });
         }

         function renderPagination() {
            if (totalPages <= 1) {
               paginationContainer.innerHTML = '';
               return;
            }

            let paginationHTML = '<div style="display: flex; justify-content: center; align-items: center; gap: 10rem;">';

            // Previous button
            if (currentPage > 1) {
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${currentPage - 1}" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">Previous</a>`;
            }

            // Page numbers
            const maxPagesToShow = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxPagesToShow / 2));
            let endPage = Math.min(totalPages, startPage + maxPagesToShow - 1);

            if (endPage - startPage < maxPagesToShow - 1) {
               startPage = Math.max(1, endPage - maxPagesToShow + 1);
            }

            if (startPage > 1) {
               paginationHTML += `<a href="#" class="pagination-btn" data-page="1" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">1</a>`;
               if (startPage > 2) {
                  paginationHTML += `<span style="padding: 0.5rem; color: #999;">...</span>`;
               }
            }

            for (let i = startPage; i <= endPage; i++) {
               const activeClass = i === currentPage ? 'background: #66146D; border-color: #66146D;' : '';
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${i}" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px; ${activeClass}">${i}</a>`;
            }

            if (endPage < totalPages) {
               if (endPage < totalPages - 1) {
                  paginationHTML += `<span style="padding: 0.5rem; color: #999;">...</span>`;
               }
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${totalPages}" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">${totalPages}</a>`;
            }

            // Next button
            if (currentPage < totalPages) {
               paginationHTML += `<a href="#" class="pagination-btn" data-page="${currentPage + 1}" style="color: #fff; text-decoration: none; border: 1px solid #666; border-radius: 4px;">Next</a>`;
            }

            paginationHTML += '</div>';
            paginationContainer.innerHTML = paginationHTML;

            // Add pagination event listeners
            document.querySelectorAll('.pagination-btn').forEach(btn => {
               btn.addEventListener('click', function(e) {
                  e.preventDefault();
                  const page = parseInt(this.getAttribute('data-page'));
                  if (page && page !== currentPage) {
                     currentPage = page;
                     loadPodcasts(page);
                     // Update URL without reload
                     const params = new URLSearchParams(window.location.search);
                     params.set('page', page);
                     window.history.pushState({}, '', `${window.location.pathname}?${params.toString()}`);
                     // Scroll to top
                     window.scrollTo({ top: 0, behavior: 'smooth' });
                  }
               });
            });
         }

         // Initial load
         loadPodcasts(currentPage);
      })();
   </script>
@endsection
