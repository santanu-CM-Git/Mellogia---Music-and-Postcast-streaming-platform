@extends('frontend.layouts.artist')

@section('title', 'Mellogia | Upload Album - Select Songs')

@section('content')
<div class="body__content">
    <div class="content__six mr__top__30">
        <div class="heading__wrap">
            <h2 class="f__h2__large">Upload New Album</h2>
        </div>

        @include('frontend.partials.upload-type-tabs')

        <div class="heading__wrap">
            <h3 class="mr__top__30">Step 1: Add Songs to Album</h3>
        </div>

        @if(session('error'))
            <div class="alert alert-danger mr__top__16">{{ session('error') }}</div>
        @endif

        @if($songs->isEmpty())
            <div class="empty__state mr__top__30">
                <p>You don't have any songs available to add to an album.</p>
                <p class="mr__top__08">Please upload songs first before creating an album.</p>
                <a href="{{ route('artist-dashboard.upload-song.step1') }}" class="btn__wrap btn__white mr__top__16">Upload Song First</a>
            </div>
        @else
            <div class="form__wrapper">
                <form action="{{ route('artist-dashboard.upload-album.store-step1') }}" method="POST">
                    @csrf
                    <div class="form__section mr__top__24">
                        <div class="heading__section justify__content__space">
                            <div class="input-group input__group">
                                <button class="btn search__button" id="btn__search" type="button">
                                    <i class="fas fa-search">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M17.5 17.5L13.875 13.875M15.8333 9.16667C15.8333 12.8486 12.8486 15.8333 9.16667 15.8333C5.48477 15.8333 2.5 12.8486 2.5 9.16667C2.5 5.48477 5.48477 2.5 9.16667 2.5C12.8486 2.5 15.8333 5.48477 15.8333 9.16667Z" stroke="#B3B3B3" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </i>
                                </button>
                                <input class="form-control form__control" type="text" id="songSearch" placeholder="Search your uploaded songs?" aria-label="Search your uploaded songs?">
                            </div>
                            <p><span id="selectedCount">{{ count($albumData['song_ids'] ?? []) }}</span> Songs Selected</p>
                        </div>
                        <div class="list__table mr__top__16">
                            <table class="table" id="songsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>TITLE</th>
                                        <th>Duration</th>
                                        <th>STATUS</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($songs as $index => $song)
                                    <tr class="song-row">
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
                                            <span class="song-title">{{ $song->title }}</span>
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
                                        <td class="flex__data">
                                            <fieldset class="checkbox-group checkbox__group">
                                                <div class="checkbox">
                                                    <label class="checkbox-wrapper checkbox__wrapper">
                                                        <input type="checkbox"
                                                               class="checkbox-input checkbox__input song-checkbox"
                                                               name="song_ids[]"
                                                               value="{{ $song->id }}"
                                                               {{ in_array($song->id, $albumData['song_ids'] ?? []) ? 'checked' : '' }}>
                                                        <span class="checkbox-tile checkbox__tile">
                                                            <div class="checkbox__label__box">
                                                                <span class="checkbox-label checkbox__label">Select</span>
                                                            </div>
                                                        </span>
                                                    </label>
                                                </div>
                                            </fieldset>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="links__wrap justify__content__space mr__top__24">
                        <a href="{{ route('artist-dashboard.upload-album.cancel') }}" class="btn__wrap trans__bg__btn">Cancel</a>
                        <button type="submit" class="btn__wrap submit__btn">Next</button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update selected count
    function updateSelectedCount() {
        const count = document.querySelectorAll('.song-checkbox:checked').length;
        document.getElementById('selectedCount').textContent = count;
    }

    // Listen for checkbox changes
    document.querySelectorAll('.song-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    // Search functionality
    document.getElementById('songSearch').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        document.querySelectorAll('.song-row').forEach(function(row) {
            const title = row.querySelector('.song-title').textContent.toLowerCase();
            row.style.display = title.includes(searchTerm) ? '' : 'none';
        });
    });

    // Initial count
    updateSelectedCount();
});
</script>
@endpush
