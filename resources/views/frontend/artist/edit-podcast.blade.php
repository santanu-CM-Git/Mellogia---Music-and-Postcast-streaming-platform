@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Edit Podcast')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Edit Podcast</h2>
            <p>Update your podcast information</p>
        </div>

        <div class="form__wrapper">
            <div class="form__section form__section__wo__bg mr__top__24">

                @if ($errors->any())
                <div style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); border-radius: 8px; padding: 12px 16px; margin-bottom: 16px;">
                    <ul style="margin: 0; padding-left: 20px; color: #ef4444;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('artist-dashboard.podcasts.update', $podcast) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group form__group">
                        <label for="podcast__title">Podcast Title *</label>
                        <div class="input-group input__group">
                            <input class="form-control form__control @error('title') is-invalid @enderror"
                                   type="text"
                                   name="title"
                                   id="podcast__title"
                                   value="{{ old('title', $podcast->title) }}"
                                   placeholder="e.g. How Creativity Really Works"
                                   required>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label for="artist__name">Artist Name</label>
                        <div class="two__col__wrap">
                            <div class="input-group input__group">
                                <input class="form-control form__control"
                                       type="text"
                                       id="artist__name"
                                       value="{{ $artist->artist_name }}"
                                       readonly>
                            </div>
                            <a href="{{ route('artist-profile.show') }}">
                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-white.svg') }}" alt=""></i>
                            </a>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label for="category_id">Category *</label>
                        <div class="input-group input__group">
                            <select class="form-control form__control__unique @error('category_id') is-invalid @enderror"
                                    id="category_id"
                                    name="category_id"
                                    required>
                                <option value="" selected disabled>Select an option</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $podcast->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label for="episode__description">Episode Description</label>
                        <div class="input-group input__group">
                            <textarea class="form-control form__control @error('description') is-invalid @enderror"
                                      name="description"
                                      id="episode__description"
                                      placeholder="Describe what this episode is about. Topics, guests, or key takeaways..."
                                      rows="6">{{ old('description', $podcast->description) }}</textarea>
                        </div>
                    </div>

                    <div class="heading__wrap">
                        <h3 class="mr__top__30">Podcast Details</h3>
                    </div>

                    <div class="song__detail__form mr__top__24">
                        <div class="form-group form__group upload__group">
                            <div class="upload__wrapper upload__wrapper__grid">
                                <div class="upload__box__wrap">
                                    <label>Replace Video File <span>(Mp4, M4V, MOV, WEBM)</span></label>
                                    <div class="upload__box">
                                        <input type="file" id="videoUpload" name="video_file" hidden accept=".mp4,.m4v,.mov,.webm">
                                        <label for="videoUpload" class="upload__label">
                                            <i class="upload__icon">
                                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </i>
                                            <span class="upload__btn" id="videoFileName">
                                                @if($podcast->getRawOriginal('video_file'))
                                                    {{ basename($podcast->getRawOriginal('video_file')) }}
                                                @else
                                                    Select a video file
                                                @endif
                                            </span>
                                            <p>Leave empty to keep current file</p>
                                        </label>
                                    </div>
                                </div>
                                <div class="upload__box__wrap">
                                    <label>Cover Image</label>
                                    <div class="upload__box">
                                        <input type="file" id="coverUpload" name="cover_image" hidden accept=".jpg,.jpeg,.png,.webp">
                                        <label for="coverUpload" class="upload__label">
                                            @if($podcast->image)
                                                <img id="coverPreview" src="{{ $podcast->image }}" alt="Cover" style="width:80px; height:80px; object-fit:cover; border-radius:8px; margin-bottom:8px;">
                                            @else
                                                <i class="upload__icon">
                                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                </i>
                                            @endif
                                            <span class="upload__btn" id="coverFileName">Change Cover Image</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="two__col__wrap mr__top__24">
                            <div class="form-group form__group">
                                <label for="podcast__price">Price ($)</label>
                                <div class="input-group input__group">
                                    <input class="form-control form__control @error('price') is-invalid @enderror"
                                           type="number"
                                           step="0.01"
                                           min="0"
                                           name="price"
                                           id="podcast__price"
                                           value="{{ old('price', $podcast->price) }}"
                                           placeholder="0.00">
                                </div>
                            </div>

                            <div class="form-group form__group">
                                <label for="label">Label</label>
                                <div class="input-group input__group">
                                    <input class="form-control form__control @error('label') is-invalid @enderror"
                                           type="text"
                                           name="label"
                                           id="label"
                                           value="{{ old('label', $podcast->label) }}"
                                           placeholder="e.g. Independent">
                                </div>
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
                                           value="{{ old('release_date', $podcast->release_date ? $podcast->release_date->format('Y-m-d') : '') }}">
                                </div>
                            </div>

                            <div class="form-group form__group">
                                <label for="release__time">Release Time</label>
                                <div class="input-group input__group">
                                    <input class="form-control form__control @error('release_time') is-invalid @enderror"
                                           type="time"
                                           name="release_time"
                                           id="release__time"
                                           value="{{ old('release_time', $podcast->release_time) }}">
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
                                       {{ old('is_public', $podcast->is_public) ? 'checked' : '' }}>
                                <label for="is_public" class="checkbox__label">Make this podcast public</label>
                            </div>
                        </div>
                    </div>

                    @if($podcast->getRawOriginal('video_file'))
                    <div class="mr__top__24">
                        <label>Current Video Preview</label>
                        <div class="mr__top__16">
                            <video controls style="width: 100%; max-width: 600px; border-radius: 8px;" preload="metadata">
                                <source src="{{ $podcast->video_file }}" type="video/mp4">
                                Your browser does not support the video element.
                            </video>
                        </div>
                    </div>
                    @endif

                    <div class="links__wrap justify__content__end">
                        <a href="{{ route('artist-dashboard.podcasts') }}" class="btn__wrap trans__bg__btn mr__top__48">Cancel</a>
                        <button type="submit" class="btn__wrap submit__btn mr__top__48">Update Podcast</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Show selected video file name
    document.getElementById('videoUpload').addEventListener('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            document.getElementById('videoFileName').textContent = file.name;
        }
    });

    // Show selected cover image and preview
    document.getElementById('coverUpload').addEventListener('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            document.getElementById('coverFileName').textContent = file.name;
            var preview = document.getElementById('coverPreview');
            if (preview) {
                preview.src = URL.createObjectURL(file);
            } else {
                // Create preview image if it doesn't exist
                var label = document.querySelector('#coverUpload + label');
                var img = document.createElement('img');
                img.id = 'coverPreview';
                img.src = URL.createObjectURL(file);
                img.style.cssText = 'width:80px; height:80px; object-fit:cover; border-radius:8px; margin-bottom:8px;';
                label.prepend(img);
            }
        }
    });

    // Toast messages for session alerts
    @if(session('success'))
        showToast(@json(session('success')), 'success');
    @endif
    @if(session('error'))
        showToast(@json(session('error')), 'error');
    @endif
</script>
@endpush
