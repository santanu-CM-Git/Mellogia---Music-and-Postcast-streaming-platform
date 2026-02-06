@extends('frontend.layouts.artist')

@section('title', 'Mellogia | My Podcasts')

@section('content')
<div class="body__content">
    <div class="content__two">
        <div class="slider__card">
            @if($artist->image)
                @if(Str::startsWith($artist->image, ['http://', 'https://']))
                    <img src="{{ $artist->image }}" alt="{{ $artist->artist_name }}">
                @else
                    <img src="{{ asset('storage/' . $artist->image) }}" alt="{{ $artist->artist_name }}">
                @endif
            @else
                <img src="{{ asset('frontend/assets/images/img-13.webp') }}" alt="{{ $artist->artist_name }}">
            @endif
        </div>
        <div class="profile__detail">
            <div class="content__detail">
                <h2 class="f__h1">{{ $artist->artist_name }}</h2>
                <p class="mr__top__08">{{ $artist->bio ?? '' }}</p>
            </div>
            <div class="profile__links mr__top__56">
                <div class="links__wrap stats__wrapper">
                    <div class="item__card__wrap">
                        <a href="#">
                            <div class="card__header">
                                <i class="icon__box">
                                    <img src="{{ asset('frontend/assets/images/user-pink.svg') }}" alt="" />
                                </i>
                                <h3 class="f__h3">{{ str_pad($stats['followers_count'] ?? 0, 2, '0', STR_PAD_LEFT) }}</h3>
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
                                <h3 class="f__h3">{{ str_pad($stats['songs_count'] ?? 0, 2, '0', STR_PAD_LEFT) }}</h3>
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
                                <h3 class="f__h3">{{ str_pad($stats['albums_count'] ?? 0, 2, '0', STR_PAD_LEFT) }}</h3>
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
                                <h3 class="f__h3">{{ str_pad($podcasts->total(), 2, '0', STR_PAD_LEFT) }}</h3>
                            </div>
                            <p class="mr__top__10 f__capitalize">Podcasts</p>
                        </a>
                    </div>
                </div>
                <div class="links__wrap">
                    <div class="btn__link__wrap">
                        <a href="{{ route('artist-dashboard.upload-podcast.step1') }}" class="btn__wrap btn__white">
                            <i class="icon__box">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.50033 16.5002H16.5003V13.7502H18.3337V17.4169C18.3336 17.9231 17.9232 18.3336 17.417 18.3336H4.58366C4.07747 18.3336 3.66711 17.9231 3.66699 17.4169V13.7502H5.50033V16.5002ZM10.422 4.33116C10.7821 4.03751 11.3128 4.05823 11.6484 4.39383L15.7734 8.51883L14.4772 9.81508L11.917 7.25483V14.6669H10.0837V7.25483L7.52344 9.81508L6.22721 8.51883L10.3522 4.39383L10.422 4.33116Z" fill="currentColor"/>
                                </svg>
                            </i>
                            Upload Podcast
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content__one mr__top__56">
        <div class="heading__wrap justify__content__space">
            <h2 class="f__h2__large f__capitalize">Podcasts</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success mr__top__16">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mr__top__16">{{ session('error') }}</div>
        @endif

        @if(session('info'))
            <div class="alert alert-info mr__top__16">{{ session('info') }}</div>
        @endif

        @if($podcasts->isEmpty())
            <div class="empty__state mr__top__30">
                <p>You haven't uploaded any podcasts yet.</p>
                <a href="{{ route('artist-dashboard.upload-podcast.step1') }}" class="btn__wrap btn__white mr__top__16">Upload Your First Podcast</a>
            </div>
        @else
            <div class="pagination__section pagination__section__wrap mr__top__20">
                @foreach($podcasts as $podcast)
                    <div class="item__card">
                        <div class="image__box">
                            @php
                                $coverImage = $podcast->cover_image ?? $podcast->image ?? null;
                                $coverUrl = null;
                                if ($coverImage) {
                                    $coverUrl = Str::startsWith($coverImage, ['http://', 'https://']) ? $coverImage : asset('storage/' . $coverImage);
                                }
                            @endphp
                            @if($coverUrl)
                                <img src="{{ $coverUrl }}" alt="{{ $podcast->title }}"/>
                            @else
                                <img src="{{ asset('frontend/assets/images/image-2.webp') }}" alt="{{ $podcast->title }}"/>
                            @endif
                            <a href="{{ route('podcasts.show', $podcast->id) }}" target="_blank">
                                <i class="icon__box">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.5 3.5L10.5 8L5.5 12.5V3.5Z" fill="currentColor"/>
                                    </svg>
                                </i>
                            </a>
                        </div>
                        <div class="card__footer">
                            <h3 class="mr__top__12 f__capitalize">{{ $podcast->title }}</h3>
                            <p class="mr__top__08 f__capitalize">
                                @if($podcast->category)
                                    <span class="badge badge-secondary">{{ $podcast->category->name }}</span>
                                @endif
                                <span class="badge {{ $podcast->is_public ? 'badge-success' : 'badge-warning' }}">
                                    {{ $podcast->is_public ? 'Public' : 'Private' }}
                                </span>
                                @if($podcast->price > 0)
                                    <span class="badge badge-primary">${{ number_format($podcast->price, 2) }}</span>
                                @else
                                    <span class="badge badge-info">Free</span>
                                @endif
                            </p>
                            @if($podcast->release_date)
                                <p class="mr__top__04 text-muted small">
                                    Released: {{ \Carbon\Carbon::parse($podcast->release_date)->format('M d, Y') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($podcasts->hasPages())
                <div class="pagination__wrap mr__top__30">
                    {{ $podcasts->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

<style>
.badge {
    display: inline-block;
    padding: 0.25em 0.5em;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: 4px;
    margin-right: 4px;
}

.badge-secondary {
    background-color: rgba(108, 117, 125, 0.8);
    color: #fff;
}

.badge-success {
    background-color: rgba(40, 167, 69, 0.8);
    color: #fff;
}

.badge-warning {
    background-color: rgba(255, 193, 7, 0.8);
    color: #212529;
}

.badge-primary {
    background-color: rgba(0, 123, 255, 0.8);
    color: #fff;
}

.badge-info {
    background-color: rgba(23, 162, 184, 0.8);
    color: #fff;
}

.empty__state {
    text-align: center;
    padding: 40px 20px;
    background: rgba(255,255,255,0.03);
    border-radius: 12px;
}
</style>
@endsection
