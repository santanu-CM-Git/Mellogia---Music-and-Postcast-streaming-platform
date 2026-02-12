{{-- Upload Type Tabs: Song | Album | Podcast --}}
<div class="upload__type__tabs">
    <a href="{{ route('artist-dashboard.upload-song.step1') }}"
       class="upload__type__tab {{ request()->routeIs('artist-dashboard.upload-song.*') ? 'active' : '' }}">
        <i class="tab__icon">
            <svg width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="5.41667" cy="15.4167" r="2.91667" stroke="currentColor" stroke-width="1.5"/>
                <circle cx="15" cy="13.333" r="2.5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M8.33301 15.4165L8.33301 6.1665C8.33301 5.24771 8.33301 4.78831 8.59058 4.50287C8.84816 4.21742 9.34234 4.16655 10.3307 4.06482C13.412 3.74766 15.6549 2.75689 16.851 2.07258C17.1506 1.90119 17.3004 1.81549 17.4 1.87329C17.4997 1.93109 17.4997 2.09818 17.4997 2.43237V13.3332" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </i>
        Song
    </a>
    <a href="{{ route('artist-dashboard.upload-album.step1') }}"
       class="upload__type__tab {{ request()->routeIs('artist-dashboard.upload-album.*') ? 'active' : '' }}">
        <i class="tab__icon">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip_tab_album)">
                    <rect x="1" y="1" width="16" height="16" rx="8" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="5.5" y="5.5" width="7" height="7" rx="3.5" stroke="currentColor"/>
                    <rect x="8" y="8" width="2" height="2" rx="1" fill="currentColor"/>
                </g>
                <defs><clipPath id="clip_tab_album"><rect width="18" height="18" fill="white"/></clipPath></defs>
            </svg>
        </i>
        Album
    </a>
    <a href="{{ route('artist-dashboard.upload-podcast.step1') }}"
       class="upload__type__tab {{ request()->routeIs('artist-dashboard.upload-podcast.*') ? 'active' : '' }}">
        <i class="tab__icon">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.5 6C4.5 3.51472 6.51472 1.5 9 1.5C11.4853 1.5 13.5 3.51472 13.5 6V9.75C13.5 12.2353 11.4853 14.25 9 14.25C6.51472 14.25 4.5 12.2353 4.5 9.75V6Z" stroke="currentColor" stroke-width="1.5"/>
                <path d="M15.75 8.25V9.75C15.75 13.478 12.728 16.5 9 16.5C5.27208 16.5 2.25 13.478 2.25 9.75V8.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </i>
        Podcast
    </a>
</div>
