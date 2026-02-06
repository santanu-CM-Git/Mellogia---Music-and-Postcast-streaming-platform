@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Podcast - Step 1')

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

                <form action="{{ route('artist-dashboard.upload-podcast.store-step1') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group form__group">
                        <div class="radio__grp">
                            <label class="radio__item">
                                <input type="radio" name="type" disabled>
                                <span class="radio__custom"></span>Album
                            </label>
                            <label class="radio__item">
                                <input type="radio" name="type" disabled>
                                <span class="radio__custom"></span>Song
                            </label>
                            <label class="radio__item">
                                <input type="radio" name="type" checked>
                                <span class="radio__custom"></span>Podcast
                            </label>
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label for="podcast__title">Podcast Title *</label>
                        <div class="input-group input__group">
                            <input class="form-control form__control @error('title') is-invalid @enderror"
                                   type="text"
                                   name="title"
                                   id="podcast__title"
                                   value="{{ old('title', $podcastData['title'] ?? '') }}"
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
                                       value="{{ $artistProfile->artist_name ?? $artistProfile->name ?? 'Unknown Artist' }}"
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
                                <option value="{{ $category->id }}" {{ old('category_id', $podcastData['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group form__group upload__group">
                        <div class="upload__box__wrap">
                            <label>Upload Your Audio File <span>(wav, Mp3, m4A, flac)</span> *</label>
                            <div class="upload__box @error('audio_file') border-danger @enderror">
                                <input type="file"
                                       id="audio_file"
                                       name="audio_file"
                                       accept=".mp3,.wav,.m4a,.flac,.mp4,.avi,.mov,.webm"
                                       {{ empty($podcastData['audio_path']) ? 'required' : '' }}
                                       hidden>
                                <label for="audio_file" class="upload__label">
                                    <i class="upload__icon">
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </i>
                                    <span class="upload__btn" id="audio_file_name">
                                        @if(!empty($podcastData['audio_original_name']))
                                            {{ $podcastData['audio_original_name'] }}
                                        @else
                                            Select an mp3 file
                                        @endif
                                    </span>
                                    <p>Or drag audio file here to upload</p>
                                </label>
                            </div>
                            @if(!empty($podcastData['audio_path']))
                            <input type="hidden" name="existing_audio" value="1">
                            <p class="note mt-2">Previously uploaded: {{ $podcastData['audio_original_name'] }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="form-group form__group">
                        <label for="episode__description">Episode Description</label>
                        <div class="input-group input__group">
                            <textarea class="form-control form__control @error('description') is-invalid @enderror"
                                      name="description"
                                      id="episode__description"
                                      placeholder="Describe what this episode is about. Topics, guests, or key takeaways..."
                                      rows="6">{{ old('description', $podcastData['description'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="links__wrap justify__content__end">
                        <a href="{{ route('artist-dashboard.upload-podcast.cancel') }}" class="btn__wrap trans__bg__btn mr__top__48">Cancel</a>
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
document.getElementById('audio_file').addEventListener('change', function(e) {
    var fileName = e.target.files[0] ? e.target.files[0].name : 'Select an mp3 file';
    document.getElementById('audio_file_name').textContent = fileName;
});
</script>
@endpush
