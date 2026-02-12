<div class="main__banner">
   <div class="main__banner__content">
      <h2>The Song platform <span>empowering artists.</span></h2>
      <p>Lorem ipsum dolor sit amet consectetur. Feugiat quisque amet euismod bibendum <span>posuere molestie convallis sit. Ullamcorper ut ullamcorper adipiscing tincidunt. Sed amet.</span></p>
      @auth
         @if(auth()->user()->isArtist())
            <a class="btn__wrap mr__top__24" href="{{ route('artist-dashboard.upload-song.step1') }}">Upload your Song for FREE</a>
         @else
            <a class="btn__wrap mr__top__24" href="{{ route('artist.account-application') }}">Register as an Artist</a>
         @endif
      @else
         <a class="btn__wrap mr__top__24" href="{{ route('login') }}">Register as an Artist</a>
      @endauth
   </div>
</div>
