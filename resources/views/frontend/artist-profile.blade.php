@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Artist Profile')

@section('content')
<div class="body__content">
   <div class="content__two">
      <div class="slider__card">
         <img src="{{ $profile->cover_photo ?? $profile->image ?? asset('frontend/assets/images/img-13.webp') }}" alt="{{ $profile->artist_name }}">
      </div>
      <div class="profile__detail">
         <div class="content__detail">
            <h2 class="f__h1">{{ $profile->artist_name }}</h2>
            <p class="mr__top__08">{{ optional($profile->user)->name ?? 'Artist' }}</p>
            <a class="btn btn__wrap trans__bg__btn" href="{{ route('artist-profile.edit') }}">
               <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <g clip-path="url(#clip0_394_14352)">
                     <path fill-rule="evenodd" clip-rule="evenodd" d="M14.7335 4.28579C13.3162 5.70312 9.9895 9.02912 9.17816 9.83779C9.00444 10.0113 8.7977 10.1482 8.57016 10.2405C7.9195 10.5105 6.33216 11.1331 5.8655 11.1645C5.72793 11.1737 5.58998 11.1534 5.4609 11.105C5.33183 11.0565 5.21461 10.981 5.11711 10.8835C5.01962 10.786 4.94411 10.6688 4.89566 10.5397C4.8472 10.4106 4.82691 10.2727 4.83616 10.1351C4.8675 9.66846 5.49016 8.08246 5.7555 7.43446C5.84816 7.20446 5.98616 6.99579 6.1615 6.82112L11.7148 1.26712C11.9839 0.998516 12.3486 0.847656 12.7288 0.847656C13.109 0.847656 13.4737 0.998516 13.7428 1.26712L14.7335 2.25779C15.0021 2.52689 15.153 2.89157 15.153 3.27179C15.153 3.65201 15.0021 4.01669 14.7335 4.28579ZM5.83816 10.1625C6.29416 10.1051 7.62683 9.54912 8.18683 9.31646C8.29326 9.27462 8.38994 9.2113 8.47083 9.13046L8.4715 9.12979C10.3243 7.28061 12.1759 5.43017 14.0262 3.57846C14.0665 3.53821 14.0985 3.49041 14.1203 3.43778C14.1421 3.38516 14.1533 3.32876 14.1533 3.27179C14.1533 3.21482 14.1421 3.15842 14.1203 3.10579C14.0985 3.05317 14.0665 3.00537 14.0262 2.96512L13.0355 1.97446C12.9952 1.93414 12.9474 1.90216 12.8948 1.88034C12.8422 1.85851 12.7858 1.84728 12.7288 1.84728C12.6719 1.84728 12.6155 1.85851 12.5628 1.88034C12.5102 1.90216 12.4624 1.93414 12.4222 1.97446L6.86816 7.52846C6.7882 7.608 6.72535 7.70306 6.6835 7.80779L6.68216 7.81046C6.45216 8.37179 5.89549 9.70579 5.83816 10.1625Z" fill="white"/>
                     <path fill-rule="evenodd" clip-rule="evenodd" d="M13.413 4.89923C13.4594 4.94568 13.4963 5.00081 13.5214 5.0615C13.5465 5.12218 13.5595 5.18722 13.5595 5.2529C13.5595 5.31858 13.5465 5.38362 13.5214 5.4443C13.4963 5.50499 13.4594 5.56012 13.413 5.60657C13.3665 5.65301 13.3114 5.68985 13.2507 5.71499C13.19 5.74012 13.125 5.75306 13.0593 5.75306C12.9936 5.75306 12.9286 5.74012 12.8679 5.71499C12.8072 5.68985 12.7521 5.65301 12.7057 5.60657L10.3943 3.29523C10.3005 3.20143 10.2478 3.07422 10.2478 2.94157C10.2478 2.80892 10.3005 2.6817 10.3943 2.5879C10.4881 2.4941 10.6153 2.44141 10.748 2.44141C10.8806 2.44141 11.0079 2.4941 11.1017 2.5879L13.413 4.89923ZM9.33232 8.9799C9.37872 9.0263 9.41553 9.08139 9.44064 9.14201C9.46576 9.20264 9.47868 9.26761 9.47868 9.33323C9.47868 9.39885 9.46576 9.46383 9.44064 9.52446C9.41553 9.58508 9.37872 9.64017 9.33232 9.68657C9.28592 9.73297 9.23084 9.76977 9.17021 9.79489C9.10959 9.82 9.04461 9.83292 8.97899 9.83292C8.91337 9.83292 8.84839 9.82 8.78777 9.79489C8.72714 9.76977 8.67206 9.73297 8.62566 9.68657L6.31432 7.37523C6.26792 7.32883 6.23112 7.27375 6.20601 7.21312C6.18089 7.1525 6.16797 7.08752 6.16797 7.0219C6.16797 6.95628 6.18089 6.8913 6.20601 6.83068C6.23112 6.77005 6.26792 6.71497 6.31432 6.66857C6.36073 6.62217 6.41581 6.58536 6.47644 6.56025C6.53706 6.53514 6.60204 6.52221 6.66766 6.52221C6.73328 6.52221 6.79826 6.53514 6.85888 6.56025C6.91951 6.58536 6.97459 6.62217 7.02099 6.66857L9.33232 8.9799Z" fill="white"/>
                     <path fill-rule="evenodd" clip-rule="evenodd" d="M5.66732 2.16699C5.79993 2.16699 5.9271 2.21967 6.02087 2.31344C6.11464 2.40721 6.16732 2.53438 6.16732 2.66699C6.16732 2.7996 6.11464 2.92678 6.02087 3.02055C5.9271 3.11431 5.79993 3.16699 5.66732 3.16699H3.33398C2.93616 3.16699 2.55463 3.32503 2.27332 3.60633C1.99202 3.88764 1.83398 4.26917 1.83398 4.66699V12.667C1.83398 13.0648 1.99202 13.4463 2.27332 13.7277C2.55463 14.009 2.93616 14.167 3.33398 14.167H12.0007C12.3985 14.167 12.78 14.009 13.0613 13.7277C13.3426 13.4463 13.5007 13.0648 13.5007 12.667V10.3337C13.5007 10.2011 13.5533 10.0739 13.6471 9.98011C13.7409 9.88634 13.868 9.83366 14.0007 9.83366C14.1333 9.83366 14.2604 9.88634 14.3542 9.98011C14.448 10.0739 14.5007 10.2011 14.5007 10.3337V12.667C14.5003 13.3299 14.2368 13.9656 13.768 14.4344C13.2993 14.9031 12.6636 15.1666 12.0007 15.167H3.33398C2.67105 15.1666 2.03537 14.9031 1.56661 14.4344C1.09784 13.9656 0.834338 13.3299 0.833984 12.667V4.66699C0.833984 4.00395 1.09738 3.36807 1.56622 2.89923C2.03506 2.43038 2.67094 2.16699 3.33398 2.16699H5.66732Z" fill="white"/>
                  </g>
                  <defs>
                     <clipPath id="clip0_394_14352">
                        <rect width="16" height="16" fill="white"/>
                     </clipPath>
                  </defs>
               </svg>
               Edit Profile
            </a>
         </div>
         <div class="profile__links mr__top__56">
            <div class="links__wrap stats__wrapper">
               <div class="item__card__wrap">
                  <a href="#">
                     <div class="card__header">
                        <i class="icon__box">
                           <img src="{{ asset('frontend/assets/images/user-pink.svg') }}" alt="" />
                        </i>
                        <h3 class="f__h3">{{ $profile->followers_count ?? 0 }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Followers</p>
                  </a>
               </div>
               <div class="item__card__wrap">
                  <a href="{{ route('artist-dashboard.songs') }}">
                     <div class="card__header">
                        <i class="icon__box">
                           <img src="{{ asset('frontend/assets/images/song-pink.svg') }}" alt="" />
                        </i>
                        <h3 class="f__h3">{{ $profile->songs->count() }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Songs</p>
                  </a>
               </div>
               <div class="item__card__wrap">
                  <a href="{{ route('artist-dashboard.albums') }}">
                     <div class="card__header">
                        <i class="icon__box">
                           <img src="{{ asset('frontend/assets/images/album-pink.svg') }}" alt="" />
                        </i>
                        <h3 class="f__h3">{{ $profile->albums->count() }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Albums</p>
                  </a>
               </div>
               <div class="item__card__wrap">
                  <a href="{{ route('artist-dashboard.podcasts') }}">
                     <div class="card__header">
                        <i class="icon__box">
                           <img src="{{ asset('frontend/assets/images/podcast-pink.svg') }}" alt="" />
                        </i>
                        <h3 class="f__h3">{{ $profile->podcasts->count() }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Podcasts</p>
                  </a>
               </div>
            </div>
            <div class="links__wrap">
               <div class="btn__link__wrap">
                  <a href="#"><i class="icon__box"><img src="{{ asset('frontend/assets/images/share-btn.svg') }}"></i>Share</a>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="mr__top__48">
      <div class="links__wrap">
         <a class="btn btn__wrap trans__bg__btn hover__linear__btn" href="#bio__wrap">Bio</a>
         <a class="btn btn__wrap trans__bg__btn hover__linear__btn" href="#songs__wrap">Songs</a>
         <a class="btn btn__wrap trans__bg__btn hover__linear__btn" href="#album__wrap">Albums</a>
         <a class="btn btn__wrap trans__bg__btn hover__linear__btn" href="#podcast__wrap">Podcast</a>
      </div>
   </div>
   <div class="mr__top__30" id="bio__wrap">
      <div class="two__col__wrap align__item__center">
         <h2 class="f__h2">Bio</h2>
         <a href="{{ route('artist-profile.edit') }}"><i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-white.svg') }}" alt="" /></i></a>
      </div>
      <p class="mr__top__16">{{ $profile->bio ?: 'No bio added yet.' }}</p>
   </div>
   <div class="content__three mr__top__48" id="songs__wrap">
      <div class="heading__section justify__content__space">
         <h2 class="f__h2 f__capitalize">Songs</h2>
         <a href="{{ route('artist-dashboard.songs') }}" class="view__all__btn">View all</a>
      </div>
      <div class="list__table mr__top__16">
         <table class="table">
            <thead>
               <tr>
                  <th>#</th>
                  <th>TITLE</th>
                  <th>STATUS</th>
                  <th>VISIBILITY</th>
                  <th>duration</th>
               </tr>
            </thead>
            <tbody>
               @forelse($profile->songs as $index => $song)
               <tr>
                  <td>{{ $index + 1 }}</td>
                  <td class="flex__data">
                     <div class="thumnail__box">
                        <img src="{{ $song->cover_image ?? asset('frontend/assets/images/Rectangle-2.webp') }}" alt="">
                        <a href="#"><i class="icon__box"><img src="{{ asset('frontend/assets/images/play-btn.svg') }}" alt=""></i></a>
                     </div>
                     {{ $song->title }}
                  </td>
                  <td>
                     <span>
                        @if($song->approval_status === 'approved')
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <circle cx="5" cy="5" r="5" fill="#0FD551"/>
                        </svg>
                        @elseif($song->approval_status === 'pending')
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <circle cx="5" cy="5" r="5" fill="#FFA500"/>
                        </svg>
                        @else
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <circle cx="5" cy="5" r="5" fill="#D50F0F"/>
                        </svg>
                        @endif
                     </span>
                     {{ $song->approval_status === 'approved' ? 'Live' : ucfirst($song->approval_status ?? 'Draft') }}
                  </td>
                  <td>
                     <span>
                        @if($song->is_public)
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1.98049 8.19454C1.9388 8.06923 1.9388 7.93379 1.98049 7.80848C2.81847 5.28729 5.19707 3.46875 8.00041 3.46875C10.8025 3.46875 13.1799 5.28548 14.0197 7.80546C14.062 7.93052 14.062 8.06585 14.0197 8.19152C13.1823 10.7127 10.8037 12.5312 8.00041 12.5312C5.19828 12.5312 2.82028 10.7145 1.98049 8.19454Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                           <path d="M9.8125 8C9.8125 8.4807 9.62154 8.94172 9.28163 9.28163C8.94172 9.62154 8.4807 9.8125 8 9.8125C7.5193 9.8125 7.05828 9.62154 6.71837 9.28163C6.37846 8.94172 6.1875 8.4807 6.1875 8C6.1875 7.5193 6.37846 7.05828 6.71837 6.71837C7.05828 6.37846 7.5193 6.1875 8 6.1875C8.4807 6.1875 8.94172 6.37846 9.28163 6.71837C9.62154 7.05828 9.8125 7.5193 9.8125 8Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        @else
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M3.66602 14.667C3.39102 14.667 3.15563 14.5691 2.95985 14.3732C2.76396 14.1774 2.66602 13.942 2.66602 13.667V6.43366C2.66602 6.15866 2.76396 5.92323 2.95985 5.72733C3.15563 5.53156 3.39102 5.43366 3.66602 5.43366H4.83268V3.83366C4.83268 2.95755 5.14162 2.21077 5.75952 1.59333C6.37728 0.975769 7.12452 0.666992 8.00118 0.666992C8.87775 0.666992 9.62435 0.975769 10.241 1.59333C10.8577 2.21077 11.166 2.95755 11.166 3.83366V5.43366H12.3327C12.6077 5.43366 12.8431 5.53156 13.039 5.72733C13.2348 5.92323 13.3327 6.15866 13.3327 6.43366V13.667C13.3327 13.942 13.2348 14.1774 13.039 14.3732C12.8431 14.5691 12.6077 14.667 12.3327 14.667H3.66602ZM3.66602 13.667H12.3327V6.43366H3.66602V13.667ZM8.00218 11.3337C8.35585 11.3337 8.65768 11.2113 8.90768 10.9665C9.15768 10.7217 9.28268 10.4274 9.28268 10.0837C9.28268 9.75033 9.15675 9.44756 8.90485 9.17533C8.65295 8.90309 8.35018 8.76699 7.99652 8.76699C7.64285 8.76699 7.34102 8.90309 7.09102 9.17533C6.84102 9.44756 6.71602 9.75309 6.71602 10.092C6.71602 10.4309 6.84195 10.7226 7.09385 10.967C7.34575 11.2114 7.64852 11.3337 8.00218 11.3337ZM5.83268 5.43366H10.166V3.83366C10.166 3.23177 9.95558 2.72022 9.53468 2.29899C9.11378 1.87766 8.60268 1.66699 8.00135 1.66699C7.40002 1.66699 6.88825 1.87766 6.46602 2.29899C6.04378 2.72022 5.83268 3.23177 5.83268 3.83366V5.43366Z" fill="white"/>
                        </svg>
                        @endif
                     </span>
                     {{ $song->is_public ? 'Public' : 'Private' }}
                  </td>
                  <td class="flex__data">
                     {{ $song->duration ?? '00:00:00' }}
                     <div class="dropdown">
                        <button class="btn dropdown-toggle" type="button" id="dropdownSong{{ $song->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                           <i class="icon__box"><img src="{{ asset('frontend/assets/images/more-dots.svg') }}" alt=""></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu" aria-labelledby="dropdownSong{{ $song->id }}">
                           <li><a class="dropdown-item dropdown__item" href="{{ route('artist-dashboard.songs.edit', $song->id) }}"><i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-pink.svg') }}" alt=""></i> Edit Song</a></li>
                           <li>
                              <a class="dropdown-item dropdown__item toggle-song-visibility" href="#" data-song-id="{{ $song->id }}" data-is-public="{{ $song->is_public ? '1' : '0' }}">
                                 <i class="icon__box"><img src="{{ asset('frontend/assets/images/Lock--Streamline-Outlined-Material.svg') }}" alt=""></i>
                                 {{ $song->is_public ? 'Make Private' : 'Make Public' }}
                              </a>
                           </li>
                        </ul>
                     </div>
                  </td>
               </tr>
               @empty
               <tr>
                  <td colspan="5" class="text-center">No songs yet.</td>
               </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
   <div class="content__one mr__top__48" id="album__wrap">
      <div class="heading__section justify__content__space">
         <h2 class="f__h2 f__capitalize">Albums</h2>
         <a href="{{ route('artist-dashboard.albums') }}" class="view__all__btn">View all</a>
      </div>
      <div class="silder__section mr__top__20">
         <div class="slide-container slide__container swiper">
            <div class="slide-content slide__content__two">
               <div class="card-wrapper swiper-wrapper">
                  @forelse($profile->albums as $album)
                  <div class="card swiper-slide slider__slide__two">
                     <div class="slider__card__two" style="position:relative;">
                        <img src="{{ $album->cover_image ?? asset('frontend/assets/images/img-1.webp') }}" alt="{{ $album->title }}"/>
                        <div style="position:absolute;top:8px;right:8px;display:flex;gap:6px;">
                           <a href="#" class="toggle-album-visibility" data-album-slug="{{ $album->slug }}" data-is-public="{{ $album->is_public ? '1' : '0' }}" title="{{ $album->is_public ? 'Make Private' : 'Make Public' }}">
                              <div class="price__tag">
                                 <i class="icon__box">
                                    @if($album->is_public)
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.98 8.19C1.94 8.07 1.94 7.93 1.98 7.81C2.82 5.29 5.2 3.47 8 3.47C10.8 3.47 13.18 5.29 14.02 7.81C14.06 7.93 14.06 8.07 14.02 8.19C13.18 10.71 10.8 12.53 8 12.53C5.2 12.53 2.82 10.71 1.98 8.19Z" stroke="white" stroke-width="1.5"/><path d="M9.81 8C9.81 8.48 9.62 8.94 9.28 9.28C8.94 9.62 8.48 9.81 8 9.81C7.52 9.81 7.06 9.62 6.72 9.28C6.38 8.94 6.19 8.48 6.19 8C6.19 7.52 6.38 7.06 6.72 6.72C7.06 6.38 7.52 6.19 8 6.19C8.48 6.19 8.94 6.38 9.28 6.72C9.62 7.06 9.81 7.52 9.81 8Z" stroke="white" stroke-width="1.5"/></svg>
                                    @else
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.67 14.67C3.39 14.67 3.16 14.57 2.96 14.37C2.76 14.18 2.67 13.94 2.67 13.67V6.43C2.67 6.16 2.76 5.92 2.96 5.73C3.16 5.53 3.39 5.43 3.67 5.43H4.83V3.83C4.83 2.96 5.14 2.21 5.76 1.59C6.38 0.98 7.12 0.67 8 0.67C8.88 0.67 9.62 0.98 10.24 1.59C10.86 2.21 11.17 2.96 11.17 3.83V5.43H12.33C12.61 5.43 12.84 5.53 13.04 5.73C13.23 5.92 13.33 6.16 13.33 6.43V13.67C13.33 13.94 13.23 14.18 13.04 14.37C12.84 14.57 12.61 14.67 12.33 14.67H3.67Z" fill="white"/></svg>
                                    @endif
                                 </i>
                              </div>
                           </a>
                           <a href="{{ route('artist-dashboard.albums.edit', $album) }}">
                              <div class="price__tag"><i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-white.svg') }}" alt=""/></i></div>
                           </a>
                        </div>
                     </div>
                     <a href="{{ route('artist-dashboard.albums.edit', $album) }}">
                        <div class="card__footer">
                           <h3 class="f__h3__medium mr__top__12 f__capitalize">{{ $album->title }}</h3>
                           <p class="f__sml mr__top__08 f__capitalize">{{ $profile->artist_name }}</p>
                           <span class="f__sml" style="color:{{ $album->is_public ? '#0FD551' : '#ff6b6b' }};">{{ $album->is_public ? 'Public' : 'Private' }}</span>
                        </div>
                     </a>
                  </div>
                  @empty
                  <div class="card swiper-slide slider__slide__two">
                     <div class="slider__card__two">
                        <img src="{{ asset('frontend/assets/images/img-1.webp') }}" alt=""/>
                     </div>
                     <div class="card__footer">
                        <p class="f__sml mr__top__08">No albums yet.</p>
                     </div>
                  </div>
                  @endforelse
               </div>
            </div>
            <div class="swiper-navBtn swiper__nav__btn">
               <div class="swiper-button-next swiper__button__next"></div>
               <div class="swiper-button-prev swiper__button__prev"></div>
            </div>
         </div>
      </div>
   </div>
   <div class="content__one mr__top__48" id="podcast__wrap">
      <div class="heading__section justify__content__space">
         <h2 class="f__h2">Podcasts</h2>
         <a href="{{ route('artist-dashboard.podcasts') }}" class="view__all__btn">View all</a>
      </div>
      <div class="silder__section mr__top__20">
         <div class="slide-container slide__container swiper">
            <div class="slide-content slide__content__three">
               <div class="card-wrapper swiper-wrapper">
                  @forelse($profile->podcasts as $podcast)
                  <div class="card swiper-slide slider__slide__two">
                     <div class="slider__card__two" style="position:relative;">
                        <img src="{{ $podcast->image ?? asset('frontend/assets/images/img-6.webp') }}" alt="{{ $podcast->title }}"/>
                        <div style="position:absolute;top:8px;right:8px;display:flex;gap:6px;">
                           <a href="#" class="toggle-podcast-visibility" data-podcast-id="{{ $podcast->id }}" data-is-public="{{ $podcast->is_public ? '1' : '0' }}" title="{{ $podcast->is_public ? 'Make Private' : 'Make Public' }}">
                              <div class="price__tag">
                                 <i class="icon__box">
                                    @if($podcast->is_public)
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.98 8.19C1.94 8.07 1.94 7.93 1.98 7.81C2.82 5.29 5.2 3.47 8 3.47C10.8 3.47 13.18 5.29 14.02 7.81C14.06 7.93 14.06 8.07 14.02 8.19C13.18 10.71 10.8 12.53 8 12.53C5.2 12.53 2.82 10.71 1.98 8.19Z" stroke="white" stroke-width="1.5"/><path d="M9.81 8C9.81 8.48 9.62 8.94 9.28 9.28C8.94 9.62 8.48 9.81 8 9.81C7.52 9.81 7.06 9.62 6.72 9.28C6.38 8.94 6.19 8.48 6.19 8C6.19 7.52 6.38 7.06 6.72 6.72C7.06 6.38 7.52 6.19 8 6.19C8.48 6.19 8.94 6.38 9.28 6.72C9.62 7.06 9.81 7.52 9.81 8Z" stroke="white" stroke-width="1.5"/></svg>
                                    @else
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.67 14.67C3.39 14.67 3.16 14.57 2.96 14.37C2.76 14.18 2.67 13.94 2.67 13.67V6.43C2.67 6.16 2.76 5.92 2.96 5.73C3.16 5.53 3.39 5.43 3.67 5.43H4.83V3.83C4.83 2.96 5.14 2.21 5.76 1.59C6.38 0.98 7.12 0.67 8 0.67C8.88 0.67 9.62 0.98 10.24 1.59C10.86 2.21 11.17 2.96 11.17 3.83V5.43H12.33C12.61 5.43 12.84 5.53 13.04 5.73C13.23 5.92 13.33 6.16 13.33 6.43V13.67C13.33 13.94 13.23 14.18 13.04 14.37C12.84 14.57 12.61 14.67 12.33 14.67H3.67Z" fill="white"/></svg>
                                    @endif
                                 </i>
                              </div>
                           </a>
                           <a href="{{ route('artist-dashboard.podcasts.edit', $podcast) }}">
                              <div class="price__tag"><i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-white.svg') }}" alt=""/></i></div>
                           </a>
                        </div>
                     </div>
                     <a href="{{ route('artist-dashboard.podcasts.edit', $podcast) }}">
                        <div class="card__footer">
                           <h3 class="f__h3__medium mr__top__12 f__capitalize">{{ $podcast->title }}</h3>
                           <p class="f__sml mr__top__08 f__capitalize">{{ $profile->artist_name }}</p>
                           <span class="f__sml" style="color:{{ $podcast->is_public ? '#0FD551' : '#ff6b6b' }};">{{ $podcast->is_public ? 'Public' : 'Private' }}</span>
                        </div>
                     </a>
                  </div>
                  @empty
                  <div class="card swiper-slide slider__slide__two">
                     <div class="slider__card__two">
                        <img src="{{ asset('frontend/assets/images/img-6.webp') }}" alt=""/>
                     </div>
                     <div class="card__footer">
                        <p class="f__sml mr__top__08">No podcasts yet.</p>
                     </div>
                  </div>
                  @endforelse
               </div>
            </div>
            <div class="swiper-navBtn swiper__nav__btn">
               <div class="swiper-button-next swiper__button__next"></div>
               <div class="swiper-button-prev swiper__button__prev"></div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection

@push('scripts')
<script>
   @if(session('success'))
      showToast(@json(session('success')), 'success');
   @endif
   @if(session('error'))
      showToast(@json(session('error')), 'error');
   @endif

   // Song toggle public/private
   document.querySelectorAll('.toggle-song-visibility').forEach(function(link) {
      link.addEventListener('click', function(e) {
         e.preventDefault();
         var songId = this.dataset.songId;
         var isPublic = this.dataset.isPublic === '1';
         var action = isPublic ? 'private' : 'public';

         if (!confirm('Are you sure you want to make this song ' + action + '?')) return;

         fetch('{{ url("artist-dashboard/songs") }}/' + songId + '/toggle-public', {
            method: 'POST',
            headers: {
               'X-CSRF-TOKEN': '{{ csrf_token() }}',
               'Accept': 'application/json',
               'Content-Type': 'application/json'
            }
         })
         .then(function(res) { return res.json(); })
         .then(function(data) {
            if (data.success) {
               showToast(data.message, 'success');
               setTimeout(function() { window.location.reload(); }, 1000);
            } else {
               showToast(data.message || 'Failed to toggle song visibility.', 'error');
            }
         })
         .catch(function() {
            showToast('An error occurred. Please try again.', 'error');
         });
      });
   });

   // Album toggle public/private
   document.querySelectorAll('.toggle-album-visibility').forEach(function(link) {
      link.addEventListener('click', function(e) {
         e.preventDefault();
         var albumSlug = this.dataset.albumSlug;
         var isPublic = this.dataset.isPublic === '1';
         var action = isPublic ? 'private' : 'public';

         if (!confirm('Are you sure you want to make this album ' + action + '?')) return;

         fetch('{{ url("artist-dashboard/albums") }}/' + albumSlug + '/toggle-public', {
            method: 'POST',
            headers: {
               'X-CSRF-TOKEN': '{{ csrf_token() }}',
               'Accept': 'application/json',
               'Content-Type': 'application/json'
            }
         })
         .then(function(res) { return res.json(); })
         .then(function(data) {
            if (data.success) {
               showToast(data.message, 'success');
               setTimeout(function() { window.location.reload(); }, 1000);
            } else {
               showToast(data.message || 'Failed to toggle album visibility.', 'error');
            }
         })
         .catch(function() {
            showToast('An error occurred. Please try again.', 'error');
         });
      });
   });

   // Podcast toggle public/private
   document.querySelectorAll('.toggle-podcast-visibility').forEach(function(link) {
      link.addEventListener('click', function(e) {
         e.preventDefault();
         var podcastId = this.dataset.podcastId;
         var isPublic = this.dataset.isPublic === '1';
         var action = isPublic ? 'private' : 'public';

         if (!confirm('Are you sure you want to make this podcast ' + action + '?')) return;

         fetch('{{ url("artist-dashboard/podcasts") }}/' + podcastId + '/toggle-public', {
            method: 'POST',
            headers: {
               'X-CSRF-TOKEN': '{{ csrf_token() }}',
               'Accept': 'application/json',
               'Content-Type': 'application/json'
            }
         })
         .then(function(res) { return res.json(); })
         .then(function(data) {
            if (data.success) {
               showToast(data.message, 'success');
               setTimeout(function() { window.location.reload(); }, 1000);
            } else {
               showToast(data.message || 'Failed to toggle podcast visibility.', 'error');
            }
         })
         .catch(function() {
            showToast('An error occurred. Please try again.', 'error');
         });
      });
   });
</script>
@endpush
