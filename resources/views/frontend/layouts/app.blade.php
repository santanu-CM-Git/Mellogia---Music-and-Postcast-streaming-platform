<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <meta name="description" content="" />
      <meta name="author" content="" />
      <title>@yield('title', 'Mellogia | Dashboard')</title>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/freeps2/a7rarpress@main/swiper-bundle.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.3.5/jquery.fancybox.css">
      <!-- HLS.js for HLS streaming support -->
      <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
      <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/fonts.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/custom-style.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/core.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/layout.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet" />
      <style>
         /* Professional Skeleton Loading Styles - Off-white */
         .skeleton {
            background: linear-gradient(90deg, #F5F5F5 25%, #E8E8E8 50%, #F5F5F5 75%);
            background-size: 200% 100%;
            animation: skeleton-loading 1.5s ease-in-out infinite;
            border-radius: 4px;
         }
         @keyframes skeleton-loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
         }
         .skeleton-image {
            width: 100%;
            height: 200px;
            border-radius: 8px;
         }
         .skeleton-thumbnail {
            width: 70px;
            height: 70px;
            border-radius: 4px;
            flex-shrink: 0;
         }
         .skeleton-text {
            height: 18px;
            width: 80%;
            margin-bottom: 8px;
         }
         .skeleton-text-small {
            height: 14px;
            width: 60%;
         }
         .skeleton-artist-circle {
            width: 140px;
            height: 140px;
            border-radius: 50%;
         }
         .skeleton-card {
            border-top: 1px solid #313131;
            padding-top: var(--spacing-16);
            display: flex;
            align-items: center;
            gap: var(--spacing-10);
         }
         .skeleton-album-card {
            min-width: 200px;
         }
         .skeleton-podcast-card {
            min-width: 200px;
         }
         .playlist-list-container {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 8px;
         }
         .playlist-list-container::-webkit-scrollbar {
            width: 6px;
         }
         .playlist-list-container::-webkit-scrollbar-track {
            background: #1a1a1a;
            border-radius: 3px;
         }
         .playlist-list-container::-webkit-scrollbar-thumb {
            background: #444;
            border-radius: 3px;
         }
         .playlist-list-container::-webkit-scrollbar-thumb:hover {
            background: #555;
         }
         /* Subscription Popup Styles */
         .sub-popup__icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
         }
         .sub-popup__icon--limit {
            background: rgba(241, 78, 133, 0.15);
         }
         .sub-popup__icon--expired {
            background: rgba(255, 165, 0, 0.15);
         }
         .sub-popup__title {
            color: #fff;
            font-size: 20px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 8px;
         }
         .sub-popup__desc {
            color: #99A1AF;
            font-size: 14px;
            text-align: center;
            line-height: 1.5;
            margin-bottom: 24px;
         }
         .sub-popup__usage {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
         }
         .sub-popup__usage-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
         }
         .sub-popup__usage-label {
            color: #99A1AF;
            font-size: 13px;
         }
         .sub-popup__usage-count {
            color: #F14E85;
            font-size: 13px;
            font-weight: 600;
         }
         .sub-popup__progress {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            overflow: hidden;
         }
         .sub-popup__progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #AD59E9, #F14E85);
            border-radius: 3px;
            transition: width 0.3s ease;
         }
         .sub-popup__plan-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 6px 14px;
            color: #99A1AF;
            font-size: 12px;
            margin-bottom: 20px;
         }
         .sub-popup__plan-badge span {
            color: #fff;
            font-weight: 500;
         }
         .sub-popup__expired-box {
            background: rgba(255, 165, 0, 0.06);
            border: 1px solid rgba(255, 165, 0, 0.18);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 20px;
            text-align: left;
         }
         .sub-popup__expired-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 0;
            color: #ccc;
            font-size: 14px;
         }
         .sub-popup__expired-row strong {
            color: #fff;
            font-weight: 600;
         }
         .sub-popup__expired-row svg {
            flex-shrink: 0;
         }
         .sub-popup__hint {
            color: #7a7f8a;
            font-size: 13px;
            text-align: center;
            line-height: 1.5;
            margin-bottom: 24px;
         }
         .sub-popup__actions {
            display: flex;
            gap: 12px;
            justify-content: center;
         }
         .sub-popup__btn {
            padding: 12px 28px;
            border-radius: 88px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
            text-align: center;
         }
         .sub-popup__btn--primary {
            background: linear-gradient(90deg, #AD59E9 -1.25%, #F14E85 99.85%);
            color: #fff;
         }
         .sub-popup__btn--primary:hover {
            opacity: 0.9;
            color: #fff;
         }
         .sub-popup__btn--secondary {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff;
         }
         .sub-popup__btn--secondary:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
         }

         /* Toast Notification Styles */
         .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            display: flex;
            flex-direction: column;
            gap: 12px;
         }
         .toast {
            min-width: 300px;
            max-width: 400px;
            padding: 16px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideInRight 0.3s ease-out;
            font-size: 14px;
            line-height: 1.5;
         }
         .toast.success {
            background-color: #10b981;
            color: #fff;
         }
         .toast.error {
            background-color: #ef4444;
            color: #fff;
         }
         .toast.info {
            background-color: #3b82f6;
            color: #fff;
         }
         .toast.warning {
            background-color: #f59e0b;
            color: #fff;
         }
         .toast-icon {
            flex-shrink: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
         }
         .toast-message {
            flex: 1;
         }
         .toast-close {
            flex-shrink: 0;
            width: 20px;
            height: 20px;
            cursor: pointer;
            opacity: 0.8;
            transition: opacity 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
         }
         .toast-close:hover {
            opacity: 1;
         }
         @keyframes slideInRight {
            from {
               transform: translateX(100%);
               opacity: 0;
            }
            to {
               transform: translateX(0);
               opacity: 1;
            }
         }
         @keyframes slideOutRight {
            from {
               transform: translateX(0);
               opacity: 1;
            }
            to {
               transform: translateX(100%);
               opacity: 0;
            }
         }
         .toast.hiding {
            animation: slideOutRight 0.3s ease-out forwards;
         }
      </style>
      @stack('styles')
   </head>
   <body>
      @include('frontend.partials.header')

      <div id="layoutSidenav" class="layout__sidenav">
         @include('frontend.partials.sidebar')

         <div id="layoutSidenav_content" class="layout__sidenav__content">
            <div class="container-fluid container__fluid">
               @yield('content')
            </div>

            @include('frontend.partials.footer')
         </div>
      </div>

      <!-- Create Playlist Modal -->
      <div class="modal modal__warp fade" id="createPlaylistModal" tabindex="-1" aria-labelledby="createPlaylistModalLabel" aria-hidden="true">
         <div class="modal-dialog modal__dialog">
            <div class="modal-content modal__content">
               <button type="button" class="btn-close btn__close" data-bs-dismiss="modal" aria-label="Close"></button>
               <div class="modal-body modal__body">
                  <div class="modal__form">
                     <form id="createPlaylistForm">
                        <div class="control-group control__group file-upload file__upload" id="file-upload1">
                           <div class="image-box image__box">
                              <i class="icon__box"><img src="{{ asset('frontend/assets/images/Image-demo.svg') }}" alt=""></i>
                              <p>Add Cover</p>
                              <img src="" alt="" style="display: none;">
                           </div>
                           <div class="controls" style="display: none;">
                              <input type="file" name="cover_image" id="playlistCoverImage" accept="image/*"/>
                           </div>

                           <div class="form__group">
                              <label for="playlistName">Playlist Name</label>
                              <input class="form-control form__control" id="playlistName" name="name" type="text" placeholder="e.g. My Awesome Playlist" required />
                           </div>
                           <div class="form__group">
                              <label for="playlistDescription">Description (Optional)</label>
                              <textarea class="form-control form__control" id="playlistDescription" name="description" rows="3" placeholder="Describe your playlist..."></textarea>
                           </div>
                           <div class="links__wrap justify__content__end mr__top__24" style="display: flex; gap: 12px; align-items: center;">
                              <a class="btn__wrap trans__bg__btn" href="javascript:void(0)" data-bs-dismiss="modal" style="margin: 0;">Cancel</a>
                              <button type="submit" class="btn btn__wrap" style="margin: 0;">Create</button>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Add to Playlist Modal -->
      <div class="modal modal__warp fade" id="addToPlaylistModal" tabindex="-1" aria-labelledby="addToPlaylistModalLabel" aria-hidden="true">
         <div class="modal-dialog modal__dialog">
            <div class="modal-content modal__content">
               <button type="button" class="btn-close btn__close" data-bs-dismiss="modal" aria-label="Close"></button>
               <div class="modal-body modal__body">
                  <div class="modal__form">
                     <h3 class="f__h2 mr__bottom__24" style="color: #fff;">Add to Playlist</h3>
                     <div id="playlistListContainer" class="playlist-list-container">
                        <!-- Playlists will be loaded here -->
                     </div>
                     <div id="playlistListEmpty" style="display: none; text-align: center; padding: 2rem; color: #999;">
                        <p>No playlists found. <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#createPlaylistModal" style="color: #fff; text-decoration: underline;">Create one</a> first.</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Song Limit Reached Popup -->
      <div class="modal modal__warp fade" id="songLimitModal" tabindex="-1" aria-hidden="true">
         <div class="modal-dialog modal__dialog">
            <div class="modal-content modal__content">
               <button type="button" class="btn-close btn__close" data-bs-dismiss="modal" aria-label="Close"></button>
               <div class="modal-body modal__body">
                  <div class="modal__form" style="text-align: center; padding: 32px 24px;">
                     <div class="sub-popup__icon sub-popup__icon--limit">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#F14E85" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                           <circle cx="12" cy="12" r="10"/>
                           <line x1="12" y1="8" x2="12" y2="12"/>
                           <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                     </div>
                     <h4 class="sub-popup__title">Song Limit Reached</h4>
                     <p class="sub-popup__desc" id="limitPopupDesc">You've used all your songs for this month. Upgrade your plan to keep listening.</p>
                     <div class="sub-popup__usage" id="limitPopupUsage">
                        <div class="sub-popup__usage-header">
                           <span class="sub-popup__usage-label">Songs used this month</span>
                           <span class="sub-popup__usage-count" id="limitPopupCount">0 / 0</span>
                        </div>
                        <div class="sub-popup__progress">
                           <div class="sub-popup__progress-bar" id="limitPopupProgress" style="width: 100%;"></div>
                        </div>
                     </div>
                     <div class="sub-popup__plan-badge" id="limitPopupPlan">
                        Current Plan: <span id="limitPopupPlanName">Free</span>
                     </div>
                     <div class="sub-popup__actions">
                        <a href="javascript:void(0)" class="sub-popup__btn sub-popup__btn--secondary" data-bs-dismiss="modal">Close</a>
                        <a href="{{ route('subscriptions.index') }}" class="sub-popup__btn sub-popup__btn--primary">Upgrade Plan</a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Subscription Expired Popup -->
      <div class="modal modal__warp fade" id="subExpiredModal" tabindex="-1" aria-hidden="true">
         <div class="modal-dialog modal__dialog">
            <div class="modal-content modal__content">
               <button type="button" class="btn-close btn__close" data-bs-dismiss="modal" aria-label="Close"></button>
               <div class="modal-body modal__body">
                  <div class="modal__form" style="text-align: center; padding: 32px 24px;">
                     <div class="sub-popup__icon sub-popup__icon--expired">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#FFA500" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                           <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                           <line x1="16" y1="2" x2="16" y2="6"/>
                           <line x1="8" y1="2" x2="8" y2="6"/>
                           <line x1="3" y1="10" x2="21" y2="10"/>
                           <line x1="10" y1="14" x2="14" y2="18"/>
                           <line x1="14" y1="14" x2="10" y2="18"/>
                        </svg>
                     </div>
                     <h4 class="sub-popup__title">Your Plan Has Expired</h4>
                     <p class="sub-popup__desc" id="expiredPopupDesc">Your subscription period is over. Renew your plan to resume listening to songs.</p>
                     <div class="sub-popup__expired-box">
                        <div class="sub-popup__expired-row">
                           <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FFA500" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                           </svg>
                           <span>Plan: <strong id="expiredPopupPlanName">—</strong></span>
                        </div>
                        <div class="sub-popup__expired-row">
                           <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#FFA500" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                              <line x1="16" y1="2" x2="16" y2="6"/>
                              <line x1="8" y1="2" x2="8" y2="6"/>
                              <line x1="3" y1="10" x2="21" y2="10"/>
                           </svg>
                           <span>Expired on: <strong id="expiredPopupDate">—</strong></span>
                        </div>
                     </div>
                     <p class="sub-popup__hint">Renew now to unlock your music library and continue streaming without interruption.</p>
                     <div class="sub-popup__actions">
                        <a href="javascript:void(0)" class="sub-popup__btn sub-popup__btn--secondary" data-bs-dismiss="modal">Maybe Later</a>
                        <a href="{{ route('subscriptions.index') }}" class="sub-popup__btn sub-popup__btn--primary">Renew Subscription</a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Music Player -->
      <div id="audio-player" class="audio-player" style="display: none;">
         <div class="player-container">
            <div class="player-info">
               <div class="player-cover-wrapper">
                  <img id="player-cover" src="{{ asset('frontend/assets/images/Rectangle-2.webp') }}" alt="" class="player-cover">
                  <div class="cover-overlay"></div>
               </div>
               <div class="player-details">
                  <div id="player-title" class="player-title" data-text="No song playing">No song playing</div>
                  <div id="player-artist" class="player-artist" data-text="Select a song to play">Select a song to play</div>
               </div>
            </div>
            <div class="player-controls">
               <div class="control-buttons">
                  <button id="prev-btn" class="control-btn" title="Previous">
                     <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="19 20 9 12 19 4 19 20"></polygon>
                        <line x1="5" y1="19" x2="5" y2="5"></line>
                     </svg>
                  </button>
                  <button id="play-pause-btn" class="play-pause-btn" title="Play/Pause">
                     <svg class="play-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <polygon points="5 3 19 12 5 21 5 3"></polygon>
                     </svg>
                     <svg class="pause-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="display: none;">
                        <rect x="6" y="4" width="4" height="16"></rect>
                        <rect x="14" y="4" width="4" height="16"></rect>
                     </svg>
                  </button>
                  <button id="next-btn" class="control-btn" title="Next">
                     <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="5 4 15 12 5 20 5 4"></polygon>
                        <line x1="19" y1="5" x2="19" y2="19"></line>
                     </svg>
                  </button>
               </div>
               <div class="progress-container">
                  <span id="current-time" class="time-display">0:00</span>
                  <div class="progress-wrapper">
                     <input type="range" id="progress-bar" class="progress-bar" min="0" max="100" value="0" step="0.1">
                  </div>
                  <span id="duration" class="time-display">0:00</span>
               </div>
            </div>
            <div class="player-volume">
               <button id="volume-btn" class="volume-btn" title="Volume">
                  <svg class="volume-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                     <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                     <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                  </svg>
                  <svg class="volume-mute-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                     <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                     <line x1="23" y1="9" x2="17" y2="15"></line>
                     <line x1="17" y1="9" x2="23" y2="15"></line>
                  </svg>
               </button>
               <input type="range" id="volume-bar" class="volume-bar" min="0" max="100" value="50" title="Volume">
            </div>
         </div>
         <audio id="audio" preload="auto" style="display: none;"></audio>
      </div>

      <style>
         /* Professional Music Player Styles */
         .audio-player {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(18, 18, 18, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 12px 24px;
            z-index: 9999;
            box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.4);
            transition: all 0.3s ease;
         }
         .player-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
         }
         .player-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 200px;
            flex: 0 0 200px;
         }
         .player-cover-wrapper {
            position: relative;
            width: 64px;
            height: 64px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
         }
         .player-cover-wrapper:hover {
            transform: scale(1.05);
         }
         .player-cover {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
         }
         .cover-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.1) 100%);
            pointer-events: none;
         }
         .player-details {
            flex: 1;
            min-width: 0;
         }
         .player-title {
            font-size: 14px;
            font-weight: 600;
            color: #FFFFFF;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 4px;
            line-height: 1.4;
            transition: color 0.2s ease;
         }
         .player-artist {
            font-size: 13px;
            color: #B3B3B3;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.4;
            transition: color 0.2s ease;
         }
         .player-controls {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            max-width: 600px;
         }
         .control-buttons {
            display: flex;
            align-items: center;
            gap: 20px;
         }
         .control-btn {
            background: transparent;
            border: none;
            color: #B3B3B3;
            cursor: pointer;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border-radius: 50%;
            width: 36px;
            height: 36px;
         }
         .control-btn svg {
            transition: all 0.2s ease;
         }
         .control-btn:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.1);
         }
         .control-btn:active {
            transform: scale(0.95);
         }
         .play-pause-btn {
            background: #FFFFFF;
            border: none;
            color: #000000;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            position: relative;
            padding: 0;
         }
         .play-pause-btn:hover {
            transform: scale(1.08);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
         }
         .play-pause-btn:active {
            transform: scale(0.95);
         }
         .play-pause-btn svg {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: opacity 0.2s ease, transform 0.2s ease;
            pointer-events: none;
         }
         .play-pause-btn .play-icon {
            opacity: 1;
            display: block;
         }
         .play-pause-btn .pause-icon {
            opacity: 0;
            display: none;
         }
         .play-pause-btn.playing .play-icon {
            opacity: 0;
            display: none;
         }
         .play-pause-btn.playing .pause-icon {
            opacity: 1;
            display: block;
         }
         .progress-container {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
         }
         .progress-wrapper {
            flex: 1;
            position: relative;
            height: 14px;
            display: flex;
            align-items: center;
            cursor: pointer;
         }
         .progress-bar {
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 2px;
            outline: none;
            cursor: pointer;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            margin: 0;
         }
         .progress-bar::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 12px;
            height: 12px;
            background: #FFFFFF;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
            border: none;
            margin-top: -4px;
         }
         .progress-bar:hover::-webkit-slider-thumb {
            width: 14px;
            height: 14px;
            margin-top: -5px;
            box-shadow: 0 1px 6px rgba(255, 255, 255, 0.3);
         }
         .progress-bar::-moz-range-thumb {
            width: 12px;
            height: 12px;
            background: #FFFFFF;
            border-radius: 50%;
            cursor: pointer;
            border: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
         }
         .progress-bar:hover::-moz-range-thumb {
            width: 14px;
            height: 14px;
            box-shadow: 0 1px 6px rgba(255, 255, 255, 0.3);
         }
         .progress-bar::-webkit-slider-runnable-track {
            background: linear-gradient(to right, #1DB954 0%, #1DB954 var(--progress, 0%), rgba(255, 255, 255, 0.15) var(--progress, 0%), rgba(255, 255, 255, 0.15) 100%);
            height: 4px;
            border-radius: 2px;
         }
         .progress-bar::-moz-range-track {
            background: rgba(255, 255, 255, 0.15);
            height: 4px;
            border-radius: 2px;
            border: none;
         }
         .progress-bar::-moz-range-progress {
            background: #1DB954;
            height: 4px;
            border-radius: 2px;
         }
         .time-display {
            font-size: 11px;
            color: #B3B3B3;
            min-width: 42px;
            text-align: center;
            font-weight: 500;
            letter-spacing: 0.5px;
         }
         .player-volume {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 140px;
            flex: 0 0 140px;
         }
         .volume-btn {
            background: transparent;
            border: none;
            color: #B3B3B3;
            cursor: pointer;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border-radius: 4px;
            width: 32px;
            height: 32px;
         }
         .volume-btn:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.1);
         }
         .volume-btn svg {
            transition: opacity 0.2s ease;
         }
         .volume-btn.muted .volume-icon {
            opacity: 0;
         }
         .volume-btn.muted .volume-mute-icon {
            opacity: 1;
         }
         .volume-btn:not(.muted) .volume-icon {
            opacity: 1;
         }
         .volume-btn:not(.muted) .volume-mute-icon {
            opacity: 0;
         }
         .volume-bar {
            flex: 1;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            outline: none;
            cursor: pointer;
            -webkit-appearance: none;
         }
         .volume-bar::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 12px;
            height: 12px;
            background: #FFFFFF;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
            transition: all 0.2s ease;
         }
         .volume-bar::-webkit-slider-thumb:hover {
            transform: scale(1.2);
         }
         .volume-bar::-moz-range-thumb {
            width: 12px;
            height: 12px;
            background: #FFFFFF;
            border-radius: 50%;
            cursor: pointer;
            border: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
            transition: all 0.2s ease;
         }
         .volume-bar::-moz-range-thumb:hover {
            transform: scale(1.2);
         }
         /* Smooth animations */
         @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
         }
         .audio-player {
            animation: fadeIn 0.3s ease;
         }
         /* Responsive Design */
         @media (max-width: 1024px) {
            .player-container {
               gap: 16px;
            }
            .player-info {
               min-width: 180px;
               flex: 0 0 180px;
            }
            .player-volume {
               min-width: 100px;
               flex: 0 0 100px;
            }
         }
         @media (max-width: 768px) {
            .audio-player {
               padding: 10px 16px;
            }
            .player-container {
               flex-wrap: wrap;
               gap: 12px;
            }
            .player-info {
               min-width: auto;
               flex: 1 1 auto;
            }
            .player-controls {
               order: 3;
               width: 100%;
               max-width: 100%;
            }
            .player-volume {
               order: 2;
               min-width: auto;
               flex: 0 0 auto;
            }
            .player-cover-wrapper {
               width: 56px;
               height: 56px;
            }
            .control-buttons {
               gap: 16px;
            }
            .play-pause-btn {
               width: 44px;
               height: 44px;
            }
            .control-btn {
               width: 32px;
               height: 32px;
            }
         }
         @media (max-width: 480px) {
            .player-info {
               flex: 1 1 100%;
            }
            .player-controls {
               flex: 1 1 100%;
            }
            .player-volume {
               flex: 1 1 100%;
            }
         }
         /* Add padding to content when player is visible */
         .layout__sidenav__content {
            transition: padding-bottom 0.3s ease;
         }
         .layout__sidenav__content.player-active {
            padding-bottom: 100px;
         }
      </style>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/gh/freeps2/a7rarpress@main/swiper-bundle.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.3.5/jquery.fancybox.js"></script>
      <script src="{{ asset('frontend/js/scripts.js') }}"></script>

      <!-- Toast Notification System -->
      <script>
         // Toast Notification Function
         function showToast(message, type = 'info', duration = 3000) {
            // Create toast container if it doesn't exist
            let toastContainer = document.getElementById('toastContainer');
            if (!toastContainer) {
               toastContainer = document.createElement('div');
               toastContainer.id = 'toastContainer';
               toastContainer.className = 'toast-container';
               document.body.appendChild(toastContainer);
            }

            // Create toast element
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;

            // Icons for different types
            const icons = {
               success: '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 18.3333C14.6024 18.3333 18.3333 14.6024 18.3333 10C18.3333 5.39763 14.6024 1.66667 10 1.66667C5.39763 1.66667 1.66667 5.39763 1.66667 10C1.66667 14.6024 5.39763 18.3333 10 18.3333Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M7.5 10L9.16667 11.6667L12.5 8.33334" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
               error: '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 18.3333C14.6024 18.3333 18.3333 14.6024 18.3333 10C18.3333 5.39763 14.6024 1.66667 10 1.66667C5.39763 1.66667 1.66667 5.39763 1.66667 10C1.66667 14.6024 5.39763 18.3333 10 18.3333Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.5 7.5L7.5 12.5M7.5 7.5L12.5 12.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
               info: '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 18.3333C14.6024 18.3333 18.3333 14.6024 18.3333 10C18.3333 5.39763 14.6024 1.66667 10 1.66667C5.39763 1.66667 1.66667 5.39763 1.66667 10C1.66667 14.6024 5.39763 18.3333 10 18.3333Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 13.3333V10M10 6.66667H10.0083" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
               warning: '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 6.66667V10M10 13.3333H10.0083M18.3333 10C18.3333 14.6024 14.6024 18.3333 10 18.3333C5.39763 18.3333 1.66667 14.6024 1.66667 10C1.66667 5.39763 5.39763 1.66667 10 1.66667C14.6024 1.66667 18.3333 5.39763 18.3333 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>'
            };

            toast.innerHTML = `
               <div class="toast-icon">${icons[type] || icons.info}</div>
               <div class="toast-message">${message}</div>
               <div class="toast-close" onclick="this.parentElement.remove()">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M12 4L4 12M4 4L12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
               </div>
            `;

            // Add to container
            toastContainer.appendChild(toast);

            // Auto remove after duration
            setTimeout(() => {
               toast.classList.add('hiding');
               setTimeout(() => {
                  if (toast.parentElement) {
                     toast.remove();
                  }
               }, 300);
            }, duration);

            return toast;
         }
      </script>
      <script>
         // Check for token on page load - redirect to login if not found
         (function() {
            const token = localStorage.getItem('auth_token');
            const currentPath = window.location.pathname;
            const loginPath = '{{ route("login") }}';
            const registerPath = '{{ route("register") }}';

            // Allow access to login and register pages without token (artist pages use /artist/* and their own layout)
            if (currentPath === loginPath || currentPath === registerPath || currentPath.startsWith('/login') || currentPath.startsWith('/register')) {
               return; // Allow access to login/register pages
            }

            // If no token and not on login/register page, redirect to login
            if (!token) {
               window.location.href = loginPath;
               return;
            }
         })();

         // Logout functionality
         document.addEventListener('DOMContentLoaded', function() {
            const logoutBtn = document.getElementById('logoutBtn');
            if (logoutBtn) {
               logoutBtn.addEventListener('click', function(e) {
                  e.preventDefault();

                  const token = localStorage.getItem('auth_token');

                  if (!token) {
                     window.location.href = '{{ route("login") }}';
                     return;
                  }

                  logoutBtn.textContent = 'Logging out...';

                  fetch('/api/logout', {
                     method: 'POST',
                     headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                     }
                  })
                  .then(response => response.json())
                  .then(data => {
                     localStorage.removeItem('auth_token');
                     localStorage.removeItem('login_otp');
                     localStorage.removeItem('login_email');
                     window.location.href = '{{ route("login") }}';
                  })
                  .catch(error => {
                     localStorage.removeItem('auth_token');
                     localStorage.removeItem('login_otp');
                     localStorage.removeItem('login_email');
                     window.location.href = '{{ route("login") }}';
                  });
               });
            }
         });

         // Music Player JavaScript
         (function() {
            const audio = document.getElementById('audio');
            const player = document.getElementById('audio-player');
            const playPauseBtn = document.getElementById('play-pause-btn');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const progressBar = document.getElementById('progress-bar');
            const volumeBar = document.getElementById('volume-bar');
            const currentTimeEl = document.getElementById('current-time');
            const durationEl = document.getElementById('duration');
            let currentSong = null;
            let playlist = []; // Array to store playlist queue
            let currentIndex = -1; // Current song index in playlist

            // Function to set playlist (useful when playing from album)
            window.setPlaylist = function(songs) {
               if (Array.isArray(songs) && songs.length > 0) {
                  playlist = songs.map(song => ({
                     id: String(song.id),
                     title: song.title || 'Unknown',
                     artist: (typeof song.artist === 'string') ? song.artist : (song.artist ? (song.artist.artist_name || song.artist.name || 'Unknown') : 'Unknown'),
                     cover: song.cover_image || song.cover || '{{ asset("frontend/assets/images/Rectangle-2.webp") }}'
                  }));

                  // Update currentIndex if a song is currently playing
                  if (currentSong && currentSong.id) {
                     const songIndex = playlist.findIndex(s => String(s.id) === String(currentSong.id));
                     if (songIndex !== -1) {
                        currentIndex = songIndex;
                        console.log('Updated currentIndex to match playing song:', currentIndex);
                     }
                  }

                  console.log('Playlist set:', {
                     playlistLength: playlist.length,
                     currentIndex: currentIndex,
                     playlist: playlist
                  });
               }
            };

            function formatTime(seconds) {
               if (!seconds || isNaN(seconds)) return '0:00';
               const mins = Math.floor(seconds / 60);
               const secs = Math.floor(seconds % 60);
               return `${mins}:${secs.toString().padStart(2, '0')}`;
            }

            // Play function - fetches song file_path and plays directly
            async function playSong(songId, title, artist, cover) {
               console.log('playSong called with:', { songId, title, artist, cover });

               // Validate audio element exists
               if (!audio) {
                  console.error('Audio element not found');
                  return;
               }

               if (!playPauseBtn) {
                  console.error('Play pause button not found');
                  return;
               }

               const songIdStr = String(songId);
               currentSong = { id: songIdStr, title, artist, cover };

               // Add to playlist if not already there (compare as strings)
               const songIndex = playlist.findIndex(s => String(s.id) === songIdStr);
               if (songIndex === -1) {
                  playlist.push(currentSong);
                  currentIndex = playlist.length - 1;
               } else {
                  currentIndex = songIndex;
               }

               console.log('Current playlist state:', {
                  playlistLength: playlist.length,
                  currentIndex: currentIndex,
                  currentSong: currentSong,
                  nextSongAvailable: currentIndex < playlist.length - 1,
                  nextSong: currentIndex < playlist.length - 1 ? playlist[currentIndex + 1] : null
               });

               // Show loading state
               playPauseBtn.disabled = true;
               const playIcon = playPauseBtn.querySelector('.play-icon');
               const pauseIcon = playPauseBtn.querySelector('.pause-icon');
               if (playIcon) {
                  playIcon.style.display = 'none';
                  playIcon.style.opacity = '0';
               }
               if (pauseIcon) {
                  pauseIcon.style.display = 'none';
                  pauseIcon.style.opacity = '0';
               }
               // Add loading indicator without breaking SVG structure
               let loadingSpan = playPauseBtn.querySelector('.loading-indicator');
               if (!loadingSpan) {
                  loadingSpan = document.createElement('span');
                  loadingSpan.className = 'loading-indicator';
                  loadingSpan.style.cssText = 'position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 14px; z-index: 10;';
                  loadingSpan.textContent = '⏳';
                  playPauseBtn.appendChild(loadingSpan);
               } else {
                  loadingSpan.style.display = 'block';
               }

               try {
                  // Get auth token if available
                  const token = localStorage.getItem('auth_token');
                  const headers = {
                     'Accept': 'application/json',
                     'Content-Type': 'application/json',
                     'X-Requested-With': 'XMLHttpRequest',
                  };

                  if (token) {
                     headers['Authorization'] = 'Bearer ' + token;
                  }

                  // Check with record-play API first – only play if allowed (subscription limit, access, etc.)
                  const recordPlayRes = await fetch(`/api/songs/${songId}/record-play`, {
                     method: 'POST',
                     credentials: 'same-origin',
                     headers: headers,
                  });

                  const recordPlayData = await recordPlayRes.json().catch(() => ({}));

                  if (!recordPlayRes.ok || !recordPlayData.success) {
                     const apiStatus = recordPlayData.status || '';
                     const apiData = recordPlayData.data || {};

                     // Show popup for limit reached
                     if (apiStatus === 'listen_limit_exceeded') {
                        const limitUsed = apiData.listens_used || 0;
                        const limitMax = apiData.songs_limit || 0;
                        const planName = apiData.plan_name || 'Free';
                        const isExpired = apiData.subscription_expired || false;
                        const expiredPlan = apiData.expired_plan || {};
                        const progress = limitMax > 0 ? Math.min(100, Math.round((limitUsed / limitMax) * 100)) : 100;

                        const countEl = document.getElementById('limitPopupCount');
                        const progressEl = document.getElementById('limitPopupProgress');
                        const planEl = document.getElementById('limitPopupPlanName');
                        const descEl = document.getElementById('limitPopupDesc');

                        if (countEl) countEl.textContent = limitUsed + ' / ' + limitMax;
                        if (progressEl) progressEl.style.width = progress + '%';
                        if (planEl) planEl.textContent = planName;

                        if (isExpired) {
                           if (descEl) descEl.textContent = "You've used all " + limitMax + " songs from your expired " + planName + " plan. Renew or upgrade to keep listening.";
                        } else {
                           if (descEl) descEl.textContent = "You've used all " + limitMax + " songs for this month on your " + planName + " plan. Upgrade to keep listening.";
                        }

                        const limitModal = new bootstrap.Modal(document.getElementById('songLimitModal'));
                        limitModal.show();
                     }
                     // Fallback toast for other errors (401, 404, etc.)
                     else {
                        const msg = recordPlayData.message || (recordPlayRes.status === 401 ? 'Please log in to play.' : 'You cannot play this song.');
                        if (typeof showToast === 'function') {
                           showToast(msg, 'error');
                        } else {
                           console.warn('Record play denied:', msg);
                        }
                     }

                     updatePlayPauseIcon();
                     playPauseBtn.disabled = false;
                     if (loadingSpan) loadingSpan.style.display = 'none';
                     if (playIcon) { playIcon.style.display = ''; playIcon.style.opacity = '1'; }
                     if (pauseIcon) { pauseIcon.style.display = 'none'; pauseIcon.style.opacity = '0'; }
                     return;
                  }

                  // If play succeeded but subscription is expired, show renewal reminder (once per session)
                  if (recordPlayData.data && recordPlayData.data.subscription_expired) {
                     if (!window._expiredPopupShown) {
                        window._expiredPopupShown = true;
                        const ep = recordPlayData.data.expired_plan || {};
                        const planEl = document.getElementById('expiredPopupPlanName');
                        const descEl = document.getElementById('expiredPopupDesc');
                        const dateEl = document.getElementById('expiredPopupDate');

                        if (planEl) planEl.textContent = ep.plan_name || '—';
                        if (descEl) descEl.textContent = 'Your ' + (ep.plan_name || '') + ' plan has ended. Renew to avoid losing access when your limit runs out.';
                        if (dateEl) {
                           try {
                              const d = new Date(ep.expired_at);
                              dateEl.textContent = d.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
                           } catch(e) {
                              dateEl.textContent = ep.expired_at || '—';
                           }
                        }

                        // Show after a short delay so it doesn't block song start
                        setTimeout(() => {
                           const expiredModal = new bootstrap.Modal(document.getElementById('subExpiredModal'));
                           expiredModal.show();
                        }, 1500);
                     }
                  }

                  // Fetch song details to get file_path
                  const response = await fetch(`/api/songs/details/${songId}`, {
                     method: 'GET',
                     credentials: 'same-origin',
                     headers: headers,
                  });

                  if (!response.ok) {
                     console.error('Failed to fetch song details:', response.status);
                     updatePlayPauseIcon();
                     playPauseBtn.disabled = false;
                     return;
                  }

                  // Parse JSON response
                  const data = await response.json();

                  if (!data.success || !data.data || !data.data.song) {
                     console.error('Invalid response structure:', data);
                     updatePlayPauseIcon();
                     playPauseBtn.disabled = false;
                     return;
                  }

                  // Get file_path from song data
                  const songData = data.data.song;
                  const filePath = songData.file_path;

                  if (!filePath) {
                     console.error('No file_path in song data:', songData);
                     updatePlayPauseIcon();
                     playPauseBtn.disabled = false;
                     return;
                  }

                  console.log('Playing song from file_path:', filePath);

                  // Update player UI
                  const playerTitle = document.getElementById('player-title');
                  const playerArtist = document.getElementById('player-artist');
                  const playerCover = document.getElementById('player-cover');

                  if (playerTitle) playerTitle.textContent = title;
                  if (playerArtist) playerArtist.textContent = artist;
                  if (playerCover) playerCover.src = cover || '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';

                  if (player) player.style.display = 'block';
                  const contentArea = document.querySelector('.layout__sidenav__content');
                  if (contentArea) contentArea.classList.add('player-active');

                  // Set audio source directly from file_path
                  audio.setAttribute('data-song-id', songId);
                  audio.src = filePath;

                  // Remove any existing canplay listeners to avoid duplicates
                  const canplayHandler = function() {
                     console.log('Audio can play, attempting to play');
                     audio.removeEventListener('canplay', canplayHandler);
                     audio.play().then(() => {
                        console.log('Audio playing successfully');
                        updatePlayPauseIcon();
                        playPauseBtn.disabled = false;
                     }).catch(err => {
                        console.error('Play error:', err);
                        updatePlayPauseIcon();
                        playPauseBtn.disabled = false;
                     });
                  };

                  // Wait for audio to be ready before playing
                  audio.addEventListener('canplay', canplayHandler, { once: true });

                  // Load and try to play immediately
                  audio.load();

                  // Check if audio is already ready
                  if (audio.readyState >= 2) { // HAVE_CURRENT_DATA or higher
                     console.log('Audio already ready, playing immediately');
                     audio.play().then(() => {
                        console.log('Audio playing successfully (immediate)');
                        updatePlayPauseIcon();
                        playPauseBtn.disabled = false;
                     }).catch(err => {
                        console.log('Immediate play failed, waiting for canplay event:', err);
                        updatePlayPauseIcon();
                        // Will be handled by canplay event listener
                     });
                  } else {
                     // If not ready, ensure icons are restored after loading
                     setTimeout(() => {
                        updatePlayPauseIcon();
                     }, 100);
                  }

                  // Prevent right-click context menu on audio element (only add once)
                  if (!audio.hasAttribute('data-context-menu-prevented')) {
                     audio.setAttribute('data-context-menu-prevented', 'true');
                     audio.addEventListener('contextmenu', function(e) {
                        e.preventDefault();
                        return false;
                     });

                     // Prevent drag and drop
                     audio.addEventListener('dragstart', function(e) {
                        e.preventDefault();
                        return false;
                     });
                  }

                  // Handle audio playback errors
                  audio.onerror = function() {
                     console.error('Audio playback error:', audio.error);
                     console.error('Audio src:', audio.src);
                     if (audio.error) {
                        let errorMsg = 'Error playing song. ';
                        switch(audio.error.code) {
                           case 1: errorMsg += 'Media aborted.'; break;
                           case 2: errorMsg += 'Network error.'; break;
                           case 3: errorMsg += 'Decode error.'; break;
                           case 4: errorMsg += 'Source not supported.'; break;
                           default: errorMsg += 'Unknown error.';
                        }
                        // Silently log error, don't show alert
                        console.error(errorMsg);
                        updatePlayPauseIcon();
                     }
                  };

                  updatePlayPauseIcon();
               } catch (error) {
                  console.error('Error playing audio:', error);
                  console.error('Error details:', {
                     message: error.message,
                     stack: error.stack
                  });
                  // Silently log error, don't show alert
                  console.error('Error playing song: ' + (error.message || 'Please try again.'));
                  updatePlayPauseIcon();
               } finally {
                  playPauseBtn.disabled = false;
               }
            }

            // Update play/pause button icon
            function updatePlayPauseIcon() {
               if (!playPauseBtn) return;

               // Re-query icons in case they were recreated
               let playIcon = playPauseBtn.querySelector('.play-icon');
               let pauseIcon = playPauseBtn.querySelector('.pause-icon');

               // If icons don't exist, recreate them
               if (!playIcon || !pauseIcon) {
                  playPauseBtn.innerHTML = `
                     <svg class="play-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <polygon points="5 3 19 12 5 21 5 3"></polygon>
                     </svg>
                     <svg class="pause-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="display: none;">
                        <rect x="6" y="4" width="4" height="16"></rect>
                        <rect x="14" y="4" width="4" height="16"></rect>
                     </svg>
                  `;
                  playIcon = playPauseBtn.querySelector('.play-icon');
                  pauseIcon = playPauseBtn.querySelector('.pause-icon');
               }

               const loadingSpan = playPauseBtn.querySelector('.loading-indicator');

               // Hide loading indicator
               if (loadingSpan) {
                  loadingSpan.style.display = 'none';
               }

               if (audio && !audio.paused) {
                  playPauseBtn.classList.add('playing');
                  if (playIcon) {
                     playIcon.style.display = 'none';
                     playIcon.style.opacity = '0';
                  }
                  if (pauseIcon) {
                     pauseIcon.style.display = 'block';
                     pauseIcon.style.opacity = '1';
                  }
               } else {
                  playPauseBtn.classList.remove('playing');
                  if (playIcon) {
                     playIcon.style.display = 'block';
                     playIcon.style.opacity = '1';
                  }
                  if (pauseIcon) {
                     pauseIcon.style.display = 'none';
                     pauseIcon.style.opacity = '0';
                  }
               }
            }

            // Initialize play/pause button state
            updatePlayPauseIcon();

            playPauseBtn.addEventListener('click', () => {
               if (audio.paused) {
                  audio.play();
               } else {
                  audio.pause();
               }
               updatePlayPauseIcon();
            });

            // Sync global play-pause button when audio is played/paused from anywhere
            audio.addEventListener('play', () => {
               updatePlayPauseIcon();
            });
            audio.addEventListener('pause', () => {
               updatePlayPauseIcon();
            });

            // Volume mute button
            const volumeBtn = document.getElementById('volume-btn');
            if (volumeBtn) {
               volumeBtn.addEventListener('click', () => {
                  if (audio.volume > 0) {
                     audio.dataset.previousVolume = audio.volume;
                     audio.volume = 0;
                     volumeBar.value = 0;
                     volumeBtn.classList.add('muted');
                  } else {
                     const previousVolume = parseFloat(audio.dataset.previousVolume || 0.5);
                     audio.volume = previousVolume;
                     volumeBar.value = previousVolume * 100;
                     volumeBtn.classList.remove('muted');
                  }
               });
            }

            // Update volume button state
            if (volumeBar && volumeBtn) {
               volumeBar.addEventListener('input', (e) => {
                  const volume = e.target.value / 100;
                  audio.volume = volume;
                  if (volume > 0) {
                     volumeBtn.classList.remove('muted');
                     audio.dataset.previousVolume = volume;
                  } else {
                     volumeBtn.classList.add('muted');
                  }
               });
            }

            // Update progress bar visual
            audio.addEventListener('timeupdate', () => {
               if (audio.duration && !isSeeking) {
                  const progress = (audio.currentTime / audio.duration) * 100;
                  progressBar.value = progress || 0;
                  progressBar.style.setProperty('--progress', progress + '%');
                  currentTimeEl.textContent = formatTime(audio.currentTime);
               }
            });

            // Track if user is dragging the progress bar
            let isSeeking = false;

            audio.addEventListener('loadedmetadata', () => {
               if (audio.duration && !isNaN(audio.duration) && isFinite(audio.duration)) {
                  durationEl.textContent = formatTime(audio.duration);
                  progressBar.max = 100;

                  // Update duration in any visible tables if the current song is displayed
                  const currentSongId = audio.dataset.songId;
                  if (currentSongId) {
                     // Find all duration cells for this song directly
                     const durationCells = document.querySelectorAll(`.song-duration-cell[data-song-id="${currentSongId}"]`);
                     durationCells.forEach(cell => {
                        // Only update if duration is missing or shows 0:00
                        if (!cell.dataset.durationSet || cell.textContent.trim() === '0:00' || !cell.textContent.trim()) {
                           const formattedDuration = formatTime(audio.duration);
                           cell.textContent = formattedDuration;
                           cell.dataset.durationSet = 'true';
                           console.log('Updated duration for song', currentSongId, 'to', formattedDuration);
                        }
                     });
                  }
               }
            });


            // Seek helper — sets audio.currentTime safely
            function seekTo(progress) {
               const dur = audio.duration;
               if (!dur || isNaN(dur) || !isFinite(dur)) return;
               const seekTime = (progress / 100) * dur;
               if (isNaN(seekTime) || seekTime < 0) return;
               const clamped = Math.min(seekTime, dur);
               try { audio.currentTime = clamped; } catch(e) { /* ignore */ }
               progressBar.style.setProperty('--progress', progress + '%');
               currentTimeEl.textContent = formatTime(clamped);
            }

            // Mouse: start drag
            progressBar.addEventListener('mousedown', () => { isSeeking = true; });

            // Fires continuously while the slider value changes (drag or click)
            progressBar.addEventListener('input', (e) => {
               const progress = parseFloat(e.target.value);
               progressBar.style.setProperty('--progress', progress + '%');
               if (audio.duration) {
                  currentTimeEl.textContent = formatTime((progress / 100) * audio.duration);
               }
            });

            // Fires when the user releases — commit the seek
            progressBar.addEventListener('change', (e) => {
               seekTo(parseFloat(e.target.value));
               isSeeking = false;
            });

            progressBar.addEventListener('mouseup', () => { isSeeking = false; });

            // Touch events for mobile
            progressBar.addEventListener('touchstart', () => { isSeeking = true; });

            progressBar.addEventListener('touchmove', (e) => {
               if (!isSeeking || !audio.duration) return;
               const rect = progressBar.getBoundingClientRect();
               const touch = e.touches[0];
               const pct = Math.max(0, Math.min(100, ((touch.clientX - rect.left) / rect.width) * 100));
               progressBar.value = pct;
               progressBar.style.setProperty('--progress', pct + '%');
               currentTimeEl.textContent = formatTime((pct / 100) * audio.duration);
            });

            progressBar.addEventListener('touchend', () => {
               if (isSeeking) {
                  seekTo(parseFloat(progressBar.value));
               }
               isSeeking = false;
            });

            // Next button functionality
            nextBtn.addEventListener('click', async () => {
               if (playlist.length > 0 && currentIndex < playlist.length - 1) {
                  currentIndex++;
                  const nextSong = playlist[currentIndex];
                  await playSong(nextSong.id, nextSong.title, nextSong.artist, nextSong.cover);
               }
            });

            // Previous button functionality
            prevBtn.addEventListener('click', async () => {
               if (playlist.length > 0 && currentIndex > 0) {
                  currentIndex--;
                  const prevSong = playlist[currentIndex];
                  await playSong(prevSong.id, prevSong.title, prevSong.artist, prevSong.cover);
               } else if (playlist.length > 0 && currentIndex === 0) {
                  // If at first song, restart it
                  audio.currentTime = 0;
                  if (audio.paused) {
                     audio.play();
                     updatePlayPauseIcon();
                  }
               }
            });

            // Auto-play next song when current ends
            audio.addEventListener('ended', async () => {
               console.log('Song ended, checking for next song...', {
                  playlistLength: playlist.length,
                  currentIndex: currentIndex
               });

               updatePlayPauseIcon();
               progressBar.value = 0;
               progressBar.style.setProperty('--progress', '0%');
               currentTimeEl.textContent = '0:00';

               // Auto-play next song if available
               if (playlist.length > 0 && currentIndex >= 0 && currentIndex < playlist.length - 1) {
                  currentIndex++;
                  const nextSong = playlist[currentIndex];
                  if (nextSong && nextSong.id) {
                     console.log('Auto-playing next song:', nextSong);
                     try {
                        await playSong(nextSong.id, nextSong.title, nextSong.artist, nextSong.cover);
                     } catch (error) {
                        console.error('Error auto-playing next song:', error);
                     }
                  } else {
                     console.error('Invalid next song data:', nextSong);
                  }
               } else {
                  console.log('No more songs in playlist', {
                     playlistLength: playlist.length,
                     currentIndex: currentIndex,
                     hasNext: currentIndex < playlist.length - 1
                  });
               }
            });

            volumeBar.addEventListener('input', (e) => {
               audio.volume = e.target.value / 100;
            });

            // Set initial volume
            audio.volume = 0.5;

            // Make playSong function globally available
            window.playSong = playSong;
         })();

         // Create Playlist Modal Scripts
         (function() {
            // Image preview functionality
            const imageBox = document.querySelector('#createPlaylistModal .image-box');
            const fileInput = document.getElementById('playlistCoverImage');
            const previewImg = imageBox ? imageBox.querySelector('img[src=""]') : null;

            if (imageBox && fileInput) {
               imageBox.addEventListener('click', function(event) {
                  fileInput.click();
               });

               fileInput.addEventListener('change', function(e) {
                  if (this.files && this.files[0]) {
                     const reader = new FileReader();
                     reader.onload = function(e) {
                        if (previewImg) {
                           previewImg.src = e.target.result;
                           previewImg.style.display = 'block';
                           previewImg.parentElement.querySelector('p').style.display = 'none';
                           previewImg.parentElement.querySelector('.icon__box').style.display = 'none';
                        }
                     };
                     reader.readAsDataURL(this.files[0]);
                  }
               });
            }

            // Form submission
            const createPlaylistForm = document.getElementById('createPlaylistForm');
            if (createPlaylistForm) {
               createPlaylistForm.addEventListener('submit', async function(e) {
                  e.preventDefault();

                  const token = localStorage.getItem('auth_token');
                  if (!token) {
                     showToast('Please login to create a playlist.', 'warning');
                     return;
                  }

                  const formData = new FormData(this);
                  const submitBtn = this.querySelector('button[type="submit"]');
                  const originalBtnText = submitBtn.textContent;

                  submitBtn.disabled = true;
                  submitBtn.textContent = 'Creating...';

                  try {
                     const response = await fetch('/api/playlists', {
                        method: 'POST',
                        headers: {
                           'Authorization': 'Bearer ' + token,
                           'Accept': 'application/json'
                        },
                        body: formData
                     });

                     const data = await response.json();

                     if (data.success) {
                        // Close modal
                        const modalElement = document.getElementById('createPlaylistModal');
                        if (modalElement) {
                           const modal = bootstrap.Modal.getInstance(modalElement);
                           if (modal) {
                              modal.hide();
                           } else {
                              // If no instance exists, create one and hide it
                              const bsModal = new bootstrap.Modal(modalElement);
                              bsModal.hide();
                           }
                        }

                        // Reset form
                        createPlaylistForm.reset();
                        if (previewImg) {
                           previewImg.src = '';
                           previewImg.style.display = 'none';
                           previewImg.parentElement.querySelector('p').style.display = 'block';
                           previewImg.parentElement.querySelector('.icon__box').style.display = 'block';
                        }

                        // Show success message
                        showToast('Playlist created successfully!', 'success');

                        // Reload page if on playlists page, otherwise redirect
                        if (window.location.pathname.includes('/playlists')) {
                           window.location.reload();
                        } else {
                           window.location.href = '/playlists';
                        }
                     } else {
                        throw new Error(data.message || 'Failed to create playlist');
                     }
                  } catch (error) {
                     console.error('Error creating playlist:', error);
                     showToast(error.message || 'An error occurred. Please try again.', 'error');
                  } finally {
                     submitBtn.disabled = false;
                     submitBtn.textContent = originalBtnText;
                  }
               });
            }
         })();

         // Add to Playlist Modal Functionality
         (function() {
            let currentSongId = null;
            const addToPlaylistModal = document.getElementById('addToPlaylistModal');
            const playlistListContainer = document.getElementById('playlistListContainer');
            const playlistListEmpty = document.getElementById('playlistListEmpty');

            // Handle click on add-to-playlist-btn
            document.addEventListener('click', function(e) {
               // Check if click is on the button or any child element
               const addToPlaylistBtn = e.target.closest('.add-to-playlist-btn');
               if (addToPlaylistBtn) {
                  e.preventDefault();
                  e.stopPropagation();
                  currentSongId = addToPlaylistBtn.getAttribute('data-song-id');
                  console.log('Add to playlist clicked, song ID:', currentSongId);
                  if (currentSongId) {
                     openAddToPlaylistModal();
                  } else {
                     console.warn('Add to playlist button clicked but no song ID found');
                     showToast('Song ID not found. Please try again.', 'error');
                  }
               }
            });

            // Open modal and load playlists
            async function openAddToPlaylistModal() {
               const token = localStorage.getItem('auth_token');

               if (!token) {
                  showToast('Please log in to add songs to playlists.', 'warning');
                  return;
               }

               // Open modal first
               const modalElement = document.getElementById('addToPlaylistModal');
               if (!modalElement) {
                  console.error('Add to Playlist modal not found');
                  return;
               }

               // Clear container
               playlistListContainer.innerHTML = '';
               playlistListContainer.style.display = 'block';
               playlistListEmpty.style.display = 'none';

               // Open modal
               let modal = bootstrap.Modal.getInstance(modalElement);
               if (!modal) {
                  modal = new bootstrap.Modal(modalElement);
               }
               modal.show();

               // Fetch playlists
               try {
                  const response = await fetch('/api/my-playlists', {
                     headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                     }
                  });

                  if (!response.ok) {
                     if (response.status === 401) {
                        showToast('Please log in to add songs to playlists.', 'warning');
                        const modalElement = document.getElementById('addToPlaylistModal');
                        if (modalElement) {
                           const modal = bootstrap.Modal.getInstance(modalElement);
                           if (modal) modal.hide();
                        }
                        return;
                     }
                     throw new Error(`HTTP error! status: ${response.status}`);
                  }

                  const result = await response.json();
                  console.log('Playlists API response:', result);

                  // Handle response format: { success: true, data: { playlists: [...], saved_playlists: [...] } }
                  let playlists = [];
                  if (result.success && result.data) {
                     // Combine user's playlists and saved playlists
                     const userPlaylists = Array.isArray(result.data.playlists) ? result.data.playlists : [];
                     const savedPlaylists = Array.isArray(result.data.saved_playlists) ? result.data.saved_playlists : [];
                     playlists = [...userPlaylists, ...savedPlaylists];
                  } else if (Array.isArray(result.data)) {
                     playlists = result.data;
                  } else if (Array.isArray(result)) {
                     playlists = result;
                  }

                  console.log('Extracted playlists:', playlists);

                  if (!playlists || playlists.length === 0) {
                     playlistListContainer.style.display = 'none';
                     playlistListEmpty.style.display = 'block';
                     return;
                  }

                  // Render playlists
                  renderPlaylists(playlists);
               } catch (error) {
                  console.error('Error fetching playlists:', error);
                  console.error('Error details:', {
                     message: error.message,
                     stack: error.stack
                  });
                  playlistListContainer.innerHTML = '<p style="text-align: center; color: #999; padding: 2rem;">Error loading playlists. Please try again.</p>';
               }
            }

            // Render playlists in modal
            function renderPlaylists(playlists) {
               const fallbackImage = '{{ asset("frontend/assets/images/Rectangle-2.webp") }}';

               playlistListContainer.innerHTML = playlists.map(playlist => {
                  const playlistImage = playlist.cover_image
                     ? (playlist.cover_image.startsWith('http') ? playlist.cover_image : '{{ asset("storage") }}/' + playlist.cover_image)
                     : fallbackImage;

                  const songCount = playlist.songs_count || playlist.songs?.length || 0;

                  return `
                     <div class="playlist-item" data-playlist-id="${playlist.id}" style="display: flex; align-items: center; gap: 16px; padding: 12px; border-radius: 8px; cursor: pointer; margin-bottom: 8px; transition: background-color 0.2s;"
                          onmouseover="this.style.backgroundColor='#2a2a2a'"
                          onmouseout="this.style.backgroundColor='transparent'">
                        <div class="playlist-item-image" style="width: 60px; height: 60px; border-radius: 4px; overflow: hidden; flex-shrink: 0;">
                           <img src="${playlistImage}" alt="${playlist.name || 'Playlist'}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='${fallbackImage}'">
                        </div>
                        <div class="playlist-item-info" style="flex: 1;">
                           <h4 style="margin: 0; font-size: 16px; color: #fff; margin-bottom: 4px;">${playlist.name || 'Unnamed Playlist'}</h4>
                           <p style="margin: 0; font-size: 14px; color: #999;">${songCount} ${songCount === 1 ? 'song' : 'songs'}</p>
                        </div>
                     </div>
                  `;
               }).join('');

               // Add click handlers
               playlistListContainer.querySelectorAll('.playlist-item').forEach(item => {
                  item.addEventListener('click', function() {
                     const playlistId = this.getAttribute('data-playlist-id');
                     addSongToPlaylist(playlistId);
                  });
               });
            }

            // Add song to playlist
            async function addSongToPlaylist(playlistId) {
               if (!currentSongId) return;

               const token = localStorage.getItem('auth_token');
               if (!token) {
                  showToast('Please log in to add songs to playlists.', 'warning');
                  return;
               }

               try {
                  const response = await fetch(`/api/playlists/${playlistId}/toggle-song`, {
                     method: 'POST',
                     headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                     },
                     body: JSON.stringify({
                        song_id: currentSongId
                     })
                  });

                  const data = await response.json();

                  if (response.ok && data.success) {
                     // Close modal
                     const modalElement = document.getElementById('addToPlaylistModal');
                     if (modalElement) {
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) modal.hide();
                     }

                     // Show success message
                     showToast(data.message || 'Song added to playlist successfully!', 'success');
                  } else {
                     throw new Error(data.message || 'Failed to add song to playlist');
                  }
               } catch (error) {
                  console.error('Error adding song to playlist:', error);
                  showToast(error.message || 'An error occurred. Please try again.', 'error');
               }
            }
         })();
      </script>
      @stack('scripts')
   </body>
</html>
