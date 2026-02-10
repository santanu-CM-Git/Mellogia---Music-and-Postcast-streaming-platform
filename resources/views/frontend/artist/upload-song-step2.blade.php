@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Song - Copyright Info')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Song</h2>
        </div>
        <div class="form__wrapper">
            <div class="form__section form__section__wo__bg mr__top__24">
                <h3>Copyright Info</h3>
                <form action="{{ route('artist-dashboard.upload-song.store-step2') }}" method="POST">
                    @csrf

                    @if ($errors->any())
                        <div>
                            <ul style="margin: 0; padding-left: 20px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group form__group">
                        <label for="copyright_info">Label</label>
                        <div class="input-group input__group">
                            <input class="form-control form__control @error('copyright_info') is-invalid @enderror"
                                   type="text"
                                   name="copyright_info"
                                   id="copyright_info"
                                   value="{{ old('copyright_info', $songData['copyright_info'] ?? '') }}"
                                   placeholder="e.g. Independent or Record Label Name">
                        </div>
                    </div>

                    <div class="two__col__wrap mr__top__12">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_394_11717)">
                                <path d="M8.00013 0.160156C1.9649 0.160156 -1.80712 6.69349 1.2105 11.9202C4.22811 17.1468 11.7722 17.1468 14.7898 11.9202C15.4779 10.7283 15.8401 9.37636 15.8401 8.00016C15.8356 3.67214 12.3282 0.164731 8.00013 0.160156ZM7.6986 3.77862C8.39497 3.77859 8.8302 4.53241 8.48203 5.13551C8.13388 5.7386 7.26341 5.73864 6.9152 5.13558C6.83578 4.99805 6.79398 4.84204 6.79398 4.68323C6.79398 4.18364 7.199 3.77864 7.6986 3.77862ZM8.60321 12.2217C7.93705 12.2217 7.39706 11.6817 7.39706 11.0155V8.00016C6.93281 8.00016 6.64265 7.49759 6.87478 7.09554C6.9825 6.90896 7.18161 6.79401 7.39706 6.794C8.06318 6.79403 8.60321 7.33404 8.60321 8.00016V11.0155C9.06746 11.0155 9.35762 11.5181 9.12549 11.9202C9.01777 12.1067 8.81866 12.2217 8.60321 12.2217Z" fill="#FCA62B"></path>
                            </g>
                            <defs>
                                <clipPath id="clip0_394_11717">
                                    <rect width="16" height="16" fill="white"></rect>
                                </clipPath>
                            </defs>
                        </svg>
                        <p>We're processing your song and uploading it to streaming platforms</p>
                    </div>

                    <div class="two__col__wrap">
                        <div class="form-group form__group">
                            <label for="release_date">Release Date *</label>
                            <div class="input-group input__group date__time__input__group">
                                <i class="dt__icon">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 1.5V3.75M12 1.5V3.75M2.25 7.5H15.75M3.75 3H14.25C15.0784 3 15.75 3.67157 15.75 4.5V15C15.75 15.8284 15.0784 16.5 14.25 16.5H3.75C2.92157 16.5 2.25 15.8284 2.25 15V4.5C2.25 3.67157 2.92157 3 3.75 3Z" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </i>
                                <input class="form-control form__control @error('release_date') is-invalid @enderror"
                                       type="date"
                                       name="release_date"
                                       id="release_date"
                                       value="{{ old('release_date', $songData['release_date'] ?? '') }}"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                            </div>
                        </div>

                        <div class="form-group form__group">
                            <label for="release_time">Release Time</label>
                            <div class="input-group input__group date__time__input__group">
                                <i class="dt__icon">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9 4.5V9L12 10.5M16.5 9C16.5 13.1421 13.1421 16.5 9 16.5C4.85786 16.5 1.5 13.1421 1.5 9C1.5 4.85786 4.85786 1.5 9 1.5C13.1421 1.5 16.5 4.85786 16.5 9Z" stroke="white" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </i>
                                <input class="form-control form__control"
                                       type="time"
                                       name="release_time"
                                       id="release_time"
                                       value="{{ old('release_time', $songData['release_time'] ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <input type="checkbox" class="checkbox__unique" name="copyright_applies_to_all" value="1" {{ old('copyright_applies_to_all') ? 'checked' : '' }}>
                        <label for="copyright_applies_to_all" class="checkbox__label">Copyright settings apply to all Songs in this release</label>
                    </div>

                    <div class="form-group form__group">
                        <input type="checkbox" class="checkbox__unique @error('copyright_confirmation') is-invalid @enderror" name="copyright_confirmation" value="1" {{ old('copyright_confirmation') ? 'checked' : '' }} required>
                        <label for="copyright_confirmation" class="checkbox__label">I confirm that I own or have permission to distribute this content and that it does not infringe on any third-party rights. *</label>
                    </div>

                    <div class="links__wrap justify__content__end">
                        <a href="{{ route('artist-dashboard.upload-song.step1') }}" class="btn__wrap trans__bg__btn mr__top__48">Back</a>
                        <button type="submit" class="btn__wrap submit__btn mr__top__48">Next</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
