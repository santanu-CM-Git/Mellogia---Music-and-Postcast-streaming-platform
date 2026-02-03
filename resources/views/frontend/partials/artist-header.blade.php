<nav class="navbar navbar-expand navbar__top">
   <div class="container-fluid container__fluid">
      <a class="navbar-brand navbar__brand" href="{{ url('/') }}"><img src="{{ asset('frontend/assets/images/logo.png') }}" alt="Mellogia"></a>
      <button class="btn btn-link btn__link" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
      <div class="ms-auto d-flex align-items-center gap-3">
         @auth
         <a href="#" id="logoutBtn" class="btn__wrap trans__bg__btn">Logout</a>
         @else
         <a href="{{ route('login') }}" class="btn__wrap trans__bg__btn">Log in</a>
         @endauth
      </div>
   </div>
</nav>
