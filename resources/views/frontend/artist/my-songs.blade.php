@extends('frontend.layouts.artist')

@section('title', 'Mellogia | My Songs')

@section('content')
<div class="body__content">
    <div class="content__two">
        <div class="slider__card">
            @if($artist->profile_image)
                <img src="{{ asset('storage/' . $artist->profile_image) }}" alt="{{ $artist->artist_name }}">
            @else
                <img src="{{ asset('frontend/assets/images/img-13.webp') }}" alt="{{ $artist->artist_name }}">
            @endif
        </div>
        <div class="profile__detail">
            <div class="content__detail">
                <h2 class="f__h1">{{ $artist->artist_name }}</h2>
                <p class="mr__top__08">{{ $artist->city ?? '' }}{{ $artist->city && $artist->country ? ', ' : '' }}{{ $artist->country ?? '' }}</p>
            </div>
            <div class="profile__links mr__top__56">
                <div class="links__wrap stats__wrapper">
                    <div class="item__card__wrap">
                        <a href="#">
                            <div class="card__header">
                                <i class="icon__box">
                                    <img src="{{ asset('frontend/assets/images/user-pink.svg') }}" alt="" />
                                </i>
                                <h3 class="f__h3">{{ $stats['total_followers'] ?? 0 }}</h3>
                            </div>
                            <p class="mr__top__10 f__capitalize">Followers</p>
                        </a>
                    </div>
                    <div class="item__card__wrap">
                        <a href="#">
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
                        <a href="#">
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
                                <h3 class="f__h3">{{ $artist->podcasts_count ?? 0 }}</h3>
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

    <div class="content__three mr__top__56">
        <div class="heading__section justify__content__space">
            <div class="heading__wrap">
                <h2>Songs</h2>
            </div>
            <div class="action__wrap">
                <a href="{{ route('artist-dashboard.upload-song.step1') }}" class="btn__wrap btn__white">
                    <i class="icon__box">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 1V15M1 8H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </i>
                    Upload Song
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success mr__top__16">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mr__top__16">
                {{ session('error') }}
            </div>
        @endif

        @if($songs->isEmpty())
            <div class="empty__state mr__top__16">
                <p>You haven't uploaded any songs yet.</p>
                <a href="{{ route('artist-dashboard.upload-song.step1') }}" class="btn__wrap btn__white mr__top__16">Upload Your First Song</a>
            </div>
        @else
            <div class="list__table mr__top__16">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>TITLE</th>
                            <th>STATUS</th>
                            <th>Likes</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($songs as $index => $song)
                        <tr>
                            <td>{{ $songs->firstItem() + $index }}</td>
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
                                    <a href="{{ route('songs.show', ['id' => $song->id, 'slug' => Str::slug($song->title)]) }}">
                                        <i class="icon__box">
                                            <img src="{{ asset('frontend/assets/images/play-btn.svg') }}" alt="">
                                        </i>
                                    </a>
                                </div>
                                {{ $song->title }}
                            </td>
                            <td>
                                @if($song->approval_status === 'approved' && $song->is_public)
                                    <span>
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="5" cy="5" r="5" fill="#0FD551"/>
                                        </svg>
                                    </span>
                                    Public
                                @elseif($song->approval_status === 'pending')
                                    <span>
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="5" cy="5" r="5" fill="#FFA500"/>
                                        </svg>
                                    </span>
                                    Pending
                                @elseif($song->approval_status === 'rejected')
                                    <span>
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="5" cy="5" r="5" fill="#D50F0F"/>
                                        </svg>
                                    </span>
                                    Rejected
                                @else
                                    <span>
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="5" cy="5" r="5" fill="#D50F0F"/>
                                        </svg>
                                    </span>
                                    Private
                                @endif
                            </td>
                            <td>{{ $song->likesCount() ?? 0 }}</td>
                            <td class="flex__data">
                                {{ gmdate('i:s', (int)($song->duration ?? 0)) }}
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton{{ $song->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="icon__box"><img src="{{ asset('frontend/assets/images/more-dots.svg') }}" alt=""></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu" aria-labelledby="dropdownMenuButton{{ $song->id }}">
                                        <li>
                                            <a class="dropdown-item dropdown__item" href="{{ route('artist-dashboard.songs.edit', $song) }}">
                                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-pink.svg') }}" alt=""></i> Edit Song
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item dropdown__item toggle-public-btn" href="#" data-song-id="{{ $song->id }}" data-is-public="{{ $song->is_public ? '1' : '0' }}">
                                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-pink.svg') }}" alt=""></i>
                                                {{ $song->is_public ? 'Make Private' : 'Make Public' }}
                                            </a>
                                        </li>
                                        <li>
                                            <form action="{{ route('artist-dashboard.songs.destroy', $song) }}" method="POST" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this song?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item dropdown__item text-danger">
                                                    <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-pink.svg') }}" alt=""></i> Delete Song
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($songs->hasPages())
                <div class="pagination__wrap mr__top__16">
                    {{ $songs->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle toggle public/private
    document.querySelectorAll('.toggle-public-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const songId = this.dataset.songId;
            const isPublic = this.dataset.isPublic === '1';

            fetch(`/artist-dashboard/songs/${songId}/toggle-public`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload the page to reflect changes
                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to update song status.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        });
    });
});
</script>
@endpush
