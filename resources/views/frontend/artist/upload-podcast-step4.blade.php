@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Podcast - Step 4')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Podcast Episode</h2>
        </div>
        <div class="form__wrapper">
            <div class="review__icon mr__top__40">
                <i class="icon__box"><img src="{{ asset('frontend/assets/images/eye.svg') }}" alt="Review"/></i>
            </div>
            <h2 class="mr__top__16">You're there! Preview your podcast details</h2>
            <form action="{{ route('artist-dashboard.upload-podcast.submit') }}" method="POST">
                @csrf

                @if(session('error'))
                <div>
                    {{ session('error') }}
                </div>
                @endif

                @if ($errors->any())
                <div>
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="form__section form__section__wo__bg mr__top__24">
                    <div class="album__details__section">
                        <div class="top__detail__wrap">
                            <div class="image__box">
                                @if(!empty($podcastData['cover_path']))
                                    <img src="{{ asset('storage/' . $podcastData['cover_path']) }}" alt="{{ $podcastData['title'] ?? 'Podcast Cover' }}"/>
                                @else
                                    <img src="{{ asset('frontend/assets/images/default-song-cover.webp') }}" alt="{{ $podcastData['title'] ?? 'Podcast Cover' }}"/>
                                @endif
                            </div>
                            <div class="profile__detail">
                                <div class="content__detail">
                                    <h2 class="f__h1">{{ $podcastData['title'] ?? 'Untitled Podcast' }}</h2>
                                    <div class="img__wrap mr__top__08">
                                        <div class="thumb__img">
                                            @if($artistProfile->image)
                                                <img src="{{ $artistProfile->image }}" alt="{{ $artistProfile->artist_name }}">
                                            @else
                                                <img src="{{ asset('frontend/assets/images/default-artist.webp') }}" alt="{{ $artistProfile->artist_name }}">
                                            @endif
                                        </div>
                                        {{ $artistProfile->artist_name ?? 'Unknown Artist' }}
                                    </div>
                                    <a href="{{ route('artist-dashboard.upload-podcast.step1') }}">
                                        <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit.svg') }}" alt="Edit"></i>
                                    </a>
                                </div>
                                <div class="song__detail__info mr__top__30">
                                    <div class="item__card__wrap">
                                        <p>Category<span>{{ $category ? $category->name : 'Not specified' }}</span></p>
                                        <p class="mr__top__30">Release Date<span>{{ isset($podcastData['release_date']) ? \Carbon\Carbon::parse($podcastData['release_date'])->format('d-m-Y') : 'Today' }}</span></p>
                                    </div>
                                    <div class="item__card__wrap">
                                        <p>Price<span>{{ isset($podcastData['price']) && $podcastData['price'] > 0 ? '$' . number_format($podcastData['price'], 2) : 'Free' }}</span></p>
                                        <p class="mr__top__30">Visibility<span>{{ ($podcastData['is_public'] ?? true) ? 'Public' : 'Private' }}</span></p>
                                    </div>
                                    <div class="item__card__wrap">
                                        <p>Label<span>{{ $podcastData['label'] ?: 'Independent' }}</span></p>
                                        @if(!empty($podcastData['release_time']))
                                        <p class="mr__top__30">Release Time<span>{{ $podcastData['release_time'] }}</span></p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(!empty($podcastData['description']))
                        <div class="mr__top__24" style="border-top:1px solid rgba(255,255,255,0.12); padding-top:16px;">
                            <p style="font-size:clamp(var(--sx-heading-font-size), 1.1vw, var(--body-copy-md)); color:var(--font-color-gray);">Description</p>
                            <p class="mr__top__08" style="color:rgba(255,255,255,0.7); line-height:1.6;">{{ $podcastData['description'] }}</p>
                        </div>
                        @endif

                        @if(!empty($podcastData['audio_original_name']))
                        <div class="mr__top__24" style="border-top:1px solid rgba(255,255,255,0.12); padding-top:16px;">
                            <p style="font-size:clamp(var(--sx-heading-font-size), 1.1vw, var(--body-copy-md)); color:var(--font-color-gray);">Video File</p>
                            <p class="mr__top__08" style="color:var(--font-color-white);">{{ $podcastData['audio_original_name'] }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="form-group form__group">
                        <input type="checkbox" class="checkbox__unique @error('final_confirmation') is-invalid @enderror" name="final_confirmation" id="final_confirmation" value="1" required>
                        <label for="final_confirmation" class="checkbox__label">I have reviewed all details and confirm this podcast is ready for upload. *</label>
                    </div>

                    <div class="links__wrap justify__content__end">
                        <a href="{{ route('artist-dashboard.upload-podcast.step3') }}" class="btn__wrap trans__bg__btn mr__top__48">Back</a>
                        <button type="submit" class="btn__wrap submit__btn mr__top__48">Upload</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
