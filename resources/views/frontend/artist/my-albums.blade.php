@extends('frontend.layouts.artist')

@section('title', 'Mellogia | My Albums')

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
                        <a href="#">
                            <div class="card__header">
                                <i class="icon__box">
                                    <img src="{{ asset('frontend/assets/images/podcast-pink.svg') }}" alt="" />
                                </i>
                                <h3 class="f__h3">{{ str_pad($stats['podcasts_count'] ?? 0, 2, '0', STR_PAD_LEFT) }}</h3>
                            </div>
                            <p class="mr__top__10 f__capitalize">Podcasts</p>
                        </a>
                    </div>
                </div>
                <div class="links__wrap">
                    <div class="btn__link__wrap">
                        <a href="{{ route('artist-dashboard.upload-album.step1') }}" class="btn__wrap">
                            <i class="icon__box">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.50033 16.5002H16.5003V13.7502H18.3337V17.4169C18.3336 17.9231 17.9232 18.3336 17.417 18.3336H4.58366C4.07747 18.3336 3.66711 17.9231 3.66699 17.4169V13.7502H5.50033V16.5002ZM10.422 4.33116C10.7821 4.03751 11.3128 4.05823 11.6484 4.39383L15.7734 8.51883L14.4772 9.81508L11.917 7.25483V14.6669H10.0837V7.25483L7.52344 9.81508L6.22721 8.51883L10.3522 4.39383L10.422 4.33116Z" fill="currentColor"/>
                                </svg>
                            </i>
                            Upload Album
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content__one mr__top__56">
        <div class="heading__wrap justify__content__space">
            <h2 class="f__h2__large f__capitalize">Albums</h2>
        </div>

        {{-- @if(session('success'))
            <div class="alert alert-success mr__top__16">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mr__top__16">{{ session('error') }}</div>
        @endif

        @if(session('info'))
            <div class="alert alert-info mr__top__16">{{ session('info') }}</div>
        @endif --}}

        @if($albums->isEmpty())
            <div class="empty__state mr__top__30">
                <p>You haven't created any albums yet.</p>
                <a href="{{ route('artist-dashboard.upload-album.step1') }}" class="btn__wrap btn__white mr__top__16">Create Your First Album</a>
            </div>
        @else
            <div class="pagination__section pagination__section__wrap mr__top__20">
                @foreach($albums as $album)
                    <div class="item__card">
                        <div class="image__box">
                            @if($album->cover_image)
                                @if(Str::startsWith($album->cover_image, ['http://', 'https://']))
                                    <img src="{{ $album->cover_image }}" alt="{{ $album->title }}"/>
                                @else
                                    <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}"/>
                                @endif
                            @else
                                <img src="{{ asset('frontend/assets/images/image-2.webp') }}" alt="{{ $album->title }}"/>
                            @endif
                            <a href="{{ route('artist-dashboard.albums.edit', $album) }}">
                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit.svg') }}" alt="Edit"/></i>
                            </a>
                        </div>
                        <div class="card__footer">
                            <h3 class="mr__top__12 f__capitalize">{{ $album->title }}</h3>
                            @php
                                $totalSeconds = $album->songs->sum(function($s) {
                                    $dur = $s->getRawOriginal('duration') ?? '00:00:00';
                                    if (is_numeric($dur)) return (int) $dur;
                                    $parts = explode(':', $dur);
                                    return count($parts) === 3 ? ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2] : 0;
                                });
                                $totalDuration = gmdate('H:i:s', $totalSeconds);
                            @endphp
                            <p class="mr__top__08 f__capitalize">
                                <span>{{ $album->songs_count }} {{ Str::plural('SONG', $album->songs_count) }} </span>
                                ({{ $totalDuration }})
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($albums->hasPages())
                <div class="pagination__wrap mr__top__30">
                    {{ $albums->links() }}
                </div>
            @endif
        @endif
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
</script>
@endpush
