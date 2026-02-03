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
      @stack('scripts')
   </body>
</html>
