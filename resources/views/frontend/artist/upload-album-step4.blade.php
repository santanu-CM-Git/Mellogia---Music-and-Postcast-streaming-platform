@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Album - Review')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Album</h2>
        </div>

        @if(session('error'))
            <div class="alert alert-danger mr__top__16">{{ session('error') }}</div>
        @endif

        <div class="form__wrapper">
            <div class="review__icon mr__top__40">
                <i class="icon__box"><img src="{{ asset('frontend/assets/images/eye.svg') }}" alt=""/></i>
            </div>
            <h2 class="mr__top__16">You're there! Preview your release details</h2>

            <form action="{{ route('artist-dashboard.upload-album.submit') }}" method="POST">
                @csrf
                <div class="form__section form__section__wo__bg mr__top__24">
                    <div class="album__details__section">
                        <div class="top__detail__wrap">
                            <div class="image__box">
                                @if(!empty($albumData['cover_path']))
                                    <img src="{{ asset('storage/' . $albumData['cover_path']) }}" alt="{{ $albumData['title'] }}"/>
                                @else
                                    <img src="{{ asset('frontend/assets/images/img-13.webp') }}" alt="{{ $albumData['title'] }}"/>
                                @endif
                            </div>
                            <div class="profile__detail">
                                <div class="content__detail">
                                    <h2 class="f__h1">{{ $albumData['title'] }}</h2>
                                    <div class="img__wrap mr__top__08">
                                        <div class="thumb__img">
                                            @if($artistProfile && $artistProfile->profile_image)
                                                <img src="{{ asset('storage/' . $artistProfile->profile_image) }}" alt="{{ $artistProfile->artist_name ?? 'Unknown Artist' }}">
                                            @else
                                                <img src="{{ asset('frontend/assets/images/img-12.webp') }}" alt="Artist">
                                            @endif
                                        </div>
                                        {{ $artistProfile->artist_name ?? 'Unknown Artist' }}
                                    </div>
                                    <a href="{{ route('artist-dashboard.upload-album.step2') }}">
                                        <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit.svg') }}" alt="Edit"></i>
                                    </a>
                                </div>
                                <div class="stats__detail mr__top__30">
                                    <div class="item__card__wrap">
                                        <p>Songs<span>{{ str_pad($songs->count(), 2, '0', STR_PAD_LEFT) }}</span></p>
                                    </div>
                                    <div class="item__card__wrap">
                                        <p>Total Duration<span>{{ gmdate('i', (int)($totalDuration ?? 0)) }} min {{ gmdate('s', (int)($totalDuration ?? 0)) }} sec</span></p>
                                    </div>
                                    <div class="item__card__wrap">
                                        <p>Status<span>{{ $albumData['is_public'] ? 'Public' : 'Private' }}</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(!empty($albumData['description']))
                            <div class="description__section mr__top__24">
                                <h3>Description</h3>
                                <p>{{ $albumData['description'] }}</p>
                            </div>
                        @endif

                        @if(!empty($albumData['release_date']))
                            <div class="release__date mr__top__16">
                                <p><strong>Release Date:</strong> {{ \Carbon\Carbon::parse($albumData['release_date'])->format('F j, Y') }}</p>
                            </div>
                        @endif

                        <h2 class="mr__top__24">Songlist</h2>
                        <div class="list__table mr__top__24">
                            <table class="table">
                                <tbody>
                                    @foreach($songs as $index => $song)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="flex__data">
                                            <div class="thumnail__box">
                                                @if($song->cover_image)
                                                    @if(Str::startsWith($song->cover_image, ['http://', 'https://']))
                                                        <img src="{{ $song->cover_image }}" alt="{{ $song->title }}">
                                                    @else
                                                        <img src="{{ asset('storage/' . $song->cover_image) }}" alt="{{ $song->title }}">
                                                    @endif
                                                @else
                                                    <img src="{{ asset('frontend/assets/images/Rectangle-2.webp') }}" alt="{{ $song->title }}">
                                                @endif
                                            </div>
                                            {{ $song->title }}
                                        </td>
                                        <td>{{ gmdate('i:s', (int)($song->duration ?? 0)) }}</td>
                                        <td>
                                            @if($song->file_path)
                                                <a href="#" class="play-song" data-song-url="{{ asset('storage/' . $song->file_path) }}">
                                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/play-btn.svg') }}" alt="Play"/></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="form-group form__group mr__top__30">
                        <input type="checkbox"
                               class="checkbox__unique"
                               name="confirmation"
                               id="confirmation"
                               value="1"
                               required>
                        <label for="confirmation" class="checkbox__label">I confirm that all details are correct and I'm ready to submit this release for distribution.</label>
                        @error('confirmation')
                            <span class="text-danger d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="links__wrap justify__content__space mr__top__24">
                        <a href="{{ route('artist-dashboard.upload-album.step3') }}" class="btn__wrap trans__bg__btn">Back</a>
                        <button type="submit" class="btn__wrap submit__btn">Upload Album</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
