@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Artist Dashboard')

@section('content')
<div class="body__content">
   <div class="content__two">
      <div class="slider__card">
         <img src="{{ $profile->cover_photo ?? $profile->image ?? asset('frontend/assets/images/Rectangle-2.webp') }}" alt="{{ $profile->artist_name }}">
      </div>
      <div class="profile__detail">
         <div class="content__detail">
            <h2 class="f__h1">{{ $profile->artist_name }}</h2>
            <p class="mr__top__08">{{ optional($profile->user)->name ?? 'Artist' }}</p>
         </div>
         <div class="profile__links mr__top__56">
            <div class="links__wrap stats__wrapper">
               <div class="item__card__wrap">
                  <a href="{{ route('artist-profile.show') }}">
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
                        <h3 class="f__h3">{{ $stats['songs_count'] ?? 0 }}</h3>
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
                        <h3 class="f__h3">{{ $stats['albums_count'] ?? 0 }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Albums</p>
                  </a>
               </div>
               <div class="item__card__wrap">
                  <a href="#">
                     <div class="card__header">
                        <i class="icon__box">
                           <img src="{{ asset('frontend/assets/images/podcast-pink.svg') }}" alt="" />
                        </i>
                        <h3 class="f__h3">{{ $profile->podcasts_count ?? 0 }}</h3>
                     </div>
                     <p class="mr__top__10 f__capitalize">Podcasts</p>
                  </a>
               </div>
            </div>
            <div class="links__wrap">
               <div class="btn__link__wrap">
                  <a href="{{ route('artist-profile.show') }}"><i class="icon__box"><img src="{{ asset('frontend/assets/images/share-btn.svg') }}"></i>Share</a>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="dashboard__stats__wrap mr__top__56">
      <div class="single__item__card__wrap">
         <a href="{{ route('artist-dashboard.songs') }}">
            <div class="card__header align__item__start">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/play-violet.svg') }}" alt=""/></i>
               <div class="card__trend justify__content__space">
                  <i class="icon__box"><img src="{{ asset('frontend/assets/images/growth.svg') }}" alt=""/></i>
                  <p>+18% this week</p>
               </div>
            </div>
            <div class="card__body">
               <p>Total Plays</p>
               <h3 class="mr__top__12">{{ number_format($stats['total_plays'] ?? 0) }}</h3>
            </div>
         </a>
      </div>
      <div class="single__item__card__wrap">
         <a href="{{ route('artist-profile.show') }}">
            <div class="card__header align__item__start">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/user-violet.svg') }}" alt=""/></i>
               <div class="card__trend justify__content__space">
                  <i class="icon__box"><img src="{{ asset('frontend/assets/images/growth.svg') }}" alt=""/></i>
                  <p>+18% this week</p>
               </div>
            </div>
            <div class="card__body">
               <p>Total Followers</p>
               <h3 class="mr__top__12">{{ number_format($stats['total_followers'] ?? 0) }}</h3>
            </div>
         </a>
      </div>
      <div class="single__item__card__wrap">
         <a href="#">
            <div class="card__header align__item__start">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/wallet-violet.svg') }}" alt=""/></i>
               <div class="card__trend justify__content__space">
                  <i class="icon__box"><img src="{{ asset('frontend/assets/images/growth.svg') }}" alt=""/></i>
                  <p>+18% this week</p>
               </div>
            </div>
            <div class="card__body">
               <p>Earnings (This Month)</p>
               <h3 class="mr__top__12">${{ number_format($stats['earnings_this_month'] ?? 0, 2) }}</h3>
            </div>
         </a>
      </div>
      <div class="single__item__card__wrap">
         <a href="#">
            <div class="card__header align__item__start">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/podcast-violet.svg') }}" alt=""/></i>
               <div class="card__trend justify__content__space">
                  <i class="icon__box"><img src="{{ asset('frontend/assets/images/growth.svg') }}" alt=""/></i>
                  <p>+18% this week</p>
               </div>
            </div>
            <div class="card__body">
               <p>Paid Podcast Sales</p>
               <h3 class="mr__top__12">{{ $stats['paid_podcast_sales'] ?? 0 }}</h3>
            </div>
         </a>
      </div>
   </div>
   <div class="overview__wrap mr__top__24">
      <div class="heading__section justify__content__space">
         <h2 class="f__h2">Performance Overview</h2>
         <div class="links__wrap">
            <div class="links__wrap">
               <a href="#" class="view__all__btn">Last 7 days</a>
               <a href="#" class="view__all__btn">30 days</a>
               <a href="#" class="view__all__btn">90 days</a>
            </div>
         </div>
      </div>
   </div>
   <div class="content__five mr__top__24">
      <div class="single__item__card">
         <div class="heading__section">
            <i class="icon__box"><img src="{{ asset('frontend/assets/images/song-white.svg') }}" alt=""/></i>
            <div class="content">
               <h3>Songs</h3>
               <p class="mr__top__08">{{ $stats['songs_count'] ?? 0 }} Songs • {{ $stats['albums_count'] ?? 0 }} Albums</p>
            </div>
         </div>
         <div class="links__wrap mr__top__20">
            <a href="{{ route('artist-dashboard.songs.create') }}" class="btn__wrap btn__purple">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/upload-white.svg') }}" alt=""/></i>
               Upload Song
            </a>
            <a href="{{ route('artist-dashboard.songs') }}" class="btn__wrap trans__bg__btn">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/manage-white.svg') }}" alt=""/></i>
               Manage Song
            </a>
         </div>
      </div>
      <div class="single__item__card">
         <div class="heading__section">
            <i class="icon__box"><img src="{{ asset('frontend/assets/images/song-white.svg') }}" alt=""/></i>
            <div class="content">
               <h3>Podcasts</h3>
               <p class="mr__top__08">{{ $profile->podcasts_count ?? 0 }} Podcasts</p>
            </div>
         </div>
         <div class="links__wrap mr__top__20">
            <a href="#" class="btn__wrap">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/upload-white.svg') }}" alt=""/></i>
               Upload Podcast Episode
            </a>
            <a href="#" class="btn__wrap trans__bg__btn">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/manage-white.svg') }}" alt=""/></i>
               Manage Podcasts
            </a>
         </div>
      </div>
   </div>
</div>
@endsection
