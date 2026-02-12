@extends('frontend.layouts.app')

@section('title', 'Liked Podcasts | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__three">
         <div class="heading__section justify__content__space">
            <div class="heading__wrap">
               <h2>Liked Podcasts</h2>
               <p class="mr__top__12">Your favorite podcasts in one place</p>
            </div>
         </div>
         <div class="list__table mr__top__16" id="podcastsTableContainer">
            <!-- Loading state -->
            <div style="text-align: center; padding: 4rem; color: #999;">
               <p>Loading liked podcasts...</p>
            </div>
         </div>
         <!-- Pagination will be added here -->
         <div id="paginationContainer" class="mr__top__30" style="gap: var(--spacing-10);"></div>
      </div>
   </div>

   <script>
      (function() {
         const podcastsTableContainer = document.getElementById('podcastsTableContainer');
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

         // Check if user is logged in
         if (!token) {
            podcastsTableContainer.innerHTML = `
               <div style="text-align: center; padding: 4rem; color: #999;">
                  <p>Please login to view your liked podcasts.</p>
                  <a href="{{ route('login') }}" style="color: #D34AB9; text-decoration: none; margin-top: 1rem; display: inline-block;">Login</a>
               </div>
            `;
            return;
         }

         function loadLikedPodcasts(page = 1) {
            const params = new URLSearchParams({
               page: page,
               per_page: 10
            });
            if (currentSearch) {
               params.append('search', currentSearch);
            }

            fetch(`/api/podcasts/liked?${params.toString()}`, {
               method: 'GET',
               headers: headers
            })
            .then(response => {
               if (response.status === 401) {
                  podcastsTableContainer.innerHTML = `
                     <div style="text-align: center; padding: 4rem; color: #999;">
                        <p>Please login to view your liked podcasts.</p>
                        <a href="{{ route('login') }}" style="color: #D34AB9; text-decoration: none; margin-top: 1rem; display: inline-block;">Login</a>
                     </div>
                  `;
                  return null;
               }
               return response.json();
            })
            .then(data => {
               if (!data) return;

               if (!data.success) {
                  podcastsTableContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>' + (data.message || 'Error loading liked podcasts.') + '</p></div>';
                  return;
               }

               const podcasts = data.data.data || [];
               totalPages = data.data.last_page || 1;
               currentPage = data.data.current_page || 1;

               if (podcasts.length === 0) {
                  podcastsTableContainer.innerHTML = `
                     <div style="text-align: center; padding: 20rem 4rem 4rem; color: #999;">
                        <p>No liked podcasts found.</p>
                        ${currentSearch ? '<p style="margin-top: 1rem;">Try adjusting your search.</p>' : '<p style="margin-top: 10rem;">Start liking podcasts to see them here!</p>'}
                     </div>
                  `;
                  paginationContainer.innerHTML = '';
                  return;
               }

               // Fallback image
               const fallbackImage = '{{ asset("frontend/assets/images/img-6.webp") }}';
               const heartIcon = '{{ asset("frontend/assets/images/general__heart.svg") }}';
               const heartActiveIcon = '{{ asset("frontend/assets/images/general__heart-active.svg") }}';

               let podcastsHTML = `
                  <table class="table">
                     <thead>
                        <tr>
                           <th>#</th>
                           <th>TITLE</th>
                           <th>Artist</th>
                           <th>Category</th>
                           <th>Price</th>
                        </tr>
                     </thead>
                     <tbody>
               `;

               podcasts.forEach((podcast, index) => {
                  const podcastImage = podcast.image || fallbackImage;
                  const artistName = podcast.artist ? (podcast.artist.artist_name || podcast.artist.name || 'Unknown') : 'Unknown';
                  const artistSlug = artistName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
                  const categoryName = podcast.category ? podcast.category.name : 'Uncategorized';
                  const price = podcast.price > 0 ? '$' + parseFloat(podcast.price).toFixed(2) : 'Free';
                  const isLiked = true; // All podcasts in liked list are liked
                  const globalIndex = ((currentPage - 1) * 10) + index + 1;

                  podcastsHTML += `
                     <tr>
                        <td>${globalIndex}</td>
                        <td class="flex__data">
                           <div class="thumnail__box">
                              <img src="${podcastImage}" alt="${podcast.title}" onerror="this.onerror=null; this.src='${fallbackImage}';">
                           </div>
                           <a href="/podcasts/${podcast.id}" style="color: inherit; text-decoration: none;">${podcast.title || 'Unknown Podcast'}</a>
                        </td>
                        <td><a href="/artists/${artistSlug}" style="color: inherit; text-decoration: none;">${artistName}</a></td>
                        <td>${categoryName}</td>
                        <td class="flex__data">
                           <span>${price}</span>
                           <a href="#" class="likePodcastBtn" data-podcast-id="${podcast.id}" data-is-liked="${isLiked}">
                              <i class="icon__box">
                                 <img src="${isLiked ? heartActiveIcon : heartIcon}" alt="Like">
                              </i>
                           </a>
                        </td>
                     </tr>
                  `;
               });

               podcastsHTML += `
                     </tbody>
                  </table>
               `;

               podcastsTableContainer.innerHTML = podcastsHTML;

               // Add event listeners for like buttons
               document.querySelectorAll('.likePodcastBtn').forEach(btn => {
                  btn.addEventListener('click', function(e) {
                     e.preventDefault();
                     const btn = this;
                     const podcastId = btn.getAttribute('data-podcast-id');
                     const isLiked = btn.getAttribute('data-is-liked') === 'true';

                     if (!token) {
                        alert('Please login to like podcasts');
                        return;
                     }

                     fetch(`/api/podcasts/${podcastId}/toggle-like`, {
                        method: 'POST',
                        headers: {
                           'Accept': 'application/json',
                           'Authorization': 'Bearer ' + token,
                           'Content-Type': 'application/json'
                        }
                     })
                     .then(response => response.json())
                     .then(data => {
                        if (data.success) {
                           btn.setAttribute('data-is-liked', data.data.is_liked);
                           const icon = btn.querySelector('img');
                           icon.src = data.data.is_liked ? heartActiveIcon : heartIcon;
                           // If unliked, reload the page to remove from list
                           if (!data.data.is_liked) {
                              loadLikedPodcasts(currentPage);
                           }
                        } else {
                           alert(data.message || 'Failed to update like status');
                        }
                     })
                     .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to update like status');
                     });
                  });
               });

               // Render pagination
               renderPagination();
            })
            .catch(error => {
               console.error('Error loading liked podcasts:', error);
               podcastsTableContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading liked podcasts. Please try again.</p></div>';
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
                     loadLikedPodcasts(page);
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
         loadLikedPodcasts(currentPage);
      })();
   </script>
@endsection
