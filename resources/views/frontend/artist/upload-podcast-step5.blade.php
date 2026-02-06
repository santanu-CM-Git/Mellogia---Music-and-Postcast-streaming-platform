@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Podcast - Success')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap text-center">
            <div class="success__icon mb-4">
                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="40" cy="40" r="38" stroke="#4CAF50" stroke-width="4"/>
                    <path d="M25 40L35 50L55 30" stroke="#4CAF50" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h2 class="f__h2__large">Podcast Uploaded Successfully!</h2>
            <p class="text-muted mt-2">Your podcast episode is now live and ready for listeners.</p>
        </div>

        <div class="form__wrapper">
            <div class="form__section form__section__wo__bg mr__top__24">

                <div class="uploaded__podcast__details">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <div class="podcast__cover">
                                @php
                                    $coverImage = $podcast->cover_image ?? $podcast->image ?? null;
                                    $coverUrl = null;
                                    if ($coverImage) {
                                        $coverUrl = str_starts_with($coverImage, 'http') ? $coverImage : asset('storage/' . $coverImage);
                                    }
                                @endphp
                                @if($coverUrl)
                                <img src="{{ $coverUrl }}"
                                     alt="{{ $podcast->title }}"
                                     class="img-fluid rounded"
                                     style="width: 100%; aspect-ratio: 1; object-fit: cover;">
                                @else
                                <div class="placeholder__cover" style="width: 100%; aspect-ratio: 1; background: rgba(255,255,255,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9 18V5L21 3V16" stroke="white" stroke-opacity="0.3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="6" cy="18" r="3" stroke="white" stroke-opacity="0.3" stroke-width="2"/>
                                        <circle cx="18" cy="16" r="3" stroke="white" stroke-opacity="0.3" stroke-width="2"/>
                                    </svg>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="podcast__info">
                                <h3 class="podcast__title">{{ $podcast->title }}</h3>
                                <p class="podcast__artist text-muted">by {{ $artistProfile->artist_name ?? 'Unknown Artist' }}</p>

                                <div class="podcast__meta mt-3">
                                    @if($podcast->category)
                                    <span class="badge bg-secondary me-2">{{ $podcast->category->name }}</span>
                                    @endif
                                    <span class="badge {{ ($podcast->is_public ?? true) ? 'bg-success' : 'bg-warning' }}">
                                        {{ ($podcast->is_public ?? true) ? 'Public' : 'Private' }}
                                    </span>
                                    @if(isset($podcast->price) && $podcast->price > 0)
                                    <span class="badge bg-primary ms-2">${{ number_format($podcast->price, 2) }}</span>
                                    @else
                                    <span class="badge bg-info ms-2">Free</span>
                                    @endif
                                </div>

                                @if($podcast->description)
                                <p class="podcast__description mt-3 text-muted">
                                    {{ Str::limit($podcast->description, 200) }}
                                </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="actions__wrap mt-5">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('podcasts.show', $podcast->id) }}" class="action__card" target="_blank">
                                <div class="action__icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                                        <polygon points="10,8 16,12 10,16" fill="currentColor"/>
                                    </svg>
                                </div>
                                <span>View Podcast</span>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('artist-dashboard.upload-podcast.step1') }}" class="action__card">
                                <div class="action__icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <span>Upload Another</span>
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('artist-dashboard.podcasts') }}" class="action__card">
                                <div class="action__icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="3" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                                        <rect x="14" y="3" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                                        <rect x="3" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                                        <rect x="14" y="14" width="7" height="7" rx="1" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                </div>
                                <span>My Podcasts</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="links__wrap justify__content__center mt-4">
                    <a href="{{ route('artist-dashboard.index') }}" class="btn__wrap trans__bg__btn">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2">
                            <path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Back to Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
.success__icon {
   display: inline-block;
   animation: successPulse 2s ease-in-out infinite;
}

@keyframes successPulse {
   0%, 100% { transform: scale(1); }
   50% { transform: scale(1.05); }
}

.uploaded__podcast__details {
   background: rgba(255,255,255,0.03);
   border-radius: 12px;
   padding: 24px;
}

.podcast__title {
   font-size: 1.5rem;
   font-weight: 600;
   margin-bottom: 4px;
}

.action__card {
   display: flex;
   flex-direction: column;
   align-items: center;
   justify-content: center;
   padding: 24px;
   background: rgba(255,255,255,0.05);
   border-radius: 12px;
   text-decoration: none;
   color: inherit;
   transition: all 0.3s ease;
   height: 100%;
}

.action__card:hover {
   background: rgba(255,255,255,0.1);
   transform: translateY(-2px);
   color: inherit;
}

.action__icon {
   width: 48px;
   height: 48px;
   display: flex;
   align-items: center;
   justify-content: center;
   background: rgba(255,255,255,0.1);
   border-radius: 50%;
   margin-bottom: 12px;
}

.justify__content__center {
   justify-content: center;
}
</style>
@endsection
