<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <meta name="description" content="" />
      <meta name="author" content="" />
      <title>@yield('title', 'Mellogia | Artist')</title>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/freeps2/a7rarpress@main/swiper-bundle.min.css">
      <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/fonts.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/custom-style.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/core.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/layout.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet" />
      @stack('styles')
   </head>
   <body>
      @include('frontend.partials.artist-header')

      <div id="layoutSidenav" class="layout__sidenav">
         @include('frontend.partials.artist-sidebar')

         <div id="layoutSidenav_content" class="layout__sidenav__content">
            <div class="container-fluid container__fluid">
               @yield('content')
            </div>

            @include('frontend.partials.footer')
         </div>
      </div>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/gh/freeps2/a7rarpress@main/swiper-bundle.min.js"></script>
      <script src="{{ asset('frontend/js/scripts.js') }}"></script>

      {{-- Artist pages: no auth redirect - allow guests to view /artist/* --}}
      <script>
         (function() {
            // Artist area uses its own layout; no token check / redirect to login here.
            // Sidebar toggle (if scripts.js doesn't handle it for this layout)
            const sidebarToggle = document.getElementById('sidebarToggle');
            if (sidebarToggle) {
               sidebarToggle.addEventListener('click', function(e) {
                  e.preventDefault();
                  document.body.classList.toggle('sb-sidenav-toggled');
               });
            }
         })();

         @auth
         // Logout for artist header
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
                  .then(function(r) { return r.json(); })
                  .then(function() {
                     localStorage.removeItem('auth_token');
                     localStorage.removeItem('login_otp');
                     localStorage.removeItem('login_email');
                     window.location.href = '{{ route("login") }}';
                  })
                  .catch(function() {
                     localStorage.removeItem('auth_token');
                     localStorage.removeItem('login_otp');
                     localStorage.removeItem('login_email');
                     window.location.href = '{{ route("login") }}';
                  });
               });
            }
         });
         @endauth
      </script>
      <!-- Toast Notification System -->
      <style>
         .mg-toast-container { position: fixed; top: 20px; right: 20px; z-index: 99999; display: flex; flex-direction: column; gap: 12px; }
         .mg-toast { min-width: 300px; max-width: 400px; padding: 16px 20px; border-radius: 8px; display: flex !important; align-items: center; gap: 12px; animation: mgSlideIn 0.3s ease-out; font-size: 14px; line-height: 1.5; box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
         .mg-toast.success { background-color: #10b981; color: #fff; }
         .mg-toast.error { background-color: #ef4444; color: #fff; }
         .mg-toast.info { background-color: #3b82f6; color: #fff; }
         .mg-toast.warning { background-color: #f59e0b; color: #fff; }
         .mg-toast-message { flex: 1; }
         .mg-toast-close { flex-shrink: 0; cursor: pointer; opacity: 0.7; display: flex; align-items: center; }
         .mg-toast-close:hover { opacity: 1; }
         @keyframes mgSlideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
         @keyframes mgSlideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }
         .mg-toast.hiding { animation: mgSlideOut 0.3s ease-out forwards; }
      </style>
      <script>
         function showToast(message, type, duration) {
            type = type || 'info';
            duration = duration || 3000;
            var container = document.getElementById('mgToastContainer');
            if (!container) {
               container = document.createElement('div');
               container.id = 'mgToastContainer';
               container.className = 'mg-toast-container';
               document.body.appendChild(container);
            }
            var t = document.createElement('div');
            t.className = 'mg-toast ' + type;
            t.innerHTML = '<div class="mg-toast-message">' + message + '</div>' +
               '<div class="mg-toast-close" onclick="this.parentElement.remove()">' +
               '<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M12 4L4 12M4 4L12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></div>';
            container.appendChild(t);
            setTimeout(function() {
               t.classList.add('hiding');
               setTimeout(function() { if (t.parentElement) t.remove(); }, 300);
            }, duration);
         }
      </script>

      @stack('scripts')
   </body>
</html>
