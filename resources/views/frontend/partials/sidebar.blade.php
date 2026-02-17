<div id="layoutSidenav_nav" class="layout__sidenav__nav">
   <nav class="sb-sidenav">
      <div class="sidenav__menu">
         <div class="nav nav__sidebar">
            <ul>
               <div class="sidenav__menu__heading mr__top__08">PRIMARY</div>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_777_2420)">
                              <path d="M1.5 9.15293C1.5 7.43662 1.5 6.57846 1.8894 5.86706C2.2788 5.15566 2.99021 4.71413 4.41302 3.8311L5.91302 2.90015C7.41704 1.96672 8.16907 1.5 9 1.5C9.83093 1.5 10.5829 1.96672 12.087 2.90015L13.587 3.83109C15.0098 4.71413 15.7212 5.15566 16.1106 5.86706C16.5 6.57846 16.5 7.43662 16.5 9.15293V10.2938C16.5 13.2194 16.5 14.6822 15.6213 15.5911C14.7427 16.5 13.3284 16.5 10.5 16.5H7.5C4.67157 16.5 3.25736 16.5 2.37868 15.5911C1.5 14.6822 1.5 13.2194 1.5 10.2938V9.15293Z" stroke="white"  stroke-opacity="0.55" stroke-width="1.5"/>
                              <path d="M11.25 13.5H6.75" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                           </g>
                           <defs>
                              <clipPath id="clip0_777_2420">
                                 <rect width="18" height="18" fill="white"/>
                              </clipPath>
                           </defs>
                        </svg>
                     </i>
                     Home
                  </a>
               </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('songs.index') ? 'active' : '' }}" href="{{ route('songs.index') }}">
                     <i class="nav__link__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M17.4972 4.25506C17.6017 4.24678 17.7067 4.26021 17.8058 4.29449C17.9048 4.32877 17.9957 4.38317 18.0727 4.45426C18.1497 4.52535 18.2112 4.61161 18.2533 4.7076C18.2953 4.80359 18.3171 4.90725 18.3172 5.01206V16.4721H18.3142L18.3012 16.7431C18.2335 17.3945 17.927 17.9977 17.4408 18.4364C16.9545 18.8752 16.3231 19.1184 15.6682 19.1191L15.3972 19.1051C14.792 19.0424 14.2269 18.7735 13.7966 18.3434C13.3663 17.9133 13.0971 17.3482 13.0342 16.7431L13.0202 16.4731C13.0207 15.7709 13.2999 15.0977 13.7964 14.6012C14.2928 14.1047 14.9661 13.8256 15.6682 13.8251L15.9382 13.8391C16.2512 13.8711 16.5462 13.9591 16.8162 14.0891V5.91506L9.4932 7.38006V17.3321L9.4942 17.3531L9.4802 17.6241C9.41314 18.2755 9.10696 18.879 8.62082 19.3179C8.13468 19.7567 7.50312 19.9998 6.8482 20.0001L6.5762 19.9861C5.97121 19.9232 5.40627 19.6542 4.97618 19.2241C4.54609 18.794 4.27704 18.229 4.2142 17.6241L4.2002 17.3541C4.20073 16.6519 4.47988 15.9787 4.97636 15.4822C5.47284 14.9857 6.14606 14.7066 6.8482 14.7061L7.1182 14.7201C7.4292 14.7511 7.7232 14.8381 7.9932 14.9681V6.77206C7.9932 6.41106 8.2492 6.10006 8.6032 6.02906L17.4092 4.26806L17.4972 4.25506ZM6.8472 16.2061C6.62509 16.2059 6.40769 16.2701 6.22136 16.391C6.03503 16.5119 5.88777 16.6842 5.79743 16.8871C5.70709 17.09 5.67754 17.3148 5.71238 17.5341C5.74722 17.7535 5.84495 17.958 5.99371 18.123C6.14247 18.2879 6.33588 18.4061 6.5505 18.4633C6.76511 18.5205 6.99171 18.5143 7.20283 18.4452C7.41395 18.3762 7.60051 18.2475 7.73991 18.0746C7.87931 17.9016 7.96556 17.692 7.9882 17.4711L7.9942 17.3541V17.3341C7.98947 17.0332 7.86665 16.7464 7.65224 16.5353C7.43783 16.3243 7.14804 16.206 6.8472 16.2061ZM15.6692 15.3261C15.5157 15.3215 15.3628 15.3479 15.2196 15.4035C15.0764 15.4591 14.9458 15.5429 14.8356 15.6499C14.7254 15.7569 14.6378 15.8849 14.578 16.0264C14.5181 16.1679 14.4873 16.3199 14.4873 16.4736C14.4873 16.6272 14.5181 16.7792 14.578 16.9207C14.6378 17.0622 14.7254 17.1902 14.8356 17.2972C14.9458 17.4042 15.0764 17.488 15.2196 17.5436C15.3628 17.5993 15.5157 17.6256 15.6692 17.6211C15.9737 17.6211 16.2657 17.5001 16.481 17.2848C16.6962 17.0695 16.8172 16.7775 16.8172 16.4731C16.8172 16.1686 16.6962 15.8766 16.481 15.6613C16.2657 15.446 15.9737 15.3251 15.6692 15.3251" fill="white" fill-opacity="0.55"/>
                        </svg>
                     </i>
                     Song
                  </a>
               </li>
               <li>
                <a class="nav-link nav__link {{ request()->routeIs('albums.index') ? 'active' : '' }}" href="{{ route('albums.index') }}">
                <i class="nav__link__icon">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_780_2469)">
                <rect x="1" y="0.999756" width="16" height="16" rx="8" stroke="white" stroke-opacity="0.55" stroke-linecap="round" stroke-linejoin="round"></rect>
                <rect x="5.5" y="5.49976" width="7" height="7" rx="3.5" stroke="white" stroke-opacity="0.55"></rect>
                <rect x="8" y="7.99976" width="2" height="2" rx="1" fill="white" fill-opacity="0.55"></rect>
                </g>
                <defs>
                <clipPath id="clip0_780_2469">
                <rect width="18" height="18" fill="white"></rect>
                </clipPath>
                </defs>
                </svg>
                </i>
                                              Albums
                </a>
                </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('podcasts.index') ? 'active' : '' }}" href="{{ route('podcasts.index') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M4.5 6C4.5 3.51472 6.51472 1.5 9 1.5C11.4853 1.5 13.5 3.51472 13.5 6V9.75C13.5 12.2353 11.4853 14.25 9 14.25C6.51472 14.25 4.5 12.2353 4.5 9.75V6Z" stroke="white" stroke-opacity="0.55" stroke-width="1.5"/>
                           <path d="M7.5 4.875C7.5 4.875 7.85452 4.5 9 4.5C10.1455 4.5 10.5 4.875 10.5 4.875" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                           <path d="M7.5 7.125C7.5 7.125 7.85452 6.75 9 6.75C10.1455 6.75 10.5 7.125 10.5 7.125" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                           <path d="M15.75 8.25V9.75C15.75 13.478 12.728 16.5 9 16.5C5.27208 16.5 2.25 13.478 2.25 9.75V8.25" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                     </i>
                     Podcast
                  </a>
               </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('subscriptions.index') ? 'active' : '' }}" href="{{ route('subscriptions.index') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_1678_5402)">
                              <path d="M16.2067 10.1712L16.3786 8.34472C16.5136 6.91027 16.5811 6.19304 16.3357 5.89655C16.203 5.73617 16.0225 5.6379 15.8295 5.62095C15.4727 5.58961 15.0247 6.09967 14.1286 7.1198C13.6651 7.64737 13.4335 7.91115 13.1749 7.95203C13.0318 7.9746 12.8858 7.95135 12.7535 7.88482C12.5149 7.76467 12.3557 7.43859 12.0374 6.78638L10.3598 3.34864C9.7584 2.11621 9.45765 1.5 9 1.5C8.54235 1.5 8.2416 2.11621 7.64017 3.34864L5.96255 6.78639C5.64427 7.43859 5.48513 7.76467 5.24644 7.88482C5.11419 7.95135 4.96825 7.9746 4.82503 7.95203C4.56654 7.91115 4.33483 7.64737 3.8714 7.1198C2.97531 6.09967 2.52726 5.58961 2.17049 5.62095C1.97749 5.6379 1.79698 5.73617 1.66424 5.89655C1.41885 6.19304 1.48635 6.91027 1.62136 8.34472L1.79325 10.1712C2.07649 13.1806 2.21811 14.6854 3.10507 15.5926C3.99203 16.5 5.32138 16.5 7.98007 16.5H10.0199C12.6786 16.5 14.008 16.5 14.8949 15.5926C15.7819 14.6854 15.9235 13.1806 16.2067 10.1712Z" stroke="#939393" stroke-width="1.5"/>
                              <path d="M8.35942 9.39212C8.64442 8.88084 8.78692 8.62524 9 8.62524C9.21307 8.62524 9.35557 8.88084 9.64057 9.39212L9.7143 9.52442C9.79522 9.66969 9.83572 9.74229 9.89887 9.79022C9.96202 9.83814 10.0406 9.85599 10.1979 9.89154L10.3411 9.92394C10.8945 10.0491 11.1712 10.1117 11.2371 10.3235C11.3029 10.5352 11.1142 10.7558 10.737 11.197L10.6393 11.3111C10.5322 11.4365 10.4785 11.4992 10.4544 11.5767C10.4303 11.6543 10.4384 11.7379 10.4546 11.9051L10.4694 12.0575C10.5264 12.6461 10.555 12.9404 10.3826 13.0712C10.2102 13.2021 9.95115 13.0828 9.43297 12.8442L9.29895 12.7825C9.15165 12.7147 9.07807 12.6808 9 12.6808C8.92192 12.6808 8.84835 12.7147 8.70105 12.7825L8.56702 12.8442C8.04885 13.0828 7.7898 13.2021 7.61737 13.0712C7.44505 12.9404 7.47357 12.6461 7.5306 12.0575L7.54537 11.9051C7.56157 11.7379 7.56967 11.6543 7.5456 11.5767C7.52145 11.4992 7.46785 11.4365 7.36063 11.3111L7.26302 11.197C6.88572 10.7558 6.69709 10.5352 6.76292 10.3235C6.82876 10.1117 7.10547 10.0491 7.65892 9.92394L7.8021 9.89154C7.95937 9.85599 8.03797 9.83814 8.10112 9.79022C8.16427 9.74229 8.20477 9.66969 8.2857 9.52442L8.35942 9.39212Z" stroke="#939393"/>
                           </g>
                           <defs>
                              <clipPath id="clip0_1678_5402">
                                 <rect width="18" height="18" fill="white"/>
                              </clipPath>
                           </defs>
                        </svg>
                     </i>
                     Subscription
                  </a>
               </li>
               <div class="sidenav__menu__heading mr__top__08">YOUR LIBRARY</div>
               @auth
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
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('my-transactions') ? 'active' : '' }}" href="{{ route('my-transactions') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M2.25 5.25H15.75" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                           <path d="M3.75 2.25H14.25C15.0784 2.25 15.75 2.92157 15.75 3.75V14.25C15.75 15.0784 15.0784 15.75 14.25 15.75H3.75C2.92157 15.75 2.25 15.0784 2.25 14.25V3.75C2.25 2.92157 2.92157 2.25 3.75 2.25Z" stroke="white" stroke-opacity="0.55" stroke-width="1.5"/>
                           <path d="M6 8.625H12" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                           <path d="M6 11.25H9.75" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                     </i>
                     My Transactions
                  </a>
               </li>
               @endauth
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('songs.liked') ? 'active' : '' }}" href="{{ route('songs.liked') }}">
                     <i class="nav__link__icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M13.7498 3.33325C15.4897 3.33325 16.6812 4.09939 17.4054 5.15291C18.1003 6.16361 18.3332 7.38504 18.3332 8.33325C18.3332 9.61284 17.7641 10.8715 17.0213 11.9856C16.2703 13.1122 15.2838 14.1761 14.3219 15.0846C13.3565 15.9963 12.3943 16.7718 11.6754 17.3176C11.3156 17.5908 11.0148 17.8077 10.8031 17.9573C10.6971 18.0321 10.6128 18.0901 10.5548 18.1298C10.5259 18.1497 10.5038 18.1656 10.4881 18.1762C10.4803 18.1815 10.4738 18.1855 10.4694 18.1884C10.4673 18.1898 10.4645 18.1917 10.4645 18.1917L10.4629 18.1925L10.4621 18.1933L9.99984 18.5017L9.53759 18.1933L9.53675 18.1925L9.53517 18.1917C9.53517 18.1917 9.53234 18.1898 9.53025 18.1884C9.52592 18.1855 9.51942 18.1815 9.51159 18.1762C9.49592 18.1656 9.47375 18.1497 9.44484 18.1298C9.38684 18.0901 9.30259 18.0321 9.19659 17.9573C8.98484 17.8077 8.68409 17.5908 8.32422 17.3176C7.60532 16.7718 6.64319 15.9963 5.67774 15.0846C4.7158 14.1761 3.72942 13.1122 2.97835 11.9856C2.2356 10.8715 1.6665 9.61284 1.6665 8.33325C1.6665 7.38504 1.89944 6.16361 2.59424 5.15291C3.31854 4.09939 4.50997 3.33325 6.24984 3.33325C8.06712 3.33325 9.27475 4.28679 9.99984 5.27417C10.7249 4.28679 11.9326 3.33325 13.7498 3.33325ZM13.7498 4.99992C11.9608 4.99992 11.0338 6.49909 10.8014 7.31193H9.19825C8.96584 6.49909 8.03887 4.99992 6.24984 4.99992C5.07313 4.99992 4.38948 5.48385 3.96794 6.09693C3.51697 6.75287 3.33317 7.61484 3.33317 8.33325C3.33317 9.137 3.70157 10.0658 4.36507 11.0611C5.02022 12.0438 5.90892 13.0113 6.82194 13.8736C7.73131 14.7324 8.64442 15.4677 9.33167 15.9895C9.5915 16.1868 9.819 16.3521 9.99984 16.4818C10.1807 16.3521 10.4082 16.1868 10.668 15.9895C11.3553 15.4677 12.2683 14.7324 13.1778 13.8736C14.0908 13.0113 14.9794 12.0438 15.6346 11.0611C16.2981 10.0658 16.6665 9.137 16.6665 8.33325C16.6665 7.61484 16.4827 6.75287 16.0318 6.09693C15.6102 5.48385 14.9266 4.99992 13.7498 4.99992Z" fill="white" fill-opacity="0.55"/>
                        </svg>
                     </i>
                     Liked Songs
                  </a>
               </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('albums.liked') ? 'active' : '' }}" href="{{ route('albums.liked') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_780_2469)">
                              <rect x="1" y="0.999756" width="16" height="16" rx="8" stroke="white" stroke-opacity="0.55" stroke-linecap="round" stroke-linejoin="round"/>
                              <rect x="5.5" y="5.49976" width="7" height="7" rx="3.5" stroke="white" stroke-opacity="0.55"/>
                              <rect x="8" y="7.99976" width="2" height="2" rx="1" fill="white" fill-opacity="0.55"/>
                           </g>
                           <defs>
                              <clipPath id="clip0_780_2469">
                                 <rect width="18" height="18" fill="white"/>
                              </clipPath>
                           </defs>
                        </svg>
                     </i>
                     Liked Albums
                  </a>
               </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('podcasts.liked') ? 'active' : '' }}" href="{{ route('podcasts.liked') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M4.5 6C4.5 3.51472 6.51472 1.5 9 1.5C11.4853 1.5 13.5 3.51472 13.5 6V9.75C13.5 12.2353 11.4853 14.25 9 14.25C6.51472 14.25 4.5 12.2353 4.5 9.75V6Z" stroke="white" stroke-opacity="0.55" stroke-width="1.5"/>
                           <path d="M7.5 4.875C7.5 4.875 7.85452 4.5 9 4.5C10.1455 4.5 10.5 4.875 10.5 4.875" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                           <path d="M7.5 7.125C7.5 7.125 7.85452 6.75 9 6.75C10.1455 6.75 10.5 7.125 10.5 7.125" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                           <path d="M15.75 8.25V9.75C15.75 13.478 12.728 16.5 9 16.5C5.27208 16.5 2.25 13.478 2.25 9.75V8.25" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                     </i>
                     Liked Podcasts
                  </a>
               </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('playlists.index', 'playlists.my') ? 'active' : '' }}" href="{{ route('playlists.index') }}">
                     <i class="nav__link__icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M16.0735 20C15.2745 20 14.5958 19.7203 14.0375 19.161C13.4792 18.6016 13.2 17.9225 13.2 17.1235C13.2 16.3245 13.4722 15.6458 14.0168 15.0875C14.5611 14.5292 15.2221 14.25 16 14.25C16.2661 14.25 16.5201 14.275 16.762 14.325C17.004 14.375 17.2334 14.4584 17.45 14.575V6H22V7.775H18.95V17.15C18.95 17.9416 18.6704 18.6146 18.111 19.1688C17.5517 19.7229 16.8725 20 16.0735 20ZM3 16V14.5H10.65V16H3ZM3 11.75V10.25H14.825V11.75H3ZM3 7.5V6H14.825V7.5H3Z" fill="white" fill-opacity="0.55"/>
                        </svg>
                     </i>
                     Playlists
                  </a>
               </li>
               <li>
                  <a class="nav-link nav__link {{ request()->routeIs('artists.index', 'artists.show') ? 'active' : '' }}" href="{{ route('artists.index') }}">
                     <i class="nav__link__icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M6 4.5C6 5.29565 6.31607 6.05871 6.87868 6.62132C7.44129 7.18393 8.20435 7.5 9 7.5C9.79565 7.5 10.5587 7.18393 11.1213 6.62132C11.6839 6.05871 12 5.29565 12 4.5C12 3.70435 11.6839 2.94129 11.1213 2.37868C10.5587 1.81607 9.79565 1.5 9 1.5C8.20435 1.5 7.44129 1.81607 6.87868 2.37868C6.31607 2.94129 6 3.70435 6 4.5Z" stroke="#848484" stroke-width="1.5"/>
                           <path d="M15 13.125C15 14.989 15 16.5 9 16.5C3 16.5 3 14.989 3 13.125C3 11.261 5.68629 9.75 9 9.75C12.3137 9.75 15 11.261 15 13.125Z" stroke="#848484" stroke-width="1.5"/>
                        </svg>
                     </i>
                     Artists
                  </a>
               </li>
               <div class="sidebar__menu__card mr__top__20">
                  <h3>Create your first playlist</h3>
                  <p class="mr__top__12">It's easy, we'll help you</p>
                  <a class="btn__wrap btn__white mr__top__24" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#createPlaylistModal">Create Playlist</a>
               </div>
               <div class="sidebar__linear__bg__card mr__top__20">
                <div class="card__header">
                   <i class="icon__box">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                         <path d="M7.50244 14.9938V4.165L17.5058 2.49902V13.3278" stroke="white" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                         <path d="M5.00181 17.4928C6.38298 17.4928 7.50264 16.374 7.50264 14.9938C7.50264 13.6137 6.38298 12.4949 5.00181 12.4949C3.62064 12.4949 2.50098 13.6137 2.50098 14.9938C2.50098 16.374 3.62064 17.4928 5.00181 17.4928Z" stroke="white" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                         <path d="M15.0052 15.8268C16.3864 15.8268 17.5061 14.708 17.5061 13.3278C17.5061 11.9477 16.3864 10.8289 15.0052 10.8289C13.6241 10.8289 12.5044 11.9477 12.5044 13.3278C12.5044 14.708 13.6241 15.8268 15.0052 15.8268Z" stroke="white" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                   </i>
                   <div class="plan__wrap">
                      <h3>{{ $planName ?? 'Free Plan' }}</h3>
                      <p><span>${{ number_format($planPrice ?? 0, 0) }}/month</span></p>
                   </div>
                   <div class="plan__card"><span>Active</span></div>
                </div>
                <div class="card__body">
                   <div class="plan__card__usage">
                      <div class="plan__card__usage__label">
                         <i>
                         <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 12V3.33333L14 2V10.6667" stroke="#D1D5DC" stroke-width="1.33278" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M4 14C5.10457 14 6 13.1046 6 12C6 10.8954 5.10457 10 4 10C2.89543 10 2 10.8954 2 12C2 13.1046 2.89543 14 4 14Z" stroke="#D1D5DC" stroke-width="1.33278" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 12.6667C13.1046 12.6667 14 11.7713 14 10.6667C14 9.56218 13.1046 8.66675 12 8.66675C10.8954 8.66675 10 9.56218 10 10.6667C10 11.7713 10.8954 12.6667 12 12.6667Z" stroke="#D1D5DC" stroke-width="1.33278" stroke-linecap="round" stroke-linejoin="round"/>
                         </svg>
                         </i>
                         <span>Song Played</span>
                      </div>
                      <div class="count">{{ $usageLabel ?? '0/05' }}</div>
                   </div>
                   <a class="btn__wrap btn__purple mr__top__24" href="{{ route('subscriptions.index') }}">View Plans</a>
                </div>
             </div>
            </ul>
         </div>
      </div>
      <!-- <div class="sidenav__footer"></div> -->
   </nav>
</div>
