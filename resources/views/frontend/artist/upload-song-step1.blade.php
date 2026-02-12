@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Song - Step 1')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Song</h2>
        </div>

        @include('frontend.partials.upload-type-tabs')

        <div class="form__wrapper">
            <div class="form__section form__section__wo__bg mr__top__24">
                <form action="{{ route('artist-dashboard.upload-song.store-step1') }}" method="POST" enctype="multipart/form-data">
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
                        <label for="title">Song Title *</label>
                        <div class="input-group input__group">
                            <input class="form-control form__control @error('title') is-invalid @enderror"
                                   type="text"
                                   name="title"
                                   id="title"
                                   value="{{ old('title', $songData['title'] ?? '') }}"
                                   placeholder="e.g. Midnight Dunes"
                                   required>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label for="artist_name">Artist Name</label>
                        <div class="two__col__wrap">
                            <div class="input-group input__group">
                                <input class="form-control form__control"
                                       type="text"
                                       value="{{ $artistProfile->artist_name }}"
                                       readonly>
                            </div>
                            <a href="{{ route('artist-profile.show') }}">
                                <i class="icon__box"><img src="{{ asset('frontend/assets/images/edit-white.svg') }}" alt=""></i>
                            </a>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <p>Add featured artist</p>
                        <input type="checkbox" class="checkbox__unique mr__top__16" name="has_collaborator" id="has_collaborator" value="1" {{ old('has_collaborator', $songData['has_collaborator'] ?? false) ? 'checked' : '' }}>
                        <label for="has_collaborator" class="checkbox__label">This release has multiple artists (Various Artists)</label>
                    </div>

                    {{-- Collaborator Fields (shown when checkbox is checked) --}}
                    <div id="collaboratorSection" class="collaborator__section mr__top__24" style="display: {{ old('has_collaborator', $songData['has_collaborator'] ?? false) ? 'block' : 'none' }};">
                        {{-- Contributors --}}
                        <div class="collaborator__group">
                            <div class="collaborator__group__header">
                                <label>Contributors</label>
                                <button type="button" class="add__field__btn" data-target="contributorsContainer">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 1V13M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                    Add
                                </button>
                            </div>
                            <div id="contributorsContainer" class="dynamic__fields__container">
                                @php $contributors = old('contributors', $songData['contributors'] ?? ['']); @endphp
                                @foreach($contributors as $i => $contributor)
                                <div class="dynamic__field__row">
                                    <div class="input-group input__group">
                                        <input class="form-control form__control" type="text" name="contributors[]" value="{{ $contributor }}" placeholder="Contributor name">
                                    </div>
                                    @if($i > 0)
                                    <button type="button" class="remove__field__btn" title="Remove">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Songwriters --}}
                        <div class="collaborator__group">
                            <div class="collaborator__group__header">
                                <label>Songwriters</label>
                                <button type="button" class="add__field__btn" data-target="songwritersContainer">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 1V13M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                    Add
                                </button>
                            </div>
                            <div id="songwritersContainer" class="dynamic__fields__container">
                                @php $songWriters = old('song_writers', $songData['song_writers'] ?? ['']); @endphp
                                @foreach($songWriters as $i => $writer)
                                <div class="dynamic__field__row">
                                    <div class="input-group input__group">
                                        <input class="form-control form__control" type="text" name="song_writers[]" value="{{ $writer }}" placeholder="Songwriter name">
                                    </div>
                                    @if($i > 0)
                                    <button type="button" class="remove__field__btn" title="Remove">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Musicians --}}
                        <div class="collaborator__group">
                            <div class="collaborator__group__header">
                                <label>Musicians</label>
                                <button type="button" class="add__field__btn" data-target="musiciansContainer">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 1V13M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                    Add
                                </button>
                            </div>
                            <div id="musiciansContainer" class="dynamic__fields__container">
                                @php $musicians = old('musicians', $songData['musicians'] ?? ['']); @endphp
                                @foreach($musicians as $i => $musician)
                                <div class="dynamic__field__row">
                                    <div class="input-group input__group">
                                        <input class="form-control form__control" type="text" name="musicians[]" value="{{ $musician }}" placeholder="Musician name">
                                    </div>
                                    @if($i > 0)
                                    <button type="button" class="remove__field__btn" title="Remove">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Hidden field to store audio duration (extracted via JS) -->
                    <input type="hidden" name="duration" id="audioDuration" value="{{ old('duration', $songData['duration'] ?? '') }}">

                    <div class="heading__wrap">
                        <h3 class="mr__top__30">Song Details</h3>
                    </div>

                    <div class="song__detail__form mr__top__24">
                        <div class="form-group form__group upload__group">
                            <div class="upload__wrapper upload__wrapper__grid">
                                <div class="upload__box__wrap">
                                    <label>Upload Your Audio File <span>(wav, Mp3, m4A, flac)</span> *</label>
                                    <div class="upload__box @error('audio_file') border-danger @enderror">
                                        <input type="file" id="audioUpload" name="audio_file" hidden accept=".mp3,.wav,.m4a,.flac" required>
                                        <label for="audioUpload" class="upload__label">
                                            <i class="upload__icon">
                                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </i>
                                            <span class="upload__btn" id="audioFileName">Select an mp3 file</span>
                                            {{-- <p>Or drag audio file here to upload</p> --}}
                                        </label>
                                    </div>
                                </div>
                                <div class="upload__box__wrap">
                                    <label>Thumbnail</label>
                                    <div class="upload__box">
                                        <input type="file" id="coverUpload" name="cover_image" hidden accept=".jpg,.jpeg,.png,.webp">
                                        <label for="coverUpload" class="upload__label">
                                            <i class="upload__icon" id="coverUploadIcon">
                                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </i>
                                            <span class="upload__btn" id="coverFileName">Add Thumbnail</span>
                                            <img src="" alt="Thumbnail Preview" id="coverPreview" style="max-width: 200px; max-height: 200px; object-fit: cover; border-radius: 8px; display: none; margin-top: 10px;">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group form__group">
                            <label class="d-block">Explicit<span>*</span></label>
                            <div class="radio__grp">
                                <label class="radio__item">
                                    <input type="radio" name="is_explicit" value="1" {{ old('is_explicit', $songData['is_explicit'] ?? '') == '1' ? 'checked' : '' }}>
                                    <span class="radio__custom"></span>Yes
                                </label>
                                <label class="radio__item">
                                    <input type="radio" name="is_explicit" value="0" {{ old('is_explicit', $songData['is_explicit'] ?? '0') == '0' ? 'checked' : '' }}>
                                    <span class="radio__custom"></span>No
                                </label>
                            </div>
                        </div>

                        <div class="two__col__wrap mr__top__24">
                            <!-- Song Language -->
                            <div class="form-group form__group">
                                <label for="language_id">Song Language *</label>
                                <div class="input-group input__group">
                                    <select class="form-control form__control__unique @error('language_id') is-invalid @enderror" id="language_id" name="language_id" required>
                                        <option value="" selected disabled>Select an option</option>
                                        @foreach($languages as $language)
                                            <option value="{{ $language->id }}" {{ old('language_id', $songData['language_id'] ?? '') == $language->id ? 'selected' : '' }}>
                                                {{ $language->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Main Genre -->
                            <div class="form-group form__group">
                                <label for="genre_id">Main Genre *</label>
                                <div class="input-group input__group">
                                    <select class="form-control form__control__unique @error('genre_id') is-invalid @enderror" id="genre_id" name="genre_id" required>
                                        <option value="" selected disabled>Select an option</option>
                                        @foreach($genres as $genre)
                                            <option value="{{ $genre->id }}" {{ old('genre_id', $songData['genre_id'] ?? '') == $genre->id ? 'selected' : '' }}>
                                                {{ $genre->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group form__group">
                            <label for="lyrics">Lyrics</label>
                            <div class="input-group input__group">
                                <textarea class="form-control form__control"
                                          name="lyrics"
                                          id="lyrics"
                                          placeholder="Paste your lyrics here (optional)"
                                          rows="6">{{ old('lyrics', $songData['lyrics'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="links__wrap justify__content__end">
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
    // Show selected file names and extract duration
    document.getElementById('audioUpload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            document.getElementById('audioFileName').textContent = file.name;

            // Extract duration using HTML5 Audio API
            const audio = new Audio();
            audio.preload = 'metadata';
            const objectUrl = URL.createObjectURL(file);
            audio.src = objectUrl;

            audio.addEventListener('loadedmetadata', function() {
                const durationInSeconds = Math.round(audio.duration);
                document.getElementById('audioDuration').value = durationInSeconds;

                // Show duration info next to the file name
                const minutes = Math.floor(durationInSeconds / 60);
                const seconds = durationInSeconds % 60;
                const durationText = minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
                document.getElementById('audioFileName').textContent = file.name + ' (' + durationText + ')';

                // Clean up
                URL.revokeObjectURL(objectUrl);
            });

            audio.addEventListener('error', function() {
                console.warn('Could not extract audio duration');
                URL.revokeObjectURL(objectUrl);
            });
        } else {
            document.getElementById('audioFileName').textContent = 'Select an mp3 file';
            document.getElementById('audioDuration').value = '';
        }
    });

    document.getElementById('coverUpload').addEventListener('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            document.getElementById('coverFileName').textContent = file.name;

            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('coverPreview');
                var icon = document.getElementById('coverUploadIcon');

                preview.src = e.target.result;
                preview.style.display = 'block';

                if (icon) icon.style.display = 'none';
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('coverFileName').textContent = 'Add Thumbnail';
        }
    });

    // Toggle collaborator section
    const collaboratorCheckbox = document.getElementById('has_collaborator');
    const collaboratorSection = document.getElementById('collaboratorSection');

    collaboratorCheckbox.addEventListener('change', function() {
        collaboratorSection.style.display = this.checked ? 'block' : 'none';
    });

    // Add dynamic field rows
    document.querySelectorAll('.add__field__btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const containerId = this.getAttribute('data-target');
            const container = document.getElementById(containerId);
            const fieldName = container.querySelector('input[type="text"]').name;

            const row = document.createElement('div');
            row.className = 'dynamic__field__row';
            row.innerHTML = '<div class="input-group input__group">' +
                '<input class="form-control form__control" type="text" name="' + fieldName + '" placeholder="' + container.querySelector('input[type="text"]').placeholder + '">' +
                '</div>' +
                '<button type="button" class="remove__field__btn" title="Remove">' +
                '<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                '<path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>' +
                '</svg></button>';

            container.appendChild(row);

            // Attach remove handler
            row.querySelector('.remove__field__btn').addEventListener('click', function() {
                row.remove();
            });
        });
    });

    // Remove field rows (for existing remove buttons)
    document.querySelectorAll('.remove__field__btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            this.closest('.dynamic__field__row').remove();
        });
    });
</script>
@endpush
