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
                        <a href="#"><i class="icon__box"><img src="{{ asset('frontend/assets/images/share-btn.svg') }}"></i>Share</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content__three mr__top__56">
        <div class="heading__section justify__content__space">
            <div class="heading__wrap">
                <h2>Podcasts</h2>
            </div>
            <div class="action__wrap">
                <a href="{{ route('artist-dashboard.upload-podcast.step1') }}" class="btn__wrap btn__white">
                    <i class="icon__box">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 1V15M1 8H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </i>
                    Upload Podcast
                </a>
            </div>
        </div>

        {{-- Toast alerts handled via @push('scripts') below --}}

        @if($podcasts->isEmpty())
            <div class="empty__state mr__top__16">
                <p>You haven't uploaded any podcasts yet.</p>
                <a href="{{ route('artist-dashboard.upload-podcast.step1') }}" class="btn__wrap btn__white mr__top__16">Upload Your First Podcast</a>
            </div>
        @else
            <div class="list__table mr__top__16">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>TITLE</th>
                            <th>CATEGORY</th>
                            <th>STATUS</th>
                            <th>PRICE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($podcasts as $index => $podcast)
                        <tr>
                            <td>{{ $podcasts->firstItem() + $index }}</td>
                            <td class="flex__data">
                                <div class="thumnail__box">
                                    @php
                                        $coverImage = $podcast->cover_image ?? $podcast->image ?? null;
                                        $coverUrl = null;
                                        if ($coverImage) {
                                            $coverUrl = Str::startsWith($coverImage, ['http://', 'https://']) ? $coverImage : asset('storage/' . $coverImage);
                                        }
                                    @endphp
                                    @if($coverUrl)
                                        <img src="{{ $coverUrl }}" alt="{{ $podcast->title }}">
                                    @else
                                        <img src="{{ asset('frontend/assets/images/Rectangle-2.webp') }}" alt="{{ $podcast->title }}">
                                    @endif
                                    <a href="{{ route('podcasts.show', $podcast->id) }}" target="_blank">
                                        <i class="icon__box">
                                            <img src="{{ asset('frontend/assets/images/play-btn.svg') }}" alt="">
                                        </i>
                                    </a>
                                </div>
                                {{ $podcast->title }}
                            </td>
                            <td>{{ $podcast->category ? $podcast->category->name : '—' }}</td>
                            <td id="status-{{ $podcast->id }}">
                                @if($podcast->is_public)
                                    <span class="status__dot">
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="5" cy="5" r="5" fill="#0FD551"/>
                                        </svg>
                                    </span>
                                    <span class="status__text">Public</span>
                                @else
                                    <span class="status__dot">
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="5" cy="5" r="5" fill="#D50F0F"/>
                                        </svg>
                                    </span>
                                    <span class="status__text">Private</span>
                                @endif
                            </td>
                            <td class="flex__data">
                                {{ isset($podcast->price) && $podcast->price > 0 ? '$' . number_format($podcast->price, 2) : 'Free' }}
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton{{ $podcast->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="icon__box"><img src="{{ asset('frontend/assets/images/more-dots.svg') }}" alt=""></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu" aria-labelledby="dropdownMenuButton{{ $podcast->id }}">
                                        <li>
                                            <a class="dropdown-item dropdown__item" href="{{ route('podcasts.show', $podcast->id) }}" target="_blank">
                                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/play-violet.svg') }}" alt=""></i> View Podcast
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item dropdown__item" href="{{ route('artist-dashboard.podcasts.edit', $podcast) }}">
                                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-pink.svg') }}" alt=""></i> Edit Podcast
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item dropdown__item toggle-public-btn" href="#" data-podcast-id="{{ $podcast->id }}" data-is-public="{{ $podcast->is_public ? '1' : '0' }}">
                                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/Lock--Streamline-Outlined-Material.svg') }}" alt=""></i>
                                                <span class="toggle__label">{{ $podcast->is_public ? 'Make Private' : 'Make Public' }}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($podcasts->hasPages())
                <div class="pagination__wrap mr__top__16">
                    {{ $podcasts->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show session-based toast messages
    @if(session('success'))
        showToast(@json(session('success')), 'success');
    @endif
    @if(session('error'))
        showToast(@json(session('error')), 'error');
    @endif

    // Toggle public/private via AJAX with toast
    document.querySelectorAll('.toggle-public-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var podcastId = this.dataset.podcastId;
            var isPublic = this.dataset.isPublic === '1';
            var toggleBtn = this;

            fetch('/artist-dashboard/podcasts/' + podcastId + '/toggle-public', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    var nowPublic = !isPublic;
                    var statusCell = document.getElementById('status-' + podcastId);

                    if (statusCell) {
                        var dot = statusCell.querySelector('.status__dot svg circle');
                        var text = statusCell.querySelector('.status__text');
                        if (nowPublic) {
                            dot.setAttribute('fill', '#0FD551');
                            text.textContent = 'Public';
                        } else {
                            dot.setAttribute('fill', '#D50F0F');
                            text.textContent = 'Private';
                        }
                    }

                    toggleBtn.dataset.isPublic = nowPublic ? '1' : '0';
                    var label = toggleBtn.querySelector('.toggle__label');
                    if (label) {
                        label.textContent = nowPublic ? 'Make Private' : 'Make Public';
                    }

                    showToast(data.message, 'success');
                } else {
                    showToast(data.message || 'Failed to update podcast status.', 'error');
                }
            })
            .catch(function(error) {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            });
        });
    });
});
</script>
@endpush
