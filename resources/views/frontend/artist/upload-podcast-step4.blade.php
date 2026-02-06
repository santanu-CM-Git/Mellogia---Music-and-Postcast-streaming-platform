@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Podcast - Step 4')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Review Your Podcast</h2>
        </div>
        <div class="form__wrapper">
            <div class="form__section form__section__wo__bg mr__top__24">

                @if(session('error'))
                <div class="alert alert-danger mr__btm__20">
                    {{ session('error') }}
                </div>
                @endif

                @if ($errors->any())
                <div class="alert alert-danger mr__btm__20">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('artist-dashboard.upload-podcast.submit') }}" method="POST">
                    @csrf

                    <div class="review__section">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="podcast__cover__preview">
                                    @if(!empty($podcastData['cover_path']))
                                    <img src="{{ asset('storage/' . $podcastData['cover_path']) }}"
                                         alt="Podcast Cover"
                                         class="img-fluid rounded"
                                         style="max-width: 100%; aspect-ratio: 1; object-fit: cover;">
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
                            <div class="col-md-8">
                                <div class="podcast__details">
                                    <h3 class="podcast__title">{{ $podcastData['title'] ?? 'Untitled Podcast' }}</h3>
                                    <p class="podcast__artist text-muted">by {{ $artistProfile->artist_name ?? 'Unknown Artist' }}</p>

                                    <div class="details__grid mt-4">
                                        <div class="detail__item">
                                            <span class="detail__label">Category:</span>
                                            <span class="detail__value">
                                                {{ $category ? $category->name : 'Not specified' }}
                                            </span>
                                        </div>

                                        <div class="detail__item">
                                            <span class="detail__label">Price:</span>
                                            <span class="detail__value">
                                                {{ isset($podcastData['price']) && $podcastData['price'] > 0 ? '$' . number_format($podcastData['price'], 2) : 'Free' }}
                                            </span>
                                        </div>

                                        <div class="detail__item">
                                            <span class="detail__label">Label:</span>
                                            <span class="detail__value">{{ $podcastData['label'] ?? 'Independent' }}</span>
                                        </div>

                                        <div class="detail__item">
                                            <span class="detail__label">Release Date:</span>
                                            <span class="detail__value">
                                                {{ isset($podcastData['release_date']) ? \Carbon\Carbon::parse($podcastData['release_date'])->format('M d, Y') : 'Today' }}
                                            </span>
                                        </div>

                                        @if(!empty($podcastData['release_time']))
                                        <div class="detail__item">
                                            <span class="detail__label">Release Time:</span>
                                            <span class="detail__value">{{ $podcastData['release_time'] }}</span>
                                        </div>
                                        @endif

                                        <div class="detail__item">
                                            <span class="detail__label">Visibility:</span>
                                            <span class="detail__value">{{ ($podcastData['is_public'] ?? true) ? 'Public' : 'Private' }}</span>
                                        </div>

                                        <div class="detail__item">
                                            <span class="detail__label">Audio File:</span>
                                            <span class="detail__value">{{ $podcastData['audio_original_name'] ?? 'Not uploaded' }}</span>
                                        </div>
                                    </div>

                                    @if(!empty($podcastData['description']))
                                    <div class="podcast__description mt-4">
                                        <h5>Description</h5>
                                        <p class="text-muted">{{ $podcastData['description'] }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group form__group mt-4">
                        <div class="checkbox__grp">
                            <label class="checkbox__item">
                                <input type="checkbox"
                                       name="final_confirmation"
                                       value="1"
                                       required>
                                <span class="checkbox__custom"></span>
                                I have reviewed all details and confirm this podcast is ready for upload.
                            </label>
                        </div>
                    </div>

                    <div class="links__wrap justify__content__end">
                        <a href="{{ route('artist-dashboard.upload-podcast.step3') }}" class="btn__wrap trans__bg__btn mr__top__48">Previous</a>
                        <button type="submit" class="btn__wrap submit__btn mr__top__48">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2">
                                <path d="M14 10V12.6667C14 13.0203 13.8595 13.3594 13.6095 13.6095C13.3594 13.8595 13.0203 14 12.6667 14H3.33333C2.97971 14 2.64057 13.8595 2.39052 13.6095C2.14048 13.3594 2 13.0203 2 12.6667V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M11.3337 5.33333L8.00033 2L4.66699 5.33333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 2V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Upload Podcast
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.review__section {
   background: rgba(255,255,255,0.03);
   border-radius: 12px;
   padding: 24px;
}

.podcast__title {
   font-size: 1.5rem;
   font-weight: 600;
   margin-bottom: 4px;
}

.podcast__artist {
   font-size: 1rem;
}

.details__grid {
   display: grid;
   grid-template-columns: repeat(2, 1fr);
   gap: 16px;
}

.detail__item {
   display: flex;
   flex-direction: column;
   gap: 4px;
}

.detail__label {
   font-size: 0.75rem;
   color: rgba(255,255,255,0.5);
   text-transform: uppercase;
   letter-spacing: 0.5px;
}

.detail__value {
   font-size: 0.95rem;
   color: rgba(255,255,255,0.9);
}

@media (max-width: 768px) {
   .details__grid {
      grid-template-columns: 1fr;
   }
}
</style>
@endsection
