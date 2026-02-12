@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Album - Album Cover')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Album</h2>
            <h3 class="mr__top__30">Step 3: Album Cover</h3>
        </div>

        @if(session('error'))
            <div class="alert alert-danger mr__top__16">{{ session('error') }}</div>
        @endif

        <div class="form__wrapper">
            <form action="{{ route('artist-dashboard.upload-album.store-step3') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form__section form__section__wo__bg mr__top__24">
                    <div class="form-group form__group upload__group">
                        <label>Upload Album Cover *</label>
                        <div class="upload__wrapper">
                            <div class="upload__box">
                                <input type="file"
                                       id="coverUpload"
                                       name="cover_image"
                                       accept="image/jpeg,image/png,image/webp"
                                       hidden
                                       required>
                                <label for="coverUpload" class="upload__label" id="uploadLabel">
                                    <i class="upload__icon">
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </i>
                                    <span class="upload__btn" id="uploadBtnText">Select an image file</span>
                                    <p id="uploadHelperText">Or drag image file here to upload</p>
                                </label>
                                @if(!empty($albumData['cover_path']))
                                    <div class="preview__image mr__top__16" id="previewContainer">
                                        <img src="{{ asset('storage/' . $albumData['cover_path']) }}" alt="Cover Preview" id="coverPreview">
                                        <p class="text-success">Cover image uploaded: {{ $albumData['cover_original_name'] ?? 'cover.jpg' }}</p>
                                    </div>
                                @else
                                    <div class="preview__image mr__top__16" id="previewContainer" style="display: none;">
                                        <img src="" alt="Cover Preview" id="coverPreview">
                                    </div>
                                @endif
                            </div>
                            <div class="upload__info">
                                <h4>Artwork Requirements</h4>
                                <ul>
                                    <li>Minimum size: 1400 x 1400 pixels</li>
                                    <li>Recommended size: 3000 x 3000 pixels</li>
                                    <li>Format: JPG, PNG, or WebP</li>
                                    <li>Color mode: RGB</li>
                                    <li>File size: Up to 10 MB</li>
                                </ul>
                                <div class="two__col__wrap mr__top__30">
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
                                    <p>We accept most square image sizes, but higher resolution is strongly recommended for best quality.</p>
                                </div>
                            </div>
                        </div>
                        @error('cover_image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form__group mr__top__24">
                        <label for="release_date">Release Date (Optional)</label>
                        <div class="input-group input__group date__time__input__group">
                            <input class="form-control form__control"
                                   type="date"
                                   name="release_date"
                                   id="release_date"
                                   value="{{ old('release_date', $albumData['release_date'] ?? '') }}">
                        </div>
                    </div>

                    <div class="links__wrap justify__content__space mr__top__24">
                        <a href="{{ route('artist-dashboard.upload-album.step2') }}" class="btn__wrap trans__bg__btn">Back</a>
                        <button type="submit" class="btn__wrap submit__btn">Next</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('coverUpload');
    const uploadBtnText = document.getElementById('uploadBtnText');
    const uploadHelperText = document.getElementById('uploadHelperText');
    const previewContainer = document.getElementById('previewContainer');
    const coverPreview = document.getElementById('coverPreview');

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            uploadBtnText.textContent = file.name;
            uploadHelperText.textContent = 'File selected';

            // Show image preview
            const reader = new FileReader();
            reader.onload = function(e) {
                coverPreview.src = e.target.result;
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endpush
