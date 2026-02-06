@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Song - Processing')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Song or Album</h2>
        </div>
        <div class="form__wrapper">
            <div class="review__icon mr__top__40">
                <i class="icon__box"><img src="{{ asset('frontend/assets/images/thumbs-up.svg') }}" alt=""/></i>
            </div>
            <h2 class="mr__top__16">Hooray, your Song is on its way!</h2>
            <div class="form__section form__section__wo__bg mr__top__24">
                <div class="album__details__section">
                    <div class="top__detail__wrap">
                        <div class="image__box">
                            @if($song->cover_image)
                                <img src="{{ $song->cover_image }}" alt="{{ $song->title }}"/>
                            @else
                                <img src="{{ asset('frontend/assets/images/default-song-cover.webp') }}" alt="{{ $song->title }}"/>
                            @endif
                        </div>
                        <div class="profile__detail">
                            <div class="content__detail">
                                <h2 class="f__h1">{{ $song->title }}</h2>
                                <div class="img__wrap mr__top__08">
                                    <div class="thumb__img">
                                        @if($artistProfile->image)
                                            <img src="{{ $artistProfile->image }}" alt="{{ $artistProfile->artist_name }}">
                                        @else
                                            <img src="{{ asset('frontend/assets/images/default-artist.webp') }}" alt="{{ $artistProfile->artist_name }}">
                                        @endif
                                    </div>
                                    {{ $artistProfile->artist_name }}
                                    <svg width="3" height="3" viewBox="0 0 3 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="1.5" cy="1.5" r="1.5" fill="#D34AB9"/>
                                    </svg>
                                    1 Song
                                </div>
                            </div>
                            <div class="song__detail__info mr__top__30">
                                <div class="item__card__wrap">
                                    <p>Release Date<span>{{ $song->release_date ? $song->release_date->format('d-m-Y') : 'Not set' }}</span></p>
                                    <p class="mr__top__30">Genre<span>{{ $song->genre ? $song->genre->name : 'Not set' }}</span></p>
                                </div>
                                <div class="item__card__wrap">
                                    <p>Language<span>{{ $song->language ? $song->language->name : 'Not set' }}</span></p>
                                    <p class="mr__top__30">Explicit<span>{{ $song->is_explicit ? 'Yes' : 'No' }}</span></p>
                                </div>
                                <div class="item__card__wrap">
                                    <p>Label<span>{{ $song->copyright_info ?: 'Independent' }}</span></p>
                                    <p class="mr__top__30">Status<span class="status__badge status__{{ $song->approval_status }}">{{ ucfirst($song->approval_status) }}</span></p>
                                </div>
                            </div>
                            <div class="two__col__wrap mr__top__30">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_394_11717)">
                                        <path d="M8.00013 0.160156C1.9649 0.160156 -1.80712 6.69349 1.2105 11.9202C4.22811 17.1468 11.7722 17.1468 14.7898 11.9202C15.4779 10.7283 15.8401 9.37636 15.8401 8.00016C15.8356 3.67214 12.3282 0.164731 8.00013 0.160156ZM7.6986 3.77862C8.39497 3.77859 8.8302 4.53241 8.48203 5.13551C8.13388 5.7386 7.26341 5.73864 6.9152 5.13558C6.83578 4.99805 6.79398 4.84204 6.79398 4.68323C6.79398 4.18364 7.199 3.77864 7.6986 3.77862ZM8.60321 12.2217C7.93705 12.2217 7.39706 11.6817 7.39706 11.0155V8.00016C6.93281 8.00016 6.64265 7.49759 6.87478 7.09554C6.9825 6.90896 7.18161 6.79401 7.39706 6.794C8.06318 6.79403 8.60321 7.33404 8.60321 8.00016V11.0155C9.06746 11.0155 9.35762 11.5181 9.12549 11.9202C9.01777 12.1067 8.81866 12.2217 8.60321 12.2217Z" fill="#FCA62B"></path>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_394_11717">
                                            <rect width="16" height="16" fill="white"></rect>
                                        </clipPath>
                                    </defs>
                                </svg>
                                <p>We're processing your song and uploading it to streaming platforms</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="links__wrap justify__content__end mr__top__30">
                    <a href="{{ route('artist-dashboard.songs') }}" class="btn__wrap">Done</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .status__badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    .status__pending {
        background: #FCA62B;
        color: #000;
    }
    .status__approved {
        background: #22c55e;
        color: #fff;
    }
    .status__rejected {
        background: #ef4444;
        color: #fff;
    }
    .status__draft {
        background: #6b7280;
        color: #fff;
    }
</style>
@endpush
