@extends('frontend.layouts.app')

@section('title', 'Mellogia | My Profile')

@section('content')
<div class="body__content">
   <div class="content__two">
      <div class="slider__card">
         <img src="{{ $user->cover_photo ?? asset('frontend/assets/images/img-13.webp') }}" alt="{{ $user->name }}">
      </div>
      <div class="profile__detail">
         <div class="content__detail">
            <h2 class="f__h1">{{ $user->name }}</h2>
            <p class="mr__top__08">{{ $user->email }}</p>
            <a class="btn btn__wrap trans__bg__btn" href="{{ route('my-profile.edit') }}">
               <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <g clip-path="url(#clip0_edit)">
                     <path fill-rule="evenodd" clip-rule="evenodd" d="M14.7335 4.28579C13.3162 5.70312 9.9895 9.02912 9.17816 9.83779C9.00444 10.0113 8.7977 10.1482 8.57016 10.2405C7.9195 10.5105 6.33216 11.1331 5.8655 11.1645C5.72793 11.1737 5.58998 11.1534 5.4609 11.105C5.33183 11.0565 5.21461 10.981 5.11711 10.8835C5.01962 10.786 4.94411 10.6688 4.89566 10.5397C4.8472 10.4106 4.82691 10.2727 4.83616 10.1351C4.8675 9.66846 5.49016 8.08246 5.7555 7.43446C5.84816 7.20446 5.98616 6.99579 6.1615 6.82112L11.7148 1.26712C11.9839 0.998516 12.3486 0.847656 12.7288 0.847656C13.109 0.847656 13.4737 0.998516 13.7428 1.26712L14.7335 2.25779C15.0021 2.52689 15.153 2.89157 15.153 3.27179C15.153 3.65201 15.0021 4.01669 14.7335 4.28579Z" fill="white"/>
                     <path fill-rule="evenodd" clip-rule="evenodd" d="M5.66732 2.16699H3.33398C2.67094 2.16699 2.03506 2.43038 1.56622 2.89923C1.09738 3.36807 0.833984 4.00395 0.833984 4.66699V12.667C0.833984 13.3299 1.09784 13.9656 1.56661 14.4344C2.03537 14.9031 2.67105 15.1666 3.33398 15.167H12.0007C12.6636 15.1666 13.2993 14.9031 13.768 14.4344C14.2368 13.9656 14.5003 13.3299 14.5007 12.667V10.3337C14.5007 10.2011 14.448 10.0739 14.3542 9.98011C14.2604 9.88634 14.1333 9.83366 14.0007 9.83366C13.868 9.83366 13.7409 9.88634 13.6471 9.98011C13.5533 10.0739 13.5007 10.2011 13.5007 10.3337V12.667C13.5007 13.0648 13.3426 13.4463 13.0613 13.7277C12.78 14.009 12.3985 14.167 12.0007 14.167H3.33398C2.93616 14.167 2.55463 14.009 2.27332 13.7277C1.99202 13.4463 1.83398 13.0648 1.83398 12.667V4.66699C1.83398 4.26917 1.99202 3.88764 2.27332 3.60633C2.55463 3.32503 2.93616 3.16699 3.33398 3.16699H5.66732C5.79993 3.16699 5.9271 3.11431 6.02087 3.02055C6.11464 2.92678 6.16732 2.7996 6.16732 2.66699C6.16732 2.53438 6.11464 2.40721 6.02087 2.31344C5.9271 2.21967 5.79993 2.16699 5.66732 2.16699Z" fill="white"/>
                  </g>
                  <defs>
                     <clipPath id="clip0_edit"><rect width="16" height="16" fill="white"/></clipPath>
                  </defs>
               </svg>
               Edit Profile
            </a>
         </div>
         <div class="profile__links mr__top__56">
            <div class="links__wrap stats__wrapper">
               <div class="item__card__wrap">
                  <a href="{{ route('songs.liked') }}">
                     <div class="card__header">
                        <i class="icon__box">
                           <img src="{{ asset('frontend/assets/images/song-pink.svg') }}" alt="" />
                        </i>
                        <h3 class="f__h3">{{ $user->liked_songs_count ?? 0 }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Liked Songs</p>
                  </a>
               </div>
               <div class="item__card__wrap">
                  <a href="{{ route('albums.liked') }}">
                     <div class="card__header">
                        <i class="icon__box">
                           <img src="{{ asset('frontend/assets/images/album-pink.svg') }}" alt="" />
                        </i>
                        <h3 class="f__h3">{{ $user->liked_albums_count ?? 0 }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Liked Albums</p>
                  </a>
               </div>
               <div class="item__card__wrap">
                  <a href="{{ route('podcasts.liked') }}">
                     <div class="card__header">
                        <i class="icon__box">
                           <img src="{{ asset('frontend/assets/images/podcast-pink.svg') }}" alt="" />
                        </i>
                        <h3 class="f__h3">{{ $user->liked_podcasts_count ?? 0 }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Liked Podcasts</p>
                  </a>
               </div>
               <div class="item__card__wrap">
                  <a href="{{ route('playlists.index') }}">
                     <div class="card__header">
                        <i class="icon__box">
                           <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M16.07 20C15.27 20 14.6 19.72 14.04 19.16C13.48 18.6 13.2 17.92 13.2 17.12C13.2 16.32 13.47 15.65 14.02 15.09C14.56 14.53 15.22 14.25 16 14.25C16.27 14.25 16.52 14.28 16.76 14.33C17 14.38 17.23 14.46 17.45 14.58V6H22V7.78H18.95V17.15C18.95 17.94 18.67 18.61 18.11 19.17C17.55 19.72 16.87 20 16.07 20ZM3 16V14.5H10.65V16H3ZM3 11.75V10.25H14.83V11.75H3ZM3 7.5V6H14.83V7.5H3Z" fill="#E87DBB"/>
                           </svg>
                        </i>
                        <h3 class="f__h3">{{ $user->playlists_count ?? 0 }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Playlists</p>
                  </a>
               </div>
            </div>
         </div>
      </div>
   </div>

   {{-- Navigation Tabs --}}
   <div class="mr__top__48">
      <div class="links__wrap">
         <a class="btn btn__wrap trans__bg__btn hover__linear__btn" href="#liked__songs__wrap">Liked Songs</a>
         <a class="btn btn__wrap trans__bg__btn hover__linear__btn" href="#liked__albums__wrap">Liked Albums</a>
         <a class="btn btn__wrap trans__bg__btn hover__linear__btn" href="#purchased__podcasts__wrap">Purchased Podcasts</a>
         <a class="btn btn__wrap trans__bg__btn hover__linear__btn" href="#playlists__wrap">Playlists</a>
         <a class="btn btn__wrap trans__bg__btn hover__linear__btn" href="#followed__artists__wrap">Artists</a>
      </div>
   </div>

   {{-- Liked Songs Section --}}
   @if($likedSongs->count() > 0)
   <div class="content__three mr__top__48" id="liked__songs__wrap">
      <div class="heading__section justify__content__space">
         <h2 class="f__h2 f__capitalize">Liked Songs</h2>
         <a href="{{ route('songs.liked') }}" class="view__all__btn">View all</a>
      </div>
      <div class="list__table mr__top__16">
         <table class="table">
            <thead>
               <tr>
                  <th>#</th>
                  <th>TITLE</th>
                  <th>Artist</th>
                  <th>Album</th>
                  <th>Duration</th>
               </tr>
            </thead>
            <tbody>
               @foreach($likedSongs as $index => $song)
               <tr>
                  <td>{{ $index + 1 }}</td>
                  <td class="flex__data">
                     <div class="thumnail__box">
                        <img src="{{ $song->cover_image ?? asset('frontend/assets/images/Rectangle-2.webp') }}" alt="{{ $song->title }}">
                        <a href="#"><i class="icon__box"><img src="{{ asset('frontend/assets/images/play-btn.svg') }}" alt=""></i></a>
                     </div>
                     <a href="{{ route('songs.show', ['id' => $song->id, 'slug' => \Illuminate\Support\Str::slug($song->title)]) }}" style="color:inherit; text-decoration:none;">{{ $song->title }}</a>
                  </td>
                  <td>
                     @if($song->artist)
                        <a href="{{ route('artists.show', \Illuminate\Support\Str::slug($song->artist->artist_name)) }}" style="color:#c471ed; text-decoration:none;">{{ $song->artist->artist_name }}</a>
                     @else
                        Unknown
                     @endif
                  </td>
                  <td>{{ $song->album->title ?? 'Single' }}</td>
                  <td>{{ $song->duration ?? '0:00' }}</td>
               </tr>
               @endforeach
            </tbody>
         </table>
      </div>
   </div>
   @endif

   {{-- Liked Albums Section --}}
   @if($likedAlbums->count() > 0)
   <div class="content__one mr__top__48" id="liked__albums__wrap">
      <div class="heading__section justify__content__space">
         <h2 class="f__h2 f__capitalize">Liked Albums</h2>
         <a href="{{ route('albums.liked') }}" class="view__all__btn">View all</a>
      </div>
      <div class="silder__section mr__top__20">
         <div class="slide-container slide__container swiper" id="likedAlbumsSwiper">
            <div class="slide-content slide__content__two">
               <div class="card-wrapper swiper-wrapper">
                  @foreach($likedAlbums as $album)
                  <div class="card swiper-slide slider__slide__two">
                     <a href="{{ route('albums.show', ['id' => $album->id, 'slug' => \Illuminate\Support\Str::slug($album->title)]) }}">
                        <div class="slider__card__two">
                           <img src="{{ $album->cover_image ?? asset('frontend/assets/images/img-1.webp') }}" alt="{{ $album->title }}"/>
                        </div>
                        <div class="card__footer">
                           <h3 class="f__h3__medium mr__top__12 f__capitalize">{{ $album->title }}</h3>
                           <p class="f__sml mr__top__08 f__capitalize">{{ $album->artist->artist_name ?? 'Unknown' }}</p>
                        </div>
                     </a>
                  </div>
                  @endforeach
               </div>
            </div>
            <div class="swiper-navBtn swiper__nav__btn">
               <div class="swiper-button-next swiper__button__next"></div>
               <div class="swiper-button-prev swiper__button__prev"></div>
            </div>
         </div>
      </div>
   </div>
   @endif

   {{-- Purchased Podcasts Section --}}
   @if($purchasedPodcasts->count() > 0)
   <div class="content__one mr__top__48" id="purchased__podcasts__wrap">
      <div class="heading__section justify__content__space">
         <h2 class="f__h2 f__capitalize">Purchased Podcasts</h2>
      </div>
      <div class="silder__section mr__top__20">
         <div class="slide-container slide__container swiper" id="purchasedPodcastsSwiper">
            <div class="slide-content slide__content__two">
               <div class="card-wrapper swiper-wrapper">
                  @foreach($purchasedPodcasts as $podcast)
                  <div class="card swiper-slide slider__slide__two">
                     <a href="{{ route('podcasts.show', $podcast->id) }}">
                        <div class="slider__card__two">
                           <img src="{{ $podcast->image ?? asset('frontend/assets/images/img-6.webp') }}" alt="{{ $podcast->title }}"/>
                        </div>
                        <div class="card__footer">
                           <h3 class="f__h3__medium mr__top__12 f__capitalize">{{ $podcast->title }}</h3>
                           <p class="f__sml mr__top__08 f__capitalize">{{ $podcast->artist->artist_name ?? 'Unknown' }}</p>
                           @if($podcast->pivot->amount_paid)
                              <span class="f__sml" style="color:#10b981;">${{ number_format($podcast->pivot->amount_paid, 2) }}</span>
                           @endif
                        </div>
                     </a>
                  </div>
                  @endforeach
               </div>
            </div>
            <div class="swiper-navBtn swiper__nav__btn">
               <div class="swiper-button-next swiper__button__next"></div>
               <div class="swiper-button-prev swiper__button__prev"></div>
            </div>
         </div>
      </div>
   </div>
   @endif

   {{-- Playlists Section --}}
   @if($playlists->count() > 0)
   <div class="content__one mr__top__48" id="playlists__wrap">
      <div class="heading__section justify__content__space">
         <h2 class="f__h2 f__capitalize">Playlists</h2>
         <a href="{{ route('playlists.index') }}" class="view__all__btn">View all</a>
      </div>
      <div class="silder__section mr__top__20">
         <div class="slide-container slide__container swiper" id="playlistsSwiper">
            <div class="slide-content slide__content__two">
               <div class="card-wrapper swiper-wrapper">
                  @foreach($playlists as $playlist)
                  <div class="card swiper-slide slider__slide__two">
                     <a href="{{ route('playlists.show', $playlist) }}">
                        <div class="slider__card__two">
                           <img src="{{ $playlist->cover_image ?? asset('frontend/assets/images/img-1.webp') }}" alt="{{ $playlist->name }}"/>
                        </div>
                        <div class="card__footer">
                           <h3 class="f__h3__medium mr__top__12 f__capitalize">{{ $playlist->name }}</h3>
                           <p class="f__sml mr__top__08">{{ $playlist->songs_count ?? 0 }} songs</p>
                        </div>
                     </a>
                  </div>
                  @endforeach
               </div>
            </div>
            <div class="swiper-navBtn swiper__nav__btn">
               <div class="swiper-button-next swiper__button__next"></div>
               <div class="swiper-button-prev swiper__button__prev"></div>
            </div>
         </div>
      </div>
   </div>
   @endif

   {{-- Followed Artists Section --}}
   @if($followedArtists->count() > 0)
   <div class="content__one mr__top__48" id="followed__artists__wrap">
      <div class="heading__section justify__content__space">
         <h2 class="f__h2 f__capitalize">Followed Artists</h2>
         <a href="{{ route('artists.index') }}" class="view__all__btn">View all</a>
      </div>
      <div class="silder__section mr__top__20">
         <div class="slide-container slide__container swiper" id="followedArtistsSwiper">
            <div class="slide-content slide__content__two">
               <div class="card-wrapper swiper-wrapper">
                  @foreach($followedArtists as $artist)
                  <div class="card swiper-slide slider__slide__two">
                     <a href="{{ route('artists.show', \Illuminate\Support\Str::slug($artist->artist_name)) }}">
                        <div class="slider__card__two" style="display:flex; align-items:center; justify-content:center;">
                           <img src="{{ $artist->image ?? asset('frontend/assets/images/Rectangle-2.webp') }}" alt="{{ $artist->artist_name }}" style="border-radius:50%; width:150px; height:150px; object-fit:cover;"/>
                        </div>
                        <div class="card__footer" style="text-align:center;">
                           <h3 class="f__h3__medium mr__top__12 f__capitalize">{{ $artist->artist_name }}</h3>
                           <p class="f__sml mr__top__08">Artist</p>
                        </div>
                     </a>
                  </div>
                  @endforeach
               </div>
            </div>
            <div class="swiper-navBtn swiper__nav__btn">
               <div class="swiper-button-next swiper__button__next"></div>
               <div class="swiper-button-prev swiper__button__prev"></div>
            </div>
         </div>
      </div>
   </div>
   @endif
</div>
@endsection

@push('scripts')
<script>
   // Override showToast with inline-style version
   function showToast(message, type) {
      var bg = (type === 'error') ? '#ef4444' : (type === 'warning') ? '#f59e0b' : (type === 'info') ? '#3b82f6' : '#10b981';
      var el = document.createElement('div');
      el.innerHTML = '<span style="flex:1;">' + message + '</span><span style="cursor:pointer;opacity:0.7;margin-left:12px;" onclick="this.parentElement.remove()">&times;</span>';
      el.style.cssText = 'position:fixed;top:20px;right:20px;z-index:999999;background:' + bg + ';color:#fff;padding:16px 20px;border-radius:8px;font-size:14px;display:flex;align-items:center;min-width:300px;max-width:400px;box-shadow:0 4px 12px rgba(0,0,0,0.3);opacity:1;transition:opacity 0.3s;';
      document.body.appendChild(el);
      setTimeout(function() { el.style.opacity = '0'; setTimeout(function() { el.remove(); }, 300); }, 3000);
   }

   @if(session('success'))
      showToast(@json(session('success')), 'success');
   @endif
   @if(session('error'))
      showToast(@json(session('error')), 'error');
   @endif
</script>
@endpush
