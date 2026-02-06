@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Podcast - Step 3')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Podcast Episode</h2>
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

                <form action="{{ route('artist-dashboard.upload-podcast.store-step3') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group form__group upload__group">
                        <div class="upload__box__wrap">
                            <label>Upload Podcast Art <span>(JPG, PNG - Recommended: 1400x1400px)</span></label>
                            <div class="upload__box upload__box__large" id="cover_preview_container">
                                <input type="file"
                                       id="cover_image"
                                       name="cover_image"
                                       accept="image/jpeg,image/png,image/jpg,image/webp"
                                       {{ empty($podcastData['cover_path']) ? 'required' : '' }}
                                       hidden>
                                <label for="cover_image" class="upload__label">
                                    @if(!empty($podcastData['cover_path']))
                                    <img src="{{ asset('storage/' . $podcastData['cover_path']) }}"
                                         alt="Cover Preview"
                                         class="cover__preview"
                                         id="cover_preview_image"
                                         style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                    <p class="mt-2">Click to change artwork</p>
                                    @else
                                    <i class="upload__icon" id="upload_icon">
                                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8 24V40C8 41.0609 8.42143 42.0783 9.17157 42.8284C9.92172 43.5786 10.9391 44 12 44H36C37.0609 44 38.0783 43.5786 38.8284 42.8284C39.5786 42.0783 40 41.0609 40 40V24" stroke="white" stroke-opacity="0.55" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M32 12L24 4L16 12" stroke="white" stroke-opacity="0.55" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M24 4V30" stroke="white" stroke-opacity="0.55" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </i>
                                    <span class="upload__btn" id="cover_file_name">Select Cover Image</span>
                                    <p>Or drag image here to upload</p>
                                    <img src=""
                                         alt="Cover Preview"
                                         class="cover__preview"
                                         id="cover_preview_image"
                                         style="max-width: 200px; max-height: 200px; object-fit: cover; display: none;">
                                    @endif
                                </label>
                            </div>
                            @if(!empty($podcastData['cover_path']))
                            <input type="hidden" name="existing_cover" value="1">
                            <p class="note mt-2">Previously uploaded: {{ $podcastData['cover_original_name'] ?? 'cover image' }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="artwork__tips mt-4 p-3" style="background: rgba(255,255,255,0.05); border-radius: 8px;">
                        <h5 class="mb-2">Artwork Guidelines</h5>
                        <ul class="text-muted small">
                            <li>Recommended size: 1400 x 1400 pixels (square)</li>
                            <li>Minimum size: 500 x 500 pixels</li>
                            <li>Supported formats: JPG, PNG, WebP</li>
                            <li>Maximum file size: 5MB</li>
                            <li>Avoid using explicit imagery or logos that infringe copyrights</li>
                        </ul>
                    </div>

                    <div class="links__wrap justify__content__end">
                        <a href="{{ route('artist-dashboard.upload-podcast.step2') }}" class="btn__wrap trans__bg__btn mr__top__48">Previous</a>
                        <button type="submit" class="btn__wrap submit__btn mr__top__48">Next</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('cover_image').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('cover_preview_image');
            var icon = document.getElementById('upload_icon');
            var fileName = document.getElementById('cover_file_name');

            preview.src = e.target.result;
            preview.style.display = 'block';

            if (icon) icon.style.display = 'none';
            if (fileName) fileName.textContent = file.name;
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
