@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Artist Dashboard')

@section('content')
<div class="body__content">
   <div class="content__two">
      <div class="slider__card">
         @if($profile->cover_photo)
            <img src="{{ $profile->cover_photo }}" alt="{{ $profile->artist_name }}">
         @elseif($profile->image)
            <img src="{{ $profile->image }}" alt="{{ $profile->artist_name }}">
         @else
            <img src="{{ asset('frontend/assets/images/Rectangle-2.webp') }}" alt="{{ $profile->artist_name }}">
         @endif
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
                  <a href="{{ route('artist-dashboard.podcasts') }}">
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
                  {{-- <p>+18% this week</p> --}}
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
                  {{-- <p>+18% this week</p> --}}
               </div>
            </div>
            <div class="card__body">
               <p>Total Followers</p>
               <h3 class="mr__top__12">{{ number_format($stats['total_followers'] ?? 0) }}</h3>
            </div>
         </a>
      </div>
      <div class="single__item__card__wrap">
         <a href="{{ route('artist-dashboard.earnings') }}">
            <div class="card__header align__item__start">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/wallet-violet.svg') }}" alt=""/></i>
               <div class="card__trend justify__content__space">
                  <i class="icon__box"><img src="{{ asset('frontend/assets/images/growth.svg') }}" alt=""/></i>
                  {{-- <p>+18% this week</p> --}}
               </div>
            </div>
            <div class="card__body">
               <p>Earnings (This Month)</p>
               <h3 class="mr__top__12">${{ number_format($stats['earnings_this_month'] ?? 0, 2) }}</h3>
            </div>
         </a>
      </div>
      <div class="single__item__card__wrap">
         <a href="{{ route('artist-dashboard.earnings') }}">
            <div class="card__header align__item__start">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/podcast-violet.svg') }}" alt=""/></i>
               <div class="card__trend justify__content__space">
                  <i class="icon__box"><img src="{{ asset('frontend/assets/images/growth.svg') }}" alt=""/></i>
                  {{-- <p>+18% this week</p> --}}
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
         <div class="links__wrap chart__period__links">
            <a href="#" class="chart-period-btn" data-days="7">Last 7 days</a>
            <a href="#" class="chart-period-btn active" data-days="30">30 days</a>
            <a href="#" class="chart-period-btn" data-days="90">90 days</a>
         </div>
      </div>
      <div class="chart__container mr__top__16">
         <div class="chart__legend">
            <label>
               <span class="chart__legend__dot" style="background: #8B5CF6;"></span>
               Plays
            </label>
            <label>
               <span class="chart__legend__dot" style="background: #EC4899;"></span>
               Likes
            </label>
            <label>
               <span class="chart__legend__dot" style="background: #10B981;"></span>
               Followers
            </label>
         </div>
         <div class="chart__canvas__wrap">
            <canvas id="performanceChart"></canvas>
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
            <a href="{{ route('artist-dashboard.upload-song.step1') }}" class="btn__wrap btn__purple">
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
            <a href="{{ route('artist-dashboard.upload-podcast.step1') }}" class="btn__wrap btn__purple">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/upload-white.svg') }}" alt=""/></i>
               Upload Podcast Episode
            </a>
            <a href="{{ route('artist-dashboard.podcasts') }}" class="btn__wrap trans__bg__btn">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/manage-white.svg') }}" alt=""/></i>
               Manage Podcasts
            </a>
         </div>
      </div>
      <div class="single__item__card">
         <div class="heading__section">
            <i class="icon__box"><img src="{{ asset('frontend/assets/images/song-white.svg') }}" alt=""/></i>
            <div class="content">
               <h3>Albums</h3>
               <p class="mr__top__08">{{ $stats['albums_count'] ?? 0 }} Albums</p>
            </div>
         </div>
         <div class="links__wrap mr__top__20">
            <a href="{{ route('artist-dashboard.upload-album.step1') }}" class="btn__wrap btn__purple">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/upload-white.svg') }}" alt=""/></i>
               Upload Album
            </a>
            <a href="{{ route('artist-dashboard.albums') }}" class="btn__wrap trans__bg__btn">
               <i class="icon__box"><img src="{{ asset('frontend/assets/images/manage-white.svg') }}" alt=""/></i>
               Manage Albums
            </a>
         </div>
      </div>
   </div>
</div>
@endsection

@push('styles')
<style>
.overview__wrap {
   width: 100%;
   min-width: 0;
   height:auto;
}
.overview__wrap .heading__section {
   flex-wrap: wrap;
   gap: 12px;
}
.chart__period__links {
   display: flex;
   gap: 8px;
   flex-wrap: wrap;
}
.chart-period-btn {
   padding: 6px 14px;
   border-radius: 6px;
   font-size: 13px;
   transition: all 0.2s;
   border: 1px solid rgba(255,255,255,0.1);
   color: #b3b3b3;
   text-decoration: none;
   white-space: nowrap;
}
.chart-period-btn.active {
   background: #8B5CF6;
   color: #fff;
   border-color: #8B5CF6;
}
.chart-period-btn:hover:not(.active) {
   background: rgba(255,255,255,0.08);
   color: #fff;
}
.chart__container {
   position: relative;
   width: 100%;
   min-width: 0;
   background: rgba(255,255,255,0.03);
   border: 1px solid rgba(255,255,255,0.06);
   border-radius: 12px;
   padding: 20px;
   overflow: hidden;
   box-sizing: border-box;
}
.chart__legend {
   display: flex;
   gap: 20px;
   margin-bottom: 16px;
   flex-wrap: wrap;
}
.chart__legend label {
   display: flex;
   align-items: center;
   gap: 8px;
   color: #b3b3b3;
   font-size: 13px;
   cursor: default;
}
.chart__legend__dot {
   width: 12px;
   height: 12px;
   border-radius: 3px;
   display: inline-block;
   flex-shrink: 0;
}
.chart__canvas__wrap {
   position: relative;
   width: 100%;
   height: 300px;
   min-width: 0;
}
.chart__canvas__wrap canvas {
   display: block;
   width: 100% !important;
   height: 100% !important;
}
@media (max-width: 768px) {
   .chart__canvas__wrap {
      height: 220px;
   }
   .chart__container {
      padding: 14px;
   }
   .chart__period__links {
      gap: 6px;
   }
   .chart-period-btn {
      padding: 5px 10px;
      font-size: 12px;
   }
}
@media (max-width: 480px) {
   .chart__canvas__wrap {
      height: 180px;
   }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    @if(session('success'))
        showToast(@json(session('success')), 'success');
    @endif
    @if(session('error'))
        showToast(@json(session('error')), 'error');
    @endif
</script>
<script>
(function() {
    var chartData = @json($chartData);
    var ctx = document.getElementById('performanceChart').getContext('2d');

    // Create gradient fills
    var playsGradient = ctx.createLinearGradient(0, 0, 0, 300);
    playsGradient.addColorStop(0, 'rgba(139, 92, 246, 0.3)');
    playsGradient.addColorStop(1, 'rgba(139, 92, 246, 0.0)');

    var likesGradient = ctx.createLinearGradient(0, 0, 0, 300);
    likesGradient.addColorStop(0, 'rgba(236, 72, 153, 0.25)');
    likesGradient.addColorStop(1, 'rgba(236, 72, 153, 0.0)');

    var followersGradient = ctx.createLinearGradient(0, 0, 0, 300);
    followersGradient.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
    followersGradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

    var performanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Plays',
                    data: chartData.plays,
                    borderColor: '#8B5CF6',
                    backgroundColor: playsGradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#8B5CF6',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2,
                },
                {
                    label: 'Likes',
                    data: chartData.likes,
                    borderColor: '#EC4899',
                    backgroundColor: likesGradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#EC4899',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2,
                },
                {
                    label: 'Followers',
                    data: chartData.followers,
                    borderColor: '#10B981',
                    backgroundColor: followersGradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#10B981',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(17, 17, 27, 0.95)',
                    titleColor: '#fff',
                    bodyColor: '#b3b3b3',
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: { size: 13, weight: '600' },
                    bodyFont: { size: 12 },
                    displayColors: true,
                    boxPadding: 4,
                    usePointStyle: true,
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(255,255,255,0.04)',
                        drawBorder: false,
                    },
                    ticks: {
                        color: 'rgba(255,255,255,0.4)',
                        font: { size: 11 },
                        maxTicksLimit: 10,
                        maxRotation: 0,
                    },
                    border: { display: false }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(255,255,255,0.04)',
                        drawBorder: false,
                    },
                    ticks: {
                        color: 'rgba(255,255,255,0.4)',
                        font: { size: 11 },
                        precision: 0,
                    },
                    border: { display: false }
                }
            }
        }
    });

    // Period switcher buttons
    document.querySelectorAll('.chart-period-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var days = parseInt(this.getAttribute('data-days'));

            // Update active state
            document.querySelectorAll('.chart-period-btn').forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');

            // Fetch new data via AJAX
            fetch('{{ route("artist-dashboard.index") }}?chart_days=' + days, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                performanceChart.data.labels = data.labels;
                performanceChart.data.datasets[0].data = data.plays;
                performanceChart.data.datasets[1].data = data.likes;
                performanceChart.data.datasets[2].data = data.followers;
                performanceChart.update();
            })
            .catch(function(err) { console.error('Chart update failed:', err); });
        });
    });
})();
</script>
@endpush
