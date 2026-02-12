<div id="layoutSidenav_nav" class="layout__sidenav__nav">
   <nav class="sb-sidenav">
      <div class="sidenav__menu">
         <div class="nav nav__sidebar">
            <ul>
               <div class="sidenav__menu__heading mr__top__08">DASHBOARD</div>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('artist-dashboard.index') ? 'active' : '' }}" href="{{ route('artist-dashboard.index') }}">
                     <i class="nav__link__icon">
                        <svg width="21" height="13" viewBox="0 0 21 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1.375 12.8333C1.00833 12.8333 0.6875 12.6958 0.4125 12.4208C0.1375 12.1458 0 11.825 0 11.4583V1.375C0 1.00833 0.1375 0.6875 0.4125 0.4125C0.6875 0.1375 1.00833 0 1.375 0H11.4583C11.825 0 12.1458 0.1375 12.4208 0.4125C12.6958 0.6875 12.8333 1.00833 12.8333 1.375V11.4583C12.8333 11.825 12.6958 12.1458 12.4208 12.4208C12.1458 12.6958 11.825 12.8333 11.4583 12.8333H1.375ZM1.375 11.4583H11.4583V1.375H1.375V11.4583ZM15.8084 12.8333C15.6125 12.8333 15.4496 12.7674 15.3198 12.6356C15.1899 12.5039 15.125 12.3406 15.125 12.1458V0.6875C15.125 0.492708 15.1913 0.329404 15.3239 0.197542C15.4564 0.0658624 15.6206 0 15.8166 0C16.0125 0 16.1754 0.0658624 16.3052 0.197542C16.4351 0.329404 16.5 0.492708 16.5 0.6875V12.1458C16.5 12.3406 16.4337 12.5039 16.3011 12.6356C16.1686 12.7674 16.0044 12.8333 15.8084 12.8333ZM19.475 12.8333C19.2792 12.8333 19.1163 12.7674 18.9865 12.6356C18.8566 12.5039 18.7917 12.3406 18.7917 12.1458V0.6875C18.7917 0.492708 18.858 0.329404 18.9906 0.197542C19.123 0.0658624 19.2873 0 19.4833 0C19.6791 0 19.842 0.0658624 19.9719 0.197542C20.1017 0.329404 20.1667 0.492708 20.1667 0.6875V12.1458C20.1667 12.3406 20.1003 12.5039 19.9678 12.6356C19.8353 12.7674 19.6711 12.8333 19.475 12.8333Z" fill="white"/>
                        </svg>
                     </i>
                     Overview
                  </a>
               </li>
               <div class="sidenav__menu__heading mr__top__08">MY SONG</div>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('artist-dashboard.upload-song.*') ? 'active' : '' }}" href="{{ route('artist-dashboard.upload-song.step1') }}">
                     <i class="nav__link__icon">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M5.50033 16.5002H16.5003V13.7502H18.3337V17.4169C18.3336 17.9231 17.9232 18.3336 17.417 18.3336H4.58366C4.07747 18.3336 3.66711 17.9231 3.66699 17.4169V13.7502H5.50033V16.5002ZM10.422 4.33116C10.7821 4.03751 11.3128 4.05823 11.6484 4.39383L15.7734 8.51883L14.4772 9.81508L11.917 7.25483V14.6669H10.0837V7.25483L7.52344 9.81508L6.22721 8.51883L10.3522 4.39383L10.422 4.33116Z" fill="white" fill-opacity="0.55"/>
                        </svg>
                     </i>
                     Upload Song
                  </a>
               </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('artist-dashboard.songs') || request()->routeIs('artist-dashboard.songs.*') ? 'active' : '' }}" href="{{ route('artist-dashboard.songs') }}">
                     <i class="nav__link__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <circle cx="5.41667" cy="15.4167" r="2.91667" stroke="white" stroke-opacity="0.55" stroke-width="1.5"/>
                           <circle cx="15" cy="13.333" r="2.5" stroke="white" stroke-opacity="0.55" stroke-width="1.5"/>
                           <path d="M8.33301 15.4165L8.33301 6.1665C8.33301 5.24771 8.33301 4.78831 8.59058 4.50287C8.84816 4.21742 9.34234 4.16655 10.3307 4.06482C13.412 3.74766 15.6549 2.75689 16.851 2.07258C17.1506 1.90119 17.3004 1.81549 17.4 1.87329C17.4997 1.93109 17.4997 2.09818 17.4997 2.43237V13.3332" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                           <path opacity="0.4" d="M8.33301 8.33301C13.2219 8.33301 16.4812 6.38856 17.4997 5.83301" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                     </i>
                     My Songs
                  </a>
               </li>
               <div class="sidenav__menu__heading mr__top__08">MY ALBUM</div>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('artist-dashboard.upload-album.*') ? 'active' : '' }}" href="{{ route('artist-dashboard.upload-album.step1') }}">
                     <i class="nav__link__icon">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M5.50033 16.5002H16.5003V13.7502H18.3337V17.4169C18.3336 17.9231 17.9232 18.3336 17.417 18.3336H4.58366C4.07747 18.3336 3.66711 17.9231 3.66699 17.4169V13.7502H5.50033V16.5002ZM10.422 4.33116C10.7821 4.03751 11.3128 4.05823 11.6484 4.39383L15.7734 8.51883L14.4772 9.81508L11.917 7.25483V14.6669H10.0837V7.25483L7.52344 9.81508L6.22721 8.51883L10.3522 4.39383L10.422 4.33116Z" fill="white" fill-opacity="0.55"/>
                        </svg>
                     </i>
                     Upload Album
                  </a>
               </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('artist-dashboard.albums') || request()->routeIs('artist-dashboard.albums.*') ? 'active' : '' }}" href="{{ route('artist-dashboard.albums') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_780_2469)">
                              <rect x="1" y="0.999756" width="16" height="16" rx="8" stroke="white" stroke-opacity="0.55" stroke-linecap="round" stroke-linejoin="round"/>
                              <rect x="5.5" y="5.49976" width="7" height="7" rx="3.5" stroke="white" stroke-opacity="0.55"/>
                              <rect x="8" y="7.99976" width="2" height="2" rx="1" fill="white" fill-opacity="0.55"/>
                           </g>
                           <defs><clipPath id="clip0_780_2469"><rect width="18" height="18" fill="white"/></clipPath></defs>
                        </svg>
                     </i>
                     My Albums
                  </a>
               </li>
               <div class="sidenav__menu__heading mr__top__08">PODCASTS</div>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('artist-dashboard.upload-podcast.*') ? 'active' : '' }}" href="{{ route('artist-dashboard.upload-podcast.step1') }}">
                     <i class="nav__link__icon">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M5.50033 16.5002H16.5003V13.7502H18.3337V17.4169C18.3336 17.9231 17.9232 18.3336 17.417 18.3336H4.58366C4.07747 18.3336 3.66711 17.9231 3.66699 17.4169V13.7502H5.50033V16.5002ZM10.422 4.33116C10.7821 4.03751 11.3128 4.05823 11.6484 4.39383L15.7734 8.51883L14.4772 9.81508L11.917 7.25483V14.6669H10.0837V7.25483L7.52344 9.81508L6.22721 8.51883L10.3522 4.39383L10.422 4.33116Z" fill="white" fill-opacity="0.55"/>
                        </svg>
                     </i>
                     Upload Podcast
                  </a>
               </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('artist-dashboard.podcasts') || request()->routeIs('artist-dashboard.podcasts.*') ? 'active' : '' }}" href="{{ route('artist-dashboard.podcasts') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M4.5 6C4.5 3.51472 6.51472 1.5 9 1.5C11.4853 1.5 13.5 3.51472 13.5 6V9.75C13.5 12.2353 11.4853 14.25 9 14.25C6.51472 14.25 4.5 12.2353 4.5 9.75V6Z" stroke="white" stroke-opacity="0.55" stroke-width="1.5"/>
                           <path d="M15.75 8.25V9.75C15.75 13.478 12.728 16.5 9 16.5C5.27208 16.5 2.25 13.478 2.25 9.75V8.25" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                     </i>
                     My Podcasts
                  </a>
               </li>
               <div class="sidenav__menu__heading mr__top__08">EARNINGS</div>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('artist-dashboard.earnings') ? 'active' : '' }}" href="{{ route('artist-dashboard.earnings') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_787_9383)">
                              <path fill-rule="evenodd" clip-rule="evenodd" d="M2.0233 1.15472C2.0233 0.898971 1.9217 0.653701 1.74087 0.472862C1.56003 0.292024 1.31476 0.19043 1.05901 0.19043C0.803268 0.19043 0.557998 0.292024 0.377159 0.472862C0.196321 0.653701 0.0947266 0.898971 0.0947266 1.15472V16.8456C0.0947266 17.3779 0.526727 17.8099 1.05901 17.8099H16.7499C17.0056 17.8099 17.2509 17.7083 17.4317 17.5274C17.6126 17.3466 17.7142 17.1013 17.7142 16.8456C17.7142 16.5898 17.6126 16.3446 17.4317 16.1637C17.2509 15.9829 17.0056 15.8813 16.7499 15.8813H2.02201V1.15472H2.0233ZM13.1409 3.12572C13.0006 3.02567 12.8416 2.95484 12.6734 2.91745C12.5052 2.88006 12.3312 2.87685 12.1617 2.90804C11.9922 2.93922 11.8308 3.00415 11.6869 3.09897C11.543 3.19379 11.4196 3.31657 11.3242 3.46L7.36673 9.39486L5.45873 7.48686C5.33927 7.36732 5.19744 7.27248 5.04133 7.20775C4.88522 7.14302 4.71789 7.10968 4.5489 7.10962C4.3799 7.10956 4.21255 7.14278 4.05639 7.2074C3.90024 7.27202 3.75834 7.36676 3.6388 7.48621C3.51926 7.60567 3.42442 7.7475 3.35969 7.90361C3.29496 8.05972 3.26162 8.22705 3.26156 8.39605C3.2615 8.56504 3.29472 8.7324 3.35934 8.88855C3.42396 9.0447 3.5187 9.1866 3.63816 9.30614L6.65573 12.3224C6.79021 12.4572 6.95292 12.5604 7.13213 12.6245C7.31134 12.6887 7.50257 12.7123 7.69201 12.6936C7.88145 12.675 8.06438 12.6144 8.22758 12.5164C8.39078 12.4184 8.53018 12.2854 8.63573 12.127L12.7256 5.99029L15.8704 8.23643C16.148 8.43455 16.4929 8.51429 16.8293 8.4581C17.1656 8.40192 17.4659 8.21443 17.664 7.93686C17.8621 7.65929 17.9419 7.31439 17.8857 6.97803C17.8295 6.64167 17.642 6.3414 17.3644 6.14329L13.1409 3.12572Z" fill="white" fill-opacity="0.55"/>
                           </g>
                           <defs><clipPath id="clip0_787_9383"><rect width="18" height="18" fill="white"/></clipPath></defs>
                        </svg>
                     </i>
                     My Earnings
                  </a>
               </li>
               <div class="sidenav__menu__heading mr__top__08">PROFILE</div>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('my-profile.*') ? 'active' : '' }}" href="{{ route('my-profile.show') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M6 4.5C6 5.29565 6.31607 6.05871 6.87868 6.62132C7.44129 7.18393 8.20435 7.5 9 7.5C9.79565 7.5 10.5587 7.18393 11.1213 6.62132C11.6839 6.05871 12 5.29565 12 4.5C12 3.70435 11.6839 2.94129 11.1213 2.37868C10.5587 1.81607 9.79565 1.5 9 1.5C8.20435 1.5 7.44129 1.81607 6.87868 2.37868C6.31607 2.94129 6 3.70435 6 4.5Z" stroke="white" stroke-opacity="0.55" stroke-width="1.5"/>
                           <path d="M15 13.125C15 14.989 15 16.5 9 16.5C3 16.5 3 14.989 3 13.125C3 11.261 5.68629 9.75 9 9.75C12.3137 9.75 15 11.261 15 13.125Z" stroke="white" stroke-opacity="0.55" stroke-width="1.5"/>
                        </svg>
                     </i>
                     My Profile
                  </a>
               </li>
            </ul>
         </div>
      </div>
   </nav>
</div>
