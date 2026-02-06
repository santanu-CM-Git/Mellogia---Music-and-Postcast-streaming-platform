@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Album - Album Information')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Album</h2>
            <h3 class="mr__top__30">Step 2: Album Information</h3>
        </div>

        @if(session('error'))
            <div class="alert alert-danger mr__top__16">{{ session('error') }}</div>
        @endif

        <div class="form__wrapper">
            <div class="form__section form__section__wo__bg mr__top__24">
                <form action="{{ route('artist-dashboard.upload-album.store-step2') }}" method="POST">
                    @csrf
                    <div class="form-group form__group">
                        <label for="album__title">Album Title *</label>
                        <div class="input-group input__group">
                            <input class="form-control form__control @error('title') is-invalid @enderror"
                                   type="text"
                                   name="title"
                                   id="album__title"
                                   placeholder="e.g. Midnight Dunes"
                                   value="{{ old('title', $albumData['title'] ?? '') }}"
                                   required>
                        </div>
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form__group">
                        <label for="artist__name">Artist Name</label>
                        <div class="input-group input__group">
                            <input class="form-control form__control"
                                   type="text"
                                   id="artist__name"
                                   value="{{ $artistProfile->artist_name ?? $artistProfile->name ?? 'Unknown Artist' }}"
                                   disabled>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label for="description">Description (Optional)</label>
                        <div class="input-group input__group">
                            <textarea class="form-control form__control @error('description') is-invalid @enderror"
                                      name="description"
                                      id="description"
                                      placeholder="Describe your album..."
                                      rows="4">{{ old('description', $albumData['description'] ?? '') }}</textarea>
                        </div>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form__group">
                        <label class="d-block">Visibility<span>*</span></label>
                        <div class="radio__group">
                            <input type="radio"
                                   name="is_public"
                                   id="visibilityPublic"
                                   value="1"
                                   {{ old('is_public', $albumData['is_public'] ?? 1) == 1 ? 'checked' : '' }}>
                            <label for="visibilityPublic">Public</label>
                            <input type="radio"
                                   name="is_public"
                                   id="visibilityPrivate"
                                   value="0"
                                   {{ old('is_public', $albumData['is_public'] ?? 1) == 0 ? 'checked' : '' }}>
                            <label for="visibilityPrivate">Private</label>
                        </div>
                        @error('is_public')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="links__wrap justify__content__space mr__top__24">
                        <a href="{{ route('artist-dashboard.upload-album.step1') }}" class="btn__wrap trans__bg__btn">Back</a>
                        <button type="submit" class="btn__wrap submit__btn">Next</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
