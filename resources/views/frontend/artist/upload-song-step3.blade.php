@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Song - Review')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Song</h2>
        </div>
        <div class="form__wrapper">
            <div class="review__icon mr__top__40">
                <i class="icon__box"><img src="{{ asset('frontend/assets/images/eye.svg') }}" alt=""/></i>
            </div>
            <h2 class="mr__top__16">You're there! Preview your release details</h2>
            <form action="{{ route('artist-dashboard.upload-song.submit') }}" method="POST">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger mr__btm__20">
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
                                @if(!empty($songData['cover_path']))
                                    <img src="{{ asset('storage/' . $songData['cover_path']) }}" alt="{{ $songData['title'] }}"/>
                                @else
                                    <img src="{{ asset('frontend/assets/images/default-song-cover.webp') }}" alt="{{ $songData['title'] }}"/>
                                @endif
                            </div>
                            <div class="profile__detail">
                                <div class="content__detail">
                                    <h2 class="f__h1">{{ $songData['title'] }}</h2>
                                    <div class="img__wrap mr__top__08">
                                        <div class="thumb__img">
                                            @if($artistProfile->image)
                                                <img src="{{ $artistProfile->image }}" alt="{{ $artistProfile->artist_name }}">
                                            @else
                                                <img src="{{ asset('frontend/assets/images/default-artist.webp') }}" alt="{{ $artistProfile->artist_name }}">
                                            @endif
                                        </div>
                                        {{ $artistProfile->artist_name }}
                                    </div>
                                    <a href="{{ route('artist-dashboard.upload-song.step1') }}">
                                        <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit.svg') }}" alt="Edit"></i>
                                    </a>
                                </div>
                                <div class="song__detail__info mr__top__30">
                                    <div class="item__card__wrap">
                                        <p>Release Date<span>{{ \Carbon\Carbon::parse($songData['release_date'])->format('d-m-Y') }}</span></p>
                                        <p class="mr__top__30">Genre<span>{{ $genre ? $genre->name : 'Not set' }}</span></p>
                                    </div>
                                    <div class="item__card__wrap">
                                        <p>Language<span>{{ $language ? $language->name : 'Not set' }}</span></p>
                                        <p class="mr__top__30">Explicit<span>{{ $songData['is_explicit'] ? 'Yes' : 'No' }}</span></p>
                                    </div>
                                    <div class="item__card__wrap">
                                        <p>Label<span>{{ $songData['copyright_info'] ?: 'Independent' }}</span></p>
                                        <p class="mr__top__30">Collaborator<span>{{ $songData['has_collaborator'] ? 'Yes' : 'No' }}</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <input type="checkbox" class="checkbox__unique @error('confirmation') is-invalid @enderror" name="confirmation" value="1" required>
                        <label for="confirmation" class="checkbox__label">I confirm that all details are correct and I'm ready to submit this release for distribution. *</label>
                    </div>

                    <div class="links__wrap justify__content__end">
                        <a href="{{ route('artist-dashboard.upload-song.step2') }}" class="btn__wrap trans__bg__btn mr__top__48">Back</a>
                        <button type="submit" class="btn__wrap submit__btn mr__top__48">Upload</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
