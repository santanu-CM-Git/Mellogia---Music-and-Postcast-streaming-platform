<nav class="navbar navbar-expand navbar__top">
   <div class="container-fluid container__fluid">
      <a class="navbar-brand navbar__brand" href="{{ env('APP_URL') }}"><img src="{{ asset('frontend/assets/images/logo.png') }}" alt=""></a>
      <button class="btn btn-link btn__link" id="sidebarToggle" href="#!"><i class="fas fa-bars"><svg width="17" height="12" viewBox="0 0 17 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M15.8333 1.66667H0.833333C0.333333 1.66667 0 1.33333 0 0.833333C0 0.333333 0.333333 0 0.833333 0H15.8333C16.3333 0 16.6667 0.333333 16.6667 0.833333C16.6667 1.33333 16.3333 1.66667 15.8333 1.66667ZM15.8333 6.66667H0.833333C0.333333 6.66667 0 6.33333 0 5.83333C0 5.33333 0.333333 5 0.833333 5H15.8333C16.3333 5 16.6667 5.33333 16.6667 5.83333C16.6667 6.33333 16.3333 6.66667 15.8333 6.66667ZM15.8333 11.6667H0.833333C0.333333 11.6667 0 11.3333 0 10.8333C0 10.3333 0.333333 10 0.833333 10H15.8333C16.3333 10 16.6667 10.3333 16.6667 10.8333C16.6667 11.3333 16.3333 11.6667 15.8333 11.6667Z" fill="white"/>
     </svg></i></button>
      <form>
         <div class="input-group input__group search__hide">
            <button class="btn search__btn" id="btn__navbar__search" type="button">
               <i class="fas fa-search">
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M17.5 17.5L13.875 13.875M15.8333 9.16667C15.8333 12.8486 12.8486 15.8333 9.16667 15.8333C5.48477 15.8333 2.5 12.8486 2.5 9.16667C2.5 5.48477 5.48477 2.5 9.16667 2.5C12.8486 2.5 15.8333 5.48477 15.8333 9.16667Z" stroke="#B3B3B3" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
               </i>
            </button>
            <input class="form-control form__control" type="text" placeholder="What do you want to play?" aria-label="What do you want to play?" aria-describedby="btn__navbar__search" />
         </div>
      </form>
      <ul class="navbar-nav navbar__nav">
         <li>
            <a href="#" class="download__btn"><i class="icon__box"><img src="{{ asset('frontend/assets/images/Download.svg') }}"></i>Install App</a>
         </li>
         <li>
            @auth
            <a href="#" id="logoutBtn" class="btn__wrap trans__bg__btn">Logout</a>
            @else
            <a href="{{ route('login') }}" class="btn__wrap trans__bg__btn">Log in</a>
            @endauth
         </li>
         <li>
            <a id="headerArtistBtn" href="{{ route('artist.account-application') }}" class="btn__wrap btn__white">Create a free account</a>
         </li>

         <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle dropdown__toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"></a>
            <ul class="dropdown-menu dropdown__menu dropdown__menu__end" aria-labelledby="navbarDropdown">
               <li><a class="dropdown-item dropdown__item" href="#!">Settings</a></li>
               <li><a class="dropdown-item dropdown__item" href="#!">Activity Log</a></li>
               <li><a class="dropdown-item dropdown__item" href="#!">Logout</a></li>
            </ul>
            </li> -->
            <!-- <div class="responsive__btn">
               <div class="container-fluid container__fluid">
                  <form>
                     <div class="input-group input__group">
                        <button class="btn search__btn" id="btn__navbar__search" type="button">
                           <i class="fas fa-search">
                              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M17.5 17.5L13.875 13.875M15.8333 9.16667C15.8333 12.8486 12.8486 15.8333 9.16667 15.8333C5.48477 15.8333 2.5 12.8486 2.5 9.16667C2.5 5.48477 5.48477 2.5 9.16667 2.5C12.8486 2.5 15.8333 5.48477 15.8333 9.16667Z" stroke="#B3B3B3" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>
                           </i>
                        </button>
                        <input class="form-control form__control" type="text" placeholder="What do you want to play?" aria-label="What do you want to play?" aria-describedby="btn__navbar__search" />
                     </div>
                  </form>
               </div>
            </div> -->
      </ul>
   </div>
   <div class="responsive__btn">
      <div class="container-fluid container__fluid">
         <form>
            <div class="input-group input__group">
               <button class="btn search__btn" id="btn__navbar__search" type="button">
                  <i class="fas fa-search">
                     <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.5 17.5L13.875 13.875M15.8333 9.16667C15.8333 12.8486 12.8486 15.8333 9.16667 15.8333C5.48477 15.8333 2.5 12.8486 2.5 9.16667C2.5 5.48477 5.48477 2.5 9.16667 2.5C12.8486 2.5 15.8333 5.48477 15.8333 9.16667Z" stroke="#B3B3B3" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                     </svg>
                  </i>
               </button>
               <input class="form-control form__control" type="text" placeholder="What do you want to play?" aria-label="What do you want to play?" aria-describedby="btn__navbar__search" />
            </div>
         </form>
      </div>
   </div>
</nav>
<script>
(function() {
   function updateHeaderArtistBtn() {
      var btn = document.getElementById('headerArtistBtn');
      if (!btn) return;
      var token = localStorage.getItem('auth_token');
      var createUrl = '{{ route("artist.account-application") }}';
      var myStudioUrl = '{{ route("artist-dashboard.index") }}';
      if (!token) return;
      fetch('/api/artist-profile/create', {
         method: 'GET',
         headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token, 'X-Requested-With': 'XMLHttpRequest' },
         credentials: 'same-origin'
      })
      .then(function(r) { return r.status === 401 ? null : r.json().then(function(d) { return d; }); })
      .then(function(data) {
         if (data && data.success === false) {
            btn.textContent = 'My Studio';
            btn.href = myStudioUrl;
         }
      })
      .catch(function() {});
   }
   if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', updateHeaderArtistBtn);
   } else {
      updateHeaderArtistBtn();
   }
})();
</script>
