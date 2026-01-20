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
      <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/fonts.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/custom-style.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/core.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/layout.css') }}" rel="stylesheet" />
      <link href="{{ asset('frontend/css/responsive.css') }}" rel="stylesheet" />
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

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/gh/freeps2/a7rarpress@main/swiper-bundle.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.3.5/jquery.fancybox.js"></script>
      <script src="{{ asset('frontend/js/scripts.js') }}"></script>
      <script>
         // Check for token on page load - redirect to login if not found
         (function() {
            const token = localStorage.getItem('auth_token');
            const currentPath = window.location.pathname;
            const loginPath = '{{ route("login") }}';
            const registerPath = '{{ route("register") }}';

            // Allow access to login and register pages without token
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
      </script>
      @stack('scripts')
   </body>
</html>
