@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Edit Album - {{ $album->title }}')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Edit Album</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success mr__top__16">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mr__top__16">{{ session('error') }}</div>
        @endif

        <div class="form__wrapper">
            <form action="{{ route('artist-dashboard.albums.update', $album) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Album Cover Section -->
                <div class="form__section mr__top__24">
                    <h3 class="section__title">Album Cover</h3>
                    <div class="form-group form__group upload__group mr__top__16">
                        <div class="upload__wrapper">
                            <div class="upload__box">
                                <div class="current__cover mr__bottom__16">
                                    @if($album->cover_image)
                                        @if(Str::startsWith($album->cover_image, ['http://', 'https://']))
                                            <img src="{{ $album->cover_image }}" alt="{{ $album->title }}" id="coverPreview" class="cover__preview__img"/>
                                        @else
                                            <img src="{{ asset('storage/' . $album->cover_image) }}" alt="{{ $album->title }}" id="coverPreview" class="cover__preview__img"/>
                                        @endif
                                    @else
                                        <img src="{{ asset('frontend/assets/images/image-2.webp') }}" alt="{{ $album->title }}" id="coverPreview" class="cover__preview__img"/>
                                    @endif
                                </div>
                                <input type="file"
                                       id="coverUpload"
                                       name="cover_image"
                                       accept="image/jpeg,image/png,image/webp"
                                       hidden>
                                <label for="coverUpload" class="upload__label">
                                    <i class="upload__icon">
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M2 6V10C2 10.2652 2.10536 10.5196 2.29289 10.7071C2.48043 10.8946 2.73478 11 3 11H9C9.26522 11 9.51957 10.8946 9.70711 10.7071C9.89464 10.5196 10 10.2652 10 10V6" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M8 3L6 1L4 3" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M6 1V7.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </i>
                                    <span class="upload__btn" id="uploadBtnText">Change Cover Image</span>
                                </label>
                            </div>
                            <div class="upload__info">
                                <h4>Artwork Requirements</h4>
                                <ul>
                                    <li>Minimum size: 1400 x 1400 pixels</li>
                                    <li>Format: JPG, PNG, or WebP</li>
                                    <li>File size: Up to 2 MB</li>
                                </ul>
                            </div>
                        </div>
                        @error('cover_image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Album Information Section -->
                <div class="form__section form__section__wo__bg mr__top__24">
                    <h3 class="section__title">Album Information</h3>

                    <div class="form-group form__group mr__top__16">
                        <label for="album__title">Album Title *</label>
                        <div class="input-group input__group">
                            <input class="form-control form__control @error('title') is-invalid @enderror"
                                   type="text"
                                   name="title"
                                   id="album__title"
                                   placeholder="e.g. Midnight Dunes"
                                   value="{{ old('title', $album->title) }}"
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
                                   value="{{ $artist->artist_name ?? 'Unknown Artist' }}"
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
                                      rows="4">{{ old('description', $album->description) }}</textarea>
                        </div>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form__group">
                        <label for="release_date">Release Date (Optional)</label>
                        <div class="input-group input__group">
                            <input class="form-control form__control @error('release_date') is-invalid @enderror"
                                   type="date"
                                   name="release_date"
                                   id="release_date"
                                   value="{{ old('release_date', $album->release_date ? $album->release_date->format('Y-m-d') : '') }}">
                        </div>
                        @error('release_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form__group">
                        <label class="d-block">Visibility *</label>
                        <div class="radio__group">
                            <input type="radio"
                                   name="is_public"
                                   id="visibilityPublic"
                                   value="1"
                                   {{ old('is_public', $album->is_public) == 1 ? 'checked' : '' }}>
                            <label for="visibilityPublic">Public</label>
                            <input type="radio"
                                   name="is_public"
                                   id="visibilityPrivate"
                                   value="0"
                                   {{ old('is_public', $album->is_public) == 0 ? 'checked' : '' }}>
                            <label for="visibilityPrivate">Private</label>
                        </div>
                        @error('is_public')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    @if($album->approval_status)
                        <div class="form-group form__group">
                            <label>Approval Status</label>
                            <div class="status__badge">
                                @if($album->approval_status === 'approved')
                                    <span class="badge badge__success">
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="5" cy="5" r="5" fill="#0FD551"/>
                                        </svg>
                                        Approved
                                    </span>
                                @elseif($album->approval_status === 'pending')
                                    <span class="badge badge__warning">
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="5" cy="5" r="5" fill="#FFA500"/>
                                        </svg>
                                        Pending Review
                                    </span>
                                @else
                                    <span class="badge badge__danger">
                                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="5" cy="5" r="5" fill="#D50F0F"/>
                                        </svg>
                                        {{ ucfirst($album->approval_status) }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-muted small mt-1">Note: Changes to public albums require re-approval.</p>
                        </div>
                    @endif
                </div>

                <!-- Songs in Album Section -->
                <div class="form__section mr__top__24">
                    <div class="heading__section justify__content__space">
                        <h3 class="section__title">Songs in Album ({{ $album->songs->count() }})</h3>
                    </div>

                    @if($album->songs->isEmpty())
                        <p class="text-muted mr__top__16">No songs in this album yet.</p>
                    @else
                        <div class="list__table mr__top__16">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>TITLE</th>
                                        <th>Duration</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($album->songs as $index => $song)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="flex__data">
                                            <div class="thumnail__box">
                                                @if($song->cover_image)
                                                    @if(Str::startsWith($song->cover_image, ['http://', 'https://']))
                                                        <img src="{{ $song->cover_image }}" alt="{{ $song->title }}">
                                                    @else
                                                        <img src="{{ asset('storage/' . $song->cover_image) }}" alt="{{ $song->title }}">
                                                    @endif
                                                @else
                                                    <img src="{{ asset('frontend/assets/images/Rectangle-2.webp') }}" alt="{{ $song->title }}">
                                                @endif
                                            </div>
                                            <span>{{ $song->title }}</span>
                                        </td>
                                        <td>{{ gmdate('i:s', (int)($song->duration ?? 0)) }}</td>
                                        <td>
                                            @if($song->is_public && $song->approval_status === 'approved')
                                                <span>
                                                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="5" cy="5" r="5" fill="#0FD551"/>
                                                    </svg>
                                                </span>
                                                Public
                                            @elseif($song->approval_status === 'pending')
                                                <span>
                                                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="5" cy="5" r="5" fill="#FFA500"/>
                                                    </svg>
                                                </span>
                                                Pending
                                            @else
                                                <span>
                                                    <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="5" cy="5" r="5" fill="#D50F0F"/>
                                                    </svg>
                                                </span>
                                                Private
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @php
                        $totalDuration = $album->songs->sum(fn($s) => (int)($s->duration ?? 0));
                    @endphp
                    <div class="album__stats mr__top__16">
                        <p><strong>Total Songs:</strong> {{ $album->songs->count() }}</p>
                        <p><strong>Total Duration:</strong> {{ gmdate('H:i:s', $totalDuration) }}</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="links__wrap justify__content__space mr__top__24">
                    <a href="{{ route('artist-dashboard.albums') }}" class="btn__wrap trans__bg__btn">Cancel</a>
                    <div class="btn__group">
                        <button type="button" class="btn__wrap btn__danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            Delete Album
                        </button>
                        <button type="submit" class="btn__wrap submit__btn">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg__dark">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="deleteModalLabel">Delete Album</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete "<strong>{{ $album->title }}</strong>"?</p>
                <p class="text-warning">This action cannot be undone. Songs in this album will not be deleted but will be unassigned from the album.</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn__wrap trans__bg__btn" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('artist-dashboard.albums.destroy', $album) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn__wrap btn__danger">Delete Album</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('coverUpload');
    const uploadBtnText = document.getElementById('uploadBtnText');
    const coverPreview = document.getElementById('coverPreview');

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            uploadBtnText.textContent = file.name;

            // Show image preview
            const reader = new FileReader();
            reader.onload = function(e) {
                coverPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.cover__preview__img {
    max-width: 200px;
    max-height: 200px;
    border-radius: 8px;
    object-fit: cover;
}

.current__cover {
    display: flex;
    justify-content: center;
}

.btn__group {
    display: flex;
    gap: 12px;
}

.btn__danger {
    background-color: #dc3545;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
}

.btn__danger:hover {
    background-color: #c82333;
}

.bg__dark {
    background-color: #1a1a2e;
    color: #fff;
}

.status__badge .badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
}

.badge__success {
    background-color: rgba(15, 213, 81, 0.15);
    color: #0FD551;
}

.badge__warning {
    background-color: rgba(255, 165, 0, 0.15);
    color: #FFA500;
}

.badge__danger {
    background-color: rgba(213, 15, 15, 0.15);
    color: #D50F0F;
}

.album__stats {
    display: flex;
    gap: 24px;
}

.album__stats p {
    margin: 0;
    color: #b3b3b3;
}

.section__title {
    font-size: 18px;
    font-weight: 600;
    color: #fff;
}
</style>
@endpush
