@extends('frontend.layouts.app')

@section('title', 'Podcast Details | Mellogia')

@section('content')
   <div class="body__content">
      <div class="content__two" id="podcastDetailsContainer">
         <!-- Loading state -->
         <div style="text-align: center; padding: 4rem; color: #999;">
            <p>Loading podcast details...</p>
         </div>
      </div>

      <div id="videoSection" style="display: none;" class="mr__top__48">
         <!-- Video player will be loaded here -->
      </div>
      <div id="lockedSection" style="display: none;"></div>
      <div id="aboutSection" style="display: none;"></div>
   </div>

   <script>
      // Toast notification function (same as login page)
      function showToast(message, type = 'success') {
         const toast = document.createElement('div');
         toast.className = `toast-notification toast-${type}`;
         toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            z-index: 10000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            animation: slideIn 0.3s ease-out;
            max-width: 400px;
            ${type === 'success' ? 'background-color: #10b981;' : type === 'error' ? 'background-color: #ef4444;' : 'background-color: #3b82f6;'}
         `;
         toast.textContent = message;
         document.body.appendChild(toast);

         setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => {
               toast.remove();
            }, 300);
         }, 3000);
      }

      // Add CSS animations if not already present
      if (!document.getElementById('toast-animations')) {
         const style = document.createElement('style');
         style.id = 'toast-animations';
         style.textContent = `
            @keyframes slideIn {
               from {
                  transform: translateX(100%);
                  opacity: 0;
               }
               to {
                  transform: translateX(0);
                  opacity: 1;
               }
            }
            @keyframes slideOut {
               from {
                  transform: translateX(0);
                  opacity: 1;
               }
               to {
                  transform: translateX(100%);
                  opacity: 0;
               }
            }
         `;
         document.head.appendChild(style);
      }

      (function() {
         const podcastDetailsContainer = document.getElementById('podcastDetailsContainer');
         const videoSection = document.getElementById('videoSection');
         const lockedSection = document.getElementById('lockedSection');
         const aboutSection = document.getElementById('aboutSection');
         const token = localStorage.getItem('auth_token');

         // Use podcast ID from server-side
         const podcastId = {{ $id ?? 'null' }};

         if (!podcastId) {
            podcastDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Podcast not found.</p></div>';
            return;
         }

         const headers = {
            'Accept': 'application/json'
         };
         if (token) {
            headers['Authorization'] = 'Bearer ' + token;
         }

         // Fetch podcast details
         fetch(`/api/podcasts/${podcastId}`, {
            method: 'GET',
            headers: headers
         })
         .then(response => {
            if (!response.ok) {
               if (response.status === 404) {
                  throw new Error('Podcast not found');
               }
               throw new Error('Failed to fetch podcast details');
            }
            return response.json();
         })
         .then(data => {
            if (!data.success) {
               podcastDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>' + (data.message || 'Error loading podcast.') + '</p></div>';
               return;
            }

            const podcast = data.data.podcast;
            const isLiked = data.data.is_liked || false;
            const likesCount = data.data.likes_count || 0;
            const isPurchased = data.data.is_purchased || false;
            const purchaseStatus = data.data.purchase_status || 'free';
            const videoFile = podcast.video_file || null;

            // Fallback image
            const fallbackImage = '{{ asset("frontend/assets/images/img-6.webp") }}';
            const podcastImage = podcast.image || fallbackImage;
            const podcastTitle = podcast.title || 'Unknown Podcast';
            const artistName = podcast.artist ? (podcast.artist.artist_name || podcast.artist.name || 'Unknown') : 'Unknown';
            const artistSlug = artistName.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
            const categoryName = podcast.category ? podcast.category.name : 'Uncategorized';
            const releaseDate = podcast.release_date ? new Date(podcast.release_date).toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' }) : '';
            const duration = podcast.duration || '0:00';
            const price = podcast.price || 0;
            const description = podcast.description || 'No description available.';

            // Format duration
            function formatDuration(seconds) {
               if (!seconds) return '0:00';
               const mins = Math.floor(seconds / 60);
               const secs = seconds % 60;
               return `${mins}:${secs.toString().padStart(2, '0')}`;
            }

            const formattedDuration = typeof duration === 'number' ? formatDuration(duration) : duration;

            // Icons
            const playIcon = '{{ asset("frontend/assets/images/play-btn.svg") }}';
            const heartIcon = '{{ asset("frontend/assets/images/general__heart.svg") }}';
            const heartActiveIcon = '{{ asset("frontend/assets/images/general__heart-active.svg") }}';
            const shareIcon = '{{ asset("frontend/assets/images/share-btn.svg") }}';
            const moreIcon = '{{ asset("frontend/assets/images/Frame1707480244.svg") }}';

            // Build podcast details HTML
            let detailsHTML = `
               <a href="#" class="image">
                  <div class="slider__card">
                     <img src="${podcastImage}" alt="${podcastTitle}" onerror="this.onerror=null; this.src='${fallbackImage}';">
                  </div>
               </a>
               <div class="profile__detail">
                  <div class="content__detail">
                     <h2 class="f__h1">${podcastTitle}</h2>
                     <div class="img__wrap mr__top__08">
                        ${formattedDuration} • <a href="/artists/${artistSlug}">${artistName}</a>
                     </div>
                     <div class="flex__data mr__top__16">${categoryName} •
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_725_1464)">
                              <path d="M16.25 2.5H13.75V1.25H12.5V2.5H7.5V1.25H6.25V2.5H3.75C3.0625 2.5 2.5 3.0625 2.5 3.75V16.25C2.5 16.9375 3.0625 17.5 3.75 17.5H16.25C16.9375 17.5 17.5 16.9375 17.5 16.25V3.75C17.5 3.0625 16.9375 2.5 16.25 2.5ZM16.25 16.25H3.75V7.5H16.25V16.25ZM16.25 6.25H3.75V3.75H6.25V5H7.5V3.75H12.5V5H13.75V3.75H16.25V6.25Z" fill="#D34AB9"/>
                           </g>
                           <defs>
                              <clipPath id="clip0_725_1464">
                                 <rect width="20" height="20" fill="white"/>
                              </clipPath>
                           </defs>
                        </svg>
                        ${releaseDate}
                     </div>
                  </div>
                  <div class="profile__links mr__top__56">
                     <div class="links__wrap">
                        <a href="#" class="btn__wrap btn__white" id="playPodcastBtn">
                           <i class="icon__box">
                              <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M0 0.693123V13.3071C0 13.8613 0.590005 14.2078 1.01667 13.8613L9.70508 7.55486C9.79564 7.49284 9.87004 7.40809 9.92153 7.30827C9.97303 7.20845 10 7.09672 10 6.98319C10 6.86967 9.97303 6.75794 9.92153 6.65812C9.87004 6.5583 9.79564 6.47354 9.70508 6.41153L1.01612 0.138374C0.59056 -0.207542 0 0.138958 0 0.693123Z" fill="black"/>
                              </svg>
                           </i>
                           Play All
                        </a>
                        <a href="#" class="likePodcastBtn" data-podcast-id="${podcastId}" data-is-liked="${isLiked}">
                           <i class="icon__box">
                              <img src="${isLiked ? heartActiveIcon : heartIcon}" alt="Like">
                           </i>
                        </a>
                     </div>
                     <div class="links__wrap">
                        <div class="btn__link__wrap">
                           <a href="#" class="share-podcast-btn" data-podcast-id="${podcastId}"><i class="icon__box"><img src="${shareIcon}"></i>Share</a>
                        </div>
                     </div>
                  </div>
               </div>
            `;

            podcastDetailsContainer.innerHTML = detailsHTML;

            // Show video player if purchased or free, otherwise show locked section
            if (videoFile && (isPurchased || price === 0)) {
               // User has access - show video player
               const videoUrl = videoFile.startsWith('http') ? videoFile : '{{ asset("storage") }}/' + videoFile;
               videoSection.innerHTML = `
                  <div class="content__detail">
                     <h2 class="f__h2 mr__bottom__24">Watch Episode</h2>
                     <div style="position: relative; width: 100%; max-width: 100%; padding-bottom: 56.25%; background: #000; border-radius: 12px; overflow: hidden;">
                        <video id="podcastVideo" controls style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" preload="metadata">
                           <source src="${videoUrl}" type="video/mp4">
                           Your browser does not support the video tag.
                        </video>
                     </div>
                  </div>
               `;
               videoSection.style.display = 'block';
            } else if (price > 0 && !isPurchased) {
               // Locked - show purchase section
               lockedSection.innerHTML = `
                  <div class="content__lock__screen mr__top__48">
                     <i class="icon__box">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M25.441 14.7744H6.77433C5.30157 14.7744 4.10767 15.9683 4.10767 17.4411V26.7744C4.10767 28.2472 5.30157 29.4411 6.77433 29.4411H25.441C26.9138 29.4411 28.1077 28.2472 28.1077 26.7744V17.4411C28.1077 15.9683 26.9138 14.7744 25.441 14.7744Z" stroke="#9F9FA9" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                           <path d="M9.44092 14.7749V9.44157C9.44092 7.67346 10.1433 5.97777 11.3935 4.72752C12.6438 3.47728 14.3395 2.7749 16.1076 2.7749C17.8757 2.7749 19.5714 3.47728 20.8216 4.72752C22.0719 5.97777 22.7743 7.67346 22.7743 9.44157V14.7749" stroke="#9F9FA9" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                     </i>
                     <h2 class="f__h2 mr__top__16">Locked Episode</h2>
                     <p class="mr__top__12">Purchase required to watch this video</p>
                  </div>
                  <div class="btn__col__wrap mr__top__30">
                     <a href="#" class="btn__wrap purchasePodcastBtn" data-podcast-id="${podcastId}" data-price="${price}">Unlock Episode to Pay $${price}</a>
                     <p class="md__body__text">One-time payment • Watch instantly</p>
                  </div>
               `;
               lockedSection.style.display = 'block';
            }

            // About section
            aboutSection.innerHTML = `
               <div class="content__detail">
                  <h2 class="f__h2 mr__top__32">About this episode</h2>
                  <p class="sm__body__text mr__top__16">${description}</p>
               </div>
            `;
            aboutSection.style.display = 'block';

            // Like button functionality
            const likeBtn = document.querySelector('.likePodcastBtn');
            if (likeBtn) {
               likeBtn.addEventListener('click', function(e) {
                  e.preventDefault();
                  const btn = this;
                  const podcastId = btn.getAttribute('data-podcast-id');
                  const isLiked = btn.getAttribute('data-is-liked') === 'true';

                  if (!token) {
                     showToast('Please login to like podcasts', 'warning');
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
                        showToast(data.data.is_liked ? 'Podcast liked!' : 'Podcast unliked!', 'success');
                     } else {
                        showToast(data.message || 'Failed to update like status', 'error');
                     }
                  })
                  .catch(error => {
                     console.error('Error:', error);
                     showToast('Failed to update like status', 'error');
                  });
               });
            }

            // Purchase button functionality
            const purchaseBtn = document.querySelector('.purchasePodcastBtn');
            if (purchaseBtn) {
               purchaseBtn.addEventListener('click', function(e) {
                  e.preventDefault();
                  const btn = this;
                  const podcastId = btn.getAttribute('data-podcast-id');
                  const price = btn.getAttribute('data-price');

                  if (!token) {
                     showToast('Please login to purchase podcasts', 'warning');
                     return;
                  }

                  // Disable button during request
                  btn.disabled = true;
                  btn.style.opacity = '0.6';
                  const originalText = btn.textContent;
                  btn.textContent = 'Processing...';

                  fetch(`/api/podcasts/${podcastId}/purchase`, {
                     method: 'POST',
                     headers: {
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                     }
                  })
                  .then(async response => {
                     const data = await response.json();
                     
                     if (!response.ok) {
                        if (response.status === 401) {
                           throw new Error('Unauthorized. Please login again.');
                        } else if (response.status === 400) {
                           throw new Error(data.message || 'Failed to purchase podcast.');
                        } else if (response.status === 404) {
                           throw new Error('Podcast not found.');
                        } else {
                           throw new Error(data.message || 'Failed to purchase podcast.');
                        }
                     }
                     
                     return data;
                  })
                  .then(data => {
                     if (data.success) {
                        showToast('Podcast purchased successfully!', 'success');
                        
                        // Hide locked section
                        lockedSection.style.display = 'none';
                        lockedSection.innerHTML = '';
                        
                        // Show video player if video file exists
                        if (videoFile) {
                           const videoUrl = videoFile.startsWith('http') ? videoFile : '{{ asset("storage") }}/' + videoFile;
                           videoSection.innerHTML = `
                              <div class="content__detail">
                                 <h2 class="f__h2 mr__bottom__24">Watch Episode</h2>
                                 <div style="position: relative; width: 100%; max-width: 100%; padding-bottom: 56.25%; background: #000; border-radius: 12px; overflow: hidden;">
                                    <video id="podcastVideo" controls style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" preload="metadata">
                                       <source src="${videoUrl}" type="video/mp4">
                                       Your browser does not support the video tag.
                                    </video>
                                 </div>
                              </div>
                           `;
                           videoSection.style.display = 'block';
                        }
                     } else {
                        throw new Error(data.message || 'Failed to purchase podcast.');
                     }
                  })
                  .catch(error => {
                     console.error('Error:', error);
                     showToast(error.message || 'Failed to purchase podcast', 'error');
                     btn.disabled = false;
                     btn.style.opacity = '1';
                     btn.textContent = originalText;
                  });
               });
            }

            // Share button functionality
            const shareBtn = document.querySelector('.share-podcast-btn');
            if (shareBtn) {
               shareBtn.addEventListener('click', function(e) {
                  e.preventDefault();
                  const btn = this;
                  const podcastId = btn.getAttribute('data-podcast-id');

                  // Disable button during request
                  btn.style.pointerEvents = 'none';
                  btn.style.opacity = '0.6';

                  const headers = {
                     'Accept': 'application/json',
                     'Content-Type': 'application/json'
                  };
                  if (token) {
                     headers['Authorization'] = 'Bearer ' + token;
                  }

                  fetch(`/api/podcasts/${podcastId}/share`, {
                     method: 'POST',
                     headers: headers
                  })
                  .then(async response => {
                     const data = await response.json();
                     
                     if (!response.ok) {
                        if (response.status === 401) {
                           throw new Error('Unauthorized. Please login again.');
                        } else if (response.status === 404) {
                           throw new Error('Podcast not found.');
                        } else {
                           throw new Error(data.message || 'Failed to generate share link.');
                        }
                     }
                     
                     return data;
                  })
                  .then(data => {
                     if (data.success && data.data && data.data.share_url) {
                        const shareUrl = data.data.share_url;
                        
                        // Copy to clipboard
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                           navigator.clipboard.writeText(shareUrl).then(() => {
                              alert('Share link copied to clipboard!');
                           }).catch(() => {
                              // Fallback if clipboard API fails
                              copyToClipboardFallback(shareUrl);
                           });
                        } else {
                           // Fallback for older browsers
                           copyToClipboardFallback(shareUrl);
                        }
                     } else {
                        throw new Error(data.message || 'Failed to generate share link.');
                     }
                  })
                  .catch(error => {
                     console.error('Error sharing podcast:', error);
                     alert(error.message || 'An error occurred. Please try again.');
                  })
                  .finally(() => {
                     // Re-enable button
                     btn.style.pointerEvents = '';
                     btn.style.opacity = '';
                  });
               });
            }

            // Fallback function to copy to clipboard
            function copyToClipboardFallback(text) {
               const textArea = document.createElement('textarea');
               textArea.value = text;
               textArea.style.position = 'fixed';
               textArea.style.left = '-999999px';
               textArea.style.top = '-999999px';
               document.body.appendChild(textArea);
               textArea.focus();
               textArea.select();
               try {
                  document.execCommand('copy');
                  alert('Share link copied to clipboard!');
               } catch (err) {
                  console.error('Failed to copy:', err);
                  // Show share URL in a prompt if copy fails
                  prompt('Copy this share link:', text);
               }
               document.body.removeChild(textArea);
            }
         })
         .catch(error => {
            console.error('Error loading podcast:', error);
            podcastDetailsContainer.innerHTML = '<div style="text-align: center; padding: 4rem; color: #999;"><p>Error loading podcast. Please try again.</p></div>';
         });
      })();
   </script>
@endsection
