@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Podcast - Step 2')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Podcast Episode</h2>
        </div>
        <div class="form__wrapper">
            <div class="form__section form__section__wo__bg mr__top__24">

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

                <form action="{{ route('artist-dashboard.upload-podcast.store-step2') }}" method="POST">
                    @csrf

                    <div class="form-group form__group">
                        <label for="podcast__price">Podcast Price</label>
                        <div class="two__col__wrap">
                            <div class="input-group input__group">
                                <span class="input-group-text">$</span>
                                <input class="form-control form__control @error('price') is-invalid @enderror"
                                       type="number"
                                       step="0.01"
                                       min="0"
                                       name="price"
                                       id="podcast__price"
                                       value="{{ old('price', $podcastData['price'] ?? '0') }}"
                                       placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label for="label">Label</label>
                        <div class="input-group input__group">
                            <input class="form-control form__control @error('label') is-invalid @enderror"
                                   type="text"
                                   name="label"
                                   id="label"
                                   value="{{ old('label', $podcastData['label'] ?? '') }}"
                                   placeholder="e.g. Independent">
                        </div>
                    </div>

                    <div class="two__col__wrap mr__top__24">
                        <div class="form-group form__group">
                            <label for="release__date">Release Date</label>
                            <div class="input-group input__group">
                                <input class="form-control form__control @error('release_date') is-invalid @enderror"
                                       type="date"
                                       name="release_date"
                                       id="release__date"
                                       value="{{ old('release_date', $podcastData['release_date'] ?? date('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="form-group form__group">
                            <label for="release__time">Release Time</label>
                            <div class="input-group input__group">
                                <input class="form-control form__control @error('release_time') is-invalid @enderror"
                                       type="time"
                                       name="release_time"
                                       id="release__time"
                                       value="{{ old('release_time', $podcastData['release_time'] ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label>Visibility</label>
                        <div class="mr__top__16" style="display:flex; align-items:center;">
                            <input type="checkbox"
                                   class="checkbox__unique"
                                   name="is_public"
                                   id="is_public"
                                   value="1"
                                   {{ old('is_public', $podcastData['is_public'] ?? true) ? 'checked' : '' }}>
                            <label for="is_public" class="checkbox__label">Make this podcast public</label>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label>Copyright Confirmation *</label>
                        <div class="mr__top__16" style="display:flex; align-items:center;">
                            <input type="checkbox"
                                   class="checkbox__unique"
                                   name="copyright_confirmation"
                                   id="copyright_confirmation"
                                   value="1"
                                   {{ old('copyright_confirmation', $podcastData['copyright_confirmation'] ?? false) ? 'checked' : '' }}
                                   required>
                            <label for="copyright_confirmation" class="checkbox__label">I confirm that I own or have the rights to distribute this podcast content.</label>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <div class="mr__top__16" style="display:flex; align-items:center;">
                            <input type="checkbox"
                                   class="checkbox__unique"
                                   name="terms_agreement"
                                   id="terms_agreement"
                                   value="1"
                                   {{ old('terms_agreement', $podcastData['terms_agreement'] ?? false) ? 'checked' : '' }}
                                   required>
                            <label for="terms_agreement" class="checkbox__label">I agree to the <a href="#" style="color:#AD59E9;">Terms of Service</a> and <a href="#" style="color:#AD59E9;">Content Policy</a>.</label>
                        </div>
                    </div>

                    <div class="links__wrap justify__content__end">
                        <a href="{{ route('artist-dashboard.upload-podcast.step1') }}" class="btn__wrap trans__bg__btn mr__top__48">Previous</a>
                        <button type="submit" class="btn__wrap submit__btn mr__top__48">Next</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
